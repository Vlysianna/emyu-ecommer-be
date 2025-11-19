<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed categories
    $cat1 = \App\Models\Category::create(['id' => (string)Str::uuid(), 'name' => 'T-Shirt']);
    $cat2 = \App\Models\Category::create(['id' => (string)Str::uuid(), 'name' => 'Hoodie']);

        // Seed products
        $prod1 = \App\Models\Product::create([
            'id' => (string)Str::uuid(),
            'name' => 'Kaos Custom',
            'description' => 'Kaos custom keren',
            'price' => 100000,
            'category_id' => $cat1->id,
            'is_customizable' => true
        ]);
        $prod2 = \App\Models\Product::create([
            'id' => (string)Str::uuid(),
            'name' => 'Hoodie Polos',
            'description' => 'Hoodie polos tebal',
            'price' => 200000,
            'category_id' => $cat2->id,
            'is_customizable' => false
        ]);

        // Seed product images
        \App\Models\ProductImage::create([
            'id' => (string)Str::uuid(),
            'product_id' => $prod1->id,
            'image_url' => 'https://example.com/kaos.jpg'
        ]);

        // Seed product variants
        $variant1 = \App\Models\ProductVariant::create([
            'id' => (string)Str::uuid(),
            'product_id' => $prod1->id,
            'size' => 'M',
            'stock' => 10
        ]);

        // Seed user
        $admin = \App\Models\User::create([
            'id' => (string)Str::uuid(),
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password_hash' => Hash::make('admin123'),
            'phone' => '08111111111'
        ]);

        $user = \App\Models\User::create([
            'id' => (string)Str::uuid(),
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'user',
            'password_hash' => Hash::make('password'),
            'phone' => '08123456789'
        ]);

        // Seed cart
        $cart = \App\Models\Cart::create([
            'id' => (string)Str::uuid(),
            'user_id' => $user->id
        ]);

        // Seed cart item
        \App\Models\CartItem::create([
            'id' => (string)Str::uuid(),
            'cart_id' => $cart->id,
            'product_variant_id' => $variant1->id,
            'quantity' => 2
        ]);

        // Seed shipping address
        $address = \App\Models\ShippingAddress::create([
            'id' => (string)Str::uuid(),
            'user_id' => $user->id,
            'receiver_name' => 'Test User',
            'phone' => '08123456789',
            'address' => 'Jl. Contoh No. 1',
            'city' => 'Jakarta',
            'postal_code' => '12345'
        ]);

        // Seed order
        $order = \App\Models\Order::create([
            'id' => (string)Str::uuid(),
            'user_id' => $user->id,
            'order_number' => 'ORD123456',
            'total_amount' => 200000,
            'shipping_cost' => 10000,
            'status' => 'pending',
            'payment_method' => 'qris',
            'shipping_address_id' => $address->id
        ]);

        // Seed order item
        \App\Models\OrderItem::create([
            'id' => (string)Str::uuid(),
            'order_id' => $order->id,
            'product_variant_id' => $variant1->id,
            'price' => 100000,
            'quantity' => 2
        ]);

        // Seed payment
        \App\Models\Payment::create([
            'id' => (string)Str::uuid(),
            'order_id' => $order->id,
            'payment_status' => 'unpaid',
            'payment_code' => 'PAY123456',
            'paid_at' => null
        ]);

        // Seed review
        \App\Models\Review::create([
            'id' => (string)Str::uuid(),
            'user_id' => $user->id,
            'product_id' => $prod1->id,
            'rating' => 5,
            'comment' => 'Produk bagus!'
        ]);
    }
}
