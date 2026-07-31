<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BoostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'start_date' => $this->start_date?->toDateString(),
            'end_date'   => $this->end_date?->toDateString(),
            'is_active'  => $this->is_active,
            'property'   => $this->whenLoaded('property', fn() => new PropertyResource($this->property)),
            'payment'    => $this->whenLoaded('payment', fn() => new PaymentResource($this->payment)),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
