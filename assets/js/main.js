// Adonia Salon - Main JavaScript

document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // 1. NAVBAR: Scroll effect
    // =========================================
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 60) {
            navbar.querySelector('.glass-nav').style.boxShadow = '0 8px 40px rgba(233,30,140,0.15)';
        } else {
            navbar.querySelector('.glass-nav').style.boxShadow = '';
        }
    });

    // =========================================
    // 2. MOBILE MENU Toggle
    // =========================================
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const lines = menuBtn.querySelectorAll('.hamburger-line');
            if (!mobileMenu.classList.contains('hidden')) {
                lines[0].style.transform = 'rotate(45deg) translate(5px, 5px)';
                lines[1].style.opacity = '0';
                lines[2].style.transform = 'rotate(-45deg) translate(5px, -5px)';
            } else {
                lines.forEach(l => { l.style.transform = ''; l.style.opacity = ''; });
            }
        });
    }

    // =========================================
    // 3. SCROLL ANIMATIONS (Intersection Observer)
    // =========================================
    const animEls = document.querySelectorAll('.fade-in, .fade-in-left, .fade-in-right');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, i) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('visible');
                }, i * 80);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

    animEls.forEach(el => observer.observe(el));

    // =========================================
    // 4. COUNTER ANIMATION (Dashboard)
    // =========================================
    function animateCounter(el) {
        const target = parseInt(el.dataset.target || el.textContent);
        const suffix = el.dataset.suffix || '';
        let current = 0;
        const step = Math.ceil(target / 50) || 1;
        const timer = setInterval(() => {
            current = Math.min(current + step, target);
            el.textContent = current.toLocaleString() + suffix;
            if (current >= target) clearInterval(timer);
        }, 30);
    }
    document.querySelectorAll('[data-counter]').forEach(el => {
        const counterObserver = new IntersectionObserver(entries => {
            if (entries[0].isIntersecting) {
                animateCounter(el);
                counterObserver.disconnect();
            }
        });
        counterObserver.observe(el);
    });

    const galleryImgs = Array.from(document.querySelectorAll('[data-lightbox]'));
    galleryImgs.forEach((img, index) => {
        img.addEventListener('click', () => {
            let currentIndex = index;
            const overlay = document.createElement('div');
            overlay.className = 'lightbox-overlay';
            
            const updateLightboxContent = () => {
                const currentImg = galleryImgs[currentIndex];
                const src = currentImg.src || currentImg.dataset.src;
                const alt = currentImg.alt || '';
                const caption = currentImg.dataset.caption || '';
                
                overlay.innerHTML = `
                    <div class="relative max-w-4xl max-h-screen p-4 flex flex-col items-center justify-center">
                        <img src="${src}" alt="${alt}"
                             class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl transition-all duration-300">
                        
                        <!-- Close button (red color) -->
                        <button class="lightbox-close absolute top-4 right-4 w-10 h-10 bg-white/20 backdrop-blur-sm text-red-500 hover:text-red-600 rounded-full flex items-center justify-center hover:bg-white/40 transition-all text-2xl font-bold">
                            &times;
                        </button>
                        
                        <!-- Left navigation button -->
                        <button class="lightbox-prev absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm text-white hover:text-pink-500 rounded-full flex items-center justify-center hover:bg-white/40 transition-all text-2xl">
                            &#10094;
                        </button>
                        
                        <!-- Right navigation button -->
                        <button class="lightbox-next absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/20 backdrop-blur-sm text-white hover:text-pink-500 rounded-full flex items-center justify-center hover:bg-white/40 transition-all text-2xl">
                            &#10095;
                        </button>
                        
                        ${caption ? `<p class="text-white text-center mt-3 text-sm">${caption}</p>` : ''}
                    </div>`;
                
                // Bind button event handlers
                overlay.querySelector('.lightbox-close').addEventListener('click', (e) => {
                    e.stopPropagation();
                    overlay.remove();
                });
                
                overlay.querySelector('.lightbox-prev').addEventListener('click', (e) => {
                    e.stopPropagation();
                    currentIndex = (currentIndex - 1 + galleryImgs.length) % galleryImgs.length;
                    updateLightboxContent();
                });
                
                overlay.querySelector('.lightbox-next').addEventListener('click', (e) => {
                    e.stopPropagation();
                    currentIndex = (currentIndex + 1) % galleryImgs.length;
                    updateLightboxContent();
                });
            };
            
            updateLightboxContent();
            document.body.appendChild(overlay);
            
            // Close when clicking overlay backdrop (but not the image/buttons inside)
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    overlay.remove();
                }
            });
            
            // Add keyboard navigation
            const handleKeyDown = (e) => {
                if (e.key === 'ArrowLeft') {
                    currentIndex = (currentIndex - 1 + galleryImgs.length) % galleryImgs.length;
                    updateLightboxContent();
                } else if (e.key === 'ArrowRight') {
                    currentIndex = (currentIndex + 1) % galleryImgs.length;
                    updateLightboxContent();
                } else if (e.key === 'Escape') {
                    overlay.remove();
                }
            };
            document.addEventListener('keydown', handleKeyDown);
            
            // Clean up keyboard event listener when overlay is removed
            const observer = new MutationObserver((mutations) => {
                mutations.forEach((mutation) => {
                    mutation.removedNodes.forEach((node) => {
                        if (node === overlay) {
                            document.removeEventListener('keydown', handleKeyDown);
                            observer.disconnect();
                        }
                    });
                });
            });
            observer.observe(document.body, { childList: true });
        });
        img.style.cursor = 'pointer';
    });

    // =========================================
    // 6. TOAST NOTIFICATION
    // =========================================
    window.showToast = function (message, type = 'success') {
        const existing = document.querySelector('.toast');
        if (existing) existing.remove();
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        const icon = type === 'success' ? 'fa-circle-check' : 'fa-circle-xmark';
        toast.innerHTML = `<i class="fa-solid ${icon} text-xl"></i><span>${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(20px)';
            toast.style.transition = 'all 0.4s ease';
            setTimeout(() => toast.remove(), 400);
        }, 4000);
    };

    // =========================================
    // 7. SERVICE FILTER & SEARCH
    // =========================================
    const filterTabs = document.querySelectorAll('.filter-tab');
    const serviceSearch = document.getElementById('serviceSearch');
    const serviceCards = document.querySelectorAll('.service-item');

    function filterServices() {
        const cat = document.querySelector('.filter-tab.active')?.dataset.cat || 'all';
        const query = serviceSearch?.value.toLowerCase() || '';

        serviceCards.forEach(card => {
            const cardCat = card.dataset.cat;
            const cardName = card.querySelector('h3').textContent.toLowerCase();
            const cardDesc = card.querySelector('p').textContent.toLowerCase();

            const matchCat = (cat === 'all' || cardCat === cat);
            const matchSearch = (cardName.includes(query) || cardDesc.includes(query));

            if (matchCat && matchSearch) {
                card.style.display = '';
                // card.style.animation = 'fadeIn 0.4s ease';
            } else {
                card.style.display = 'none';
            }
        });
    }

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            filterServices();
        });
    });

    if (serviceSearch) {
        serviceSearch.addEventListener('input', filterServices);
    }

    // =========================================
    // 8. BOOKING FORM AJAX
    // =========================================
    const bookForm = document.getElementById('bookingForm');
    if (bookForm) {
        bookForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = bookForm.querySelector('[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Booking...';
            fetch('ajax/book_appointment.php', {
                method: 'POST',
                body: new FormData(bookForm)
            })
                .then(r => {
                    if (!r.ok) throw new Error('Server responded with ' + r.status);
                    return r.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast('Appointment booked successfully! We\'ll confirm soon. 🌸', 'success');
                        bookForm.reset();
                    } else {
                        showToast(data.message || 'Booking failed. Please try again.', 'error');
                    }
                })
                .catch(err => {
                    console.error('Booking Error:', err);
                    showToast('Error: ' + err.message, 'error');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-regular fa-calendar-check me-2"></i> Book Appointment';
                });
        });
    }

    // =========================================
    // 9. CONTACT FORM AJAX
    // =========================================
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = contactForm.querySelector('[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Sending...';
            fetch('ajax/contact_submit.php', {
                method: 'POST',
                body: new FormData(contactForm)
            })
                .then(r => {
                    if (!r.ok) throw new Error('Server responded with ' + r.status);
                    return r.json();
                })
                .then(data => {
                    if (data.success) {
                        showToast('Message sent successfully! We\'ll get back to you soon. 💖', 'success');
                        contactForm.reset();
                    } else {
                        showToast(data.message || 'Failed to send. Please try again.', 'error');
                    }
                })
                .catch(() => showToast('Network error. Please try again.', 'error'))
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fa-solid fa-paper-plane me-2"></i> Send Message';
                });
        });
    }

    // =========================================
    // 10. SMOOTH HERO PARALLAX
    // =========================================
    const heroSection = document.getElementById('hero');
    if (heroSection) {
        window.addEventListener('scroll', () => {
            const scrollY = window.scrollY;
            const blobs = heroSection.querySelectorAll('.hero-blob');
            blobs.forEach((blob, i) => {
                blob.style.transform = `translateY(${scrollY * (0.2 + i * 0.1)}px)`;
            });
        });
    }

    // =========================================
    // 11. TESTIMONIALS SWIPER
    // =========================================
    if (document.querySelector('.testimonials-swiper')) {
        new Swiper('.testimonials-swiper', {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            }
        });
    }
});
