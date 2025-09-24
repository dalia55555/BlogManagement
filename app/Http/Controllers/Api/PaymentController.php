<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Initiate a fake payment.
     * Returns a local payment record and a fake "redirect_url".
     */
    public function initiate(Request $request)
    {
        $request->validate([
            'amount'   => 'required|numeric|min:0.01',
            'currency' => 'nullable|string|size:3',
        ]);

        $user = $request->user();

        $reference = strtoupper(Str::random(10));

        $payment = Payment::create([
            'user_id' => $user->id,
            'reference' => $reference,
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'USD',
            'status' => 'pending',
            'meta' => null,
        ]);

        $fakeRedirectUrl = route('api.payments.fake-qr', ['reference' => $reference]);

        return response()->json([
            'status' => true,
            'message' => 'Payment initiated',
            'payment' => $payment,
            'redirect_url' => $fakeRedirectUrl,
        ], 201);
    }

    public function fakeRedirect(Request $request)
    {
        $request->validate([
            'reference' => 'required|exists:payments,reference',
            'result' => 'nullable|in:success,failed,cancel',
        ]);

        $payment = Payment::where('reference', $request->reference)->firstOrFail();

        $result = $request->input('result', 'success');

        if ($payment->status !== 'pending') {
            return response()->json([
                'status' => false,
                'message' => 'Payment already processed',
                'payment' => $payment,
            ], 400);
        }

        if ($result === 'success') {
            $gatewayId = 'GATEWAY-' . strtoupper(Str::random(12));
            $payment->update([
                'gateway_transaction_id' => $gatewayId,
                'status' => 'paid',
                'meta' => [
                    'fake_gateway' => true,
                    'gateway_response_code' => 200,
                    'message' => 'Payment succeeded (simulated)'
                ],
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Payment marked as paid (simulated)',
                'payment' => $payment,
            ]);
        }

        if ($result === 'failed') {
            $payment->update([
                'status' => 'failed',
                'meta' => ['fake_gateway' => true, 'message' => 'Payment failed (simulated)'],
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Payment marked failed (simulated)',
                'payment' => $payment,
            ], 400);
        }

        // cancel
        $payment->update([
            'status' => 'cancelled',
            'meta' => ['fake_gateway' => true, 'message' => 'Payment cancelled (simulated)'],
        ]);

        return response()->json([
            'status' => false,
            'message' => 'Payment cancelled (simulated)',
            'payment' => $payment,
        ], 400);
    }

    /**
     * Simulate a webhook/callback from the gateway. This is useful to
     * test server-to-server notifications. It accepts reference and status.
     */
    public function webhook(Request $request)
    {
        $request->validate([
            'reference' => 'required|exists:payments,reference',
            'status' => 'required|in:paid,failed,cancelled',
            'gateway_transaction_id' => 'nullable|string',
        ]);

        $payment = Payment::where('reference', $request->reference)->firstOrFail();

        // Use transaction to be safe
        DB::transaction(function () use ($payment, $request) {
            $payment->update([
                'status' => $request->status,
                'gateway_transaction_id' => $request->gateway_transaction_id ?? $payment->gateway_transaction_id,
                'meta' => array_merge($payment->meta ?? [], [
                    'webhook_at' => now()->toDateTimeString(),
                    'webhook_payload' => $request->all(),
                ])
            ]);
        });

        return response()->json([
            'status' => true,
            'message' => 'Webhook processed (simulated)',
            'payment' => $payment,
        ]);
    }

    /**
     * List user's payments
     */
    public function index(Request $request)
    {
        $payments = $request->user()->payments()->latest()->get();

        return response()->json([
            'status' => true,
            'payments' => $payments,
        ]);
    }

    /**
     * Show single payment (ensure user owns it)
     */
    public function show(Request $request, Payment $payment)
    {
        if ($payment->user_id !== $request->user()->id) {
            return response()->json(['status' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'status' => true,
            'payment' => $payment,
        ]);
    }
}
