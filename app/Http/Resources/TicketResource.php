<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'qr_code'     => $this->qr_code,
            'is_used'     => $this->is_used,
            'used_at'     => $this->used_at?->toDateTimeString(),
            'ticket_type' => $this->whenLoaded('ticketType', fn() => new TicketTypeResource($this->ticketType)),
            'payment'     => $this->whenLoaded('payment', fn() => new PaymentResource($this->payment)),
            'user'        => $this->whenLoaded('user', fn() => new UserResource($this->user)),
            'created_at'  => $this->created_at?->toDateTimeString(),
        ];
    }
}
