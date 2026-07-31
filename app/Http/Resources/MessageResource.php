<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'content'    => $this->content,
            'is_read'    => $this->is_read,
            'sent_at'    => $this->sent_at?->toDateTimeString(),
            'sender'     => $this->whenLoaded('sender', fn() => new UserResource($this->sender)),
            'receiver'   => $this->whenLoaded('receiver', fn() => new UserResource($this->receiver)),
            'property'   => $this->whenLoaded('property', fn() => $this->property ? [
                'id'    => $this->property->id,
                'title' => $this->property->title,
                'city'  => $this->property->city,
            ] : null),
            'created_at' => $this->created_at?->toDateTimeString(),
        ];
    }
}
