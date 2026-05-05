<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->get();
        $products  = Product::where('is_active', true)->get();

        $statuses = ['pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled'];
        $weights  = [5, 30, 15, 20, 25, 5]; // % de probabilité par statut

        $orders = [
            // Commandes récentes livrées
            ['customer' => 'Fatou Mbaye',       'items' => [['Boubou Femme Brodé Or', 1], ['Turban Wax Femme', 2]],               'status' => 'delivered', 'days' => 20],
            ['customer' => 'Aïcha Ndiaye',      'items' => [['Robe Wax Ankara Élégante', 1], ['Collier Perles Wax Multicolore', 1]], 'status' => 'delivered', 'days' => 18],
            ['customer' => 'Rokhaya Fall',       'items' => [['Kaftan Femme Tie-Dye', 1], ['Boucles d\'Oreilles Coquillage', 2]], 'status' => 'delivered', 'days' => 15],
            ['customer' => 'Ndéye Diop',         'items' => [['Ensemble Jupe-Top Bogolan', 1], ['Sandales Cuir Artisanales Dakar', 1]], 'status' => 'delivered', 'days' => 14],
            ['customer' => 'Adja Touré',         'items' => [['Sac Bandoulière Cuir Naturel', 1], ['Foulard Soie Wax Imprimé', 1]], 'status' => 'delivered', 'days' => 12],

            // Commandes expédiées
            ['customer' => 'Amadou Diallo',      'items' => [['Grand Boubou Homme Bazin', 1], ['Babouches Marocaines Cuir', 1]],   'status' => 'shipped',   'days' => 5],
            ['customer' => 'Seynabou Thiaw',     'items' => [['Robe Soirée Wax Imprimé', 1], ['Pochette Soirée Perles', 1]],       'status' => 'shipped',   'days' => 4],
            ['customer' => 'Khady Traoré',       'items' => [['Ensemble Dashiki Premium', 1], ['Derby Homme Cuir Sénégal', 1]],    'status' => 'shipped',   'days' => 3],
            ['customer' => 'Coumba Wane',        'items' => [['Montre Bois Ébène Africain', 1], ['Bracelet Cuir Tressé Or', 2]],   'status' => 'shipped',   'days' => 2],

            // Commandes en traitement
            ['customer' => 'Mariama Balde',      'items' => [['Kaftan Femme Tie-Dye', 2], ['Ceinture Wax Large', 1]],             'status' => 'processing','days' => 2],
            ['customer' => 'Pape Niang',         'items' => [['Chemise Wax Homme Col Mao', 2], ['Pantalon Wax Homme Slim', 1]],   'status' => 'processing','days' => 1],
            ['customer' => 'Astou Cissé',        'items' => [['Sac Tote Wax Grand Format', 1], ['Turban Wax Femme', 1]],          'status' => 'processing','days' => 1],

            // Commandes payées
            ['customer' => 'Moussa Sarr',        'items' => [['Agbada 3 Pièces Brodé', 1]],                                       'status' => 'paid',      'days' => 1],
            ['customer' => 'Ibrahima Sow',       'items' => [['Veste Kente Homme', 1], ['Chapeau Paille Tressé Artisan', 1]],     'status' => 'paid',      'days' => 1],
            ['customer' => 'Binta Camara',       'items' => [['Robe Courte Wax Patchwork', 1], ['Mules Plateforme Wax', 1]],      'status' => 'paid',      'days' => 1],
            ['customer' => 'Ngoné Sall',         'items' => [['Mini Sac Ceinture Wax', 2], ['Tongs Perles Artisanales', 1]],      'status' => 'paid',      'days' => 0],
            ['customer' => 'Samba Diakhaby',     'items' => [['Valise Cabine Wax Edition', 1]],                                   'status' => 'paid',      'days' => 0],

            // Commandes en attente
            ['customer' => 'Ousmane Diouf',      'items' => [['Combinaison Pantalon Wax', 1], ['Sneakers Wax Femme', 1]],         'status' => 'pending',   'days' => 0],
            ['customer' => 'Lamine Konaté',      'items' => [['T-shirt Africain Bogolan', 3], ['Panier Osier Tressé Coloré', 1]], 'status' => 'pending',   'days' => 0],
            ['customer' => 'Abdoulaye Kane',     'items' => [['Blouse Brodée Percale', 2]],                                       'status' => 'pending',   'days' => 0],
            ['customer' => 'El Hadji Ba',        'items' => [['Sac Dos Wax Lycée', 1], ['Clutch Bogolan Rectangulaire', 1]],      'status' => 'pending',   'days' => 0],

            // Commandes annulées
            ['customer' => 'Birame Diagne',      'items' => [['Robe Wax Ankara Élégante', 1]],                                    'status' => 'cancelled', 'days' => 10],
            ['customer' => 'Alioune Badara Faye','items' => [['Grand Boubou Homme Bazin', 1], ['Babouches Marocaines Cuir', 1]], 'status' => 'cancelled', 'days' => 8],

            // Commandes supplémentaires variées
            ['customer' => 'Cheikh Gaye',        'items' => [['Boubou Femme Brodé Or', 1], ['Collier Perles Wax Multicolore', 2]], 'status' => 'delivered', 'days' => 30],
            ['customer' => 'Mamadou Sy',         'items' => [['Ensemble Dashiki Premium', 1], ['Chapeau Paille Tressé Artisan', 1]], 'status' => 'delivered','days' => 25],
            ['customer' => 'Fatou Mbaye',        'items' => [['Pochette Soirée Perles', 1], ['Foulard Soie Wax Imprimé', 2]],    'status' => 'shipped',   'days' => 6],
            ['customer' => 'Aïcha Ndiaye',       'items' => [['Sac Bandoulière Cuir Naturel', 1]],                               'status' => 'paid',      'days' => 1],
            ['customer' => 'Rokhaya Fall',       'items' => [['Derby Homme Cuir Sénégal', 1], ['Ceinture Wax Large', 1]],        'status' => 'processing','days' => 2],
            ['customer' => 'Ndéye Diop',         'items' => [['Valise Cabine Wax Edition', 1], ['Mini Sac Ceinture Wax', 1]],    'status' => 'delivered', 'days' => 40],
            ['customer' => 'Ousmane Diouf',      'items' => [['Montre Bois Ébène Africain', 1], ['Bracelet Cuir Tressé Or', 1]],'status' => 'shipped',   'days' => 3],
            ['customer' => 'Pape Niang',         'items' => [['Agbada 3 Pièces Brodé', 1]],                                      'status' => 'delivered', 'days' => 45],
        ];

        $paymentStatuses = [
            'pending'    => 'pending',
            'paid'       => 'succeeded',
            'processing' => 'succeeded',
            'shipped'    => 'succeeded',
            'delivered'  => 'succeeded',
            'cancelled'  => 'failed',
        ];

        foreach ($orders as $orderData) {
            $customer = User::where('name', $orderData['customer'])->first();
            if (!$customer) continue;

            $address = $customer->addresses()->first();
            $shippingAddr = $address
                ? "{$address->street}, {$address->city}, {$address->country}"
                : 'Dakar, Sénégal';

            // Calculer le total
            $total     = 0;
            $itemsData = [];

            foreach ($orderData['items'] as [$productName, $quantity]) {
                $product = Product::where('name', 'like', "%{$productName}%")->first();
                if (!$product) continue;

                $total += $product->price * $quantity;
                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity'   => $quantity,
                    'unit_price' => $product->price,
                ];
            }

            if (empty($itemsData)) continue;

            $createdAt = now()->subDays($orderData['days'])->subHours(rand(0, 12));

            $order = Order::create([
                'user_id'          => $customer->id,
                'status'           => $orderData['status'],
                'total_amount'     => $total,
                'shipping_address' => $shippingAddr,
                'created_at'       => $createdAt,
                'updated_at'       => $createdAt,
            ]);

            foreach ($itemsData as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity'   => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'created_at' => $createdAt,
                ]);
            }

            // Créer le paiement
            $payStatus = $paymentStatuses[$orderData['status']];
            Payment::create([
                'order_id'                 => $order->id,
                'stripe_payment_intent_id' => $payStatus === 'succeeded'
                    ? 'pi_' . strtolower(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 24))
                    : null,
                'status'     => $payStatus,
                'amount'     => $total,
                'currency'   => 'xof',
                'created_at' => $createdAt,
            ]);
        }

        $count = count($orders);
        $this->command->info("✅ {$count} commandes créées avec articles et paiements.");
    }
}