/**
 * Interactive Scripting for RS Enterprises
 */

document.addEventListener('DOMContentLoaded', function() {
    // 1. Mobile Navigation Menu Toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navToggle.classList.toggle('open');
            navMenu.classList.toggle('open');
            
            // Prevent scroll on body when menu is open
            if (navMenu.classList.contains('open')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
        
        // Close menu when clicking a link
        const navLinks = navMenu.querySelectorAll('.nav-link');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                navToggle.classList.remove('open');
                navMenu.classList.remove('open');
                document.body.style.overflow = '';
            });
        });
    }

    // 2. Header Scroll Shadow Effect
    const header = document.querySelector('.main-header');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 50) {
            header.style.boxShadow = '0 10px 30px -10px rgba(15, 23, 42, 0.08)';
            header.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
        } else {
            header.style.boxShadow = 'none';
            header.style.backgroundColor = 'rgba(255, 255, 255, 0.85)';
        }
    });

    // 3. Dynamic Form Field Styling on selection
    const serviceSelect = document.getElementById('form-service');
    const formControls = document.querySelectorAll('.form-control');
    
    if (serviceSelect) {
        serviceSelect.addEventListener('change', function() {
            const selectedVal = serviceSelect.value;
            
            // Apply corresponding theme accent borders to controls depending on interest
            formControls.forEach(control => {
                if (selectedVal === 'Scrap Sell') {
                    control.classList.add('scrap-focus');
                } else {
                    control.classList.remove('scrap-focus');
                }
            });
        });
    }

    // 4. Intersection Observer for Scroll Reveal Animations
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    if ('IntersectionObserver' in window && revealElements.length > 0) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        });
        
        revealElements.forEach(el => revealObserver.observe(el));
    } else {
        // Fallback for older browsers
        revealElements.forEach(el => el.classList.add('active'));
    }
});

// Particle Network Animation for Hero and Marketplace sections
function initParticleNetwork(canvasId, particleColor, lineColor) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    
    let particles = [];
    const maxParticles = 40; // Moderate particle count for high performance
    const connectionDist = 120;
    
    function resize() {
        // Handle responsive canvas dimensions based on parent container size
        const parent = canvas.parentElement;
        canvas.width = parent.clientWidth;
        canvas.height = parent.clientHeight;
    }
    
    window.addEventListener('resize', resize);
    resize();
    
    class Particle {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height;
            this.vx = (Math.random() - 0.5) * 0.5;
            this.vy = (Math.random() - 0.5) * 0.5;
            this.radius = Math.random() * 2 + 1;
        }
        
        update() {
            this.x += this.vx;
            this.y += this.vy;
            
            // Bounce off edges
            if (this.x < 0 || this.x > canvas.width) this.vx *= -1;
            if (this.y < 0 || this.y > canvas.height) this.vy *= -1;
        }
        
        draw() {
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
            ctx.fillStyle = particleColor;
            ctx.fill();
        }
    }
    
    // Instantiate particles
    for (let i = 0; i < maxParticles; i++) {
        particles.push(new Particle());
    }
    
    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        // Update and draw particles
        for (let i = 0; i < particles.length; i++) {
            particles[i].update();
            particles[i].draw();
            
            // Connect nearby particles with lines
            for (let j = i + 1; j < particles.length; j++) {
                const dx = particles[i].x - particles[j].x;
                const dy = particles[i].y - particles[j].y;
                const dist = Math.sqrt(dx * dx + dy * dy);
                
                if (dist < connectionDist) {
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.strokeStyle = lineColor;
                    ctx.lineWidth = (1 - (dist / connectionDist)) * 0.8;
                    ctx.stroke();
                }
            }
        }
        requestAnimationFrame(animate);
    }
    
    animate();
}

// 5. Work Carousel Slider Navigation
function initWorkCarousel() {
    const track = document.querySelector('.carousel-track');
    const container = document.querySelector('.carousel-container');
    if (!track || !container) return;
    
    const prevBtn = document.querySelector('.carousel-btn-prev');
    const nextBtn = document.querySelector('.carousel-btn-next');
    const dotsContainer = document.querySelector('.carousel-dots');
    
    const slides = Array.from(track.children);
    if (slides.length === 0) return;
    
    let currentIndex = 0;
    let slideWidth = slides[0].offsetWidth;
    let gap = 30; // gap size defined in CSS
    let dots = [];
    let lastVisibleSlidesCount = 0;
    
    function getVisibleSlidesCount() {
        const width = container.offsetWidth;
        if (width >= 1024) return 3;
        if (width >= 768) return 2;
        return 1;
    }
    
    // Generate pagination dots dynamically based on number of scrollable viewport pages
    function updateDots() {
        const visibleSlides = getVisibleSlidesCount();
        if (visibleSlides === lastVisibleSlidesCount) return;
        lastVisibleSlidesCount = visibleSlides;
        
        dotsContainer.innerHTML = '';
        const maxIndex = Math.max(0, slides.length - visibleSlides);
        dots = [];
        
        for (let i = 0; i <= maxIndex; i++) {
            const dot = document.createElement('div');
            dot.classList.add('carousel-dot');
            if (i === currentIndex) dot.classList.add('active');
            dot.addEventListener('click', () => {
                moveToSlide(i);
            });
            dotsContainer.appendChild(dot);
            dots.push(dot);
        }
    }
    
    function moveToSlide(index) {
        const visibleSlides = getVisibleSlidesCount();
        const maxIndex = Math.max(0, slides.length - visibleSlides);
        
        // Clamp index
        if (index < 0) index = 0;
        if (index > maxIndex) index = maxIndex;
        
        currentIndex = index;
        
        // Calculate offset
        slideWidth = slides[0].offsetWidth;
        const offset = -currentIndex * (slideWidth + gap);
        track.style.transform = `translateX(${offset}px)`;
        
        // Update dots active class
        dots.forEach((dot, idx) => {
            if (idx === currentIndex) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
        
        // Enable/Disable navigation buttons
        prevBtn.style.opacity = currentIndex === 0 ? '0.3' : '1';
        prevBtn.style.pointerEvents = currentIndex === 0 ? 'none' : 'auto';
        nextBtn.style.opacity = currentIndex === maxIndex ? '0.3' : '1';
        nextBtn.style.pointerEvents = currentIndex === maxIndex ? 'none' : 'auto';
    }
    
    // Next click event
    nextBtn.addEventListener('click', () => {
        moveToSlide(currentIndex + 1);
    });
    
    // Prev click event
    prevBtn.addEventListener('click', () => {
        moveToSlide(currentIndex - 1);
    });
    
    // Swipe gestures / Touch support
    let startX = 0;
    let isDragging = false;
    
    track.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
        isDragging = true;
    }, { passive: true });
    
    track.addEventListener('touchend', (e) => {
        if (!isDragging) return;
        isDragging = false;
        const endX = e.changedTouches[0].clientX;
        const diffX = startX - endX;
        const threshold = 50; // swipe threshold in px
        
        if (Math.abs(diffX) > threshold) {
            if (diffX > 0) {
                moveToSlide(currentIndex + 1);
            } else {
                moveToSlide(currentIndex - 1);
            }
        }
    }, { passive: true });
    
    // Recalculate and adjust on window resize
    window.addEventListener('resize', () => {
        updateDots();
        moveToSlide(currentIndex);
    });
    
    // Initial setup
    updateDots();
    moveToSlide(0);
}

// Initialize on page load
window.addEventListener('load', function() {
    initParticleNetwork('hero-network-canvas', 'rgba(29, 78, 216, 0.08)', 'rgba(29, 78, 216, 0.05)');
    initWorkCarousel();
});
