<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'title'         => $this->title,
            'description'   => $this->description,
            'price'         => number_format((float) $this->price, 0, ',', ' ') . ' FCFA',
            'price_raw'     => (int) $this->price,
            'category'      => $this->category,
            'type'          => $this->type,
            'status'        => $this->status,
            'city'          => $this->city,
            'district'      => $this->district,
            'latitude'      => $this->latitude,
            'longitude'     => $this->longitude,
            'bedrooms'      => $this->bedrooms,
            'bathrooms'     => $this->bathrooms,
            'surface_m2'    => $this->surface_m2,
            'is_featured'   => $this->is_featured,
            'rating_avg'    => $this->whenLoaded('reviews', function () {
                $avg = $this->reviews->avg('rating');
                return $avg ? round($avg, 1) : null;
            }),
            'reviews_count' => $this->whenLoaded('reviews', fn() => $this->reviews->count()),
            'images'        => $this->whenLoaded('images', fn() => $this->images->map(fn($img) => [
                'id'        => $img->id,
                'image_url' => $img->image_url,
                'is_cover'  => $img->is_cover,
                'sort_order'=> $img->sort_order,
            ])),
            'owner'         => $this->whenLoaded('owner', fn() => new UserResource($this->owner)),
            'created_at'    => $this->created_at?->toDateTimeString(),
        ];
    }
}
