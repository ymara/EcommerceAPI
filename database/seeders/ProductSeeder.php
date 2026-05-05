<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // ── Vêtements Femme ────────────────────────────
            ['cat' => 'Vêtements Femme', 'name' => 'Robe Wax Ankara Élégante',
             'desc' => 'Magnifique robe en tissu wax aux motifs africains colorés, coupe droite fluide, idéale pour les fêtes et cérémonies.',
             'price' => 35000, 'stock' => 25],

            ['cat' => 'Vêtements Femme', 'name' => 'Boubou Femme Brodé Or',
             'desc' => 'Grand boubou en bazin riche avec broderies dorées, tissu luxueux, disponible en plusieurs coloris.',
             'price' => 55000, 'stock' => 12],

            ['cat' => 'Vêtements Femme', 'name' => 'Robe Soirée Wax Imprimé',
             'desc' => 'Robe longue à manches courtes en wax imprimé, dos ouvert élégant, parfaite pour les mariages.',
             'price' => 28000, 'stock' => 18],

            ['cat' => 'Vêtements Femme', 'name' => 'Ensemble Jupe-Top Bogolan',
             'desc' => 'Ensemble deux pièces jupe mi-longue et top en bogolan authentique du Mali, coupe moderne.',
             'price' => 32000, 'stock' => 10],

            ['cat' => 'Vêtements Femme', 'name' => 'Kaftan Femme Tie-Dye',
             'desc' => 'Kaftan ample en mousseline de soie, motifs tie-dye multicolores, confortable et chic.',
             'price' => 22000, 'stock' => 30],

            ['cat' => 'Vêtements Femme', 'name' => 'Robe Courte Wax Patchwork',
             'desc' => 'Mini robe asymétrique en wax patchwork, différents motifs assemblés, look urbain et tendance.',
             'price' => 18000, 'stock' => 22],

            ['cat' => 'Vêtements Femme', 'name' => 'Combinaison Pantalon Wax',
             'desc' => 'Combinaison élégante en wax, taille haute, jambes larges, idéale bureau ou soirée.',
             'price' => 42000, 'stock' => 8],

            ['cat' => 'Vêtements Femme', 'name' => 'Blouse Brodée Percale',
             'desc' => 'Blouse légère en percale de coton avec broderies florales faites main, col V élégant.',
             'price' => 15000, 'stock' => 35],

            // ── Vêtements Homme ────────────────────────────
            ['cat' => 'Vêtements Homme', 'name' => 'Grand Boubou Homme Bazin',
             'desc' => 'Grand boubou traditionnel en bazin riche brodé, coupe ample et fluide, élégance africaine.',
             'price' => 65000, 'stock' => 15],

            ['cat' => 'Vêtements Homme', 'name' => 'Ensemble Dashiki Premium',
             'desc' => 'Ensemble dashiki tunique et pantalon assortis, motifs africains brodés, tissu doux et respirant.',
             'price' => 38000, 'stock' => 20],

            ['cat' => 'Vêtements Homme', 'name' => 'Chemise Wax Homme Col Mao',
             'desc' => 'Chemise cintrée en wax avec col mao, manches longues retroussables, parfaite pour le bureau.',
             'price' => 18000, 'stock' => 40],

            ['cat' => 'Vêtements Homme', 'name' => 'Agbada 3 Pièces Brodé',
             'desc' => 'Tenue ceremonielle agbada complète 3 pièces, broderies finement réalisées, tissu grand luxe.',
             'price' => 95000, 'stock' => 5],

            ['cat' => 'Vêtements Homme', 'name' => 'Senegalese Kaftan Homme',
             'desc' => 'Kaftan homme en lin premium, coupe droite moderne, disponible en blanc, beige et bleu.',
             'price' => 28000, 'stock' => 18],

            ['cat' => 'Vêtements Homme', 'name' => 'Pantalon Wax Homme Slim',
             'desc' => 'Pantalon slim en wax coloré, taille élastiquée confortable, look décontracté chic.',
             'price' => 16000, 'stock' => 28],

            ['cat' => 'Vêtements Homme', 'name' => 'Veste Kente Homme',
             'desc' => 'Veste casual en tissu kente traditionnel du Ghana, doublure légère, style afro-contemporain.',
             'price' => 45000, 'stock' => 7],

            ['cat' => 'Vêtements Homme', 'name' => 'T-shirt Africain Bogolan',
             'desc' => 'T-shirt oversize en coton doux avec motifs bogolan sérigraphiés, streetwear afro.',
             'price' => 8500, 'stock' => 60],

            // ── Accessoires ────────────────────────────────
            ['cat' => 'Accessoires', 'name' => 'Collier Perles Wax Multicolore',
             'desc' => 'Collier long en perles artisanales aux couleurs vives, pièce unique faite à la main au Sénégal.',
             'price' => 12000, 'stock' => 30],

            ['cat' => 'Accessoires', 'name' => 'Bracelet Cuir Tressé Or',
             'desc' => 'Bracelet en cuir véritable tressé avec finitions dorées, fermoir magnétique, unisexe.',
             'price' => 8000, 'stock' => 45],

            ['cat' => 'Accessoires', 'name' => 'Turban Wax Femme',
             'desc' => 'Turban pré-noué en wax, différents motifs disponibles, prêt à porter en quelques secondes.',
             'price' => 6500, 'stock' => 50],

            ['cat' => 'Accessoires', 'name' => 'Boucles d\'Oreilles Coquillage',
             'desc' => 'Boucles d\'oreilles artisanales en coquillages naturels et perles, style balnéaire africain.',
             'price' => 5000, 'stock' => 40],

            ['cat' => 'Accessoires', 'name' => 'Ceinture Wax Large',
             'desc' => 'Ceinture large en tissu wax rembourré, boucle dorée, accessoire tendance pour sublimer vos tenues.',
             'price' => 9500, 'stock' => 25],

            ['cat' => 'Accessoires', 'name' => 'Chapeau Paille Tressé Artisan',
             'desc' => 'Chapeau de paille tressé à la main par des artisans sénégalais, protection UV naturelle.',
             'price' => 11000, 'stock' => 20],

            ['cat' => 'Accessoires', 'name' => 'Foulard Soie Wax Imprimé',
             'desc' => 'Foulard en soie naturelle avec imprimé wax, 90×90cm, polyvalent : cou, cheveux ou sac.',
             'price' => 14000, 'stock' => 18],

            ['cat' => 'Accessoires', 'name' => 'Montre Bois Ébène Africain',
             'desc' => 'Montre cadran rond en bois d\'ébène poli, bracelet cuir marron, mouvement japonais quartz.',
             'price' => 35000, 'stock' => 10],

            // ── Chaussures ─────────────────────────────────
            ['cat' => 'Chaussures', 'name' => 'Sandales Cuir Artisanales Dakar',
             'desc' => 'Sandales plates en cuir véritable teinté, lanières tressées, confortables et durables, fabriquées à Dakar.',
             'price' => 18000, 'stock' => 22],

            ['cat' => 'Chaussures', 'name' => 'Babouches Marocaines Cuir',
             'desc' => 'Babouches traditionnelles en cuir souple, broderies dorées sur le dessus, semelle cuir.',
             'price' => 15000, 'stock' => 30],

            ['cat' => 'Chaussures', 'name' => 'Sneakers Wax Femme',
             'desc' => 'Baskets mode en toile wax, semelle blanche caoutchouc, allure streetwear africaine.',
             'price' => 22000, 'stock' => 15],

            ['cat' => 'Chaussures', 'name' => 'Mules Plateforme Wax',
             'desc' => 'Mules à plateforme 5cm en bois naturel avec sangle wax, chic et confortables.',
             'price' => 19500, 'stock' => 12],

            ['cat' => 'Chaussures', 'name' => 'Derby Homme Cuir Sénégal',
             'desc' => 'Chaussures derby en cuir pleine fleur tannage végétal, fabriquées par des cordonniers sénégalais.',
             'price' => 45000, 'stock' => 8],

            ['cat' => 'Chaussures', 'name' => 'Tongs Perles Artisanales',
             'desc' => 'Tongs décorées de perles colorées, semelle mousse confortable, fait main au Sénégal.',
             'price' => 7500, 'stock' => 50],

            // ── Sacs & Bagages ─────────────────────────────
            ['cat' => 'Sacs & Bagages', 'name' => 'Sac Tote Wax Grand Format',
             'desc' => 'Grand tote bag en wax doublé coton, anses cuir renforcées, parfait pour le marché ou la plage.',
             'price' => 16000, 'stock' => 30],

            ['cat' => 'Sacs & Bagages', 'name' => 'Pochette Soirée Perles',
             'desc' => 'Pochette de soirée entièrement brodée de perles, fermoir magnétique doré, chaîne amovible.',
             'price' => 22000, 'stock' => 15],

            ['cat' => 'Sacs & Bagages', 'name' => 'Sac Bandoulière Cuir Naturel',
             'desc' => 'Sac à bandoulière en cuir naturel teinté à la main, compartiments pratiques, taille moyenne.',
             'price' => 38000, 'stock' => 10],

            ['cat' => 'Sacs & Bagages', 'name' => 'Panier Osier Tressé Coloré',
             'desc' => 'Panier en osier tressé par artisans africains, poignées en cuir, parfait été ou plage.',
             'price' => 12000, 'stock' => 20],

            ['cat' => 'Sacs & Bagages', 'name' => 'Sac Dos Wax Lycée',
             'desc' => 'Sac à dos en wax 20L, doublure imperméable, poche laptop 13", look étudiant tendance.',
             'price' => 24000, 'stock' => 18],

            ['cat' => 'Sacs & Bagages', 'name' => 'Valise Cabine Wax Edition',
             'desc' => 'Valise cabine rigide recouverte de tissu wax, roulettes silencieuses, serrure TSA intégrée.',
             'price' => 75000, 'stock' => 6],

            ['cat' => 'Sacs & Bagages', 'name' => 'Mini Sac Ceinture Wax',
             'desc' => 'Sac banane / ceinture en wax, 3 compartiments zippés, réglable, parfait pour sorties.',
             'price' => 9000, 'stock' => 35],

            ['cat' => 'Sacs & Bagages', 'name' => 'Clutch Bogolan Rectangulaire',
             'desc' => 'Clutch en bogolan authentique, format A5, fermeture éclair dorée, doublure satinée.',
             'price' => 14500, 'stock' => 12],
        ];

        foreach ($products as $data) {
            $category = Category::where('name', $data['cat'])->first();
            if (!$category) continue;

            $slug = Str::slug($data['name']) . '-' . rand(100, 999);

            $product = Product::create([
                'category_id' => $category->id,
                'name'        => $data['name'],
                'slug'        => $slug,
                'description' => $data['desc'],
                'price'       => $data['price'],
                'stock'       => $data['stock'],
                'is_active'   => true,
            ]);

            // Image principale (placeholder Unsplash mode)
            ProductImage::create([
    'product_id' => $product->id,
    'url'        => "https://picsum.photos/seed/prod{$product->id}a/400/400",
    'is_main'    => true,
]);

// Image secondaire
ProductImage::create([
    'product_id' => $product->id,
    'url'        => "https://picsum.photos/seed/prod{$product->id}b/400/400",
    'is_main'    => false,
]);
        }

        $this->command->info('✅ ' . count($products) . ' produits mode créés avec images.');
    }
}