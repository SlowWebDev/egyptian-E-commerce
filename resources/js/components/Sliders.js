
import Swiper from 'swiper';
import { Autoplay, Pagination, Navigation } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/navigation';

/**
 * Sliders Component (Swiper)
 */
export default class Sliders {
    constructor() {
        this.init();
    }

    init() {
        // Hero Slider
        if (document.querySelector('.hero-swiper')) {
            new Swiper('.hero-swiper', {
                modules: [Autoplay, Pagination],
                loop: true,
                speed: 800,
                autoplay: { delay: 4000, disableOnInteraction: false },
                pagination: { el: '.swiper-pagination', clickable: true },
                preloadImages: false,
                lazy: true,
            });
        }

        // Products Slider
        if (document.querySelector('.prodects-swiper')) {
            new Swiper('.prodects-swiper', {
                modules: [Navigation, Autoplay],
                loop: true,
                speed: 800,
                autoplay: { delay: 2000, disableOnInteraction: false, pauseOnMouseEnter: true },
                grabCursor: true,
                on: { init() { this.el.classList.add('group'); } },
                breakpoints: {
                    640: { slidesPerView: 2 },
                    1024: { slidesPerView: 3, spaceBetween: 32 },
                    1280: { slidesPerView: 3, spaceBetween: 40 },
                },
            });
        }

        // Partners Slider
        if (document.querySelector('.partners-swiper')) {
            new Swiper('.partners-swiper', {
                modules: [Autoplay],
                loop: true,
                centeredSlides: true,
                slidesPerView: 3,
                spaceBetween: 30,
                speed: 2000,
                autoplay: { delay: 0, disableOnInteraction: false },
                allowTouchMove: false,
                breakpoints: {
                    320: { slidesPerView: 1 },
                    768: { slidesPerView: 2 },
                    1024: { slidesPerView: 3 },
                },
            });
        }

        // Media & News Slider
        if (document.querySelector('.media-news-swiper')) {
            new Swiper('.media-news-swiper', {
                modules: [Autoplay],
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                autoplay: { delay: 5000, disableOnInteraction: false },
            });
        }
    }
}

