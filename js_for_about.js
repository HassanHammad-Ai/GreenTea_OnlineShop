      // Wait for DOM to load before running JS
      document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.testimonial-item');
        let index = 0;
    
        function nextSlide() {
            slides[index].classList.remove('active');
            index = (index + 1) % slides.length;
            slides[index].classList.add('active');
        }
    
        function prevSlide() {
            slides[index].classList.remove('active');
            index = (index - 1 + slides.length) % slides.length;
            slides[index].classList.add('active');
        }
    
        // Attach event listeners (optional if using onclick)
        document.querySelector('.left-arrow').addEventListener('click', prevSlide);
        document.querySelector('.right-arrow').addEventListener('click', nextSlide);
    });