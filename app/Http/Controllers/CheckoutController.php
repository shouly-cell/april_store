<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\PaymentSubmission;
use App\Services\Cart;
use App\Services\EventTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CheckoutController extends Controller
{
    public function show()
    {
        $items = Cart::items();
        if ($items->isEmpty()) {
            return redirect()->route('shop.index')->with('error', __('Your cart is empty.'));
        }

        EventTracker::track('begin_checkout', [
            'cart_value' => Cart::total(),
            'items'      => Cart::count(),
        ]);

        return view('checkout', [
            'items' => $items,
            'total' => Cart::total(),
            'qrAvailable' => [
                'aba' => is_file(public_path('images/aba-qr.png')),
                'wing' => is_file(public_path('images/wing-qr.png')),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'phone'          => 'required|string|max:30',
            'address'        => 'required|string|max:300',
            'payment_method' => 'required|in:cod,aba,wing',
            'payment_proof'  => 'required_if:payment_method,aba,wing|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $paymentProof = $request->file('payment_proof');
        unset($data['payment_proof']);

        $items = Cart::items();
        if ($items->isEmpty()) {
            return redirect()->route('shop.index');
        }

        if ($data['payment_method'] !== 'cod') {
            $qrFile = $data['payment_method'] === 'aba' ? 'aba-qr.png' : 'wing-qr.png';
            if (!is_file(public_path('images/' . $qrFile))) {
                return back()->withErrors([
                    'payment_method' => __('The shop has not configured the :method QR image yet.', ['method' => strtoupper($data['payment_method'])]),
                ])->withInput();
            }
        }

        foreach ($items as $i) {
            if ($i->quantity > $i->product->stock) {
                return redirect()->route('cart.index')->with('error', __(':product does not have enough stock.', ['product' => $i->product->name]));
            }
        }

        if ($data['payment_method'] !== 'cod') {
            $proofPath = $paymentProof->store('payment-proofs', 'local');
            if (!$proofPath) {
                throw new RuntimeException('The payment proof could not be saved.');
            }

            try {
                DB::transaction(function () use ($data, $items, $proofPath) {
                    $payment = PaymentSubmission::create([
                        'user_id' => auth()->id(),
                        'total' => Cart::total(),
                        'status' => 'pending',
                        'name' => $data['name'],
                        'phone' => $data['phone'],
                        'address' => $data['address'],
                        'payment_method' => $data['payment_method'],
                        'items' => $items->map(fn ($item) => [
                            'product_id' => $item->product->id,
                            'quantity' => $item->quantity,
                            'price' => $item->product->price,
                        ])->values()->all(),
                        'proof_path' => $proofPath,
                        'visitor_session_id' => EventTracker::visitorId(),
                    ]);

                    EventTracker::track('payment_proof_submitted', [
                        'payment_submission_id' => $payment->id,
                        'payment_method' => $payment->payment_method,
                        'revenue' => (float) $payment->total,
                    ]);
                });
            } catch (\Throwable $exception) {
                Storage::disk('local')->delete($proofPath);
                throw $exception;
            }

            Cart::clear();
            return redirect()->route('orders.index')
                ->with('success', __('Payment proof submitted. Your order will be placed after an admin verifies the payment.'));
        }

        $order = DB::transaction(function () use ($data, $items) {
            $order = Order::create($data + [
                'user_id' => auth()->id(),
                'total'   => Cart::total(),
                'status'  => 'pending',
            ]);

            foreach ($items as $i) {
                $order->items()->create([
                    'product_id' => $i->product->id,
                    'quantity'   => $i->quantity,
                    'price'      => $i->product->price,
                ]);
                $i->product->decrement('stock', $i->quantity);
            }
            return $order;
        });

        EventTracker::track('purchase', [
            'order_id'       => $order->id,
            'revenue'        => (float) $order->total,
            'payment_method' => $order->payment_method,
        ]);

        Cart::clear();
        return redirect()->route('orders.index')->with('success', __('Order #:id placed successfully!', ['id' => $order->id]));
    }

    public function orders()
    {
        return view('orders', [
            'orders' => Order::with('items.product')->where('user_id', auth()->id())->latest()->get(),
            'paymentSubmissions' => PaymentSubmission::where('user_id', auth()->id())
                ->whereIn('status', ['pending', 'rejected'])
                ->latest()
                ->get(),
        ]);
    }
}
