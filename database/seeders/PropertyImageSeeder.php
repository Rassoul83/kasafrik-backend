<?php

namespace Database\Seeders;

use App\Models\PropertyImage;
use Illuminate\Database\Seeder;

class PropertyImageSeeder extends Seeder
{
    // ── Pools Unsplash par catégorie ───────────────────────────────────────────

    private const MAISON = [
        'photo-1564013799919-ab600027ffc6', // villa avec piscine
        'photo-1600585154340-be6161a56a0c', // maison blanche moderne
        'photo-1580587771525-78b9dba3b914', // villa luxe extérieur
        'photo-1512917774080-9991f1c4c750', // maison résidentielle
        'photo-1558618666-fcd25c85cd64',    // façade maison
    ];

    private const APPARTEMENT = [
        'photo-1502672260266-1c1ef2d93688', // salon lumineux
        'photo-1545324418-cc1a3fa10c00',    // living room moderne
        'photo-1484154218962-a197022b5858', // cuisine ouverte
        'photo-1560448204-e02f11c3d0e2',    // chambre appartement
        'photo-1586023492125-27b2c045efd7', // chambre design
    ];

    private const TERRAIN = [
        'photo-1500382017468-9049fed747ef', // terrain vert
        'photo-1500534314209-a25ddb2bd429', // paysage africain
        'photo-1464822759023-fed622ff2c3b', // terrain naturel
        'photo-1444927714506-a58740f68a27', // vue panoramique
    ];

    private const HOTEL = [
        'photo-1571003123894-1f0594d2b5d9', // chambre hotel
        'photo-1566073771259-6a8506099945', // hotel extérieur
        'photo-1520250497591-112f2f40a3f4', // piscine hotel
        'photo-1551882547-ff40c63fe931',    // lobby hotel
    ];

    private const BUREAU = [
        'photo-1497366216548-37526070297c', // open space
        'photo-1497366754035-f200968a7c0c', // espace travail
        'photo-1524758631624-e2822e304c36', // bureau moderne
        'photo-1497215728101-856f4ea42174', // bureau design
    ];

    // ── Helper URL ─────────────────────────────────────────────────────────────

    private function u(string $photoId, int $q = 80, ?string $fit = null): string
    {
        $url = "https://images.unsplash.com/{$photoId}?w=800&q={$q}";
        if ($fit) {
            $url .= "&fit={$fit}&crop=entropy&cs=tinysrgb";
        }
        return $url;
    }

    // ── Seeder ─────────────────────────────────────────────────────────────────

    public function run(): void
    {
        PropertyImage::query()->delete();

        $m = self::MAISON;
        $a = self::APPARTEMENT;
        $t = self::TERRAIN;
        $h = self::HOTEL;
        $b = self::BUREAU;

        /*
         * Structure : property_id → [ [url, is_cover, sort_order], ... ]
         * Chaque propriété utilise 2-4 photos différentes du même pool,
         * avec des paramètres variés pour simuler des angles différents.
         */
        $images = [

            // ── 1 · Terrain constructible aux Almadies ────────────────────────
            1 => [
                [$this->u($t[0], 80),        true,  0],
                [$this->u($t[1], 75),        false, 1],
                [$this->u($t[2], 80, 'crop'), false, 2],
            ],

            // ── 2 · Terrain résidentiel à Sacré-Coeur ────────────────────────
            2 => [
                [$this->u($t[2], 80),        true,  0],
                [$this->u($t[3], 75),        false, 1],
                [$this->u($t[0], 85),        false, 2],
            ],

            // ── 3 · Villa R+1 à Liberté 6 ────────────────────────────────────
            3 => [
                [$this->u($m[0], 80),        true,  0],
                [$this->u($m[1], 80),        false, 1],
                [$this->u($m[2], 75),        false, 2],
                [$this->u($m[3], 85),        false, 3],
            ],

            // ── 4 · Maison familiale à la Médina ─────────────────────────────
            4 => [
                [$this->u($m[3], 80),        true,  0],
                [$this->u($m[4], 80),        false, 1],
                [$this->u($m[0], 75, 'crop'), false, 2],
                [$this->u($m[1], 85),        false, 3],
            ],

            // ── 5 · Villa moderne au Plateau ─────────────────────────────────
            5 => [
                [$this->u($m[1], 80),        true,  0],
                [$this->u($m[2], 80),        false, 1],
                [$this->u($m[0], 75),        false, 2],
                [$this->u($m[4], 85, 'crop'), false, 3],
            ],

            // ── 6 · Appartement F3 aux Almadies ──────────────────────────────
            6 => [
                [$this->u($a[0], 80),        true,  0],
                [$this->u($a[1], 80),        false, 1],
                [$this->u($a[2], 75),        false, 2],
                [$this->u($a[3], 85),        false, 3],
            ],

            // ── 7 · Studio meublé Sacré-Coeur 3 ──────────────────────────────
            7 => [
                [$this->u($a[4], 80),        true,  0],
                [$this->u($a[0], 75),        false, 1],
            ],

            // ── 8 · Appartement F4 à Point E ─────────────────────────────────
            8 => [
                [$this->u($a[1], 80),        true,  0],
                [$this->u($a[2], 80),        false, 1],
                [$this->u($a[3], 75),        false, 2],
                [$this->u($a[4], 85, 'crop'), false, 3],
            ],

            // ── 9 · Chambre hôtel Les Almadies Suites ────────────────────────
            9 => [
                [$this->u($h[0], 80),        true,  0],
                [$this->u($h[1], 80),        false, 1],
                [$this->u($h[2], 75),        false, 2],
                [$this->u($h[3], 85),        false, 3],
            ],

            // ── 10 · Chambre B&B Plateau Centre-ville ────────────────────────
            10 => [
                [$this->u($h[3], 80),        true,  0],
                [$this->u($h[0], 75),        false, 1],
                [$this->u($h[2], 85, 'crop'), false, 2],
            ],

            // ── 11 · Terrain zone industrielle Thiès ─────────────────────────
            11 => [
                [$this->u($t[1], 80),        true,  0],
                [$this->u($t[2], 75),        false, 1],
                [$this->u($t[3], 85),        false, 2],
            ],

            // ── 12 · Maison F5 à Thiès Ville ─────────────────────────────────
            12 => [
                [$this->u($m[4], 80),        true,  0],
                [$this->u($m[3], 75),        false, 1],
                [$this->u($m[1], 85, 'crop'), false, 2],
            ],

            // ── 13 · Appartement à louer à Thiès ─────────────────────────────
            13 => [
                [$this->u($a[2], 80),        true,  0],
                [$this->u($a[3], 75),        false, 1],
            ],

            // ── 14 · Maison coloniale île Saint-Louis ────────────────────────
            14 => [
                [$this->u($m[2], 80),        true,  0],
                [$this->u($m[0], 80),        false, 1],
                [$this->u($m[1], 75),        false, 2],
                [$this->u($m[4], 85, 'crop'), false, 3],
            ],

            // ── 15 · Chambre Maison d'hôtes Saint-Louis ──────────────────────
            15 => [
                [$this->u($h[1], 80),        true,  0],
                [$this->u($h[0], 75),        false, 1],
                [$this->u($h[3], 85),        false, 2],
            ],

            // ── 16 · Terrain bord de mer Ziguinchor ──────────────────────────
            16 => [
                [$this->u($t[3], 80),        true,  0],
                [$this->u($t[0], 75),        false, 1],
                [$this->u($t[1], 85, 'crop'), false, 2],
            ],

            // ── 17 · Bureau commercial centre Ziguinchor ─────────────────────
            17 => [
                [$this->u($b[0], 80),        true,  0],
                [$this->u($b[1], 75),        false, 1],
                [$this->u($b[2], 85),        false, 2],
            ],

            // ── 18 · Bureaux open space Plateau ──────────────────────────────
            18 => [
                [$this->u($b[2], 80),        true,  0],
                [$this->u($b[3], 80),        false, 1],
                [$this->u($b[0], 75),        false, 2],
                [$this->u($b[1], 85, 'crop'), false, 3],
            ],

            // ── 19 · Appartement haut standing Les Mamelles ──────────────────
            19 => [
                [$this->u($a[0], 85),        true,  0],
                [$this->u($a[1], 80),        false, 1],
                [$this->u($a[4], 75),        false, 2],
                [$this->u($a[2], 85, 'crop'), false, 3],
            ],

            // ── 20 · Villa à vendre à Mbao ───────────────────────────────────
            20 => [
                [$this->u($m[3], 80),        true,  0],
                [$this->u($m[4], 75),        false, 1],
                [$this->u($m[2], 85),        false, 2],
            ],
        ];

        $rows = [];
        $now  = now();

        foreach ($images as $propertyId => $items) {
            foreach ($items as [$imageUrl, $isCover, $sortOrder]) {
                $rows[] = [
                    'property_id' => $propertyId,
                    'image_url'   => $imageUrl,
                    'is_cover'    => $isCover,
                    'sort_order'  => $sortOrder,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];
            }
        }

        PropertyImage::insert($rows);

        $this->command->info('✓ ' . count($rows) . ' images insérées pour ' . count($images) . ' propriétés.');
    }
}
