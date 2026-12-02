<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // ================= 1. KATEGORI OLI (Ongkos Pasang Rp 3.000) =================
            ['sku' => 'OLI-001', 'name' => 'Yamalube 0,8L', 'category' => 'Oli', 'retail_price' => 67000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-002', 'name' => 'Yamalube 1 Liter', 'category' => 'Oli', 'retail_price' => 82000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-003', 'name' => 'Yamalube Matic', 'category' => 'Oli', 'retail_price' => 67000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-004', 'name' => 'MPX 1 0,8L', 'category' => 'Oli', 'retail_price' => 82000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-005', 'name' => 'MPX 1 1 Liter', 'category' => 'Oli', 'retail_price' => 107000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-006', 'name' => 'Federal 0,8L', 'category' => 'Oli', 'retail_price' => 67000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-007', 'name' => 'Federal 1 Liter', 'category' => 'Oli', 'retail_price' => 80000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-008', 'name' => 'Mesran 1L', 'category' => 'Oli', 'retail_price' => 65000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-009', 'name' => 'Mesran 0,8L', 'category' => 'Oli', 'retail_price' => 55000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-010', 'name' => 'Prima XP', 'category' => 'Oli', 'retail_price' => 65000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],
            ['sku' => 'OLI-011', 'name' => 'Enduro Racing', 'category' => 'Oli', 'retail_price' => 82000, 'install_fee' => 3000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Botol'],

            // ================= 2. KATEGORI BAN DALAM (Ongkos Pasang Rp 10.000) =================
            ['sku' => 'BAN-001', 'name' => 'Ban Dalam Aspira', 'category' => 'Ban Dalam', 'retail_price' => 40000, 'install_fee' => 10000, 'max_install_fee' => null, 'stock' => 15, 'unit' => 'Pcs'],
            ['sku' => 'BAN-002', 'name' => 'Ban Dalam IRC', 'category' => 'Ban Dalam', 'retail_price' => 45000, 'install_fee' => 10000, 'max_install_fee' => null, 'stock' => 15, 'unit' => 'Pcs'],

            // ================= 3. KATEGORI KAMPAS BELAKANG (Ongkos Rp 10.000 - Rp 15.000) =================
            ['sku' => 'KMB-001', 'name' => 'Kampas Belakang Kinoyama (Yamaha)', 'category' => 'Kampas Belakang', 'retail_price' => 40000, 'install_fee' => 10000, 'max_install_fee' => 15000, 'stock' => 15, 'unit' => 'Set'],
            ['sku' => 'KMB-002', 'name' => 'Kampas Belakang Original Yamaha', 'category' => 'Kampas Belakang', 'retail_price' => 50000, 'install_fee' => 10000, 'max_install_fee' => 15000, 'stock' => 15, 'unit' => 'Set'],
            ['sku' => 'KMB-003', 'name' => 'Kampas Belakang Kinoyama (Honda)', 'category' => 'Kampas Belakang', 'retail_price' => 35000, 'install_fee' => 10000, 'max_install_fee' => 15000, 'stock' => 15, 'unit' => 'Set'],
            ['sku' => 'KMB-004', 'name' => 'Kampas Belakang Original Honda', 'category' => 'Kampas Belakang', 'retail_price' => 40000, 'install_fee' => 10000, 'max_install_fee' => 15000, 'stock' => 15, 'unit' => 'Set'],

            // ================= 4. KATEGORI KAMPAS DEPAN (Ongkos Pasang Rp 10.000) =================
            ['sku' => 'KMD-001', 'name' => 'Kampas Depan Kinoyama (Semua Motor)', 'category' => 'Kampas Depan', 'retail_price' => 25000, 'install_fee' => 10000, 'max_install_fee' => null, 'stock' => 20, 'unit' => 'Set'],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, [
                    'cost_price' => 0,
                    'wholesale_price' => $item['retail_price'],
                    'min_stock' => 5,
                ])
            );
        }
    }
}