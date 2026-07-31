<?php

namespace App\Http\Controllers;

use App\Http\Resources\ReviewResource;
use App\Models\Booking;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'rating'      => 'required|integer|min:1|max:5',
            'comment'     => 'nullable|string|max:1000',
        ]);

        $hasBooked = Booking::where('user_id', $request->user()->id)
            ->where('property_id', $data['property_id'])
            ->where('status', 'confirmed')
            ->exists();

        if (! $hasBooked) {
            return response()->json(['message' => 'Vous devez avoir séjourné dans ce bien pour laisser un avis.'], 403);
        }

        $existing = Review::where('user_id', $request->user()->id)
            ->where('property_id', $data['property_id'])
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Vous avez déjà laissé un avis pour ce bien.'], 422);
        }

        $review = Review::create(array_merge($data, [
            'user_id' => $request->user()->id,
        ]));

        return response()->json(new ReviewResource($review->load('user')), 201);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $review = Review::findOrFail($id);

        if ($review->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $review->delete();

        return response()->json(['message' => 'Avis supprimé.']);
    }
}
