<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Category;
use App\Models\Product;
use App\Support\AnalyticsRecorder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(private readonly AnalyticsRecorder $recorder) {}

    public function index(Request $request): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = $this->filteredProducts($request);

        if ($request->filled('q')) {
            $this->recorder->record(
                $products->total() === 0
                    ? Analytic::EVENT_SEARCH_NO_RESULTS
                    : Analytic::EVENT_SEARCH,
                $request,
                metadata: [
                    'query' => $request->string('q')->toString(),
                    'results' => $products->total(),
                ],
            );
        }

        if ($request->filled('category')) {
            $category = $categories->firstWhere('slug', $request->input('category'));
            if ($category !== null) {
                $this->recorder->record(
                    Analytic::EVENT_CATEGORY_VIEW,
                    $request,
                    $category,
                    ['results' => $products->total()],
                );
            }
        }

        foreach ($products as $product) {
            $this->recorder->record(
                Analytic::EVENT_PRODUCT_IMPRESSION,
                $request,
                $product,
                ['page' => $products->currentPage()],
            );
        }

        return view('pages.shop.index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $this->filterState($request),
        ]);
    }

    public function show(string $slug, Request $request): View
    {
        $product = Product::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $this->recorder->record(Analytic::EVENT_PRODUCT_VIEW, $request, $product);

        $related = Product::query()
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('pages.shop.show', [
            'product' => $product,
            'related' => $related,
        ]);
    }

    private function filteredProducts(Request $request): LengthAwarePaginator
    {
        return Product::query()
            ->with('category')
            ->where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%'.$request->string('q')->trim().'%';
                $query->where(function ($inner) use ($term): void {
                    $inner->where('name', 'like', $term)
                        ->orWhere('short_description', 'like', $term)
                        ->orWhere('description', 'like', $term);
                });
            })
            ->when($request->filled('category'), function ($query) use ($request): void {
                $query->whereHas(
                    'category',
                    fn ($q) => $q->where('slug', $request->string('category')),
                );
            })
            ->when($request->filled('min'), fn ($q) => $q->where('price', '>=', (float) $request->input('min')))
            ->when($request->filled('max'), fn ($q) => $q->where('price', '<=', (float) $request->input('max')))
            ->when($request->boolean('featured'), fn ($q) => $q->where('is_featured', true))
            ->when($request->boolean('in_stock'), fn ($q) => $q->where('stock', '>', 0))
            ->orderBy(match ($request->input('sort')) {
                'price_asc' => 'price',
                'price_desc' => 'price',
                'newest' => 'created_at',
                default => 'name',
            }, $request->input('sort') === 'price_desc' || $request->input('sort') === 'newest' ? 'desc' : 'asc')
            ->paginate(12)
            ->withQueryString();
    }

    /**
     * @return array<string, mixed>
     */
    private function filterState(Request $request): array
    {
        return [
            'q' => $request->input('q'),
            'category' => $request->input('category'),
            'min' => $request->input('min'),
            'max' => $request->input('max'),
            'featured' => $request->boolean('featured'),
            'in_stock' => $request->boolean('in_stock'),
            'sort' => $request->input('sort', 'name'),
        ];
    }
}
