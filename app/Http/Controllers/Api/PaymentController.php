<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    public function createIntent(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($data['order_id']);

        if ($order->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }

        $intent = PaymentIntent::create([
            'amount'   => (int) ($order->total_amount * 100), // En centimes
            'currency' => 'eur',
            'metadata' => ['order_id' => $order->id],
        ]);

        Payment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'stripe_payment_intent_id' => $intent->id,
                'status'   => 'pending',
                'amount'   => $order->total_amount,
                'currency' => 'eur',
            ]
        );

        return response()->json([
            'client_secret' => $intent->client_secret,
        ]);
    }

    public function confirm(Request $request)
    {
        $data = $request->validate([
            'payment_intent_id' => 'required|string',
        ]);

        $intent = PaymentIntent::retrieve($data['payment_intent_id']);

        $payment = Payment::where('stripe_payment_intent_id', $intent->id)->firstOrFail();
        $payment->update(['status' => $intent->status === 'succeeded' ? 'succeeded' : 'failed']);

        if ($payment->status === 'succeeded') {
            $payment->order->update(['status' => 'paid']);
        }

        return response()->json(['status' => $payment->status]);
    }
}