<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $suppliers = [
            ['name' => 'Samsung Global', 'contact_info' => 'sales@samsung.com / 0123-456789', 'address' => 'Seoul, South Korea'],
            ['name' => 'Nestle Food Group', 'contact_info' => 'orders@nestle.com / 0222-333444', 'address' => 'Vevey, Switzerland'],
            ['name' => 'Unilever Distribution', 'contact_info' => 'distro@unilever.com / 0555-666777', 'address' => 'London, UK'],
            ['name' => 'LG Electronics', 'contact_info' => 'service@lg.com / 0888-999000', 'address' => 'Seoul, South Korea']
        ];

        foreach ($suppliers as $supplier) {
            Supplier::updateOrCreate(['name' => $supplier['name']], $supplier);
        }
    }
}
