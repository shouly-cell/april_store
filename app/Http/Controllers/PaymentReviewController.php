<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\PaymentSubmission;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentReviewController extends Controller
{
    public function proof(PaymentSubmission $paymentSubmission)
    {
        abort_unless(auth()->user()?->is_admin, 403);
        abort_unless(Storage::disk('local')->exists($paymentSubmission->proof_path), 404);

        return response()->file(Storage::disk('local')->path($paymentSubmission->proof_path), [
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function approve(PaymentSubmission $paymentSubmission)
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $order = DB::transaction(function () use ($paymentSubmission) {
            $payment = PaymentSubmission::query()
                ->lockForUpdate()
                ->findOrFail($paymentSubmission->id);

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => __('This payment submission has already been reviewed.'),
                ]);
            }

            $items = collect($payment->items);
            if ($items->isEmpty()) {
                throw ValidationException::withMessages([
                    'payment' => __('This payment submission has no order items.'),
                ]);
            }

            $productIds = $items->pluck('product_id')->map(fn ($id) => (int) $id);
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($items as $item) {
                $productId = (int) ($item['product_id'] ?? 0);
                $quantity = (int) ($item['quantity'] ?? 0);
                $product = $products->get($productId);

                if (!$product || $quantity < 1) {
                    throw ValidationException::withMessages([
                        'payment' => __('A product in this payment is no longer available.'),
                    ]);
                }

                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'payment' => __('Not enough stock remains for :product. The payment needs manual follow-up.', ['product' => $product->name]),
                    ]);
                }
            }

            $order = Order::create([
                'user_id' => $payment->user_id,
                'total' => $payment->total,
                'status' => 'pending',
                'name' => $payment->name,
                'phone' => $payment->phone,
                'address' => $payment->address,
                'payment_method' => $payment->payment_method,
            ]);

            foreach ($items as $item) {
                $product = $products->get((int) $item['product_id']);
                $quantity = (int) $item['quantity'];
                $product->decrement('stock', $quantity);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $item['price'],
                ]);
            }

            $payment->update([
                'status' => 'approved',
                'order_id' => $order->id,
            ]);

            Event::create([
                'user_id' => $payment->user_id,
                'session_id' => $payment->visitor_session_id,
                'event_name' => 'purchase',
                'properties' => [
                    'order_id' => $order->id,
                    'revenue' => (float) $order->total,
                    'payment_method' => $order->payment_method,
                ],
            ]);

            return $order;
        });

        return redirect()->route('admin.report')
            ->with('success', __('Payment verified and order #:id placed.', ['id' => $order->id]));
    }

    public function reject(Request $request, PaymentSubmission $paymentSubmission)
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $data = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($paymentSubmission, $data) {
            $payment = PaymentSubmission::query()
                ->lockForUpdate()
                ->findOrFail($paymentSubmission->id);

            if ($payment->status !== 'pending') {
                throw ValidationException::withMessages([
                    'payment' => __('This payment submission has already been reviewed.'),
                ]);
            }

            $payment->update([
                'status' => 'rejected',
                'rejection_reason' => $data['rejection_reason'],
            ]);
        });

        return redirect()->route('admin.report')
            ->with('success', __('Payment submission rejected. Contact the customer if a refund is needed.'));
    }
}
