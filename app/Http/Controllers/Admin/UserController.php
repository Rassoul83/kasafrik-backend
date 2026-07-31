<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::withCount(['properties', 'tickets', 'bookings']);

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('is_verified')) {
            $query->where('is_verified', filter_var($request->is_verified, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->filled('plan')) {
            $query->whereHas('subscriptions', function ($q) use ($request) {
                $q->where('plan', $request->plan)
                  ->where('status', 'active')
                  ->where('end_date', '>=', now()->toDateString());
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->orderByDesc('created_at')
            ->paginate($request->get('per_page', 20));

        $userIds = collect($users->items())->pluck('id');

        $totalPaid = Payment::where('status', 'success')
            ->whereIn('user_id', $userIds)
            ->selectRaw('user_id, SUM(amount) as total')
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $items = collect($users->items())->map(function (User $user) use ($totalPaid) {
            $user->total_paid = $totalPaid[$user->id] ?? 0;
            return $user;
        });

        return response()->json([
            'data' => $items,
            'meta' => [
                'total'        => $users->total(),
                'per_page'     => $users->perPage(),
                'current_page' => $users->currentPage(),
                'last_page'    => $users->lastPage(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $user = User::with([
            'properties:id,user_id,title,city,status,price,created_at',
            'tickets.ticketType.event:id,title,event_date,venue,city',
            'bookings.property:id,title,city',
            'payments'  => fn($q) => $q->orderByDesc('created_at')->limit(10),
            'subscriptions' => fn($q) => $q->orderByDesc('created_at')->limit(5),
        ])->findOrFail($id);

        $user->total_paid = Payment::where('user_id', $id)
            ->where('status', 'success')
            ->sum('amount');

        return response()->json($user);
    }

    public function ban(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => false]);
        $user->tokens()->delete();

        return response()->json(['message' => "Utilisateur {$user->name} banni et déconnecté."]);
    }

    public function unban(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => true]);

        return response()->json(['message' => "Utilisateur {$user->name} réactivé."]);
    }

    public function verify(int $id): JsonResponse
    {
        $user = User::findOrFail($id);
        $user->update(['is_verified' => true]);

        return response()->json(['message' => "Compte de {$user->name} vérifié."]);
    }

    public function changeRole(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'role' => 'required|in:visitor,client,owner,organizer,admin',
        ]);

        $user = User::findOrFail($id);
        $oldRole = $user->role;
        $user->update(['role' => $data['role']]);

        return response()->json([
            'message'  => "Rôle de {$user->name} modifié : {$oldRole} → {$data['role']}.",
            'user'     => $user,
        ]);
    }
}
