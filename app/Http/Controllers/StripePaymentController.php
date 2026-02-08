<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Settings;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StripePaymentController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    /**
     * Get Stripe configuration for frontend
     */
    public function getConfig()
    {
        $settings = Settings::get();

        return response()->json([
            'enabled' => $settings->stripe_enabled && !empty($settings->stripe_publishable_key),
            'publishable_key' => $settings->stripe_enabled ? $settings->stripe_publishable_key : null,
            'test_mode' => $settings->stripe_test_mode,
        ]);
    }

    /**
     * Create a Stripe Checkout Session
     */
    public function createCheckoutSession(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::with(['items', 'deliveryMethod'])->findOrFail($validated['order_id']);

        // Check if order is already paid
        if ($order->payment_status === 'paid') {
            return response()->json([
                'error' => 'Zamówienie zostało już opłacone'
            ], 400);
        }

        $successUrl = url('/checkout/success?session_id={CHECKOUT_SESSION_ID}');
        $cancelUrl = url('/checkout/cancel?session_id={CHECKOUT_SESSION_ID}');

        $session = $this->stripeService->createCheckoutSession($order, $successUrl, $cancelUrl);

        if (!$session) {
            return response()->json([
                'error' => 'Nie udało się utworzyć sesji płatności'
            ], 500);
        }

        return response()->json([
            'session_id' => $session->id,
            'url' => $session->url,
        ]);
    }

    /**
     * Handle successful payment
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect('/dziekujemy-za-zamowienie')->with('error', 'Nieprawidłowa sesja płatności');
        }

        $session = $this->stripeService->retrieveSession($sessionId);

        if (!$session) {
            return redirect('/dziekujemy-za-zamowienie')->with('error', 'Nie znaleziono sesji płatności');
        }

        Log::info('Stripe session retrieved', [
            'session_id' => $sessionId,
            'payment_status' => $session->payment_status,
            'status' => $session->status,
        ]);

        $orderId = $session->metadata->order_id ?? null;
        $order = $orderId ? Order::find($orderId) : null;

        if (!$order) {
            return redirect('/dziekujemy-za-zamowienie')->with('error', 'Nie znaleziono zamówienia');
        }

        // Update order based on Stripe session status
        // Stripe session.status can be: open, complete, expired
        // Stripe session.payment_status can be: paid, unpaid, no_payment_required
        if ($session->status === 'complete' && $session->payment_status === 'paid') {
            if ($order->payment_status !== 'paid') {
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'processing',
                    'stripe_payment_intent_id' => $session->payment_intent,
                ]);
                Log::info('Order marked as paid', ['order_id' => $order->id, 'order_number' => $order->order_number]);
            }
        } elseif ($session->status !== 'complete' || $session->payment_status !== 'paid') {
            // Payment not completed or failed
            if ($order->payment_status !== 'unpaid') {
                $order->update([
                    'payment_status' => 'unpaid',
                    'status' => 'pending',
                ]);
                Log::info('Order status reset to unpaid', ['order_id' => $order->id, 'session_status' => $session->status, 'payment_status' => $session->payment_status]);
            }
        }

        return redirect('/dziekujemy-za-zamowienie?session_id=' . $sessionId);
    }

    /**
     * Handle cancelled payment
     */
    public function cancel(Request $request)
    {
        $sessionId = $request->query('session_id');

        return redirect('/dziekujemy-za-zamowienie?session_id=' . $sessionId . '&cancelled=1');
    }

    /**
     * Handle Stripe webhook
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-Signature');

        if (!$signature) {
            Log::warning('Missing Stripe signature');
            return response()->json(['error' => 'Missing signature'], 400);
        }

        $result = $this->stripeService->handleWebhook($payload, $signature);

        if (!$result) {
            return response()->json(['error' => 'Webhook handling failed'], 400);
        }

        return response()->json($result);
    }
}
