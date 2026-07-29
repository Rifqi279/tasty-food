<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'nama' => 'Nasi Goreng Spesial',
                'deskripsi' => 'Nasi goreng dengan perpaduan bumbu khas Tasty Food, dilengkapi dengan topping pilihan yang membuat cita rasanya semakin istimewa.',
                'gambar' => 'menu (1).avif',
            ],
            [
                'nama' => 'Ayam Crispy Premium',
                'deskripsi' => 'Ayam renyah dengan tekstur crispy di luar dan lembut di dalam, disajikan dengan saus pilihan.',
                'gambar' => 'menu (2).avif',
            ],
            [
                'nama' => 'Pasta Carbonara',
                'deskripsi' => 'Pasta creamy dengan rasa gurih yang dibuat menggunakan bahan berkualitas untuk pengalaman makan yang nikmat.',
                'gambar' => 'menu (3).avif',
            ],
            [
                'nama' => 'Steak Daging Pilihan',
                'deskripsi' => 'Potongan daging pilihan yang dimasak dengan teknik terbaik dan disajikan bersama pelengkap spesial.',
                'gambar' => 'menu (4).avif',
            ],
            [
                'nama' => 'Chicken Teriyaki',
                'deskripsi' => 'Olahan ayam dengan saus teriyaki khas yang memberikan perpaduan rasa manis dan gurih.',
                'gambar' => 'menu (5).avif',
            ],
            [
                'nama' => 'Rice Bowl Tasty Food',
                'deskripsi' => 'Hidangan praktis dengan kombinasi nasi, lauk pilihan, dan saus spesial yang cocok untuk berbagai suasana.',
                'gambar' => 'menu (6).avif',
            ],
            [
                'nama' => 'Burger Spesial',
                'deskripsi' => 'Burger dengan isian berkualitas dan perpaduan rasa yang pas untuk menemani waktu santai.',
                'gambar' => 'menu (7).avif',
            ],
            [
                'nama' => 'Sup Ayam Hangat',
                'deskripsi' => 'Sup ayam dengan kuah gurih dan bahan segar yang memberikan rasa nyaman di setiap sajian.',
                'gambar' => 'menu (8).avif',
            ],
            [
                'nama' => 'Mie Spesial Tasty Food',
                'deskripsi' => 'Mie dengan bumbu khas dan topping pilihan yang memberikan pengalaman rasa berbeda.',
                'gambar' => 'menu (9).avif',
            ],
            [
                'nama' => 'Salad Segar',
                'deskripsi' => 'Salad dengan sayuran segar dan pilihan dressing yang cocok untuk menu ringan dan sehat.',
                'gambar' => 'menu (10).avif',
            ],
            [
                'nama' => 'Dessert Favorit',
                'deskripsi' => 'Hidangan penutup dengan rasa manis dan tampilan menarik untuk melengkapi pengalaman makan.',
                'gambar' => 'menu (11).avif',
            ],
            [
                'nama' => 'Minuman Signature',
                'deskripsi' => 'Pilihan minuman khas Tasty Food dengan rasa menyegarkan untuk menemani berbagai hidangan.',
                'gambar' => 'menu (12).avif',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}