<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketType extends Model
{
    protected $fillable = [
        'event_id', 'name', 'price', 'total_seats', 'seats_sold', 'tier',
    ];

    protected function casts(): array
    {
        return [
            'price'       => 'decimal:2',
            'total_seats' => 'integer',
            'seats_sold'  => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function getAvailableSeatsAttribute(): int
    {
        return $this->total_seats - $this->seats_sold;
    }
}
