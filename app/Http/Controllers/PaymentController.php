<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function initiate(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amount'     => 'required|numeric|min:1',
            'method'     => 'required|in:wave,orange_money,stripe,paypal',
            'return_url' => 'nullable|url',
        ]);

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'amount'  => $data['amount'],
            'method'  => $data['method'],
            'status'  => 'pending',
        ]);

        $returnUrl = $data['return_url'] ?? url('/payment/success');

        $paymentUrl = match ($data['method']) {
            'wave'         => $this->waveUrl($payment),
            'orange_money' => $this->orangeMoneyUrl($payment),
            'stripe'       => $this->stripeCheckout($payment, $returnUrl),
            'paypal'       => $this->paypalOrder($payment, $returnUrl),
        };

        return response()->json([
            'payment'     => new PaymentResource($payment),
            'payment_url' => $paymentUrl,
        ], 201);
    }

    public function webhook(Request $request): JsonResponse
    {
        $data = $request->validate([
            'payment_id'   => 'required|exists:payments,id',
            'status'       => 'required|in:success,failed',
            'provider_ref' => 'nullable|string|max:255',
            'receipt_url'  => 'nullable|url',
        ]);

        $payment = Payment::findOrFail($data['payment_id']);

        if ($payment->status === 'success') {
            return response()->json(['message' => 'Paiement déjà traité.']);
        }

        $payment->update([
            'status'       => $data['status'],
            'provider_ref' => $data['provider_ref'] ?? $payment->provider_ref,
            'receipt_url'  => $data['receipt_url'] ?? $payment->receipt_url,
        ]);

        if ($data['status'] === 'success') {
            $this->handleSuccess($payment);
        }

        return response()->json(['message' => 'Webhook traité avec succès.']);
    }

    public function history(Request $request): JsonResponse
    {
        $payments = Payment::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => PaymentResource::collection($payments->items()),
            'meta' => [
                'total'        => $payments->total(),
                'per_page'     => $payments->perPage(),
                'current_page' => $payments->currentPage(),
                'last_page'    => $payments->lastPage(),
            ],
        ]);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        $query = Payment::with('user:id,name,email');

        if ($request->filled('method')) {
            $query->where('method', $request->input('method'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $payments = $query->orderByDesc('created_at')
            ->paginate($request->get('per_page', 20));

        $totalRevenue = Payment::where('status', 'success')->sum('amount');

        return response()->json([
            'data'          => PaymentResource::collection($payments->items()),
            'meta'          => [
                'total'        => $payments->total(),
                'per_page'     => $payments->perPage(),
                'current_page' => $payments->currentPage(),
                'last_page'    => $payments->lastPage(),
            ],
            'total_revenue' => number_format((float) $totalRevenue, 0, ',', ' ') . ' FCFA',
            'total_revenue_raw' => (int) $totalRevenue,
        ]);
    }

    private function waveUrl(Payment $payment): string
    {
        return "https://pay.wave.com/m/kasafrik?amount={$payment->amount}&ref={$payment->id}";
    }

    private function orangeMoneyUrl(Payment $payment): string
    {
        return "https://payment.orange-money.com/kasafrik?amount={$payment->amount}&ref={$payment->id}";
    }

    private function stripeCheckout(Payment $payment, string $returnUrl): string
    {
        $secret = config('services.stripe.secret');

        if (! $secret) {
            return "https://checkout.stripe.com/unavailable?ref={$payment->id}";
        }

        try {
            \Stripe\Stripe::setApiKey($secret);

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items'           => [[
                    'price_data' => [
                        'currency'     => 'xof',
                        'product_data' => ['name' => 'Kasafrik — Paiement #' . $payment->id],
                        'unit_amount'  => (int) ($payment->amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'mode'        => 'payment',
                'success_url' => $returnUrl . '?payment_id=' . $payment->id,
                'cancel_url'  => $returnUrl . '?cancelled=1&payment_id=' . $payment->id,
                'metadata'    => ['payment_id' => $payment->id],
            ]);

            $payment->update(['provider_ref' => $session->id]);

            return $session->url;
        } catch (\Exception) {
            return "https://checkout.stripe.com/error?ref={$payment->id}";
        }
    }

    private function paypalOrder(Payment $payment, string $returnUrl): string
    {
        return "https://www.paypal.com/checkoutnow?kasafrik_ref={$payment->id}&amount={$payment->amount}&return={$returnUrl}";
    }

    private function handleSuccess(Payment $payment): void
    {
        $payment->subscriptions()->where('status', 'pending')->update(['status' => 'active']);
        $payment->boosts()->where('is_active', false)->update(['is_active' => true]);
    }
}
