<?php
namespace App\Services;

use App\Models\Product;

class Cart
{
    public static function items()
    {
        $cart = session('cart', []);
        if (!$cart) return collect();

        return Product::with('category')->whereIn('id', array_keys($cart))->get()->map(fn ($p) => (object) [
            'product'  => $p,
            'quantity' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ]);
    }

    public static function total(): float { return (float) self::items()->sum('subtotal'); }
    public static function count(): int { return (int) array_sum(session('cart', [])); }
    public static function clear(): void { session()->forget('cart'); }
}
