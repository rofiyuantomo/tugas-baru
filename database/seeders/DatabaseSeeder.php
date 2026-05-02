<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Tenongan',
            'email' => 'admin@tenongan.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Merapi No.31, Pondang, Banaran, Kec. Grogol, Kabupaten Sukoharjo',
        ]);

        // Penitip
        $penitip1 = User::create([
            'name' => 'Bu Sari',
            'email' => 'sari@tenongan.com',
            'password' => Hash::make('password'),
            'role' => 'penitip',
            'phone' => '081234567891',
            'address' => 'Jl. Lawu No.5, Sukoharjo',
        ]);

        $penitip2 = User::create([
            'name' => 'Pak Joko',
            'email' => 'joko@tenongan.com',
            'password' => Hash::make('password'),
            'role' => 'penitip',
            'phone' => '081234567892',
            'address' => 'Jl. Slamet Riyadi No.10, Solo',
        ]);

        // Customer
        User::create([
            'name' => 'Rina Wati',
            'email' => 'rina@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081234567893',
            'address' => 'Jl. Kartini No.15, Sukoharjo',
        ]);

        // Categories
        $categories = [
            ['name' => 'Kue Basah', 'slug' => 'kue-basah', 'description' => 'Aneka kue basah tradisional'],
            ['name' => 'Kue Kering', 'slug' => 'kue-kering', 'description' => 'Aneka kue kering renyah'],
            ['name' => 'Jajanan Pasar', 'slug' => 'jajanan-pasar', 'description' => 'Jajanan pasar tradisional'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'description' => 'Minuman tradisional segar'],
            ['name' => 'Gorengan', 'slug' => 'gorengan', 'description' => 'Aneka gorengan gurih'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Products
        $products = [
            ['name' => 'Klepon', 'price' => 2000, 'stock' => 50, 'category_id' => 1, 'penitip_id' => $penitip1->id, 'description' => 'Klepon isi gula merah dengan taburan kelapa parut segar'],
            ['name' => 'Getuk Lindri', 'price' => 3000, 'stock' => 30, 'category_id' => 1, 'penitip_id' => $penitip1->id, 'description' => 'Getuk lindri dari singkong pilihan, lembut dan manis'],
            ['name' => 'Lemper Ayam', 'price' => 3500, 'stock' => 40, 'category_id' => 3, 'penitip_id' => $penitip1->id, 'description' => 'Lemper isi ayam suwir berbumbu, dibungkus daun pisang'],
            ['name' => 'Onde-Onde', 'price' => 2500, 'stock' => 35, 'category_id' => 3, 'penitip_id' => $penitip2->id, 'description' => 'Onde-onde isi kacang hijau, renyah di luar lembut di dalam'],
            ['name' => 'Risoles Mayo', 'price' => 4000, 'stock' => 25, 'category_id' => 5, 'penitip_id' => $penitip2->id, 'description' => 'Risoles isi mayo, sayuran, dan telur'],
            ['name' => 'Pisang Goreng', 'price' => 2000, 'stock' => 45, 'category_id' => 5, 'penitip_id' => $penitip2->id, 'description' => 'Pisang goreng tepung crispy renyah'],
            ['name' => 'Es Dawet', 'price' => 5000, 'stock' => 20, 'category_id' => 4, 'penitip_id' => $penitip1->id, 'description' => 'Es dawet segar dengan santan dan gula merah cair'],
            ['name' => 'Nagasari', 'price' => 2500, 'stock' => 30, 'category_id' => 1, 'penitip_id' => $penitip2->id, 'description' => 'Nagasari isi pisang raja, dibungkus daun pisang'],
            ['name' => 'Bakwan Sayur', 'price' => 1500, 'stock' => 50, 'category_id' => 5, 'penitip_id' => $penitip1->id, 'description' => 'Bakwan sayur renyah dengan bumbu yang pas'],
            ['name' => 'Putu Ayu', 'price' => 2000, 'stock' => 40, 'category_id' => 1, 'penitip_id' => $penitip2->id, 'description' => 'Kue putu ayu pandan dengan parutan kelapa'],
        ];

        foreach ($products as $product) {
            Product::create(array_merge($product, [
                'slug' => Str::slug($product['name']) . '-' . Str::random(5),
                'initial_stock' => $product['stock'],
                'status' => 'active',
                'commission_rate' => 10.00,
            ]));
        }
    }
}
