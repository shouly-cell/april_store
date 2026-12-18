<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use App\Services\EventTracker;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('cart', ['items' => Cart::items(), 'total' => Cart::total()]);
    }

    public function add(Request $request, Product $product)
    {
        if ($product->stock < 1) {
            return back()->with('error', __('Sorry, this product is out of stock.'));
        }

        $qty  = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $qty, $product->stock);
        session(['cart' => $cart]);

        EventTracker::track('add_to_cart', [
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'quantity'     => $qty,
            'price'        => (float) $product->price,
        ]);

        return back()->with('success', __(':product added to cart.', ['product' => $product->name]));
    }

    public function update(Request $request, Product $product)
    {
        $cart = session('cart', []);
        $qty  = (int) $request->input('quantity', 1);

        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($qty, $product->stock);
        }
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        EventTracker::track('remove_from_cart', ['product_id' => $product->id]);
        return redirect()->route('cart.index');
    }
}
