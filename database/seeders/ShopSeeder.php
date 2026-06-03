<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shop;
use App\Models\Product;
use App\Models\Payment;

class ShopSeeder extends Seeder
{
    public function run()
    {
        $shops = [
            [
                'name' => 'City Center Mart',
                'mobile' => '0311-2223334',
                'address' => 'Mall Road, City Center',
                'balance' => 450.00
            ],
            [
                'name' => 'Quick Buy Pharmacy',
                'mobile' => '0322-9998887',
                'address' => 'Street 12, West View',
                'balance' => 0.00
            ],
            [
                'name' => 'Metro Grocery Store',
                'mobile' => '0300-1112223',
                'address' => 'Near Central Park',
                'balance' => 1200.00
            ]
        ];

        foreach ($shops as $shopData) {
            $shop = Shop::create($shopData);

            // Add some distribution data
            $product = Product::inRandomOrder()->first();
            if ($product) {
                $shop->products()->attach($product->id, [
                    'previous_bill' => 0,
                    'new_bill' => 250,
                    'total_amount' => 250,
                    'supplied_at' => now()->subDays(5)
                ]);
            }

            // Record some payments if they have higher balance
            if ($shop->balance > 0) {
                Payment::create([
                    'shop_id' => $shop->id,
                    'amount' => 150,
                    'type' => 'paid',
                    'payment_date' => now()->subDays(2),
                    'running_balance' => $shop->balance
                ]);
            }
        }
    }
}
