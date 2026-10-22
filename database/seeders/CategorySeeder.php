<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cosmétiques', 'slug' => 'cosmetiques', 'description' => 'Produits cosmétiques et de beauté', 'position' => 1, 'status' => true],
            ['name' => 'Produits pharmaceutiques', 'slug' => 'produits-pharmaceutiques', 'description' => 'Médicaments et produits pharmaceutiques', 'position' => 2, 'status' => true],
            ['name' => 'Produits bio', 'slug' => 'produits-bio', 'description' => 'Produits biologiques et naturels', 'position' => 3, 'status' => true],
            ['name' => 'Compléments alimentaires', 'slug' => 'complements-alimentaires', 'description' => 'Vitamines, minéraux et compléments', 'position' => 4, 'status' => true],
            ['name' => 'Équipements médicaux', 'slug' => 'equipements-medicaux', 'description' => 'Matériel et équipements médicaux', 'position' => 5, 'status' => true],
            ['name' => 'Hygiène', 'slug' => 'hygiene', 'description' => 'Produits d\'hygiène et de soin', 'position' => 6, 'status' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
