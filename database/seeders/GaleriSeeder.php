<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $galeris = [
            [
                'gambar' => 'galeri (1).avif',
                'judul' => 'Hidangan Spesial Tasty Food',
                'deskripsi' => 'Koleksi hidangan pilihan yang dibuat dengan bahan berkualitas dan cita rasa terbaik.',
            ],
            [
                'gambar' => 'galeri (2).avif',
                'judul' => 'Menu Sehat dan Berkualitas',
                'deskripsi' => 'Beragam pilihan menu dengan perpaduan rasa lezat dan penyajian menarik.',
            ],
            [
                'gambar' => 'galeri (3).avif',
                'judul' => 'Persiapan Dapur Profesional',
                'deskripsi' => 'Proses persiapan makanan oleh tim dapur sebelum disajikan kepada pelanggan.',
            ],
            [
                'gambar' => 'galeri (4).avif',
                'judul' => 'Kreasi Kuliner Tasty Food',
                'deskripsi' => 'Berbagai kreasi makanan yang menjadi pilihan favorit pelanggan kami.',
            ],
            [
                'gambar' => 'galeri (5).avif',
                'judul' => 'Sajian Favorit Pelanggan',
                'deskripsi' => 'Menu favorit pelanggan dengan tampilan menarik dan rasa yang istimewa.',
            ],
            [
                'gambar' => 'galeri (6).avif',
                'judul' => 'Kualitas Bahan Terbaik',
                'deskripsi' => 'Kami menggunakan bahan pilihan untuk menjaga kualitas setiap hidangan.',
            ],
            [
                'gambar' => 'galeri (7).avif',
                'judul' => 'Pilihan Menu Harian',
                'deskripsi' => 'Berbagai menu yang cocok dinikmati bersama keluarga maupun rekan kerja.',
            ],
            [
                'gambar' => 'galeri (8).avif',
                'judul' => 'Suasana Penyajian Makanan',
                'deskripsi' => 'Momen penyajian makanan dengan konsep yang nyaman dan menarik.',
            ],
            [
                'gambar' => 'galeri (9).avif',
                'judul' => 'Detail Hidangan Kami',
                'deskripsi' => 'Setiap hidangan dipersiapkan dengan memperhatikan detail dan kualitas.',
            ],
            [
                'gambar' => 'galeri (10).avif',
                'judul' => 'Menu Pilihan Tasty Food',
                'deskripsi' => 'Dokumentasi beberapa menu unggulan yang tersedia di Tasty Food.',
            ],
            [
                'gambar' => 'galeri (11).avif',
                'judul' => 'Inspirasi Menu Baru',
                'deskripsi' => 'Eksplorasi berbagai inspirasi menu baru untuk pengalaman kuliner terbaik.',
            ],
            [
                'gambar' => 'galeri (12).avif',
                'judul' => 'Penyajian Modern',
                'deskripsi' => 'Konsep penyajian modern dengan tetap mempertahankan cita rasa terbaik.',
            ],
            [
                'gambar' => 'galeri (13).avif',
                'judul' => 'Koleksi Makanan Pilihan',
                'deskripsi' => 'Kumpulan dokumentasi makanan pilihan yang tersedia untuk pelanggan.',
            ],
            [
                'gambar' => 'galeri (14).avif',
                'judul' => 'Keunikan Setiap Hidangan',
                'deskripsi' => 'Setiap menu memiliki karakter rasa dan tampilan yang berbeda.',
            ],
            [
                'gambar' => 'galeri (15).avif',
                'judul' => 'Momen Bersama Tasty Food',
                'deskripsi' => 'Dokumentasi pengalaman menikmati makanan bersama orang terdekat.',
            ],
            [
                'gambar' => 'galeri (16).avif',
                'judul' => 'Persiapan Hidangan Spesial Tasty Food',
                'deskripsi' => 'Proses persiapan berbagai hidangan pilihan dengan bahan berkualitas untuk memberikan pengalaman terbaik kepada pelanggan.',
            ],
        ];

        foreach ($galeris as $galeri) {
            Galeri::create($galeri);
        }
    }
}