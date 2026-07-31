<?php

namespace App\Http\Controllers;

use App\Http\Resources\PaymentResource;
use App\Http\Resources\SubscriptionResource;
use App\Models\Payment;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    private const PRICES = [
        'pro'     => ['1' => 15000, '3' => 42000, '6' => 78000, '12' => 150000],
        'premium' => ['1' => 30000, '3' => 84000, '6' => 156000, '12' => 300000],
    ];

    public function subscribe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'plan'            => 'required|in:pro,premium',
            'payment_method'  => 'required|in:wave,orange_money,stripe,paypal',
            'duration_months' => 'required|integer|in:1,3,6,12',
        ]);

        $active = Subscription::where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->first();

        if ($active) {
            return response()->json([
                'message'      => 'Vous avez déjà une subscription active.',
                'subscription' => new SubscriptionResource($active),
            ], 422);
        }

        $amount = self::PRICES[$data['plan']][(string) $data['duration_months']];

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'amount'  => $amount,
            'method'  => $data['payment_method'],
            'status'  => 'pending',
        ]);

        $subscription = Subscription::create([
            'user_id'    => $request->user()->id,
            'plan'       => $data['plan'],
            'status'     => 'pending',
            'start_date' => now()->toDateString(),
            'end_date'   => now()->addMonths((int) $data['duration_months'])->toDateString(),
            'payment_id' => $payment->id,
        ]);

        return response()->json([
            'message'      => 'Subscription créée. Finalisez le paiement pour l\'activer.',
            'subscription' => new SubscriptionResource($subscription->load('payment')),
            'payment'      => new PaymentResource($payment),
        ], 201);
    }

    public function cancel(Request $request): JsonResponse
    {
        $subscription = Subscription::where('user_id', $request->user()->id)
            ->whereIn('status', ['active', 'pending'])
            ->latest()
            ->first();

        if (! $subscription) {
            return response()->json(['message' => 'Aucune subscription active trouvée.'], 404);
        }

        $subscription->update(['status' => 'cancelled']);

        return response()->json([
            'message'      => 'Subscription annulée.',
            'subscription' => new SubscriptionResource($subscription),
        ]);
    }

    public function current(Request $request): JsonResponse
    {
        $subscription = Subscription::with('payment')
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->latest()
            ->first();

        if (! $subscription) {
            return response()->json([
                'message'      => 'Aucune subscription active.',
                'subscription' => null,
            ]);
        }

        return response()->json(new SubscriptionResource($subscription));
    }
}
