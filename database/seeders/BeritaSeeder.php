<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $beritas = [
            [
                'judul' => 'Tasty Food Menghadirkan Cita Rasa Berkualitas untuk Setiap Pelanggan',
                'slug' => 'tasty-food-menghadirkan-cita-rasa-berkualitas-untuk-setiap-pelanggan',
                'isi' => 'Tasty Food terus menghadirkan berbagai pilihan menu berkualitas dengan cita rasa terbaik untuk pelanggan. Menggunakan bahan pilihan dan proses pengolahan yang diperhatikan dengan baik, setiap hidangan dibuat untuk memberikan pengalaman kuliner yang memuaskan.',
                'gambar' => 'berita (1).avif',
                'is_utama' => true,
            ],
            [
                'judul' => 'Mengenal Konsep Kuliner yang Dibawa oleh Tasty Food',
                'slug' => 'mengenal-konsep-kuliner-yang-dibawa-oleh-tasty-food',
                'isi' => 'Tasty Food hadir dengan konsep kuliner yang mengutamakan kualitas rasa, kenyamanan pelanggan, dan pelayanan terbaik. Setiap menu dipersiapkan dengan perhatian khusus agar dapat memberikan pengalaman makan yang menyenangkan.',
                'gambar' => 'berita (2).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Beragam Menu Favorit Pelanggan Tasty Food',
                'slug' => 'beragam-menu-favorit-pelanggan-tasty-food',
                'isi' => 'Berbagai pilihan menu Tasty Food menjadi favorit pelanggan karena menghadirkan perpaduan rasa yang menarik dan kualitas yang konsisten. Mulai dari hidangan utama hingga menu pendamping, setiap sajian dibuat untuk memenuhi selera pelanggan.',
                'gambar' => 'berita (3).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Tasty Food Selalu Mengutamakan Kualitas Bahan Makanan',
                'slug' => 'tasty-food-selalu-mengutamakan-kualitas-bahan-makanan',
                'isi' => 'Kualitas sebuah hidangan dimulai dari bahan yang digunakan. Tasty Food memastikan setiap bahan dipilih dengan baik agar menghasilkan makanan yang lezat, segar, dan tetap memiliki standar kualitas yang tinggi.',
                'gambar' => 'berita (4).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Hadirkan Menu Baru dengan Rasa yang Lebih Beragam',
                'slug' => 'hadirkan-menu-baru-dengan-rasa-yang-lebih-beragam',
                'isi' => 'Sebagai bentuk inovasi, Tasty Food terus mengembangkan berbagai pilihan menu baru dengan perpaduan rasa yang menarik. Kehadiran menu baru ini diharapkan dapat memberikan pengalaman berbeda bagi pelanggan setia.',
                'gambar' => 'berita (5).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Tips Menikmati Hidangan Lezat Bersama Keluarga',
                'slug' => 'tips-menikmati-hidangan-lezat-bersama-keluarga',
                'isi' => 'Menikmati makanan bersama keluarga menjadi momen yang lebih berkesan ketika didukung dengan hidangan yang tepat. Tasty Food menyediakan berbagai pilihan menu yang cocok dinikmati dalam berbagai suasana.',
                'gambar' => 'berita (6).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Perjalanan Tasty Food dalam Mengembangkan Dunia Kuliner',
                'slug' => 'perjalanan-tasty-food-dalam-mengembangkan-dunia-kuliner',
                'isi' => 'Dalam perjalanan mengembangkan dunia kuliner, Tasty Food terus melakukan inovasi untuk memberikan produk dan pelayanan terbaik. Setiap perkembangan menjadi langkah untuk menghadirkan pengalaman kuliner yang lebih baik.',
                'gambar' => 'berita (7).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Proses Penyajian Hidangan Berkualitas dari Dapur Tasty Food',
                'slug' => 'proses-penyajian-hidangan-berkualitas-dari-dapur-tasty-food',
                'isi' => 'Setiap hidangan yang disajikan melalui proses persiapan yang matang mulai dari pemilihan bahan hingga tahap penyajian. Tasty Food menjaga kualitas proses dapur untuk memberikan makanan terbaik kepada pelanggan.',
                'gambar' => 'berita (8).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Nikmati Pengalaman Kuliner Nyaman Bersama Tasty Food',
                'slug' => 'nikmati-pengalaman-kuliner-nyaman-bersama-tasty-food',
                'isi' => 'Selain menghadirkan makanan dengan rasa terbaik, Tasty Food juga memberikan perhatian terhadap kenyamanan pelanggan melalui pelayanan yang ramah dan suasana yang menyenangkan.',
                'gambar' => 'berita (9).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Pilihan Hidangan Tasty Food untuk Berbagai Kesempatan',
                'slug' => 'pilihan-hidangan-tasty-food-untuk-berbagai-kesempatan',
                'isi' => 'Tasty Food menyediakan berbagai pilihan hidangan yang dapat dinikmati dalam berbagai kesempatan, mulai dari makan bersama keluarga hingga acara spesial bersama orang terdekat.',
                'gambar' => 'berita (10).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Tasty Food Menghadirkan Pengalaman Makan yang Berkesan',
                'slug' => 'tasty-food-menghadirkan-pengalaman-makan-yang-berkesan',
                'isi' => 'Setiap pelanggan memiliki cerita dalam menikmati sebuah hidangan. Tasty Food berusaha menciptakan pengalaman makan yang berkesan melalui menu berkualitas, pelayanan terbaik, dan suasana yang nyaman.',
                'gambar' => 'berita (11).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Rahasia Kelezatan Menu Tasty Food',
                'slug' => 'rahasia-kelezatan-menu-tasty-food',
                'isi' => 'Kelezatan setiap menu Tasty Food berasal dari perpaduan bahan berkualitas, proses pengolahan yang tepat, dan perhatian terhadap detail dalam setiap penyajian makanan.',
                'gambar' => 'berita (12).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Tasty Food Berkomitmen Memberikan Pelayanan Terbaik',
                'slug' => 'tasty-food-berkomitmen-memberikan-pelayanan-terbaik',
                'isi' => 'Kepuasan pelanggan menjadi salah satu prioritas utama Tasty Food. Dengan pelayanan yang ramah dan responsif, kami terus berusaha memberikan pengalaman terbaik bagi setiap pelanggan.',
                'gambar' => 'berita (13).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Inspirasi Menu Lezat untuk Menemani Hari Anda',
                'slug' => 'inspirasi-menu-lezat-untuk-menemani-hari-anda',
                'isi' => 'Berbagai pilihan menu Tasty Food dapat menjadi inspirasi untuk menemani waktu makan Anda. Dengan rasa yang nikmat dan tampilan menarik, setiap hidangan siap menjadi pilihan favorit.',
                'gambar' => 'berita (14).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Kenali Lebih Dekat Menu Unggulan Tasty Food',
                'slug' => 'kenali-lebih-dekat-menu-unggulan-tasty-food',
                'isi' => 'Menu unggulan Tasty Food dibuat melalui proses pengembangan yang mempertimbangkan cita rasa dan kebutuhan pelanggan. Setiap menu memiliki karakter tersendiri yang membuatnya istimewa.',
                'gambar' => 'berita (15).avif',
                'is_utama' => false,
            ],
            [
                'judul' => 'Menjaga Standar Kebersihan dalam Setiap Proses Produksi',
                'slug' => 'menjaga-standar-kebersihan-dalam-setiap-proses-produksi',
                'isi' => 'Kebersihan menjadi bagian penting dalam proses penyajian makanan di Tasty Food. Seluruh proses dilakukan dengan memperhatikan standar kebersihan agar pelanggan dapat menikmati makanan dengan nyaman.',
                'gambar' => 'berita (16).avif',
                'is_utama' => false,
            ],
        ];

        foreach ($beritas as $berita) {
            Berita::create($berita);
        }
    }
}