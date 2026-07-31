<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'description'  => $this->description,
            'category'     => $this->category,
            'event_date'   => $this->event_date?->toDateString(),
            'start_time'   => $this->start_time,
            'venue'        => $this->venue,
            'city'         => $this->city,
            'latitude'     => $this->latitude,
            'longitude'    => $this->longitude,
            'cover_image'  => $this->cover_image,
            'is_published' => $this->is_published,
            'organizer'    => $this->whenLoaded('organizer', fn() => new UserResource($this->organizer)),
            'ticket_types' => $this->whenLoaded('ticketTypes', fn() => TicketTypeResource::collection($this->ticketTypes)),
            'created_at'   => $this->created_at?->toDateTimeString(),
        ];
    }
}
