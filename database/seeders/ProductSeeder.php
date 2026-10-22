<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Cosmétiques
            ['category_id' => 1, 'name' => 'Crème hydratante visage', 'slug' => 'creme-hydratante-visage', 'sku' => 'COS-001', 'brand' => 'L\'Oréal', 'short_description' => 'Crème hydratante pour tous types de peau', 'description' => 'Crème hydratante enrichie en acide hyaluronique pour une peau lumineuse et repulpée. Texture légère et non grasse.', 'price' => 15000, 'sale_price' => 12000, 'sale_starts_at' => now(), 'sale_ends_at' => now()->addMonth(), 'manage_stock' => true, 'stock' => 50, 'featured' => true, 'status' => true],
            ['category_id' => 1, 'name' => 'Sérum anti-âge', 'slug' => 'serum-anti-age', 'sku' => 'COS-002', 'brand' => 'Vichy', 'short_description' => 'Sérum anti-âge à la vitamine C', 'description' => 'Sérum concentré à 15% de vitamine C pure pour éclat et fermeté. Réduit les rides et les taches.', 'price' => 25000, 'manage_stock' => true, 'stock' => 30, 'featured' => true, 'status' => true],
            ['category_id' => 1, 'name' => 'Huile de coco bio', 'slug' => 'huile-de-coco-bio', 'sku' => 'COS-003', 'brand' => 'Bio Nature', 'short_description' => 'Huile de coco vierge biologique', 'description' => 'Huile de coco vierge extra pression à froid. Utilisation corporelle, capillaire et culinaire.', 'price' => 8000, 'sale_price' => 6500, 'sale_starts_at' => now(), 'sale_ends_at' => now()->addDays(15), 'manage_stock' => true, 'stock' => 100, 'featured' => false, 'status' => true],

            // Pharmaceutiques
            ['category_id' => 2, 'name' => 'Paracétamol 500mg', 'slug' => 'paracetamol-500mg', 'sku' => 'PHA-001', 'brand' => 'Doliprane', 'short_description' => 'Antalgique et antipyrétique', 'description' => 'Paracétamol 500mg pour le traitement des douleurs légères à modérées et de la fièvre.', 'price' => 2500, 'manage_stock' => true, 'stock' => 200, 'featured' => false, 'status' => true],
            ['category_id' => 2, 'name' => 'Vitamine C 1000mg', 'slug' => 'vitamine-c-1000mg', 'sku' => 'PHA-002', 'brand' => 'UPSA', 'short_description' => 'Vitamine C effervescente', 'description' => 'Comprimés effervescents de vitamine C 1000mg pour renforcer les défenses immunitaires.', 'price' => 5000, 'sale_price' => 4000, 'sale_starts_at' => now(), 'sale_ends_at' => now()->addMonth(), 'manage_stock' => true, 'stock' => 150, 'featured' => true, 'status' => true],

            // Bio
            ['category_id' => 3, 'name' => 'Miel pur', 'slug' => 'miel-pur', 'sku' => 'BIO-001', 'brand' => 'Nature Bio', 'short_description' => 'Miel 100% pur et naturel', 'description' => 'Miel récolté dans les savanes togolaises. Riche en nutriments et antioxydants.', 'price' => 7000, 'manage_stock' => true, 'stock' => 60, 'featured' => true, 'status' => true],
            ['category_id' => 3, 'name' => 'Thé vert bio', 'slug' => 'the-vert-bio', 'sku' => 'BIO-002', 'brand' => 'Bio Nature', 'short_description' => 'Thé vert biologique du Japon', 'description' => 'Thé vert Sencha bio riche en catéchines et antioxydants. Favorise la perte de poids.', 'price' => 4500, 'manage_stock' => true, 'stock' => 80, 'featured' => false, 'status' => true],

            // Compléments alimentaires
            ['category_id' => 4, 'name' => 'Spiruline pure', 'slug' => 'spiruline-pure', 'sku' => 'COM-001', 'brand' => 'NutriPlus', 'short_description' => 'Spiruline 100% naturelle', 'description' => 'Spiruline en poudre riche en protéines, fer et vitamines. Super-aliment naturel.', 'price' => 10000, 'manage_stock' => true, 'stock' => 40, 'featured' => true, 'status' => true],
            ['category_id' => 4, 'name' => 'Omega 3', 'slug' => 'omega-3', 'sku' => 'COM-002', 'brand' => 'NutriPlus', 'short_description' => 'Acides gras essentiels Omega 3', 'description' => 'Complément alimentaire Omega 3 riche en EPA et DHA pour la santé cardiovasculaire.', 'price' => 12000, 'manage_stock' => true, 'stock' => 35, 'featured' => false, 'status' => true],

            // Équipements médicaux
            ['category_id' => 5, 'name' => 'Thermomètre infrarouge', 'slug' => 'thermometre-infrarouge', 'sku' => 'EQU-001', 'brand' => 'MedTech', 'short_description' => 'Thermomètre frontal infrarouge', 'description' => 'Thermomètre infrarouge sans contact. Mesure instantanée et précise.', 'price' => 20000, 'manage_stock' => true, 'stock' => 20, 'featured' => false, 'status' => true],
            ['category_id' => 5, 'name' => 'Tensiomètre électronique', 'slug' => 'tensiometre-electronique', 'sku' => 'EQU-002', 'brand' => 'MedTech', 'short_description' => 'Tensiomètre automatique brassard', 'description' => 'Tensiomètre électronique de bras avec grand écran LCD. Détection des irrégularités cardiaques.', 'price' => 35000, 'manage_stock' => true, 'stock' => 15, 'featured' => false, 'status' => true],

            // Hygiène
            ['category_id' => 6, 'name' => 'Gel hydroalcoolique', 'slug' => 'gel-hydroalcoolique', 'sku' => 'HYG-001', 'brand' => 'PureGuard', 'short_description' => 'Gel hydroalcoolique 500ml', 'description' => 'Gel hydroalcoolique antiseptique à 70% d\'alcool. Élimine 99.9% des germes et bactéries.', 'price' => 3000, 'manage_stock' => true, 'stock' => 200, 'featured' => false, 'status' => true],
            ['category_id' => 6, 'name' => 'Savon liquide naturel', 'slug' => 'savon-liquide-naturel', 'sku' => 'HYG-002', 'brand' => 'Bio Nature', 'short_description' => 'Savon liquide à l\'aloe vera', 'description' => 'Savon liquide hydratant à l\'aloe vera et à l\'huile d\'amande douce. pH neutre.', 'price' => 3500, 'manage_stock' => true, 'stock' => 90, 'featured' => false, 'status' => true],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}
