<?php

namespace App\Http\Controllers;

use App\Http\Resources\PropertyResource;
use App\Models\Favorite;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, int $id): JsonResponse
    {
        Property::findOrFail($id);

        $favorite = Favorite::where('user_id', $request->user()->id)
            ->where('property_id', $id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['favorited' => false, 'message' => 'Retiré des favoris.']);
        }

        Favorite::create([
            'user_id'     => $request->user()->id,
            'property_id' => $id,
        ]);

        return response()->json(['favorited' => true, 'message' => 'Ajouté aux favoris.']);
    }

    public function index(Request $request): JsonResponse
    {
        $propertyIds = Favorite::where('user_id', $request->user()->id)
            ->pluck('property_id');

        $properties = Property::with(['images', 'owner', 'reviews'])
            ->whereIn('id', $propertyIds)
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => PropertyResource::collection($properties->items()),
            'meta' => [
                'total'        => $properties->total(),
                'per_page'     => $properties->perPage(),
                'current_page' => $properties->currentPage(),
                'last_page'    => $properties->lastPage(),
            ],
        ]);
    }
}
