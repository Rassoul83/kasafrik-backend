<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'amount'       => number_format((float) $this->amount, 0, ',', ' ') . ' FCFA',
            'amount_raw'   => (int) $this->amount,
            'method'       => $this->method,
            'status'       => $this->status,
            'provider_ref' => $this->provider_ref,
            'receipt_url'  => $this->receipt_url,
            'user'         => $this->whenLoaded('user', fn() => new UserResource($this->user)),
            'created_at'   => $this->created_at?->toDateTimeString(),
        ];
    }
}
