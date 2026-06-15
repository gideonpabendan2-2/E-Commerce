<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CustomersAndOrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Create mock customer users
        $customers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@gmail.com',
                'password' => bcrypt('user123'),
                'role' => 'user',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'password' => bcrypt('user123'),
                'role' => 'user',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti@yahoo.com',
                'password' => bcrypt('user123'),
                'role' => 'user',
            ],
        ];

        foreach ($customers as $c) {
            User::firstOrCreate(['email' => $c['email']], $c);
        }

        // 2. Create mock orders
        $products = Product::where('is_active', true)->take(3)->get();
        if ($products->isEmpty()) {
            return;
        }

        $orderData = [
            [
                'customer_name' => 'Budi Santoso',
                'customer_email' => 'budi@gmail.com',
                'customer_phone' => '08123456789',
                'shipping_address' => 'Jl. Merdeka No. 45, Jakarta Pusat',
                'payment_method' => 'bank_transfer',
                'status' => 'pending',
                'items' => [
                    ['product' => $products[0], 'qty' => 1],
                ]
            ],
            [
                'customer_name' => 'Jane Smith',
                'customer_email' => 'jane.smith@example.com',
                'customer_phone' => '08987654321',
                'shipping_address' => 'Sudirman Apartments, Tower B Floor 12, Jakarta Selatan',
                'payment_method' => 'credit_card',
                'status' => 'processing',
                'items' => [
                    ['product' => $products[0], 'qty' => 1],
                    ['product' => $products[1] ?? $products[0], 'qty' => 2],
                ]
            ],
            [
                'customer_name' => 'Siti Aminah',
                'customer_email' => 'siti@yahoo.com',
                'customer_phone' => '085678901234',
                'shipping_address' => 'Perumahan Indah, Blok C2 No. 8, Tangerang',
                'payment_method' => 'cod',
                'status' => 'completed',
                'items' => [
                    ['product' => $products[2] ?? $products[0], 'qty' => 1],
                ]
            ]
        ];

        foreach ($orderData as $index => $data) {
            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $subtotal += $item['product']->price * $item['qty'];
            }
            
            $tax = $subtotal * 0.08;
            $shipping = 0.00;
            $total = $subtotal + $tax + $shipping;

            $order = Order::create([
                'order_number' => 'ORD-' . date('Ymd') . '-' . rand(1000, 9999),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'shipping_address' => $data['shipping_address'],
                'payment_method' => $data['payment_method'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_fee' => $shipping,
                'total_amount' => $total,
                'status' => $data['status'],
                'created_at' => now()->subDays(3 - $index),
            ]);

            foreach ($data['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['qty'],
                    'price' => $item['product']->price,
                ]);
            }
        }
    }
}
