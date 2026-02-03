// slider.js - Hero slider with smooth transitions and arrow navigation

document.addEventListener('DOMContentLoaded', function() {
    const heroSlides = document.querySelectorAll(".hero-slide");
    if (heroSlides.length === 0) return;
    
    let heroIndex = 0;
    let slideInterval;

    // Create slider arrows
    function createSliderArrows() {
        const slider = document.querySelector('.hero-slider');
        if (!slider) return;
        
        // Previous arrow
        const prevArrow = document.createElement('div');
        prevArrow.className = 'slider-arrow prev';
        prevArrow.innerHTML = '<i class="fas fa-chevron-left"></i>';
        prevArrow.addEventListener('click', () => {
            prevSlide();
        });
        
        // Next arrow
        const nextArrow = document.createElement('div');
        nextArrow.className = 'slider-arrow next';
        nextArrow.innerHTML = '<i class="fas fa-chevron-right"></i>';
        nextArrow.addEventListener('click', () => {
            nextSlide();
        });
        
        slider.appendChild(prevArrow);
        slider.appendChild(nextArrow);
    }

    function showSlide(index) {
        heroSlides.forEach((slide, i) => {
            slide.classList.toggle("active", i === index);
        });
        
        // Update navigation dots
        updateDots(index);
    }

    function prevSlide() {
        heroIndex = (heroIndex - 1 + heroSlides.length) % heroSlides.length;
        showSlide(heroIndex);
        resetSlideshow();
    }

    function nextSlide() {
        heroIndex = (heroIndex + 1) % heroSlides.length;
        showSlide(heroIndex);
        resetSlideshow();
    }

    function startSlideshow() {
        if (heroSlides.length > 1) {
            slideInterval = setInterval(nextSlide, 5000);
        }
    }

    function stopSlideshow() {
        clearInterval(slideInterval);
    }

    function resetSlideshow() {
        stopSlideshow();
        startSlideshow();
    }

    // Add navigation dots
    function createNavigationDots() {
        const slider = document.querySelector('.hero-slider');
        if (!slider) return;
        
        const dotsContainer = document.createElement('div');
        dotsContainer.className = 'slider-dots';
        
        heroSlides.forEach((_, index) => {
            const dot = document.createElement('span');
            dot.className = 'slider-dot';
            if (index === 0) dot.classList.add('active');
            
            dot.addEventListener('click', () => {
                heroIndex = index;
                showSlide(heroIndex);
                resetSlideshow();
            });
            
            dotsContainer.appendChild(dot);
        });
        
        slider.appendChild(dotsContainer);
    }

    function updateDots(activeIndex) {
        const dots = document.querySelectorAll('.slider-dot');
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === activeIndex);
        });
    }

    // Initialize slider
    function initSlider() {
        // Show first slide
        showSlide(heroIndex);
        
        // Create UI elements
        createNavigationDots();
        createSliderArrows();
        
        // Start slideshow
        startSlideshow();
        
        // Pause on hover
        const heroSlider = document.querySelector(".hero-slider");
        if (heroSlider) {
            heroSlider.addEventListener("mouseenter", stopSlideshow);
            heroSlider.addEventListener("mouseleave", startSlideshow);
        }
        
        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        });
    }

    // Initialize the slider
    initSlider();
});