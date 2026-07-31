<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $properties = [
            // Dakar - Terrains
            [
                'user_id' => 2, 'title' => 'Terrain constructible aux Almadies',
                'description' => 'Beau terrain de 500m² dans le quartier résidentiel des Almadies. Titre foncier disponible, viabilisé eau et électricité.',
                'price' => 85000000, 'category' => 'terrain', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Almadies', 'latitude' => 14.7500, 'longitude' => -17.5100,
                'bedrooms' => 0, 'bathrooms' => 0, 'surface_m2' => 500, 'is_featured' => true,
            ],
            [
                'user_id' => 3, 'title' => 'Terrain résidentiel à Sacré-Coeur',
                'description' => 'Terrain plat de 300m² avec titre foncier. Quartier calme et sécurisé, proche de toutes commodités.',
                'price' => 55000000, 'category' => 'terrain', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Sacré-Coeur', 'latitude' => 14.7200, 'longitude' => -17.4700,
                'bedrooms' => 0, 'bathrooms' => 0, 'surface_m2' => 300, 'is_featured' => false,
            ],
            // Dakar - Maisons
            [
                'user_id' => 5, 'title' => 'Villa R+1 à Liberté 6',
                'description' => 'Superbe villa de 4 chambres avec salon moderne, 2 salles de bain, cuisine équipée, garage et jardin. Quartier prisé de Liberté 6.',
                'price' => 175000000, 'category' => 'maison', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Liberté 6', 'latitude' => 14.7100, 'longitude' => -17.4600,
                'bedrooms' => 4, 'bathrooms' => 2, 'surface_m2' => 250, 'is_featured' => true,
            ],
            [
                'user_id' => 7, 'title' => 'Maison familiale à la Médina',
                'description' => 'Grande maison traditionnelle rénovée, 6 pièces, cour intérieure, 2 étages. Idéale pour grande famille.',
                'price' => 95000000, 'category' => 'maison', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Médina', 'latitude' => 14.6900, 'longitude' => -17.4400,
                'bedrooms' => 5, 'bathrooms' => 2, 'surface_m2' => 180, 'is_featured' => false,
            ],
            [
                'user_id' => 11, 'title' => 'Villa moderne au Plateau',
                'description' => 'Villa contemporaine 3 chambres, terrasse panoramique avec vue mer. Finitions haut de gamme.',
                'price' => 250000000, 'category' => 'maison', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Plateau', 'latitude' => 14.6680, 'longitude' => -17.4380,
                'bedrooms' => 3, 'bathrooms' => 3, 'surface_m2' => 200, 'is_featured' => true,
            ],
            // Dakar - Appartements en location
            [
                'user_id' => 2, 'title' => 'Appartement F3 aux Almadies',
                'description' => 'Bel appartement 3 pièces meublé, 2ème étage, balcon, parking. Résidence sécurisée avec gardien 24h/24.',
                'price' => 650000, 'category' => 'appartement', 'type' => 'location', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Almadies', 'latitude' => 14.7480, 'longitude' => -17.5080,
                'bedrooms' => 2, 'bathrooms' => 1, 'surface_m2' => 90, 'is_featured' => true,
            ],
            [
                'user_id' => 13, 'title' => 'Studio meublé Sacré-Coeur 3',
                'description' => 'Studio moderne entièrement meublé et équipé. Climatisé, cuisine américaine, internet fibre inclus.',
                'price' => 280000, 'category' => 'appartement', 'type' => 'location', 'status' => 'loue',
                'city' => 'Dakar', 'district' => 'Sacré-Coeur', 'latitude' => 14.7210, 'longitude' => -17.4690,
                'bedrooms' => 1, 'bathrooms' => 1, 'surface_m2' => 45, 'is_featured' => false,
            ],
            [
                'user_id' => 17, 'title' => 'Appartement F4 à Point E',
                'description' => '4 pièces, 3 chambres, 2 douches, salon, cuisine. Immeuble sécurisé avec ascenseur. Charges comprises.',
                'price' => 900000, 'category' => 'appartement', 'type' => 'location', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Point E', 'latitude' => 14.7050, 'longitude' => -17.4550,
                'bedrooms' => 3, 'bathrooms' => 2, 'surface_m2' => 120, 'is_featured' => true,
            ],
            // Court séjour - Dakar
            [
                'user_id' => 5, 'title' => 'Chambre hôtel Les Almadies Suites',
                'description' => 'Chambre deluxe avec vue mer, petit-déjeuner inclus, piscine, spa. 5 minutes de la plage. Idéal pour expatriés et touristes.',
                'price' => 75000, 'category' => 'hotel', 'type' => 'court_sejour', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Almadies', 'latitude' => 14.7520, 'longitude' => -17.5140,
                'bedrooms' => 1, 'bathrooms' => 1, 'surface_m2' => 35, 'is_featured' => true,
            ],
            [
                'user_id' => 3, 'title' => 'Chambre B&B Plateau Centre-ville',
                'description' => 'Chambre confortable en chambre d\'hôte, petit-déjeuner sénégalais traditionnel. Proche ambassades et affaires.',
                'price' => 35000, 'category' => 'chambre', 'type' => 'court_sejour', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Plateau', 'latitude' => 14.6720, 'longitude' => -17.4400,
                'bedrooms' => 1, 'bathrooms' => 1, 'surface_m2' => 20, 'is_featured' => false,
            ],
            // Thiès
            [
                'user_id' => 7, 'title' => 'Terrain zone industrielle Thiès',
                'description' => 'Grand terrain de 1000m² en zone industrielle de Thiès. Accès facilité, idéal pour entrepôt ou usine.',
                'price' => 25000000, 'category' => 'terrain', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Thiès', 'district' => 'Zone Industrielle', 'latitude' => 14.7910, 'longitude' => -16.9260,
                'bedrooms' => 0, 'bathrooms' => 0, 'surface_m2' => 1000, 'is_featured' => false,
            ],
            [
                'user_id' => 11, 'title' => 'Maison F5 à Thiès Ville',
                'description' => '5 pièces avec grande cour, bon quartier résidentiel. Proche du marché central et des écoles.',
                'price' => 45000000, 'category' => 'maison', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Thiès', 'district' => 'Centre', 'latitude' => 14.7900, 'longitude' => -16.9230,
                'bedrooms' => 4, 'bathrooms' => 2, 'surface_m2' => 160, 'is_featured' => false,
            ],
            [
                'user_id' => 13, 'title' => 'Appartement à louer à Thiès',
                'description' => 'Appartement 3 pièces, 2 chambres, salon, douche. Pas de charges. Disponible immédiatement.',
                'price' => 180000, 'category' => 'appartement', 'type' => 'location', 'status' => 'disponible',
                'city' => 'Thiès', 'district' => 'Mbour 2', 'latitude' => 14.7850, 'longitude' => -16.9180,
                'bedrooms' => 2, 'bathrooms' => 1, 'surface_m2' => 75, 'is_featured' => false,
            ],
            // Saint-Louis
            [
                'user_id' => 17, 'title' => 'Maison coloniale île Saint-Louis',
                'description' => 'Magnifique maison coloniale rénovée sur l\'île de Saint-Louis, classée UNESCO. Idéal investissement touristique.',
                'price' => 120000000, 'category' => 'maison', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Saint-Louis', 'district' => 'Île Nord', 'latitude' => 16.0174, 'longitude' => -16.4896,
                'bedrooms' => 6, 'bathrooms' => 3, 'surface_m2' => 300, 'is_featured' => true,
            ],
            [
                'user_id' => 19, 'title' => 'Chambre Maison d\'hôtes Saint-Louis',
                'description' => 'Chambre climatisée dans une maison d\'hôtes traditionnelle au bord du fleuve Sénégal. Terrasse avec vue fleuve.',
                'price' => 28000, 'category' => 'chambre', 'type' => 'court_sejour', 'status' => 'disponible',
                'city' => 'Saint-Louis', 'district' => 'Langue de Barbarie', 'latitude' => 16.0100, 'longitude' => -16.4980,
                'bedrooms' => 1, 'bathrooms' => 1, 'surface_m2' => 18, 'is_featured' => false,
            ],
            // Ziguinchor
            [
                'user_id' => 2, 'title' => 'Terrain bord de mer Ziguinchor',
                'description' => 'Terrain de 800m² en bord du fleuve Casamance. Titre foncier, calme, idéal pour eco-lodge ou villa.',
                'price' => 15000000, 'category' => 'terrain', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Ziguinchor', 'district' => 'Boucotte', 'latitude' => 12.5681, 'longitude' => -16.2719,
                'bedrooms' => 0, 'bathrooms' => 0, 'surface_m2' => 800, 'is_featured' => false,
            ],
            [
                'user_id' => 3, 'title' => 'Bureau commercial centre Ziguinchor',
                'description' => 'Local commercial 80m² en rez-de-chaussée d\'un immeuble moderne. Vitrine, réserve, climatisé. Bail commercial disponible.',
                'price' => 350000, 'category' => 'bureau', 'type' => 'location', 'status' => 'disponible',
                'city' => 'Ziguinchor', 'district' => 'Centre Ville', 'latitude' => 12.5600, 'longitude' => -16.2720,
                'bedrooms' => 0, 'bathrooms' => 1, 'surface_m2' => 80, 'is_featured' => false,
            ],
            // Dakar - Bureaux
            [
                'user_id' => 7, 'title' => 'Plateau - Bureaux open space',
                'description' => 'Open space 200m² entièrement équipé, climatisé, fibre optique, parking sous-sol. Bail professionnel 3/6/9.',
                'price' => 1500000, 'category' => 'bureau', 'type' => 'location', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Plateau', 'latitude' => 14.6650, 'longitude' => -17.4420,
                'bedrooms' => 0, 'bathrooms' => 2, 'surface_m2' => 200, 'is_featured' => true,
            ],
            [
                'user_id' => 11, 'title' => 'Appartement haut standing Les Mamelles',
                'description' => 'Appartement luxueux 4 chambres, vue sur l\'océan, piscine commune, gym, conciergerie 24h. Résidence Les Phares.',
                'price' => 1800000, 'category' => 'appartement', 'type' => 'location', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Les Mamelles', 'latitude' => 14.7430, 'longitude' => -17.4950,
                'bedrooms' => 4, 'bathrooms' => 3, 'surface_m2' => 180, 'is_featured' => true,
            ],
            [
                'user_id' => 13, 'title' => 'Villa à vendre à Mbao',
                'description' => 'Belle villa R+1, 4 chambres, 2 salons, garage 2 voitures, jardinet. Quartier résidentiel tranquille.',
                'price' => 65000000, 'category' => 'maison', 'type' => 'vente', 'status' => 'disponible',
                'city' => 'Dakar', 'district' => 'Mbao', 'latitude' => 14.7730, 'longitude' => -17.2960,
                'bedrooms' => 4, 'bathrooms' => 2, 'surface_m2' => 190, 'is_featured' => false,
            ],
        ];

        foreach ($properties as $data) {
            Property::create($data);
        }
    }
}
