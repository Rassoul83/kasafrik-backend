<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id', 'title', 'description', 'category',
        'event_date', 'start_time', 'venue', 'city',
        'latitude', 'longitude', 'cover_image', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'event_date'   => 'date',
            'is_published' => 'boolean',
            'latitude'     => 'float',
            'longitude'    => 'float',
        ];
    }

    public function organizer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function ticketTypes(): HasMany
    {
        return $this->hasMany(TicketType::class);
    }
}
