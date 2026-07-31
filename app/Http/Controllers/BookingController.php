<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::with(['property.images', 'user'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'data' => BookingResource::collection($bookings->items()),
            'meta' => [
                'total'        => $bookings->total(),
                'per_page'     => $bookings->perPage(),
                'current_page' => $bookings->currentPage(),
                'last_page'    => $bookings->lastPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'start_date'  => 'required|date|after_or_equal:today',
            'end_date'    => 'required|date|after:start_date',
        ]);

        $property = Property::findOrFail($data['property_id']);

        if ($property->status === 'rented' || $property->status === 'sold') {
            return response()->json(['message' => 'Ce bien n\'est plus disponible.'], 422);
        }

        $overlapping = Booking::where('property_id', $data['property_id'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_date', [$data['start_date'], $data['end_date']])
                  ->orWhereBetween('end_date', [$data['start_date'], $data['end_date']])
                  ->orWhere(function ($q2) use ($data) {
                      $q2->where('start_date', '<=', $data['start_date'])
                         ->where('end_date', '>=', $data['end_date']);
                  });
            })->exists();

        if ($overlapping) {
            return response()->json(['message' => 'Ce bien est déjà réservé sur cette période.'], 422);
        }

        $nights = (int) (strtotime($data['end_date']) - strtotime($data['start_date'])) / 86400;
        $amount = $property->price * max($nights, 1);

        $booking = Booking::create([
            'user_id'     => $request->user()->id,
            'property_id' => $data['property_id'],
            'start_date'  => $data['start_date'],
            'end_date'    => $data['end_date'],
            'amount'      => $amount,
            'status'      => 'pending',
        ]);

        return response()->json(new BookingResource($booking->load(['property.images', 'user'])), 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $booking = Booking::with(['property.images', 'user'])->findOrFail($id);

        if ($booking->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès non autorisé.'], 403);
        }

        return response()->json(new BookingResource($booking));
    }

    public function cancel(Request $request, int $id): JsonResponse
    {
        $booking = Booking::findOrFail($id);

        if ($booking->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès non autorisé.'], 403);
        }

        if (! in_array($booking->status, ['pending', 'confirmed'])) {
            return response()->json(['message' => 'Cette réservation ne peut pas être annulée.'], 422);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json(new BookingResource($booking->load(['property.images', 'user'])));
    }
}
