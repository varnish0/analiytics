<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\AnalyticsRecorder;
use App\Support\CartManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartManager $cartManager,
        private readonly AnalyticsRecorder $recorder,
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $cart = $this->cartManager->current($request);
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('status', 'Tu carrito está vacío.');
        }

        $this->recorder->record(
            Analytic::EVENT_CHECKOUT_START,
            $request,
            metadata: [
                'items' => $cart->itemCount(),
                'subtotal' => $cart->total(),
            ],
        );

        return view('pages.checkout.index', [
            'cart' => $cart,
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'full_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:3'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $cart = $this->cartManager->current($request);
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use ($cart, $data, $request): Order {
            $subtotal = 0.0;
            $order = Order::create([
                'reference' => 'PX-'.strtoupper(Str::random(10)),
                'user_id' => $request->user()?->id,
                'email' => $data['email'],
                'full_name' => $data['full_name'],
                'phone' => $data['phone'] ?? null,
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_postal_code' => $data['shipping_postal_code'],
                'shipping_country' => $data['shipping_country'],
                'subtotal' => 0,
                'shipping_cost' => 0,
                'tax' => 0,
                'total' => 0,
                'status' => Order::STATUS_PAID,
                'payment_status' => 'paid',
                'payment_method' => 'stub',
                'notes' => $data['notes'] ?? null,
                'paid_at' => now(),
            ]);

            foreach ($cart->items as $item) {
                $lineTotal = (float) $item->unit_price * $item->quantity;
                $subtotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product?->name ?? 'Producto',
                    'product_sku' => $item->product?->sku,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'line_total' => $lineTotal,
                ]);

                if ($item->product !== null) {
                    $item->product->decrement('stock', min($item->quantity, $item->product->stock));
                }
            }

            $shipping = $subtotal >= 60 ? 0.0 : 4.95;
            $tax = round($subtotal * 0.21, 2);
            $order->update([
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'tax' => $tax,
                'total' => round($subtotal + $shipping + $tax, 2),
            ]);

            $cart->items()->delete();

            return $order;
        });

        $this->recorder->record(
            Analytic::EVENT_PURCHASE,
            $request,
            $order,
            [
                'reference' => $order->reference,
                'total' => (float) $order->total,
                'items' => $order->items()->count(),
            ],
        );

        return redirect()->route('checkout.confirmation', $order)
            ->with('status', 'Pedido confirmado.');
    }

    public function confirmation(Order $order): View
    {
        $order->load('items');

        return view('pages.checkout.confirmation', ['order' => $order]);
    }
}
