<?php

namespace App\Http\Controllers;

use App\Http\Resources\BoostResource;
use App\Http\Resources\PaymentResource;
use App\Models\Boost;
use App\Models\Payment;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BoostController extends Controller
{
    private const PRICES = [7 => 5000, 14 => 9000, 30 => 18000];

    public function boost(Request $request): JsonResponse
    {
        $data = $request->validate([
            'property_id'    => 'required|exists:properties,id',
            'payment_method' => 'required|in:wave,orange_money,stripe,paypal',
            'duration_days'  => 'required|integer|in:7,14,30',
        ]);

        $property = Property::findOrFail($data['property_id']);

        if ($property->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Cette annonce ne vous appartient pas.'], 403);
        }

        $amount = self::PRICES[$data['duration_days']];

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'amount'  => $amount,
            'method'  => $data['payment_method'],
            'status'  => 'pending',
        ]);

        $boost = Boost::create([
            'property_id' => $data['property_id'],
            'payment_id'  => $payment->id,
            'start_date'  => now()->toDateString(),
            'end_date'    => now()->addDays($data['duration_days'])->toDateString(),
            'is_active'   => false,
        ]);

        return response()->json([
            'message' => 'Boost créé. Finalisez le paiement pour l\'activer.',
            'boost'   => new BoostResource($boost->load('property', 'payment')),
            'payment' => new PaymentResource($payment),
        ], 201);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        $query = Boost::with([
            'property:id,title,city,user_id',
            'property.owner:id,name,email',
            'payment',
        ]);

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('status')) {
            $status = $request->status;
            $query->whereHas('payment', fn($q) => $q->where('status', $status));
        }

        $boosts = $query->orderByDesc('created_at')
            ->paginate($request->get('per_page', 20));

        return response()->json([
            'data' => BoostResource::collection($boosts->items()),
            'meta' => [
                'total'        => $boosts->total(),
                'per_page'     => $boosts->perPage(),
                'current_page' => $boosts->currentPage(),
                'last_page'    => $boosts->lastPage(),
            ],
        ]);
    }

    public function approve(int $id): JsonResponse
    {
        $boost = Boost::with('payment')->findOrFail($id);

        $boost->update(['is_active' => true]);
        $boost->payment?->update(['status' => 'success']);

        return response()->json([
            'message' => 'Boost approuvé et activé.',
            'boost'   => new BoostResource($boost->load('property', 'payment')),
        ]);
    }
}
