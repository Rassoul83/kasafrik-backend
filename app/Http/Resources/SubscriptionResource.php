<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'plan'       => $this->plan,
            'status'     => $this->status,
            'start_date' => $this->start_date?->toDateString(),
            'end_date'   => $this->end_date?->toDateString(),
            'is_expired' => $this->end_date?->isPast() ?? false,
            'payment'    => $this->whenLoaded('payment', fn() => new PaymentResource($this->payment)),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
