<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Clients ──────────────────────────────────────────────
        $client1 = Client::create([
            'name'    => 'Boutique Style',
            'email'   => 'contact@boutiquestyle.ma',
            'phone'   => '0612345678',
            'address' => 'Casablanca, Maroc',
        ]);

        $client2 = Client::create([
            'name'    => 'Fashion Store',
            'email'   => 'info@fashionstore.ma',
            'phone'   => '0698765432',
            'address' => 'Rabat, Maroc',
        ]);

        // ── Products (180 DHS chacun) ─────────────────────────────
        $p1 = Product::create([
            'name'        => 'T-shirt Sweet Mama — Blanc',
            'description' => 'T-shirt oversize premium CHAD PRID, design exclusif "Sweet Mama". Sérigraphie artistique africaine, logo CP brodé. Coton 100% premium.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p2 = Product::create([
            'name'        => 'T-shirt Classic Logo — Noir',
            'description' => 'T-shirt oversize CHAD PRID logo classique noir. Design épuré, logo CP argenté brodé sur la poitrine. Coton premium.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p3 = Product::create([
            'name'        => 'Polo Chad Prid — Vert Lime',
            'description' => 'Polo streetwear CHAD PRID coloris vert lime. Logo CP brodé sur la poitrine. Tissu piqué premium, coupe moderne.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p4 = Product::create([
            'name'        => 'T-shirt Camo Raglan — Blanc',
            'description' => 'T-shirt raglan CHAD PRID manches camouflage, corps blanc. Logo CP centré. Édition limitée streetwear.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p5 = Product::create([
            'name'        => 'T-shirt Classic Logo — Bleu Ciel',
            'description' => 'T-shirt oversize CHAD PRID coloris bleu ciel. Logo CP brodé sur la poitrine. Coton premium, coupe streetwear.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p6 = Product::create([
            'name'        => 'Polo Chad Prid — Blanc',
            'description' => 'Polo premium CHAD PRID coloris blanc. Logo CP brodé. Tissu piqué haute qualité, coupe moderne streetwear.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p7 = Product::create([
            'name'        => 'T-shirt Sweet Mama — Blanc (Mockup)',
            'description' => 'T-shirt CHAD PRID design "Sweet Mama" — illustration africaine exclusive. Logo CP brodé. Édition collector.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p8 = Product::create([
            'name'        => 'Hoodie African Pride — Noir',
            'description' => 'Hoodie CHAD PRID design "African Pride". Illustration reine africaine exclusive. Logo CP brodé. Coton molletonné premium.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p9 = Product::create([
            'name'        => 'T-shirt Don For Kwat — Noir',
            'description' => 'T-shirt CHAD PRID design "Don For Kwat — Roi Sans Couronne". Illustration exclusive. Logo CP brodé.',
            'price'       => 180.00,
            'image'       => null,
        ]);
        $p10 = Product::create([
            'name'        => 'T-shirt Camo Raglan — Blanc (Mockup)',
            'description' => 'T-shirt raglan CHAD PRID manches camouflage. Logo CP centré grande taille. Édition limitée.',
            'price'       => 180.00,
            'image'       => null,
        ]);

        // ── Invoices ──────────────────────────────────────────────
        $invoice1 = Invoice::create([
            'client_id'      => $client1->id,
            'invoice_number' => 'CHAD-2025-001',
            'date'           => '2025-01-15',
            'tva_rate'       => 20,
        ]);
        $invoice1->products()->attach($p1->id, ['quantity' => 2, 'unit_price' => 180]);
        $invoice1->products()->attach($p3->id, ['quantity' => 1, 'unit_price' => 180]);

        $invoice2 = Invoice::create([
            'client_id'      => $client2->id,
            'invoice_number' => 'CHAD-2025-002',
            'date'           => '2025-01-20',
            'tva_rate'       => 20,
        ]);
        $invoice2->products()->attach($p2->id, ['quantity' => 1, 'unit_price' => 180]);
        $invoice2->products()->attach($p5->id, ['quantity' => 2, 'unit_price' => 180]);
    }
}
