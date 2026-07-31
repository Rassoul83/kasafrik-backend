<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'price'           => number_format((float) $this->price, 0, ',', ' ') . ' FCFA',
            'price_raw'       => (int) $this->price,
            'total_seats'     => $this->total_seats,
            'seats_sold'      => $this->seats_sold,
            'available_seats' => $this->total_seats - $this->seats_sold,
            'tier'            => $this->tier,
            'event'           => $this->whenLoaded('event', fn() => new EventResource($this->event)),
        ];
    }
}
