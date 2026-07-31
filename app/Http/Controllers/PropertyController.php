<?php

namespace App\Http\Controllers;

use App\Http\Resources\PropertyResource;
use App\Models\Property;
use App\Services\CloudinaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary) {}

    public function index(Request $request): JsonResponse
    {
        $query = Property::with(['images', 'owner', 'reviews'])
            ->where('status', 'disponible');

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('district', 'like', "%{$search}%");
            });
        }

        $query->orderByDesc('is_featured')->orderByDesc('created_at');

        $properties = $query->paginate($request->get('per_page', 15));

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

    public function show(int $id): JsonResponse
    {
        $property = Property::with(['images', 'owner', 'reviews.user'])->findOrFail($id);

        return response()->json(new PropertyResource($property));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'category'    => 'required|in:residential,commercial,land,event_space',
            'type'        => 'required|in:sale,rent,short_term',
            'city'        => 'required|string|max:100',
            'district'    => 'nullable|string|max:100',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'bedrooms'    => 'nullable|integer|min:0',
            'bathrooms'   => 'nullable|integer|min:0',
            'surface_m2'  => 'nullable|numeric|min:0',
            'images'      => 'nullable|array|max:10',
            'images.*'    => 'image|mimes:jpeg,png,webp|max:5120',
        ]);

        $property = $request->user()->properties()->create(
            collect($data)->except('images')->toArray()
        );

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                $uploaded = $this->cloudinary->upload($file, 'kasafrik/properties');
                $property->images()->create([
                    'image_url'  => $uploaded['url'],
                    'is_cover'   => $index === 0,
                    'sort_order' => $index,
                ]);
            }
        }

        return response()->json(new PropertyResource($property->load(['images', 'owner', 'reviews'])), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $property = Property::findOrFail($id);

        if ($property->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $data = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price'       => 'sometimes|numeric|min:0',
            'category'    => 'sometimes|in:residential,commercial,land,event_space',
            'type'        => 'sometimes|in:sale,rent,short_term',
            'status'      => 'sometimes|in:disponible,loue,vendu,archive',
            'city'        => 'sometimes|string|max:100',
            'district'    => 'sometimes|nullable|string|max:100',
            'latitude'    => 'sometimes|nullable|numeric',
            'longitude'   => 'sometimes|nullable|numeric',
            'bedrooms'    => 'sometimes|nullable|integer|min:0',
            'bathrooms'   => 'sometimes|nullable|integer|min:0',
            'surface_m2'  => 'sometimes|nullable|numeric|min:0',
            'images'      => 'sometimes|array|max:10',
            'images.*'    => 'image|mimes:jpeg,png,webp|max:5120',
        ]);

        $property->update(collect($data)->except('images')->toArray());

        if ($request->hasFile('images')) {
            $nextOrder = $property->images()->max('sort_order') + 1;
            $hasNoCover = ! $property->images()->where('is_cover', true)->exists();

            foreach ($request->file('images') as $index => $file) {
                $uploaded = $this->cloudinary->upload($file, 'kasafrik/properties');
                $property->images()->create([
                    'image_url'  => $uploaded['url'],
                    'is_cover'   => $hasNoCover && $index === 0,
                    'sort_order' => $nextOrder + $index,
                ]);
            }
        }

        return response()->json(new PropertyResource($property->load(['images', 'owner', 'reviews'])));
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $property = Property::findOrFail($id);

        if ($property->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $property->delete();

        return response()->json(['message' => 'Bien supprimé.']);
    }
}
