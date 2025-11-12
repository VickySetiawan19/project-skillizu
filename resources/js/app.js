import Swiper from 'swiper/bundle';
import 'swiper/css/bundle';


// --- 2. EVENT LISTENER UTAMA ---
document.addEventListener('DOMContentLoaded', function() {

    // --- KODE MOBILE MENU ANDA (Sudah ada) ---
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden'); 
        });
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden'); 
            });
        });
    }

    // --- KODE INTERSECTION OBSERVER ANDA (Sudah ada) ---
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);
    document.querySelectorAll('.animate-fade-in, .animate-slide-left, .animate-slide-right').forEach(el => {
        observer.observe(el);
    });

    // --- KODE TESTIMONIAL SLIDER ANDA (Sudah ada) ---
    const testimonialSlider = document.querySelector('.testimonial-slider');
    const testimonialDots = document.querySelectorAll('.testimonial-dot');
    if (testimonialSlider && testimonialDots.length > 0) {
        let currentTestimonial = 0;
        function showTestimonial(index) {
            // ... (logika testimonial slider Anda) ...
             if (testimonialSlider) {
                testimonialSlider.style.transform = `translateX(-${index * 100}%)`;
            }
            testimonialDots.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.remove('bg-gray-300');
                    dot.classList.add('bg-blue-900');
                } else {
                    dot.classList.remove('bg-blue-900');
                    dot.classList.add('bg-gray-300');
                }
            });
        }
        testimonialDots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentTestimonial = index;
                showTestimonial(currentTestimonial);
            });
        });
        setInterval(() => {
            currentTestimonial = (currentTestimonial + 1) % testimonialDots.length;
            showTestimonial(currentTestimonial);
        }, 5000);
    }

    // --- KODE SMOOTH SCROLL ANDA (Sudah ada) ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // --- KODE NAVBAR SHADOW ANDA (Sudah ada) ---
    const header = document.querySelector('header');
    if (header) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                header.classList.add('shadow-lg');
            } else {
                header.classList.remove('shadow-lg');
            }
        });
    }
    
    // ===================================================
    // === 7. BARU: KODE SWIPER (Dari test.txt) ===
    // ===================================================
    const carousels = [
        '.imageCarousel',
        '.imageCarousel-banner',
        '.imageCarousel-identity',
        '.imageCarousel-kemasan',
        '.imageCarousel-thumbnail',
        '.imageCarousel-vector'
    ];

    // loop semua carousel dan inisialisasi kalau elemen ada
    carousels.forEach(selector => {
        // 1. Dapatkan elemen DOM-nya terlebih dahulu
        const carouselElement = document.querySelector(selector);
        
        // 2. Cek jika elemennya benar-benar ada di halaman ini
        if (carouselElement) {
            
            // 3. Inisialisasi Swiper pada ELEMEN-nya (bukan selector string)
            new Swiper(carouselElement, { 
                slidesPerView: 3,
                spaceBetween: 0,
                loop: true,
                autoplay: {
                    delay: 1100,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },
                speed: 300,
                
                // 4. PENTING: Cari tombol di DALAM 'carouselElement' ini
                navigation: {
                    nextEl: carouselElement.querySelector('.swiper-button-next'),
                    prevEl: carouselElement.querySelector('.swiper-button-prev'),
                },
                
                // 5. PENTING: Cari paginasi di DALAM 'carouselElement' ini
                pagination: {
                    el: carouselElement.querySelector('.swiper-pagination'),
                    clickable: true,
                },
                breakpoints: {
                    320: { slidesPerView: 1 },
                    640: { slidesPerView: 2 },
                    992: { slidesPerView: 3 }
                }
            });
        }
    });

    
    const portfolioSection = document.getElementById('portfolioSection');
    if (portfolioSection) {
        const checkAnimation = () => {
            const sectionPosition = portfolioSection.getBoundingClientRect().top;
            const screenPosition = window.innerHeight / 1.3;
            if (sectionPosition < screenPosition) {
                portfolioSection.classList.add('visible');
                window.removeEventListener('scroll', checkAnimation);
            }
        };
        window.addEventListener('scroll', checkAnimation);
        checkAnimation();
    }

});