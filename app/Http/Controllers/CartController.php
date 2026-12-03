<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Support\AnalyticsRecorder;
use App\Support\CartManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartManager $cartManager,
        private readonly AnalyticsRecorder $recorder,
    ) {}

    public function index(Request $request): View
    {
        $cart = $this->cartManager->current($request);
        $cart->load('items.product');

        return view('pages.cart.index', ['cart' => $cart]);
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        if (! $product->is_active) {
            return back()->withErrors(['product' => 'Producto no disponible.']);
        }

        $quantity = (int) ($data['quantity'] ?? 1);
        $cart = $this->cartManager->current($request);

        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $item->quantity = ($item->exists ? $item->quantity : 0) + $quantity;
        $item->unit_price = $product->price;
        $item->save();

        $this->recorder->record(
            Analytic::EVENT_ADD_TO_CART,
            $request,
            $product,
            ['quantity' => $quantity, 'unit_price' => (float) $product->price],
        );

        return back()->with('status', 'Añadido al carrito.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorizeItem($request, $item);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        if ($data['quantity'] === 0) {
            $this->recordRemoval($request, $item);
            $item->delete();

            return back()->with('status', 'Producto eliminado.');
        }

        $item->update(['quantity' => $data['quantity']]);

        return back()->with('status', 'Carrito actualizado.');
    }

    public function destroy(Request $request, CartItem $item): RedirectResponse
    {
        $this->authorizeItem($request, $item);
        $this->recordRemoval($request, $item);
        $item->delete();

        return back()->with('status', 'Producto eliminado.');
    }

    private function recordRemoval(Request $request, CartItem $item): void
    {
        $product = $item->product;
        if ($product === null) {
            return;
        }

        $this->recorder->record(
            Analytic::EVENT_REMOVE_FROM_CART,
            $request,
            $product,
            ['quantity' => $item->quantity],
        );
    }

    private function authorizeItem(Request $request, CartItem $item): void
    {
        $cart = $this->cartManager->current($request);
        abort_unless($item->cart_id === $cart->id, 403);
    }
}
