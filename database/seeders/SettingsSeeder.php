<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'shop_name' => 'ShopPro',
            'shop_email' => 'support@shoppro.com',
            'shop_phone' => '+62 812-3456-7890',
            'shop_address' => 'Jl. Sudirman No. 123, Jakarta, Indonesia',
            'tax_rate' => '8', // 8%
            'shipping_fee' => '0', // Free shipping
        ];

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }
    }
}
