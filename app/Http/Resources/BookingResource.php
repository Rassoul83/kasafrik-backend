<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'start_date'  => $this->start_date?->toDateString(),
            'end_date'    => $this->end_date?->toDateString(),
            'amount'      => number_format((float) $this->amount, 0, ',', ' ') . ' FCFA',
            'amount_raw'  => (int) $this->amount,
            'status'      => $this->status,
            'payment_ref' => $this->payment_ref,
            'property'    => $this->whenLoaded('property', fn() => new PropertyResource($this->property)),
            'user'        => $this->whenLoaded('user', fn() => new UserResource($this->user)),
            'created_at'  => $this->created_at?->toDateTimeString(),
        ];
    }
}
