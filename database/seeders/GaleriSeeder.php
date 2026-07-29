<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galeris = [
    [
        'gambar' => 'brooke-lark-oaz0raysASk-unsplash.avif',
        'judul' => 'Hidangan Spesial Tasty Food',
        'deskripsi' => 'Koleksi hidangan pilihan yang dibuat dengan bahan berkualitas dan cita rasa terbaik.',
    ],
    [
        'gambar' => 'ella-olsson-mmnKI8kMxpc-unsplash.avif',
        'judul' => 'Menu Sehat dan Berkualitas',
        'deskripsi' => 'Beragam pilihan menu dengan perpaduan rasa lezat dan penyajian menarik.',
    ],
    [
        'gambar' => 'eiliv-aceron-ZuIDLSz3XLg-unsplash.avif',
        'judul' => 'Persiapan Dapur Profesional',
        'deskripsi' => 'Proses persiapan makanan oleh tim dapur sebelum disajikan kepada pelanggan.',
    ],
    [
        'gambar' => 'jonathan-borba-Gkc_xM3VY34-unsplash.avif',
        'judul' => 'Kreasi Kuliner Tasty Food',
        'deskripsi' => 'Berbagai kreasi makanan yang menjadi pilihan favorit pelanggan kami.',
    ],
    [
        'gambar' => 'mariana-medvedeva-iNwCO9ycBlc-unsplash.avif',
        'judul' => 'Sajian Favorit Pelanggan',
        'deskripsi' => 'Menu favorit pelanggan dengan tampilan menarik dan rasa yang istimewa.',
    ],
    [
        'gambar' => 'monika-grabkowska-P1aohbiT-EY-unsplash.avif',
        'judul' => 'Kualitas Bahan Terbaik',
        'deskripsi' => 'Kami menggunakan bahan pilihan untuk menjaga kualitas setiap hidangan.',
    ],
    [
        'gambar' => 'anna-pelzer-IGfIGP5ONV0-unsplash.avif',
        'judul' => 'Pilihan Menu Harian',
        'deskripsi' => 'Berbagai menu yang cocok dinikmati bersama keluarga maupun rekan kerja.',
    ],
    [
        'gambar' => 'anh-nguyen-kcA-c3f_3FE-unsplash.avif',
        'judul' => 'Suasana Penyajian Makanan',
        'deskripsi' => 'Momen penyajian makanan dengan konsep yang nyaman dan menarik.',
    ],
    [
        'gambar' => 'luisa-brimble-HvXEbkcXjSk-unsplash.avif',
        'judul' => 'Detail Hidangan Kami',
        'deskripsi' => 'Setiap hidangan dipersiapkan dengan memperhatikan detail dan kualitas.',
    ],
    [
        'gambar' => 'michele-blackwell-rAyCBQTH7wS-unsplash.avif',
        'judul' => 'Menu Pilihan Tasty Food',
        'deskripsi' => 'Dokumentasi beberapa menu unggulan yang tersedia di Tasty Food.',
    ],
    [
        'gambar' => 'jimmy-dean-Jvw3pxgeiZw-unsplash.avif',
        'judul' => 'Inspirasi Menu Baru',
        'deskripsi' => 'Eksplorasi berbagai inspirasi menu baru untuk pengalaman kuliner terbaik.',
    ],
    [
        'gambar' => 'sanket-shah-SVA7TyHxojY-unsplash.avif',
        'judul' => 'Penyajian Modern',
        'deskripsi' => 'Konsep penyajian modern dengan tetap mempertahankan cita rasa terbaik.',
    ],
    [
        'gambar' => 'sebastian-coman-photography-eBmyH7oO5wY-unsplash.avif',
        'judul' => 'Koleksi Makanan Pilihan',
        'deskripsi' => 'Kumpulan dokumentasi makanan pilihan yang tersedia untuk pelanggan.',
    ],
    [
        'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
        'judul' => 'Keunikan Setiap Hidangan',
        'deskripsi' => 'Setiap menu memiliki karakter rasa dan tampilan yang berbeda.',
    ],
    [
        'gambar' => 'brooke-lark-1Rm9GLHV0UA-unsplash.avif',
        'judul' => 'Momen Bersama Tasty Food',
        'deskripsi' => 'Dokumentasi pengalaman menikmati makanan bersama orang terdekat.',
    ],
    [
        'gambar' => 'brooke-lark-oaz0raysASk-unsplash.avif',
        'judul' => 'Persiapan Hidangan Spesial Tasty Food',
        'deskripsi' => 'Proses persiapan berbagai hidangan pilihan dengan bahan berkualitas untuk memberikan pengalaman terbaik kepada pelanggan.',
    ],
    [
        'gambar' => 'ella-olsson-mmnKI8kMxpc-unsplash.avif',
        'judul' => 'Menu Segar dengan Bahan Pilihan',
        'deskripsi' => 'Koleksi hidangan dengan perpaduan rasa yang seimbang dan tampilan menarik untuk setiap kesempatan.',
    ],
    [
        'gambar' => 'eiliv-aceron-ZuIDLSz3XLg-unsplash.avif',
        'judul' => 'Kreasi Kuliner Favorit Pelanggan',
        'deskripsi' => 'Beragam menu favorit yang menjadi pilihan pelanggan Tasty Food setiap harinya.',
    ],
    [
        'gambar' => 'jonathan-borba-Gkc_xM3VY34-unsplash.avif',
        'judul' => 'Suasana Penyajian Makanan',
        'deskripsi' => 'Dokumentasi penyajian makanan dengan konsep modern dan tetap mempertahankan cita rasa terbaik.',
    ],
    [
        'gambar' => 'mariana-medvedeva-iNwCO9ycBlc-unsplash.avif',
        'judul' => 'Pilihan Hidangan Berkualitas',
        'deskripsi' => 'Setiap hidangan dibuat dengan memperhatikan kualitas bahan dan proses pengolahan.',
    ],
    [
        'gambar' => 'monika-grabkowska-P1aohbiT-EY-unsplash.avif',
        'judul' => 'Aktivitas Dapur Tasty Food',
        'deskripsi' => 'Melihat lebih dekat proses kreatif di balik pembuatan berbagai menu unggulan kami.',
    ],
    [
        'gambar' => 'anna-pelzer-IGfIGP5ONV0-unsplash.avif',
        'judul' => 'Inspirasi Menu Harian',
        'deskripsi' => 'Berbagai inspirasi makanan yang cocok dinikmati bersama keluarga maupun teman.',
    ],
    [
        'gambar' => 'anh-nguyen-kcA-c3f_3FE-unsplash.avif',
        'judul' => 'Detail Hidangan Premium',
        'deskripsi' => 'Tampilan detail dari hidangan yang dibuat dengan perhatian pada setiap elemen penyajian.',
    ],
    [
        'gambar' => 'luisa-brimble-HvXEbkcXjSk-unsplash.avif',
        'judul' => 'Momen Bersama Tasty Food',
        'deskripsi' => 'Dokumentasi momen pelanggan menikmati berbagai pilihan menu terbaik dari Tasty Food.',
    ],
    [
        'gambar' => 'jimmy-dean-Jvw3pxgeiZw-unsplash.avif',
        'judul' => 'Menu Sarapan Pilihan',
        'deskripsi' => 'Pilihan menu sarapan dengan rasa lezat untuk memulai aktivitas setiap hari.',
    ],
    [
        'gambar' => 'sanket-shah-SVA7TyHxojY-unsplash.avif',
        'judul' => 'Kreasi Menu Andalan Tasty Food',
        'deskripsi' => 'Berbagai menu andalan yang menjadi representasi kualitas dan kreativitas Tasty Food.',
    ],
    [
        'gambar' => 'sebastian-coman-photography-eBmyH7oO5wY-unsplash.avif',
        'judul' => 'Hidangan dengan Tampilan Menarik',
        'deskripsi' => 'Setiap hidangan dipersiapkan dengan memperhatikan rasa dan tampilan agar memberikan pengalaman terbaik.',
    ],
    [
        'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
        'judul' => 'Koleksi Menu Pilihan',
        'deskripsi' => 'Dokumentasi beberapa menu pilihan yang tersedia dengan kualitas rasa yang konsisten.',
    ],
    [
        'gambar' => 'brooke-lark-nBtmglfY0HU-unsplash.avif',
        'judul' => 'Eksplorasi Rasa Baru',
        'deskripsi' => 'Tasty Food terus melakukan inovasi untuk menghadirkan pengalaman kuliner yang lebih beragam.',
    ],
    [
        'gambar' => 'ella-olsson-mmnKI8kMxpc-unsplash.avif',
        'judul' => 'Hidangan Segar Setiap Hari',
        'deskripsi' => 'Pilihan makanan segar yang disiapkan dengan bahan terbaik untuk menjaga kualitas.',
    ],
    [
        'gambar' => 'eiliv-aceron-ZuIDLSz3XLg-unsplash.avif',
        'judul' => 'Proses Penyajian Profesional',
        'deskripsi' => 'Tim Tasty Food selalu menjaga proses penyajian agar setiap makanan tetap memiliki kualitas terbaik.',
    ],
    [
        'gambar' => 'jonathan-borba-Gkc_xM3VY34-unsplash.avif',
        'judul' => 'Menu Favorit Keluarga',
        'deskripsi' => 'Berbagai pilihan menu yang cocok dinikmati bersama keluarga dalam berbagai suasana.',
    ],
    [
        'gambar' => 'mariana-medvedeva-iNwCO9ycBlc-unsplash.avif',
        'judul' => 'Koleksi Dessert dan Hidangan Manis',
        'deskripsi' => 'Pilihan hidangan manis dengan tampilan menarik untuk melengkapi pengalaman kuliner pelanggan.',
    ],
    [
        'gambar' => 'monika-grabkowska-P1aohbiT-EY-unsplash.avif',
        'judul' => 'Kualitas dalam Setiap Sajian',
        'deskripsi' => 'Kami selalu menjaga standar kualitas dalam setiap makanan yang disajikan kepada pelanggan.',
    ],
    [
        'gambar' => 'anna-pelzer-IGfIGP5ONV0-unsplash.avif',
        'judul' => 'Pilihan Menu untuk Berbagai Acara',
        'deskripsi' => 'Tasty Food menyediakan pilihan hidangan yang dapat menemani berbagai acara dan momen spesial.',
    ],
    [
        'gambar' => 'anh-nguyen-kcA-c3f_3FE-unsplash.avif',
        'judul' => 'Persiapan Menu Terbaik Kami',
        'deskripsi' => 'Dokumentasi proses persiapan menu terbaik yang dilakukan oleh tim Tasty Food sebelum disajikan.',
    ],
    [
        'gambar' => 'luisa-brimble-HvXEbkcXjSk-unsplash.avif',
        'judul' => 'Cita Rasa dalam Setiap Hidangan',
        'deskripsi' => 'Setiap hidangan dibuat dengan perpaduan rasa yang khas untuk memberikan pengalaman kuliner yang berkesan.',
    ],
    [
        'gambar' => 'michele-blackwell-rAyCBQTH7wS-unsplash.avif',
        'judul' => 'Menu Spesial Pilihan Pelanggan',
        'deskripsi' => 'Beberapa menu spesial yang banyak diminati oleh pelanggan Tasty Food.',
    ],
    [
        'gambar' => 'jimmy-dean-Jvw3pxgeiZw-unsplash.avif',
        'judul' => 'Kreativitas Tim Dapur',
        'deskripsi' => 'Tim dapur Tasty Food terus berinovasi menciptakan berbagai hidangan dengan kualitas terbaik.',
    ],
    [
        'gambar' => 'sanket-shah-SVA7TyHxojY-unsplash.avif',
        'judul' => 'Pengalaman Kuliner yang Berbeda',
        'deskripsi' => 'Tasty Food menghadirkan pengalaman kuliner yang menggabungkan rasa, kualitas, dan pelayanan terbaik.',
    ],
    [
        'gambar' => 'sebastian-coman-photography-eBmyH7oO5wY-unsplash.avif',
        'judul' => 'Dokumentasi Hidangan Unggulan',
        'deskripsi' => 'Kumpulan dokumentasi hidangan unggulan yang menjadi bagian dari perjalanan Tasty Food.',
    ],
    [
        'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
        'judul' => 'Menu dengan Kualitas Terjaga',
        'deskripsi' => 'Setiap menu dibuat dengan menjaga kualitas bahan dan proses pengolahan agar tetap konsisten.',
    ],
    [
        'gambar' => 'brooke-lark-1Rm9GLHV0UA-unsplash.avif',
        'judul' => 'Momen Menikmati Hidangan',
        'deskripsi' => 'Momen menikmati berbagai pilihan hidangan Tasty Food bersama orang-orang terdekat.',
    ],
    [
        'gambar' => 'brooke-lark-nBtmglfY0HU-unsplash.avif',
        'judul' => 'Inspirasi Kuliner Masa Kini',
        'deskripsi' => 'Berbagai inspirasi kuliner yang dikembangkan untuk mengikuti kebutuhan dan selera pelanggan.',
    ],
    [
        'gambar' => 'brooke-lark-oaz0raysASk-unsplash.avif',
        'judul' => 'Galeri Perjalanan Tasty Food',
        'deskripsi' => 'Kumpulan dokumentasi perjalanan Tasty Food dalam menghadirkan makanan berkualitas untuk pelanggan.',
    ],
];

        foreach ($galeris as $galeri) {
            Galeri::create($galeri);
        }
    }
}