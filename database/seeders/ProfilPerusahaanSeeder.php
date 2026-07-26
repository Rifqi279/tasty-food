<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProfilPerusahaan;

class ProfilPerusahaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
    {
        ProfilPerusahaan::create([
            'nama_perusahaan' => 'Tasty Food',

            'logo' => 'logo.avif',

            'hero_title' => 'HEALTHY TASTY FOOD',

            'hero_subtitle' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium, aspernatur.',

            'hero_image' => 'hero-home.avif',

            'banner_image' => 'banner.avif',

            'tentang_singkat' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.',

            'tentang_lengkap' => 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Dolorum, maiores. Lorem ipsum dolor sit amet consectetur adipisicing elit. Iusto, eveniet.',

            'visi' => 'Menjadi restoran makanan sehat terbaik di Indonesia.',

            'misi' => "• Menyediakan makanan berkualitas.\n• Menggunakan bahan segar.\n• Memberikan pelayanan terbaik.",

            'alamat' => 'Jl. Lorem Ipsum No. 123, Bandung',

            'telepon' => '081234567890',

            'email' => 'info@tastyfood.com',

            'google_maps_url' => 'https://maps.google.com/maps?q=bandung&t=&z=13&ie=UTF-8&iwloc=&output=embed',

            'footer_description' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit.',

            'facebook_url' => 'https://facebook.com/',

            'twitter_url' => 'https://twitter.com/',

            'instagram_url' => 'https://instagram.com/',

            'youtube_url' => 'https://youtube.com/',
        ]);
    }
}