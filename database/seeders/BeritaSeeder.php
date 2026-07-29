<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Berita;

class BeritaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $beritas = [
    [
        'judul' => 'Tasty Food Menghadirkan Cita Rasa Berkualitas untuk Setiap Pelanggan',
        'slug' => 'tasty-food-menghadirkan-cita-rasa-berkualitas-untuk-setiap-pelanggan',
        'isi' => 'Tasty Food terus menghadirkan berbagai pilihan menu berkualitas dengan cita rasa terbaik untuk pelanggan. Menggunakan bahan pilihan dan proses pengolahan yang diperhatikan dengan baik, setiap hidangan dibuat untuk memberikan pengalaman kuliner yang memuaskan.',
        'gambar' => 'sebastian-coman-photography-eBmyH7oO5wY-unsplash.avif',
        'is_utama' => true,
    ],
    [
        'judul' => 'Mengenal Konsep Kuliner yang Dibawa oleh Tasty Food',
        'slug' => 'mengenal-konsep-kuliner-yang-dibawa-oleh-tasty-food',
        'isi' => 'Tasty Food hadir dengan konsep kuliner yang mengutamakan kualitas rasa, kenyamanan pelanggan, dan pelayanan terbaik. Setiap menu dipersiapkan dengan perhatian khusus agar dapat memberikan pengalaman makan yang menyenangkan.',
        'gambar' => 'anna-pelzer-IGfIGP5ONV0-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Beragam Menu Favorit Pelanggan Tasty Food',
        'slug' => 'beragam-menu-favorit-pelanggan-tasty-food',
        'isi' => 'Berbagai pilihan menu Tasty Food menjadi favorit pelanggan karena menghadirkan perpaduan rasa yang menarik dan kualitas yang konsisten. Mulai dari hidangan utama hingga menu pendamping, setiap sajian dibuat untuk memenuhi selera pelanggan.',
        'gambar' => 'brooke-lark-1Rm9GLHV0UA-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Selalu Mengutamakan Kualitas Bahan Makanan',
        'slug' => 'tasty-food-selalu-mengutamakan-kualitas-bahan-makanan',
        'isi' => 'Kualitas sebuah hidangan dimulai dari bahan yang digunakan. Tasty Food memastikan setiap bahan dipilih dengan baik agar menghasilkan makanan yang lezat, segar, dan tetap memiliki standar kualitas yang tinggi.',
        'gambar' => 'eiliv-aceron-ZuIDLSz3XLg-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Hadirkan Menu Baru dengan Rasa yang Lebih Beragam',
        'slug' => 'hadirkan-menu-baru-dengan-rasa-yang-lebih-beragam',
        'isi' => 'Sebagai bentuk inovasi, Tasty Food terus mengembangkan berbagai pilihan menu baru dengan perpaduan rasa yang menarik. Kehadiran menu baru ini diharapkan dapat memberikan pengalaman berbeda bagi pelanggan setia.',
        'gambar' => 'ella-olsson-mmnKI8kMxpc-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tips Menikmati Hidangan Lezat Bersama Keluarga',
        'slug' => 'tips-menikmati-hidangan-lezat-bersama-keluarga',
        'isi' => 'Menikmati makanan bersama keluarga menjadi momen yang lebih berkesan ketika didukung dengan hidangan yang tepat. Tasty Food menyediakan berbagai pilihan menu yang cocok dinikmati dalam berbagai suasana.',
        'gambar' => 'jonathan-borba-Gkc_xM3VY34-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Perjalanan Tasty Food dalam Mengembangkan Dunia Kuliner',
        'slug' => 'perjalanan-tasty-food-dalam-mengembangkan-dunia-kuliner',
        'isi' => 'Dalam perjalanan mengembangkan dunia kuliner, Tasty Food terus melakukan inovasi untuk memberikan produk dan pelayanan terbaik. Setiap perkembangan menjadi langkah untuk menghadirkan pengalaman kuliner yang lebih baik.',
        'gambar' => 'luisa-brimble-HvXEbkcXjSk-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Proses Penyajian Hidangan Berkualitas dari Dapur Tasty Food',
        'slug' => 'proses-penyajian-hidangan-berkualitas-dari-dapur-tasty-food',
        'isi' => 'Setiap hidangan yang disajikan melalui proses persiapan yang matang mulai dari pemilihan bahan hingga tahap penyajian. Tasty Food menjaga kualitas proses dapur untuk memberikan makanan terbaik kepada pelanggan.',
        'gambar' => 'mariana-medvedeva-iNwCO9ycBlc-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Nikmati Pengalaman Kuliner Nyaman Bersama Tasty Food',
        'slug' => 'nikmati-pengalaman-kuliner-nyaman-bersama-tasty-food',
        'isi' => 'Selain menghadirkan makanan dengan rasa terbaik, Tasty Food juga memberikan perhatian terhadap kenyamanan pelanggan melalui pelayanan yang ramah dan suasana yang menyenangkan.',
        'gambar' => 'michele-blackwell-rAyCBQTH7wS-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Pilihan Hidangan Tasty Food untuk Berbagai Kesempatan',
        'slug' => 'pilihan-hidangan-tasty-food-untuk-berbagai-kesempatan',
        'isi' => 'Tasty Food menyediakan berbagai pilihan hidangan yang dapat dinikmati dalam berbagai kesempatan, mulai dari makan bersama keluarga hingga acara spesial bersama orang terdekat.',
        'gambar' => 'monika-grabkowska-P1aohbiT-EY-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Menghadirkan Pengalaman Makan yang Berkesan',
        'slug' => 'tasty-food-menghadirkan-pengalaman-makan-yang-berkesan',
        'isi' => 'Setiap pelanggan memiliki cerita dalam menikmati sebuah hidangan. Tasty Food berusaha menciptakan pengalaman makan yang berkesan melalui menu berkualitas, pelayanan terbaik, dan suasana yang nyaman.',
        'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Rahasia Kelezatan Menu Tasty Food',
        'slug' => 'rahasia-kelezatan-menu-tasty-food',
        'isi' => 'Kelezatan setiap menu Tasty Food berasal dari perpaduan bahan berkualitas, proses pengolahan yang tepat, dan perhatian terhadap detail dalam setiap penyajian makanan.',
        'gambar' => 'sanket-shah-SVA7TyHxojY-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Berkomitmen Memberikan Pelayanan Terbaik',
        'slug' => 'tasty-food-berkomitmen-memberikan-pelayanan-terbaik',
        'isi' => 'Kepuasan pelanggan menjadi salah satu prioritas utama Tasty Food. Dengan pelayanan yang ramah dan responsif, kami terus berusaha memberikan pengalaman terbaik bagi setiap pelanggan.',
        'gambar' => 'anh-nguyen-kcA-c3f_3FE-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Inspirasi Menu Lezat untuk Menemani Hari Anda',
        'slug' => 'inspirasi-menu-lezat-untuk-menemani-hari-anda',
        'isi' => 'Berbagai pilihan menu Tasty Food dapat menjadi inspirasi untuk menemani waktu makan Anda. Dengan rasa yang nikmat dan tampilan menarik, setiap hidangan siap menjadi pilihan favorit.',
        'gambar' => 'brooke-lark-nBtmglfY0HU-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Kenali Lebih Dekat Menu Unggulan Tasty Food',
        'slug' => 'kenali-lebih-dekat-menu-unggulan-tasty-food',
        'isi' => 'Menu unggulan Tasty Food dibuat melalui proses pengembangan yang mempertimbangkan cita rasa dan kebutuhan pelanggan. Setiap menu memiliki karakter tersendiri yang membuatnya istimewa.',
        'gambar' => 'brooke-lark-oaz0raysASk-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Menjaga Standar Kebersihan dalam Setiap Proses Produksi',
        'slug' => 'menjaga-standar-kebersihan-dalam-setiap-proses-produksi',
        'isi' => 'Kebersihan menjadi bagian penting dalam proses penyajian makanan di Tasty Food. Seluruh proses dilakukan dengan memperhatikan standar kebersihan agar pelanggan dapat menikmati makanan dengan nyaman.',
        'gambar' => 'jimmy-dean-Jvw3pxgeiZw-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Mengikuti Perkembangan Tren Kuliner Masa Kini',
        'slug' => 'tasty-food-mengikuti-perkembangan-tren-kuliner-masa-kini',
        'isi' => 'Perkembangan dunia kuliner terus berubah dan Tasty Food terus mengikuti tren tersebut dengan menghadirkan inovasi menu yang menarik tanpa meninggalkan kualitas rasa.',
        'gambar' => 'mariana-medvedeva-iNwCO9ycBlc-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Berbagi Momen Spesial Bersama Hidangan Tasty Food',
        'slug' => 'berbagi-momen-spesial-bersama-hidangan-tasty-food',
        'isi' => 'Makanan dapat menjadi bagian dari momen spesial bersama orang-orang terdekat. Tasty Food menghadirkan berbagai pilihan hidangan yang cocok untuk menemani berbagai acara dan perayaan.',
        'gambar' => 'michele-blackwell-rAyCBQTH7wS-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Mengembangkan Kreativitas Melalui Sajian Kuliner',
        'slug' => 'tasty-food-mengembangkan-kreativitas-melalui-sajian-kuliner',
        'isi' => 'Kreativitas menjadi salah satu hal penting dalam menghadirkan sajian kuliner yang menarik. Tasty Food terus mencoba berbagai ide baru untuk memberikan pilihan makanan yang lebih beragam.',
        'gambar' => 'sanket-shah-SVA7TyHxojY-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Alasan Pelanggan Memilih Tasty Food sebagai Pilihan Kuliner',
        'slug' => 'alasan-pelanggan-memilih-tasty-food-sebagai-pilihan-kuliner',
        'isi' => 'Rasa yang konsisten, kualitas makanan, dan pelayanan yang baik menjadi alasan banyak pelanggan memilih Tasty Food. Kami terus menjaga kepercayaan pelanggan melalui setiap hidangan yang disajikan.',
        'gambar' => 'sebastian-coman-photography-eBmyH7oO5wY-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Menghadirkan Pilihan Menu untuk Pecinta Kuliner',
        'slug' => 'tasty-food-menghadirkan-pilihan-menu-untuk-pecinta-kuliner',
        'isi' => 'Tasty Food menyediakan berbagai pilihan menu yang dibuat untuk memenuhi selera pecinta kuliner. Dengan kombinasi rasa yang menarik dan bahan berkualitas, setiap hidangan siap memberikan pengalaman makan yang menyenangkan.',
        'gambar' => 'ella-olsson-mmnKI8kMxpc-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Menikmati Hidangan Berkualitas dengan Suasana yang Nyaman',
        'slug' => 'menikmati-hidangan-berkualitas-dengan-suasana-yang-nyaman',
        'isi' => 'Kenyamanan pelanggan menjadi salah satu perhatian utama Tasty Food. Kami menghadirkan suasana yang mendukung agar pelanggan dapat menikmati hidangan dengan lebih santai dan menyenangkan.',
        'gambar' => 'brooke-lark-1Rm9GLHV0UA-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Memperkenalkan Kreasi Kuliner Terbaru',
        'slug' => 'tasty-food-memperkenalkan-kreasi-kuliner-terbaru',
        'isi' => 'Melalui berbagai inovasi yang dilakukan, Tasty Food terus menghadirkan kreasi kuliner terbaru yang menarik untuk dicoba. Setiap menu dibuat dengan mempertimbangkan rasa, tampilan, dan kepuasan pelanggan.',
        'gambar' => 'brooke-lark-nBtmglfY0HU-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Perpaduan Rasa dan Kualitas dalam Setiap Sajian Tasty Food',
        'slug' => 'perpaduan-rasa-dan-kualitas-dalam-setiap-sajian-tasty-food',
        'isi' => 'Setiap hidangan Tasty Food merupakan perpaduan antara rasa yang nikmat dan kualitas bahan yang terjaga. Kami selalu berusaha memberikan sajian terbaik untuk pelanggan.',
        'gambar' => 'brooke-lark-oaz0raysASk-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Mengajak Pelanggan Menikmati Kuliner Berkualitas',
        'slug' => 'tasty-food-mengajak-pelanggan-menikmati-kuliner-berkualitas',
        'isi' => 'Melalui berbagai pilihan menu yang tersedia, Tasty Food mengajak pelanggan untuk menikmati pengalaman kuliner berkualitas dengan cita rasa yang khas dan pelayanan yang maksimal.',
        'gambar' => 'fathul-abrar-T-qI_MI2EMA-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Perhatian Terhadap Detail Menjadi Kunci Kualitas Tasty Food',
        'slug' => 'perhatian-terhadap-detail-menjadi-kunci-kualitas-tasty-food',
        'isi' => 'Setiap detail dalam proses pembuatan makanan diperhatikan dengan baik oleh Tasty Food. Mulai dari persiapan bahan hingga penyajian, semuanya dilakukan untuk menjaga kualitas hidangan.',
        'gambar' => 'jimmy-dean-Jvw3pxgeiZw-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Menjadi Tempat Pilihan untuk Berkumpul Bersama',
        'slug' => 'tasty-food-menjadi-tempat-pilihan-untuk-berkumpul-bersama',
        'isi' => 'Selain menawarkan makanan lezat, Tasty Food juga menjadi tempat yang cocok untuk berkumpul bersama keluarga, teman, maupun rekan kerja dalam suasana yang nyaman.',
        'gambar' => 'jonathan-borba-Gkc_xM3VY34-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Komitmen Tasty Food dalam Menjaga Kepuasan Pelanggan',
        'slug' => 'komitmen-tasty-food-dalam-menjaga-kepuasan-pelanggan',
        'isi' => 'Kepuasan pelanggan menjadi motivasi bagi Tasty Food untuk terus berkembang. Kami selalu melakukan evaluasi dan peningkatan agar dapat memberikan pengalaman yang lebih baik.',
        'gambar' => 'luisa-brimble-HvXEbkcXjSk-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Berbagai Pilihan Hidangan untuk Menemani Aktivitas Anda',
        'slug' => 'berbagai-pilihan-hidangan-untuk-menemani-aktivitas-anda',
        'isi' => 'Tasty Food menghadirkan berbagai pilihan hidangan yang dapat menemani aktivitas harian Anda. Baik untuk makan siang, makan malam, maupun waktu santai bersama orang terdekat.',
        'gambar' => 'anna-pelzer-IGfIGP5ONV0-unsplash.avif',
        'is_utama' => false,
    ],
    [
        'judul' => 'Tasty Food Terus Berkembang Memberikan Layanan Terbaik',
        'slug' => 'tasty-food-terus-berkembang-memberikan-layanan-terbaik',
        'isi' => 'Dengan semangat untuk terus berkembang, Tasty Food akan selalu menghadirkan inovasi dalam menu dan pelayanan. Kami berkomitmen memberikan pengalaman kuliner terbaik untuk seluruh pelanggan.',
        'gambar' => 'sanket-shah-SVA7TyHxojY-unsplash.avif',
        'is_utama' => false,
    ],
];

        foreach ($beritas as $berita) {
            Berita::create($berita);
        }
    }
}