<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventImageSeeder extends Seeder
{
    // ── Pools Unsplash par catégorie ───────────────────────────────────────────

    private const CONCERT    = 'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=1200';
    private const FOOTBALL   = 'https://images.unsplash.com/photo-1508098682722-e99c43a406b2?w=1200';
    private const FESTIVAL   = 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=1200';
    private const KERMESSE   = 'https://images.unsplash.com/photo-1503843690962-9e23bf7e9000?w=1200';
    private const CONFERENCE = 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200';
    private const CULTURE    = 'https://images.unsplash.com/photo-1516450360452-9312f5e86fc7?w=1200';

    // ── Seeder ─────────────────────────────────────────────────────────────────

    public function run(): void
    {
        /*
         * Map event_id → cover_image Unsplash URL
         * IDs 1-10 correspondent aux événements créés par EventSeeder.
         */
        $covers = [
            1  => self::FOOTBALL,   // CAN 2025 — Sénégal vs Guinée
            2  => self::CONCERT,    // Youssou N'Dour — Concert Retour aux Sources
            3  => self::FESTIVAL,   // Festival Blues du Fleuve — Saint-Louis
            4  => self::KERMESSE,   // Kermesse École Franco-Sénégalaise
            5  => self::CONFERENCE, // Forum Invest Sénégal 2025
            6  => self::FOOTBALL,   // Tournoi Beach Soccer Dakar Cup
            7  => self::FESTIVAL,   // Dakar Jazz Festival 2025
            8  => self::FOOTBALL,   // Match Amical — Sénégal vs Côte d'Ivoire
            9  => self::CONFERENCE, // Conférence EdTech Afrique 2025
            10 => self::CULTURE,    // Nuit Sabar — Soirée Culturelle Sénégalaise
        ];

        $updated = 0;

        foreach ($covers as $eventId => $imageUrl) {
            $rows = Event::where('id', $eventId)->update(['cover_image' => $imageUrl]);
            $updated += $rows;
        }

        $this->command->info("✓ {$updated} cover(s) d'événement mises à jour.");
    }
}
