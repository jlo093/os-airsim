<?php

namespace App\Http\Controllers;

use App\Models\CreditPurchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CreditPurchaseController extends Controller
{
    /**
     * Credit packages available for purchase
     */
    private const CREDIT_PACKAGES = [
        [
            'credits' => 100,
            'price' => 9.99,
            'bonus' => 0,
            'popular' => false,
        ],
        [
            'credits' => 500,
            'price' => 44.99,
            'bonus' => 50,
            'popular' => true,
        ],
        [
            'credits' => 1000,
            'price' => 79.99,
            'bonus' => 150,
            'popular' => false,
        ],
        [
            'credits' => 2500,
            'price' => 179.99,
            'bonus' => 500,
            'popular' => false,
        ],
    ];

    /**
     * Show the credits purchase page
     */
    public function index()
    {
        $user = auth()->user();
        $packages = self::CREDIT_PACKAGES;

        return view('credits.index', compact('user', 'packages'));
    }

    /**
     * Show purchase history
     */
    public function history()
    {
        $purchases = auth()->user()
            ->creditPurchases()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('credits.history', compact('purchases'));
    }

    /**
     * Initiate a credit purchase with Revolut
     */
    public function initiatePurchase(Request $request)
    {
        $request->validate([
            'credits' => 'required|numeric|min:1',
            'price' => 'required|numeric|min:0.01',
        ]);

        $user = auth()->user();
        $credits = $request->credits;
        $price = $request->price;
        $currency = 'EUR';

        // Create purchase record
        $purchase = CreditPurchase::create([
            'user_id' => $user->id,
            'credits_amount' => $credits,
            'price' => $price,
            'currency' => $currency,
            'status' => 'pending',
        ]);

        // Create Revolut order
        try {
            $revolutOrder = $this->createRevolutOrder($purchase);

            if (!$revolutOrder || !isset($revolutOrder['public_id'])) {
                throw new \Exception('Failed to create Revolut order');
            }

            // Update purchase with Revolut details
            $purchase->update([
                'revolut_order_id' => $revolutOrder['id'] ?? null,
                'revolut_public_id' => $revolutOrder['public_id'],
                'revolut_response' => $revolutOrder,
                'status' => 'processing',
            ]);

            // Redirect to Revolut checkout
            return redirect($revolutOrder['checkout_url'] ?? route('credits.index'))
                ->with('info', 'Redirecting to payment...');

        } catch (\Exception $e) {
            Log::error('Failed to create Revolut order', [
                'error' => $e->getMessage(),
                'purchase_id' => $purchase->id,
            ]);

            $purchase->markAsFailed();

            return redirect()->route('credits.index')
                ->withErrors(['error' => 'Failed to initiate payment. Please try again.']);
        }
    }

    /**
     * Handle Revolut webhook for payment status updates
     */
    public function webhook(Request $request)
    {
        // Verify webhook signature (implement based on Revolut docs)
        $signature = $request->header('Revolut-Signature');

        // For now, log the webhook payload
        Log::info('Revolut webhook received', [
            'payload' => $request->all(),
            'signature' => $signature,
        ]);

        $event = $request->input('event');
        $orderId = $request->input('order_id');

        if (!$orderId) {
            return response()->json(['error' => 'Order ID missing'], 400);
        }

        // Find purchase by Revolut order ID
        $purchase = CreditPurchase::where('revolut_order_id', $orderId)
            ->orWhere('revolut_public_id', $orderId)
            ->first();

        if (!$purchase) {
            Log::warning('Purchase not found for webhook', ['order_id' => $orderId]);
            return response()->json(['error' => 'Purchase not found'], 404);
        }

        // Handle different event types
        switch ($event) {
            case 'ORDER_COMPLETED':
            case 'order.completed':
                $purchase->markAsCompleted();
                Log::info('Purchase completed via webhook', ['purchase_id' => $purchase->id]);
                break;

            case 'ORDER_CANCELLED':
            case 'order.cancelled':
            case 'ORDER_FAILED':
            case 'order.failed':
                $purchase->markAsFailed();
                Log::info('Purchase failed/cancelled via webhook', ['purchase_id' => $purchase->id]);
                break;

            default:
                Log::info('Unhandled webhook event', ['event' => $event]);
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Handle return from Revolut checkout (success)
     */
    public function success(Request $request)
    {
        $orderId = $request->query('order_id');

        if ($orderId) {
            $purchase = CreditPurchase::where('revolut_public_id', $orderId)
                ->orWhere('revolut_order_id', $orderId)
                ->first();

            if ($purchase && $purchase->user_id === auth()->id()) {
                // Check order status with Revolut API
                $this->verifyOrderStatus($purchase);
            }
        }

        return redirect()->route('credits.index')
            ->with('success', 'Payment completed! Your credits will be added shortly.');
    }

    /**
     * Handle return from Revolut checkout (failure/cancel)
     */
    public function cancel(Request $request)
    {
        $orderId = $request->query('order_id');

        if ($orderId) {
            $purchase = CreditPurchase::where('revolut_public_id', $orderId)
                ->orWhere('revolut_order_id', $orderId)
                ->first();

            if ($purchase && $purchase->user_id === auth()->id()) {
                $purchase->markAsFailed();
            }
        }

        return redirect()->route('credits.index')
            ->with('error', 'Payment was cancelled or failed.');
    }

    /**
     * Create a Revolut order via API
     */
    private function createRevolutOrder(CreditPurchase $purchase): ?array
    {
        $apiKey = config('services.revolut.api_key');
        $isSandbox = config('services.revolut.sandbox', true);

        $baseUrl = $isSandbox
            ? 'https://sandbox-merchant.revolut.com/api/1.0'
            : 'https://merchant.revolut.com/api/1.0';

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ])->post($baseUrl . '/orders', [
            'amount' => (int)($purchase->price * 100), // Amount in cents
            'currency' => $purchase->currency,
            'description' => "Purchase of {$purchase->credits_amount} credits",
            'customer_email' => $purchase->user->email,
            'metadata' => [
                'purchase_id' => $purchase->id,
                'user_id' => $purchase->user_id,
            ],
            'success_url' => route('credits.success'),
            'cancel_url' => route('credits.cancel'),
            'webhook_url' => route('credits.webhook'),
        ]);

        if (!$response->successful()) {
            Log::error('Revolut API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return null;
        }

        return $response->json();
    }

    /**
     * Verify order status with Revolut API
     */
    private function verifyOrderStatus(CreditPurchase $purchase): void
    {
        $apiKey = config('services.revolut.api_key');
        $isSandbox = config('services.revolut.sandbox', true);

        $baseUrl = $isSandbox
            ? 'https://sandbox-merchant.revolut.com/api/1.0'
            : 'https://merchant.revolut.com/api/1.0';

        $orderId = $purchase->revolut_order_id ?? $purchase->revolut_public_id;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $apiKey,
        ])->get($baseUrl . '/orders/' . $orderId);

        if ($response->successful()) {
            $orderData = $response->json();
            $status = $orderData['state'] ?? null;

            if ($status === 'COMPLETED') {
                $purchase->markAsCompleted();
            } elseif (in_array($status, ['CANCELLED', 'FAILED'])) {
                $purchase->markAsFailed();
            }
        }
    }
}
