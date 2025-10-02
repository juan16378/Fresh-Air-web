document.addEventListener('DOMContentLoaded', () => {
  const header = document.getElementById('main-header');
  header.classList.add('visible'); // visible desde el inicio
});

// Variables globales para el carrusel
        let index = 0;
        let autoSlide;
        const textSlides = document.querySelectorAll('.text-slide');
        const heroGrid = document.getElementById('heroGrid');
        const imageGrid = document.getElementById('imageGrid');
        
        // Imágenes de fondo para el carrusel
        const backgroundImages = [
            'url("img/Flux_Dev_A_small_table_fan_minimalist_design_light_greywhite_c_3.jpg")',
            'url("img/Lucid_Origin_A_sleek_and_elegant_portable_USB_fan_compact_and__2.jpg")',
            'url("img/Lucid_Origin_A_small_table_fan_minimalist_design_light_greywhi_3.jpg")',
            'linear-gradient(135deg, #4facfe, #00f2fe)'
        ];

        // Smooth scrolling para los enlaces del menú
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

        // Mostrar header al hacer scroll
        window.addEventListener('scroll', function() {
            const header = document.getElementById('main-header');
            const heroSection = document.querySelector('.hero');
            
            if (window.scrollY > heroSection.offsetHeight * 0.8) {
                header.classList.add('visible');
            } else {
                header.classList.remove('visible');
            }
        });

        // Funciones del carrusel
        function showSlide(n) {
            textSlides.forEach(slide => slide.classList.remove('active'));
            textSlides[n].classList.add('active');
            imageGrid.style.backgroundImage = backgroundImages[n];
        }

        function nextSlide() {
            index = (index + 1) % textSlides.length;
            showSlide(index);
        }

        function prevSlide() {
            index = (index - 1 + textSlides.length) % textSlides.length;
            showSlide(index);
        }

        // Event listeners para las flechas
        document.getElementById('next').addEventListener('click', () => {
            nextSlide();
            resetAutoSlide();
        });

        document.getElementById('prev').addEventListener('click', () => {
            prevSlide();
            resetAutoSlide();
        });

        // Controles de teclado
        window.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowRight') {
                nextSlide();
                resetAutoSlide();
            } else if (e.key === 'ArrowLeft') {
                prevSlide();
                resetAutoSlide();
            }
        });

        // Auto avanzar cada 5 segundos
        function startAutoSlide() {
            autoSlide = setInterval(nextSlide, 5000);
        }

        function resetAutoSlide() {
            clearInterval(autoSlide);
            startAutoSlide();
        }

        // Swipe con mouse
        let startX = 0;
        let endX = 0;
        let isDragging = false;

        heroGrid.addEventListener('mousedown', (e) => {
            startX = e.clientX;
            isDragging = true;
            clearInterval(autoSlide);
        });

        heroGrid.addEventListener('mousemove', (e) => {
            if (isDragging) {
                endX = e.clientX;
            }
        });

        heroGrid.addEventListener('mouseup', () => {
            if (!isDragging) return;
            const diff = endX - startX;
            if (diff > 50) {
                prevSlide();
            } else if (diff < -50) {
                nextSlide();
            }
            isDragging = false;
            startX = 0;
            endX = 0;
            startAutoSlide();
        });

        // Para pantallas táctiles
        heroGrid.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            clearInterval(autoSlide);
        });

        heroGrid.addEventListener('touchend', (e) => {
            const endX = e.changedTouches[0].clientX;
            const diff = endX - startX;
            if (diff > 50) {
                prevSlide();
            } else if (diff < -50) {
                nextSlide();
            }
            resetAutoSlide();
        });

        // Función para el menú flotante de redes sociales
        function toggleMenu() {
            const menu = document.querySelector('.menu-flotante');
            menu.classList.toggle('activo');
        }

        // Animaciones al hacer scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('section');
            const scrollPos = window.scrollY + window.innerHeight * 0.8;
            
            sections.forEach(section => {
                if (section.offsetTop < scrollPos) {
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }
            });
        });

        // Inicializar animaciones
        document.addEventListener('DOMContentLoaded', function() {
            const sections = document.querySelectorAll('#main-content section');
            sections.forEach(section => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            });
            
            // Inicializar carrusel
            showSlide(index);
            startAutoSlide();
        });