<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\QrPaymentService;
use App\Services\SePayClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class QrPaymentController extends Controller
{
    public function show(Request $request, Order $order, SePayClient $sepay): Response|RedirectResponse
    {
        $payment = $this->paymentFor($request, $order);
        if ($payment->status === 'SUCCESS') {
            return redirect()->route('checkout.success', $order);
        }

        $remainingMs = $this->remainingMs($payment);

        return response()->view('pages.checkout.qr', [
            'order' => $order,
            'payment' => $payment,
            'qrUrl' => $remainingMs > 0 ? $sepay->qrUrl($payment->payment_code, $payment->amount) : null,
            'remainingMs' => $remainingMs,
        ], 200, ['Cache-Control' => 'private, no-store']);
    }

    public function status(Request $request, Order $order, QrPaymentService $payments): JsonResponse
    {
        $payment = $payments->check($this->paymentFor($request, $order));

        return response()->json([
            'status' => $payment->status,
            'remaining_ms' => $this->remainingMs($payment),
            'url' => $payment->status === 'SUCCESS' ? route('checkout.success', $order) : null,
        ], 200, ['Cache-Control' => 'private, no-store']);
    }

    private function paymentFor(Request $request, Order $order): Payment
    {
        abort_unless($order->belongsToAccount($request->user()) && $order->payment_method === 'QR', 404);

        return $order->payments()->where('method', 'QR')->firstOrFail();
    }

    private function remainingMs(Payment $payment): int
    {
        return $payment->status === 'PENDING'
            ? max(0, $payment->expires_at->getTimestampMs() - now()->getTimestampMs())
            : 0;
    }
}
