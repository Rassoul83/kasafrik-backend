<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\TicketType;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'organizer_id' => 8, 'title' => 'CAN 2025 - Sénégal vs Guinée',
                'description' => 'Match de poule de la Coupe d\'Afrique des Nations 2025. Les Lions de la Teranga affrontent la Guinée dans ce derby ouest-africain.',
                'category' => 'football', 'event_date' => '2025-06-15', 'start_time' => '17:00:00',
                'venue' => 'Stade Léopold Sédar Senghor', 'city' => 'Dakar',
                'latitude' => 14.7189, 'longitude' => -17.4617, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Tribune Populaire', 'price' => 5000,  'total_seats' => 15000, 'tier' => 'standard'],
                    ['name' => 'Tribune Officielle', 'price' => 15000, 'total_seats' => 5000,  'tier' => 'vip'],
                    ['name' => 'Loge VIP',           'price' => 50000, 'total_seats' => 500,   'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 9, 'title' => 'Youssou N\'Dour – Concert Retour aux Sources',
                'description' => 'La légende de la musique sénégalaise Youssou N\'Dour revient sur scène avec son groupe Super Étoile de Dakar pour un concert inoubliable.',
                'category' => 'concert', 'event_date' => '2025-07-14', 'start_time' => '21:00:00',
                'venue' => 'Stade Demba Diop', 'city' => 'Dakar',
                'latitude' => 14.6952, 'longitude' => -17.4479, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Fosse Standard',  'price' => 10000, 'total_seats' => 8000, 'tier' => 'standard'],
                    ['name' => 'Carré Or',        'price' => 25000, 'total_seats' => 2000, 'tier' => 'vip'],
                    ['name' => 'VIP Backstage',   'price' => 75000, 'total_seats' => 200,  'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 15, 'title' => 'Festival Blues du Fleuve – Saint-Louis',
                'description' => 'Le célèbre festival de jazz et blues de Saint-Louis revient pour sa 30ème édition. Artistes africains et internationaux pendant 4 jours.',
                'category' => 'festival', 'event_date' => '2025-05-22', 'start_time' => '19:00:00',
                'venue' => 'Place Faidherbe', 'city' => 'Saint-Louis',
                'latitude' => 16.0158, 'longitude' => -16.4890, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Pass Journée',  'price' => 8000,  'total_seats' => 3000, 'tier' => 'standard'],
                    ['name' => 'Pass Festival', 'price' => 25000, 'total_seats' => 1000, 'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 8, 'title' => 'Kermesse de l\'École Franco-Sénégalaise',
                'description' => 'Grande kermesse annuelle de l\'école avec animations, jeux, restauration sénégalaise et internationale. Entrée libre pour les moins de 5 ans.',
                'category' => 'kermesse', 'event_date' => '2025-06-07', 'start_time' => '09:00:00',
                'venue' => 'École Franco-Sénégalaise de Dakar', 'city' => 'Dakar',
                'latitude' => 14.7050, 'longitude' => -17.4500, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Adulte', 'price' => 3000, 'total_seats' => 500, 'tier' => 'standard'],
                    ['name' => 'Enfant', 'price' => 1500, 'total_seats' => 500, 'tier' => 'standard'],
                ],
            ],
            [
                'organizer_id' => 9, 'title' => 'Forum Invest Sénégal 2025',
                'description' => 'Conférence internationale sur l\'investissement au Sénégal. Plus de 200 investisseurs africains et internationaux attendus. Opportunités immobilières et tech.',
                'category' => 'conference', 'event_date' => '2025-09-18', 'start_time' => '08:30:00',
                'venue' => 'King Fahd Palace Hôtel', 'city' => 'Dakar',
                'latitude' => 14.7320, 'longitude' => -17.4860, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Standard',   'price' => 50000,  'total_seats' => 300, 'tier' => 'standard'],
                    ['name' => 'Premium',    'price' => 150000, 'total_seats' => 100, 'tier' => 'vip'],
                    ['name' => 'Networking', 'price' => 300000, 'total_seats' => 50,  'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 15, 'title' => 'Tournoi Beach Soccer Dakar Cup',
                'description' => 'Tournoi international de beach soccer sur la plage des Almadies. 16 équipes africaines s\'affrontent pendant 3 jours.',
                'category' => 'sport', 'event_date' => '2025-08-02', 'start_time' => '14:00:00',
                'venue' => 'Plage des Almadies', 'city' => 'Dakar',
                'latitude' => 14.7530, 'longitude' => -17.5150, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Entrée Journée', 'price' => 2000, 'total_seats' => 2000, 'tier' => 'standard'],
                    ['name' => 'Pass 3 jours',   'price' => 5000, 'total_seats' => 500,  'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 8, 'title' => 'Dakar Jazz Festival 2025',
                'description' => 'Festival de jazz contemporain africain à Dakar. Artistes de 15 pays africains, ateliers, expositions. Une semaine de musique exceptionnelle.',
                'category' => 'festival', 'event_date' => '2025-10-10', 'start_time' => '18:00:00',
                'venue' => 'Village de la Musique de Dakar', 'city' => 'Dakar',
                'latitude' => 14.7100, 'longitude' => -17.4600, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Accès Soirée',  'price' => 15000, 'total_seats' => 1000, 'tier' => 'standard'],
                    ['name' => 'Pass Semaine',  'price' => 60000, 'total_seats' => 300,  'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 9, 'title' => 'Match Amical – Sénégal vs Côte d\'Ivoire',
                'description' => 'Match amical international entre les Lions du Sénégal et les Éléphants de Côte d\'Ivoire. Préparation pour les éliminatoires CAN 2027.',
                'category' => 'football', 'event_date' => '2025-11-15', 'start_time' => '16:00:00',
                'venue' => 'Stade Léopold Sédar Senghor', 'city' => 'Dakar',
                'latitude' => 14.7189, 'longitude' => -17.4617, 'is_published' => false,
                'ticket_types' => [
                    ['name' => 'Virage',          'price' => 3000,  'total_seats' => 20000, 'tier' => 'standard'],
                    ['name' => 'Tribune Latérale', 'price' => 8000,  'total_seats' => 8000,  'tier' => 'standard'],
                    ['name' => 'Tribune Centrale', 'price' => 20000, 'total_seats' => 3000,  'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 15, 'title' => 'Conférence EdTech Afrique 2025',
                'description' => 'Conférence sur les technologies éducatives en Afrique. Startups, universités et gouvernements se retrouvent pour construire l\'éducation de demain.',
                'category' => 'conference', 'event_date' => '2025-07-25', 'start_time' => '09:00:00',
                'venue' => 'UCAD – Université Cheikh Anta Diop', 'city' => 'Dakar',
                'latitude' => 14.6920, 'longitude' => -17.4680, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Étudiant',    'price' => 5000,  'total_seats' => 500, 'tier' => 'standard'],
                    ['name' => 'Professionnel', 'price' => 25000, 'total_seats' => 300, 'tier' => 'standard'],
                    ['name' => 'Exhibiteur',  'price' => 100000, 'total_seats' => 50,  'tier' => 'vip'],
                ],
            ],
            [
                'organizer_id' => 8, 'title' => 'Nuit Sabar – Soirée Culturelle Sénégalaise',
                'description' => 'Grande soirée de danse Sabar avec les meilleurs griots et percussionnistes du Sénégal. Démonstrations, initiations et festivités toute la nuit.',
                'category' => 'concert', 'event_date' => '2025-05-31', 'start_time' => '22:00:00',
                'venue' => 'Terrou-Bi Beach', 'city' => 'Dakar',
                'latitude' => 14.6850, 'longitude' => -17.4720, 'is_published' => true,
                'ticket_types' => [
                    ['name' => 'Entrée Standard', 'price' => 7500,  'total_seats' => 600, 'tier' => 'standard'],
                    ['name' => 'Table VIP',        'price' => 30000, 'total_seats' => 100, 'tier' => 'vip'],
                ],
            ],
        ];

        foreach ($events as $eventData) {
            $ticketTypes = $eventData['ticket_types'];
            unset($eventData['ticket_types']);

            $event = Event::create($eventData);

            foreach ($ticketTypes as $ttData) {
                TicketType::create(array_merge($ttData, ['event_id' => $event->id]));
            }
        }
    }
}
