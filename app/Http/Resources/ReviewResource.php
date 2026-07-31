<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'rating'     => $this->rating,
            'comment'    => $this->comment,
            'user'       => $this->whenLoaded('user', fn() => new UserResource($this->user)),
            'property'   => $this->whenLoaded('property', fn() => new PropertyResource($this->property)),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
