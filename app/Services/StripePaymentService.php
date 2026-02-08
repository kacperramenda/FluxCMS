<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Settings;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripePaymentService
{
    protected $stripeSecretKey;
    protected $stripePublishableKey;
    protected $webhookSecret;
    protected $testMode;

    public function __construct()
    {
        $settings = Settings::get();

        $this->stripeSecretKey = $settings->stripe_secret_key;
        $this->stripePublishableKey = $settings->stripe_publishable_key;
        $this->webhookSecret = $settings->stripe_webhook_secret;
        $this->testMode = $settings->stripe_test_mode;

        if ($this->stripeSecretKey) {
            Stripe::setApiKey($this->stripeSecretKey);
        }
    }

    /**
     * Check if Stripe is enabled and configured
     */
    public function isEnabled(): bool
    {
        $settings = Settings::get();

        return $settings->stripe_enabled
            && !empty($settings->stripe_secret_key)
            && !empty($settings->stripe_publishable_key);
    }

    /**
     * Get Stripe publishable key
     */
    public function getPublishableKey(): ?string
    {
        return $this->stripePublishableKey;
    }

    /**
     * Create a Stripe Checkout Session
     */
    public function createCheckoutSession(Order $order, string $successUrl, string $cancelUrl): ?StripeSession
    {
        if (!$this->isEnabled()) {
            return null;
        }

        $lineItems = [];

        foreach ($order->items as $item) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'pln',
                    'product_data' => [
                        'name' => $item->product_name,
                        'description' => $item->variant_name ? "Wariant: {$item->variant_name}" : null,
                    ],
                    'unit_amount' => (int)($item->price * 100), // Convert to cents
                ],
                'quantity' => $item->quantity,
            ];
        }

        // Add delivery method as a line item if exists
        if ($order->deliveryMethod) {
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'pln',
                    'product_data' => [
                        'name' => 'Dostawa: ' . $order->deliveryMethod->name,
                    ],
                    'unit_amount' => (int)($order->deliveryMethod->price * 100),
                ],
                'quantity' => 1,
            ];
        }

        try {
            $session = StripeSession::create([
                'payment_method_types' => ['card', 'blik', 'p24'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => $successUrl,
                'cancel_url' => $cancelUrl,
                'customer_email' => $order->customer_email,
                'client_reference_id' => $order->id,
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
                'locale' => 'pl',
            ]);

            // Store Stripe session ID in order
            $order->update([
                'stripe_session_id' => $session->id,
            ]);

            return $session;
        } catch (\Exception $e) {
            \Log::error('Stripe Checkout Session creation failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle Stripe webhook
     */
    public function handleWebhook(string $payload, string $signature): ?array
    {
        if (!$this->webhookSecret) {
            return null;
        }

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                $this->webhookSecret
            );
        } catch (\UnexpectedValueException $e) {
            \Log::error('Invalid payload: ' . $e->getMessage());
            return null;
        } catch (SignatureVerificationException $e) {
            \Log::error('Invalid signature: ' . $e->getMessage());
            return null;
        }

        // Handle the event
        switch ($event->type) {
            case 'checkout.session.completed':
                $this->handleCheckoutSessionCompleted($event->data->object);
                break;

            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;

            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;

            default:
                \Log::info('Unhandled Stripe event type: ' . $event->type);
        }

        return ['status' => 'success'];
    }

    /**
     * Handle successful checkout session
     */
    protected function handleCheckoutSessionCompleted($session): void
    {
        $orderId = $session->metadata->order_id ?? null;

        if (!$orderId) {
            \Log::warning('No order_id in Stripe session metadata');
            return;
        }

        $order = Order::find($orderId);

        if (!$order) {
            \Log::warning("Order not found for Stripe session: {$orderId}");
            return;
        }

        $order->update([
            'payment_status' => 'paid',
            'status' => 'processing',
            'stripe_payment_intent_id' => $session->payment_intent,
        ]);

        \Log::info("Order {$order->order_number} paid via Stripe");
    }

    /**
     * Handle successful payment intent
     */
    protected function handlePaymentIntentSucceeded($paymentIntent): void
    {
        \Log::info('Payment intent succeeded: ' . $paymentIntent->id);
    }

    /**
     * Handle failed payment intent
     */
    protected function handlePaymentIntentFailed($paymentIntent): void
    {
        \Log::warning('Payment intent failed: ' . $paymentIntent->id);

        // You could update order status here based on payment_intent metadata
    }

    /**
     * Retrieve a checkout session
     */
    public function retrieveSession(string $sessionId): ?StripeSession
    {
        if (!$this->isEnabled()) {
            return null;
        }

        try {
            return StripeSession::retrieve($sessionId);
        } catch (\Exception $e) {
            \Log::error('Failed to retrieve Stripe session: ' . $e->getMessage());
            return null;
        }
    }
}
