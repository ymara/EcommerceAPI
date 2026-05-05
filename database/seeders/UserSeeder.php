<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Compte Admin ───────────────────────────────────
        $admin = User::create([
            'name'     => 'Admin MyShop',
            'email'    => 'admin@myshop.sn',
            'password' => Hash::make('Admin@2024!'),
            'role'     => 'admin',
            'email_verified_at' => now(),
        ]);

        Address::create([
            'user_id'    => $admin->id,
            'label'      => 'Bureau',
            'street'     => 'Rue 10 Angle 22, Mermoz',
            'city'       => 'Dakar',
            'country'    => 'Sénégal',
            'is_default' => true,
        ]);

        // ── Clients sénégalais ─────────────────────────────
        $clients = [
            ['name' => 'Amadou Diallo',     'email' => 'amadou.diallo@gmail.com',    'city' => 'Dakar',       'street' => 'Cité Keur Gorgui, Villa 12'],
            ['name' => 'Fatou Mbaye',       'email' => 'fatou.mbaye@outlook.com',    'city' => 'Dakar',       'street' => 'Almadies, Rue des Jasmins'],
            ['name' => 'Moussa Sarr',       'email' => 'moussa.sarr@gmail.com',      'city' => 'Thiès',       'street' => 'Quartier Médina, Avenue 3'],
            ['name' => 'Aïcha Ndiaye',      'email' => 'aicha.ndiaye@yahoo.fr',      'city' => 'Dakar',       'street' => 'Plateau, Rue Carnot 45'],
            ['name' => 'Ibrahima Sow',      'email' => 'ibrahima.sow@gmail.com',     'city' => 'Saint-Louis', 'street' => 'Sor, Rue 12 Bis'],
            ['name' => 'Mariama Balde',     'email' => 'mariama.balde@gmail.com',    'city' => 'Ziguinchor',  'street' => 'Quartier Boucotte, N°34'],
            ['name' => 'Ousmane Diouf',     'email' => 'ousmane.diouf@hotmail.com',  'city' => 'Dakar',       'street' => 'Parcelles Assainies, U15'],
            ['name' => 'Rokhaya Fall',      'email' => 'rokhaya.fall@gmail.com',     'city' => 'Dakar',       'street' => 'Point E, Rue 17'],
            ['name' => 'Cheikh Gaye',       'email' => 'cheikh.gaye@gmail.com',      'city' => 'Kaolack',     'street' => 'Médina Baye, Avenue 8'],
            ['name' => 'Ndéye Diop',        'email' => 'ndeye.diop@gmail.com',       'city' => 'Dakar',       'street' => 'Fann Résidence, Villa 5'],
            ['name' => 'Lamine Konaté',     'email' => 'lamine.konate@gmail.com',    'city' => 'Dakar',       'street' => 'Sicap Foire, Apt 3B'],
            ['name' => 'Seynabou Thiaw',    'email' => 'seynabou.thiaw@yahoo.fr',    'city' => 'Rufisque',    'street' => 'Colobane, Rue 5'],
            ['name' => 'Abdoulaye Kane',    'email' => 'abdoulaye.kane@gmail.com',   'city' => 'Dakar',       'street' => 'Mermoz, Villa 88'],
            ['name' => 'Khady Traoré',      'email' => 'khady.traore@gmail.com',     'city' => 'Touba',       'street' => 'Ndamatou, Rue des Pèlerins'],
            ['name' => 'Pape Niang',        'email' => 'pape.niang@outlook.com',     'city' => 'Dakar',       'street' => 'Yoff, Route de la Mosquée'],
            ['name' => 'Astou Cissé',       'email' => 'astou.cisse@gmail.com',      'city' => 'Louga',       'street' => 'Quartier Nord, Avenue 2'],
            ['name' => 'Mamadou Sy',        'email' => 'mamadou.sy@gmail.com',       'city' => 'Dakar',       'street' => 'Grand Yoff, Cité Soprim'],
            ['name' => 'Binta Camara',      'email' => 'binta.camara@yahoo.fr',      'city' => 'Dakar',       'street' => 'Liberté 6, Apt 12A'],
            ['name' => 'El Hadji Ba',       'email' => 'elhadji.ba@gmail.com',       'city' => 'Tambacounda', 'street' => 'Quartier Abattoir, N°7'],
            ['name' => 'Ngoné Sall',        'email' => 'ngone.sall@gmail.com',       'city' => 'Dakar',       'street' => 'Ouakam, Rue des Baobabs'],
            ['name' => 'Samba Diakhaby',    'email' => 'samba.diakhaby@gmail.com',   'city' => 'Ziguinchor',  'street' => 'Lyndiane, Rue 4'],
            ['name' => 'Adja Touré',        'email' => 'adja.toure@hotmail.fr',      'city' => 'Dakar',       'street' => 'Sacré-Cœur 3, Villa 22'],
            ['name' => 'Birame Diagne',     'email' => 'birame.diagne@gmail.com',    'city' => 'Mbour',       'street' => 'Thiawlène, Rue Principale'],
            ['name' => 'Coumba Wane',       'email' => 'coumba.wane@gmail.com',      'city' => 'Dakar',       'street' => 'HLM Grand Médine, Apt 2'],
            ['name' => 'Alioune Badara Faye','email'=> 'alioune.faye@gmail.com',     'city' => 'Diourbel',    'street' => 'Quartier Escale, N°15'],
        ];

        foreach ($clients as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('Password@123'),
                'role'     => 'customer',
                'email_verified_at' => now(),
            ]);

            Address::create([
                'user_id'    => $user->id,
                'label'      => 'Domicile',
                'street'     => $data['street'],
                'city'       => $data['city'],
                'country'    => 'Sénégal',
                'is_default' => true,
            ]);
        }

        $this->command->info('✅ 1 admin + 25 clients créés.');
        $this->command->info('   Admin → admin@myshop.sn / Admin@2024!');
        $this->command->info('   Clients → Password@123');
    }
}