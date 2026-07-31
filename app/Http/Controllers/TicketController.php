<?php

namespace App\Http\Controllers;

use App\Http\Resources\TicketResource;
use App\Models\Payment;
use App\Models\Ticket;
use App\Models\TicketType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function purchase(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ticket_type_id' => 'required|exists:ticket_types,id',
            'quantity'       => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:wave,orange_money,stripe,paypal',
        ]);

        return DB::transaction(function () use ($request, $data) {
            $ticketType = TicketType::lockForUpdate()->findOrFail($data['ticket_type_id']);

            $available = $ticketType->total_seats - $ticketType->seats_sold;
            if ($available < $data['quantity']) {
                return response()->json([
                    'message' => "Seulement {$available} place(s) disponible(s).",
                ], 422);
            }

            $amount = $ticketType->price * $data['quantity'];

            $payment = Payment::create([
                'user_id' => $request->user()->id,
                'amount'  => $amount,
                'method'  => $data['payment_method'],
                'status'  => 'pending',
            ]);

            $tickets = [];
            for ($i = 0; $i < $data['quantity']; $i++) {
                $tickets[] = Ticket::create([
                    'user_id'        => $request->user()->id,
                    'ticket_type_id' => $ticketType->id,
                    'payment_id'     => $payment->id,
                    'qr_code'        => Str::uuid()->toString(),
                    'is_used'        => false,
                ]);
            }

            $ticketType->increment('seats_sold', $data['quantity']);

            $event = $ticketType->event()->with('organizer:id,name')->first();

            $ticketIds = collect($tickets)->pluck('id');
            $loadedTickets = Ticket::with(['ticketType', 'payment'])->whereIn('id', $ticketIds)->get();

            return response()->json([
                'message' => 'Achat effectué. Finalisez le paiement pour valider vos billets.',
                'tickets' => TicketResource::collection($loadedTickets),
                'event'   => $event,
            ], 201);
        });
    }

    public function scan(Request $request): JsonResponse
    {
        $data = $request->validate([
            'qr_code' => 'required|string',
        ]);

        $ticket = Ticket::with(['ticketType.event', 'user:id,name,email,phone'])
            ->where('qr_code', $data['qr_code'])
            ->first();

        if (! $ticket) {
            return response()->json(['message' => 'QR code invalide.', 'valid' => false], 404);
        }

        if ($ticket->is_used) {
            return response()->json([
                'valid'   => false,
                'message' => 'Ce billet a déjà été utilisé.',
                'used_at' => $ticket->used_at?->toDateTimeString(),
                'ticket'  => new TicketResource($ticket),
            ], 422);
        }

        $ticket->update([
            'is_used' => true,
            'used_at' => now(),
        ]);

        return response()->json([
            'valid'    => true,
            'message'  => 'Billet valide — entrée autorisée.',
            'ticket'   => new TicketResource($ticket->fresh(['ticketType.event', 'user'])),
            'event'    => $ticket->ticketType->event,
            'attendee' => $ticket->user,
        ]);
    }

    public function myTickets(Request $request): JsonResponse
    {
        $tickets = Ticket::with(['ticketType.event.organizer:id,name', 'payment'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 10));

        return response()->json([
            'data' => TicketResource::collection($tickets->items()),
            'meta' => [
                'total'        => $tickets->total(),
                'per_page'     => $tickets->perPage(),
                'current_page' => $tickets->currentPage(),
                'last_page'    => $tickets->lastPage(),
            ],
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        return $this->myTickets($request);
    }

    public function store(Request $request): JsonResponse
    {
        return $this->purchase($request);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $ticket = Ticket::with(['ticketType.event', 'payment'])->findOrFail($id);

        if ($ticket->user_id !== $request->user()->id && $request->user()->role !== 'admin') {
            return response()->json(['message' => 'Accès non autorisé.'], 403);
        }

        return response()->json(new TicketResource($ticket));
    }
}
