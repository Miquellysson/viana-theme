// Viana Designer Construction - JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize Hero Background Slider
    function initHeroSlider() {
        const heroSection = document.getElementById('home');
        if (!heroSection) return;

        const hasData = window.viana_theme_data && window.viana_theme_data.hero_images && window.viana_theme_data.hero_images.length > 0;

        if (!hasData) {
            // Fallback if no images are set in theme options
            heroSection.style.backgroundImage = "linear-gradient(rgba(13, 44, 79, 0.7), rgba(13, 44, 79, 0.7)), url('https://vianadesignerconstruction.com/wp-content/uploads/2025/04/18.png')";
            return;
        }

        const images = window.viana_theme_data.hero_images;
        const opacity = window.viana_theme_data.hero_opacity || 0.7;
        let currentIndex = 0;

        function changeBackground() {
            // Preload the next image to ensure smooth transition
            const nextIndex = (currentIndex + 1) % images.length;
            const preloadImg = new Image();
            preloadImg.src = images[nextIndex];

            // Apply the current image
            heroSection.style.backgroundImage = `linear-gradient(rgba(13, 44, 79, ${opacity}), rgba(13, 44, 79, ${opacity})), url('${images[currentIndex]}')`;
            heroSection.style.transition = 'background-image 1s ease-in-out';
            
            currentIndex = nextIndex;
        }

        // Initial call to set the first image
        changeBackground();

        // Set interval to change background every 5 seconds
        setInterval(changeBackground, 5000);
    }
    initHeroSlider();

    // Initialize Testimonials Swiper
    const testimonialSwiper = new Swiper('.testimonials-swiper', {
        loop: true,
        grabCursor: true,
        spaceBetween: 30,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: { slidesPerView: 1, spaceBetween: 20 },
            768: { slidesPerView: 2, spaceBetween: 30 },
            1024: { slidesPerView: 3, spaceBetween: 30 }
        },
        pagination: {
            el: '.testimonials-swiper .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.testimonials-swiper .swiper-button-next',
            prevEl: '.testimonials-swiper .swiper-button-prev',
        },
    });

    // Initialize Gallery Swiper and GLightbox together
    const gallerySwiper = new Swiper('.gallery-swiper', {
        loop: true,
        grabCursor: true,
        spaceBetween: 20,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        breakpoints: {
            640: { slidesPerView: 1, spaceBetween: 10 },
            768: { slidesPerView: 2, spaceBetween: 20 },
            1024: { slidesPerView: 3, spaceBetween: 20 }
        },
        pagination: {
            el: '.gallery-swiper .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.gallery-swiper .swiper-button-next',
            prevEl: '.gallery-swiper .swiper-button-prev',
        },
        // CORRECTION: Initialize GLightbox only after Swiper is fully ready.
        // This prevents a race condition where GLightbox tries to attach to elements
        // before Swiper has finished cloning them for the loop effect.
        on: {
            init: function () {
                const lightbox = GLightbox({
                    selector: '.gallery-lightbox', // Simplified selector
                    touchNavigation: true,
                    loop: true,
                });
            }
        }
    });

    // Header Scroll Effect
    const header = document.querySelector('.main-header');
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // Mobile Menu JavaScript
    const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenuClose = document.getElementById('mobile-menu-close');
    const mainNav = document.querySelector('.main-nav');
    const body = document.body;

    if (mobileMenuToggle && mobileMenuClose && mainNav) {
        mobileMenuToggle.addEventListener('click', () => {
            mainNav.classList.add('active');
            body.classList.add('no-scroll');
        });

        const closeMenu = () => {
            mainNav.classList.remove('active');
            body.classList.remove('no-scroll');
        };

        mobileMenuClose.addEventListener('click', closeMenu);
        mainNav.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                const headerOffset = document.querySelector('.main-header').offsetHeight;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: "smooth"
                });
            }
        });
    });

    // Form submission handler with AJAX
    const contactForm = document.querySelector('#contact form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.textContent;
            submitButton.textContent = 'Sending...';
            submitButton.disabled = true;

            const formData = new FormData(this);
            formData.append('action', 'viana_contact_form');
            formData.append('nonce', viana_theme_data.nonce);

            fetch(viana_theme_data.ajax_url, { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                showNotification(data.data.message, data.success ? 'success' : 'error');
                if (data.success) contactForm.reset();
            })
            .catch(() => showNotification('An error occurred.', 'error'))
            .finally(() => {
                submitButton.textContent = originalText;
                submitButton.disabled = false;
            });
        });
    }

    // Notification function
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.textContent = message;
        notification.style.cssText = `position: fixed; top: 20px; right: 20px; padding: 15px; border-radius: 5px; color: white; z-index: 10000; background-color: ${type === 'success' ? '#28a745' : '#dc3545'}; box-shadow: 0 2px 10px rgba(0,0,0,0.2); opacity: 0; transform: translateX(100%); transition: all 0.3s ease;`;
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.style.opacity = '1';
            notification.style.transform = 'translateX(0)';
        }, 10);
        setTimeout(() => {
            notification.style.opacity = '0';
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => notification.remove(), 300);
        }, 5000);
    }

    // Scroll Animations with Intersection Observer
    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    if (animatedElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1 // Trigger when 10% of the element is visible
        });

        animatedElements.forEach(element => {
            observer.observe(element);
        });
    }
});