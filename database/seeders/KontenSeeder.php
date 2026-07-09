<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Galeri;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KontenSeeder extends Seeder
{
    public function run(): void
    {
        // Data Berita Utama
        Berita::create([
            'judul' => 'APA SAJA MAKANAN KHAS NUSANTARA?',
            'slug' => Str::slug('APA SAJA MAKANAN KHAS NUSANTARA?'),
            'isi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo, dui diam convallis arcu, eget consectetur ex sem eget locus.',
            'gambar' => 'salad.avif',
            'is_utama' => true
        ]);

        // Data Berita Lainnya
        for ($i = 1; $i <= 8; $i++) {
            Berita::create([
                'judul' => 'LOREM IPSUM',
                'slug' => Str::slug('LOREM IPSUM ' . $i),
                'isi' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus ornare, augue eu rutrum commodo.',
                'gambar' => 'berita' . (($i % 4) + 1) . '.avif',
                'is_utama' => false
            ]);
        }

        // Data Halaman Galeri
        for ($j = 1; $j <= 12; $j++) {
            Galeri::create([
                'nama_foto' => 'g' . $j . '.avif',
                'kategori' => 'makanan'
            ]);
        }
    }
}