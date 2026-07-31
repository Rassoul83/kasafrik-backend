<?php

namespace App\Http\Controllers;

use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Event::with(['organizer:id,name,avatar_url', 'ticketTypes'])
            ->where('is_published', 1);

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('date_from')) {
            $query->where('event_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('event_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }

        $query->orderBy('event_date');

        $events = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'data' => EventResource::collection($events->items()),
            'meta' => [
                'total'        => $events->total(),
                'per_page'     => $events->perPage(),
                'current_page' => $events->currentPage(),
                'last_page'    => $events->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $event = Event::with(['organizer:id,name,avatar_url', 'ticketTypes'])->findOrFail($id);

        return response()->json(new EventResource($event));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|in:football,sport,concert,festival,kermesse,conference,match',
            'event_date'  => 'required|date|after_or_equal:today',
            'start_time'  => 'required|date_format:H:i',
            'venue'       => 'required|string|max:255',
            'city'        => 'required|string|max:100',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'cover_image' => 'nullable|string|max:500',
        ]);

        $event = Event::create(array_merge($data, [
            'organizer_id' => $request->user()->id,
            'is_published' => 0,
        ]));

        return response()->json(new EventResource($event->load(['organizer:id,name,avatar_url', 'ticketTypes'])), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $event = Event::findOrFail($id);

        if ($event->organizer_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $data = $request->validate([
            'title'       => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'category'    => 'sometimes|in:football,sport,concert,festival,kermesse,conference,match',
            'event_date'  => 'sometimes|date',
            'start_time'  => 'sometimes|date_format:H:i',
            'venue'       => 'sometimes|string|max:255',
            'city'        => 'sometimes|string|max:100',
            'latitude'    => 'sometimes|nullable|numeric',
            'longitude'   => 'sometimes|nullable|numeric',
            'cover_image' => 'sometimes|nullable|string|max:500',
        ]);

        $event->update($data);

        return response()->json(new EventResource($event->load(['organizer:id,name,avatar_url', 'ticketTypes'])));
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $event = Event::findOrFail($id);

        if ($event->organizer_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Action non autorisée.'], 403);
        }

        $event->delete();

        return response()->json(['message' => 'Événement supprimé.']);
    }

    public function publish(int $id): JsonResponse
    {
        $event = Event::findOrFail($id);
        $event->update(['is_published' => 1]);

        return response()->json([
            'message' => 'Événement publié avec succès.',
            'event'   => new EventResource($event->load(['organizer:id,name,avatar_url', 'ticketTypes'])),
        ]);
    }
}
