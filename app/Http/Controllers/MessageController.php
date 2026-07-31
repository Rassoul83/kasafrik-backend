<?php

namespace App\Http\Controllers;

use App\Http\Resources\MessageResource;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $conversations = Message::with(['sender:id,name,avatar_url', 'receiver:id,name,avatar_url', 'property:id,title,city'])
            ->where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->orderByDesc('sent_at')
            ->get()
            ->groupBy(fn($msg) => $msg->sender_id === $userId ? $msg->receiver_id : $msg->sender_id)
            ->map(fn($msgs) => new MessageResource($msgs->first()))
            ->values();

        return response()->json(['data' => $conversations]);
    }

    public function conversation(Request $request, int $userId): JsonResponse
    {
        User::findOrFail($userId);

        $authId = $request->user()->id;

        $messages = Message::with(['sender:id,name,avatar_url', 'receiver:id,name,avatar_url', 'property:id,title,city'])
            ->where(function ($q) use ($authId, $userId) {
                $q->where('sender_id', $authId)->where('receiver_id', $userId);
            })
            ->orWhere(function ($q) use ($authId, $userId) {
                $q->where('sender_id', $userId)->where('receiver_id', $authId);
            })
            ->orderBy('sent_at')
            ->paginate($request->get('per_page', 30));

        Message::where('sender_id', $userId)
            ->where('receiver_id', $authId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'data' => MessageResource::collection($messages->items()),
            'meta' => [
                'total'        => $messages->total(),
                'per_page'     => $messages->perPage(),
                'current_page' => $messages->currentPage(),
                'last_page'    => $messages->lastPage(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'receiver_id' => 'required|exists:users,id|different:' . $request->user()->id,
            'property_id' => 'nullable|exists:properties,id',
            'content'     => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'sender_id'   => $request->user()->id,
            'receiver_id' => $data['receiver_id'],
            'property_id' => $data['property_id'] ?? null,
            'content'     => $data['content'],
            'is_read'     => false,
            'sent_at'     => now(),
        ]);

        return response()->json(
            new MessageResource($message->load(['sender:id,name,avatar_url', 'receiver:id,name,avatar_url', 'property:id,title,city'])),
            201
        );
    }

    public function markRead(Request $request, int $userId): JsonResponse
    {
        $count = Message::where('sender_id', $userId)
            ->where('receiver_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'message' => "{$count} message(s) marqué(s) comme lu(s).",
        ]);
    }
}
