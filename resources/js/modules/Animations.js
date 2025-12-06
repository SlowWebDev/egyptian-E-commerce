
import AOS from 'aos';
import 'aos/dist/aos.css';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

/**
 * Animations Module
 */
export default class Animations {
    constructor() {
        this.init();
    }

    init() {
        gsap.registerPlugin(ScrollTrigger);
        AOS.init({ once: true, offset: 50, duration: 800 });

        this.initScrollAnimations();
        this.initCounterAnimations();
    }

    initScrollAnimations() {
        gsap.utils.toArray('[data-scroll]').forEach(el => {
            gsap.fromTo(el, { y: 30, opacity: 1 }, {
                y: 0, opacity: 1, duration: 0.8,
                scrollTrigger: { trigger: el, start: "top 90%", once: true }
            });
        });
    }

    initCounterAnimations() {
        const statsSection = document.querySelector('.why-choose-stats');
        const counters = document.querySelectorAll('.stat-counter');
        if (!statsSection || !counters.length) return;

        const animateCounter = (el, delay) => {
            setTimeout(() => {
                gsap.to(el, {
                    textContent: +el.dataset.target,
                    duration: el.dataset.target > 100 ? 2.5 : 2,
                    ease: "power2.out",
                    snap: { textContent: 1 },
                    onUpdate: () => el.textContent = (el.dataset.prefix || '') + Math.round(el.textContent)
                });
            }, delay);
        };

        const runCounters = () => counters.forEach((c, i) => animateCounter(c, i * 200));

        ScrollTrigger.create({
            trigger: statsSection,
            start: 'top 85%',
            once: true,
            onEnter: runCounters
        });

        const rect = statsSection.getBoundingClientRect();
        if (rect.top < innerHeight && rect.bottom >= 0) runCounters();
    }
}

