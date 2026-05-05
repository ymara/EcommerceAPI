<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Catégories parentes
            ['name' => 'Vêtements Femme',  'image' => 'categories/femme.jpg',       'parent_id' => null],
            ['name' => 'Vêtements Homme',  'image' => 'categories/homme.jpg',       'parent_id' => null],
            ['name' => 'Accessoires',      'image' => 'categories/accessoires.jpg', 'parent_id' => null],
            ['name' => 'Chaussures',       'image' => 'categories/chaussures.jpg',  'parent_id' => null],
            ['name' => 'Sacs & Bagages',   'image' => 'categories/sacs.jpg',        'parent_id' => null],
        ];

        foreach ($categories as $cat) {
            Category::create([
                'name'      => $cat['name'],
                'slug'      => Str::slug($cat['name']),
                'image'     => $cat['image'],
                'parent_id' => $cat['parent_id'],
            ]);
        }

        // Sous-catégories
        $femme = Category::where('name', 'Vêtements Femme')->first();
        $homme = Category::where('name', 'Vêtements Homme')->first();

        $subCategories = [
            ['name' => 'Robes',        'parent_id' => $femme->id],
            ['name' => 'Tops & Blouses','parent_id' => $femme->id],
            ['name' => 'Pantalons Femme','parent_id' => $femme->id],
            ['name' => 'Chemises Homme','parent_id' => $homme->id],
            ['name' => 'Pantalons Homme','parent_id' => $homme->id],
            ['name' => 'Vestes & Blazers','parent_id' => $homme->id],
        ];

        foreach ($subCategories as $sub) {
            Category::create([
                'name'      => $sub['name'],
                'slug'      => Str::slug($sub['name']),
                'image'     => null,
                'parent_id' => $sub['parent_id'],
            ]);
        }

        $this->command->info('✅ 11 catégories mode créées.');
    }
}