<?php

namespace App\Support;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartManager
{
    public function current(Request $request): Cart
    {
        $user = $request->user();
        $sessionId = $request->session()->getId();

        if ($user !== null) {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            $guestCart = Cart::query()
                ->whereNull('user_id')
                ->where('session_id', $sessionId)
                ->with('items')
                ->first();

            if ($guestCart !== null && $guestCart->id !== $cart->id) {
                $this->mergeInto($cart, $guestCart);
            }

            return $cart;
        }

        return Cart::firstOrCreate(
            ['session_id' => $sessionId, 'user_id' => null],
        );
    }

    private function mergeInto(Cart $target, Cart $source): void
    {
        foreach ($source->items as $item) {
            $existing = $target->items()->where('product_id', $item->product_id)->first();

            if ($existing !== null) {
                $existing->quantity += $item->quantity;
                $existing->save();
                $item->delete();

                continue;
            }

            $item->cart_id = $target->id;
            $item->save();
        }

        $source->delete();
    }
}
