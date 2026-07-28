

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import Swiper from "swiper";
// 1. Tambahkan Autoplay di import modules
import { Navigation, Autoplay } from "swiper/modules";

import "swiper/css";
import "swiper/css/navigation";

// --- LOGIKA MENU SWIPER (TETAP SAMA / TIDAK DIUBAH) ---
const slides = document.querySelectorAll(".menuSwiper .swiper-slide");
const totalSlides = slides.length;

const middleIndex = Math.floor(totalSlides / 2);

new Swiper(".menuSwiper", {
    modules: [Navigation],

    centeredSlides: true,
    centeredSlidesBounds: false,

    initialSlide: middleIndex,

    spaceBetween: 24,

    navigation: {
        nextEl: ".menu-next",
        prevEl: ".menu-prev",
    },

    breakpoints: {
        0: {
            slidesPerView: 1.2,
            spaceBetween: 16,
        },

        640: {
            slidesPerView: 2.5,
            spaceBetween: 20,
        },

        1024: {
            slidesPerView: 4.5,
            spaceBetween: 24,
        },
    },
});

new Swiper(".galeriSwiper", {
    modules: [Navigation, Autoplay],

    slidesPerView: 1,

    spaceBetween: 0,

    autoHeight: false,

    navigation: {
        nextEl: ".galeri-next",
        prevEl: ".galeri-prev",
    },

    loop: true,

    autoplay: {
        delay: 4000,
        disableOnInteraction: false,
    },
});

import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init();