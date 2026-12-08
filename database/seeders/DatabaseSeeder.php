<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchStock;
use App\Models\Category;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cabang1 = Branch::updateOrCreate(
            ['code' => 'CAB-01'],
            [
                'name' => 'Surabaya Motor Cabang 1',
                'contact_name' => 'Pemilik / Mas Omas',
                'address' => 'Jl. Gatot Subroto, Kel. Mautapaga, Kec. Ende Timur, Kabupaten Ende, NTT',
                'phone' => '082144780588',
                'is_active' => true,
            ]
        );

        $cabang2 = Branch::updateOrCreate(
            ['code' => 'CAB-02'],
            [
                'name' => 'Surabaya Motor Cabang 2',
                'contact_name' => 'Kepala Bengkel Cabang 2',
                'address' => 'Ende, Nusa Tenggara Timur',
                'phone' => '082144780588',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'branch_id' => $cabang1->id,
                'name' => 'Owner Surabaya Motor',
                'email' => 'admin@surabayamotor.local',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'staff'],
            [
                'branch_id' => $cabang1->id,
                'name' => 'Mas Omas (Kepala Teknik)',
                'email' => 'staff@surabayamotor.local',
                'password' => Hash::make('staff123'),
                'role' => 'staff',
            ]
        );

        $categoriesData = [
            ['name' => 'Oli', 'default_install_fee' => 3000],
            ['name' => 'Ban Dalam', 'default_install_fee' => 10000],
            ['name' => 'Kampas Belakang', 'default_install_fee' => 10000],
            ['name' => 'Kampas Depan', 'default_install_fee' => 10000],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'default_install_fee' => $cat['default_install_fee'],
                ]
            );
        }

        $items = [
            ['category' => 'Oli', 'sku' => 'SM-OLI-001', 'name' => 'Yamalube 0,8L', 'unit' => 'Botol', 'cost_price' => 58000, 'selling_price' => 67000, 'install_fee' => 3000, 'stock_1' => 24, 'stock_2' => 18, 'min_stock' => 6],
            ['category' => 'Oli', 'sku' => 'SM-OLI-002', 'name' => 'Yamalube 1 Liter', 'unit' => 'Botol', 'cost_price' => 72000, 'selling_price' => 82000, 'install_fee' => 3000, 'stock_1' => 20, 'stock_2' => 14, 'min_stock' => 5],
            ['category' => 'Oli', 'sku' => 'SM-OLI-003', 'name' => 'Yamalube Matic', 'unit' => 'Botol', 'cost_price' => 58000, 'selling_price' => 67000, 'install_fee' => 3000, 'stock_1' => 30, 'stock_2' => 20, 'min_stock' => 8],
            ['category' => 'Oli', 'sku' => 'SM-OLI-004', 'name' => 'MPX 1 0,8L', 'unit' => 'Botol', 'cost_price' => 72000, 'selling_price' => 82000, 'install_fee' => 3000, 'stock_1' => 18, 'stock_2' => 15, 'min_stock' => 5],
            ['category' => 'Oli', 'sku' => 'SM-OLI-005', 'name' => 'MPX 1 1 Liter', 'unit' => 'Botol', 'cost_price' => 95000, 'selling_price' => 107000, 'install_fee' => 3000, 'stock_1' => 14, 'stock_2' => 10, 'min_stock' => 4],
            ['category' => 'Oli', 'sku' => 'SM-OLI-006', 'name' => 'Federal 0,8L', 'unit' => 'Botol', 'cost_price' => 58000, 'selling_price' => 67000, 'install_fee' => 3000, 'stock_1' => 22, 'stock_2' => 16, 'min_stock' => 6],
            ['category' => 'Oli', 'sku' => 'SM-OLI-007', 'name' => 'Federal 1 Liter', 'unit' => 'Botol', 'cost_price' => 70000, 'selling_price' => 80000, 'install_fee' => 3000, 'stock_1' => 15, 'stock_2' => 12, 'min_stock' => 4],
            ['category' => 'Oli', 'sku' => 'SM-OLI-008', 'name' => 'Mesran 1L', 'unit' => 'Botol', 'cost_price' => 56000, 'selling_price' => 65000, 'install_fee' => 3000, 'stock_1' => 16, 'stock_2' => 12, 'min_stock' => 5],
            ['category' => 'Oli', 'sku' => 'SM-OLI-009', 'name' => 'Mesran 0,8L', 'unit' => 'Botol', 'cost_price' => 47000, 'selling_price' => 55000, 'install_fee' => 3000, 'stock_1' => 20, 'stock_2' => 14, 'min_stock' => 5],
            ['category' => 'Oli', 'sku' => 'SM-OLI-010', 'name' => 'Prima XP', 'unit' => 'Botol', 'cost_price' => 56000, 'selling_price' => 65000, 'install_fee' => 3000, 'stock_1' => 4, 'stock_2' => 15, 'min_stock' => 5],
            ['category' => 'Oli', 'sku' => 'SM-OLI-011', 'name' => 'Enduro Racing', 'unit' => 'Botol', 'cost_price' => 72000, 'selling_price' => 82000, 'install_fee' => 3000, 'stock_1' => 12, 'stock_2' => 10, 'min_stock' => 4],
            ['category' => 'Ban Dalam', 'sku' => 'SM-BAN-012', 'name' => 'Ban Dalam Aspira', 'unit' => 'Pcs', 'cost_price' => 32000, 'selling_price' => 40000, 'install_fee' => 10000, 'stock_1' => 25, 'stock_2' => 18, 'min_stock' => 8],
            ['category' => 'Ban Dalam', 'sku' => 'SM-BAN-013', 'name' => 'Ban Dalam IRC', 'unit' => 'Pcs', 'cost_price' => 37000, 'selling_price' => 45000, 'install_fee' => 10000, 'stock_1' => 5, 'stock_2' => 16, 'min_stock' => 8],
            ['category' => 'Kampas Belakang', 'sku' => 'SM-KMP-014', 'name' => 'Kampas Belakang Kinoyama (Yamaha)', 'unit' => 'Set', 'cost_price' => 31000, 'selling_price' => 40000, 'install_fee' => 10000, 'stock_1' => 12, 'stock_2' => 9, 'min_stock' => 4],
            ['category' => 'Kampas Belakang', 'sku' => 'SM-KMP-015', 'name' => 'Kampas Belakang Original YAMAHA', 'unit' => 'Set', 'cost_price' => 41000, 'selling_price' => 50000, 'install_fee' => 10000, 'stock_1' => 3, 'stock_2' => 11, 'min_stock' => 4],
            ['category' => 'Kampas Belakang', 'sku' => 'SM-KMP-016', 'name' => 'Kampas Belakang Kinoyama (Honda)', 'unit' => 'Set', 'cost_price' => 27000, 'selling_price' => 35000, 'install_fee' => 10000, 'stock_1' => 15, 'stock_2' => 10, 'min_stock' => 4],
            ['category' => 'Kampas Belakang', 'sku' => 'SM-KMP-017', 'name' => 'Kampas Belakang Original HONDA', 'unit' => 'Set', 'cost_price' => 31000, 'selling_price' => 40000, 'install_fee' => 10000, 'stock_1' => 10, 'stock_2' => 8, 'min_stock' => 4],
            ['category' => 'Kampas Depan', 'sku' => 'SM-KMP-018', 'name' => 'Kampas Depan Kinoyama (Semua Motor)', 'unit' => 'Set', 'cost_price' => 18000, 'selling_price' => 25000, 'install_fee' => 10000, 'stock_1' => 30, 'stock_2' => 22, 'min_stock' => 10],
        ];

        foreach ($items as $item) {
            $sparepart = Sparepart::updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'unit' => $item['unit'],
                    'cost_price' => $item['cost_price'],
                    'selling_price' => $item['selling_price'],
                    'install_fee' => $item['install_fee'],
                ]
            );

            BranchStock::updateOrCreate(
                ['branch_id' => $cabang1->id, 'sparepart_id' => $sparepart->id],
                ['stock' => $item['stock_1'], 'min_stock' => $item['min_stock']]
            );

            BranchStock::updateOrCreate(
                ['branch_id' => $cabang2->id, 'sparepart_id' => $sparepart->id],
                ['stock' => $item['stock_2'], 'min_stock' => $item['min_stock']]
            );
        }
    }
}