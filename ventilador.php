<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fresh Air Web</title>
    <meta name="description" content="Desarrollo web moderno y fresco">
    <meta name="keywords" content="html, css, web, página, desarrollo">
 <link rel="stylesheet" href="Ventilador.css">


 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>
   <section class="hero">
  <!-- Ventilador animado moderno -->
  <div class="fan-container">
    <div class="fan">
      <div class="blade"></div>
      <div class="blade"></div>
      <div class="blade"></div>
      <div class="blade"></div>
      <div class="center"></div>
    </div>
  </div>

  <!-- Contenido del inicio -->
  <div class="hero-content">
    <h1 class="hero-title">Fresh Air Web</h1>
    <p class="hero-subtitle">Controla tu ventilador desde la web</p>
  </div>
    <!-- Flecha animada para deslizar -->
  <a href="#inicio" class="flecha-abajo">
    <i class="fas fa-chevron-down"></i>
  </a>
</section>

</section>

<style>
/* ===== RESET ===== */
* { margin:0; padding:0; box-sizing:border-box; }
html, body { width:100%; height:100%; font-family:'Arial',sans-serif; }

/* ===== HERO ===== */
.hero {
  position: relative;
  width: 100%;
  height: 100vh;
  overflow: hidden;
  background: linear-gradient(135deg, #019772, #000a66);
  display: flex;
  justify-content: center;
  align-items: center;
  text-align: center;
  color: #fff;
}

/* ===== VENTILADOR REDISEÑADO ===== */
.fan-container {
  position: absolute;
  top: 50%;
  left: 50%;
  width: 100%;
  height: 100%;
  transform: translate(-50%,-50%);
  display:flex;
  justify-content:center;
  align-items:center;
  z-index:0;
}

.fan {
  position: relative;
  width: 90vmin;
  height: 90vmin;
  border-radius: 50%;
  animation: spin 4s linear infinite;
}

/* Aspas aerodinámicas */
.blade {
  position: absolute;
  width: 35%;
  height: 8%;
  top: 50%;
  left: 50%;
  transform-origin: left center;
  background: rgba(255,255,255,0.25);
  border-radius: 20px 80px 80px 20px; /* punta más ancha hacia fuera */
  box-shadow: 0 0 15px rgba(255,255,255,0.3), 0 0 40px rgba(0,255,255,0.1);
  backdrop-filter: blur(2px);
}

.blade:nth-child(1) { transform: rotate(0deg) translateX(50%); }
.blade:nth-child(2) { transform: rotate(90deg) translateX(50%); }
.blade:nth-child(3) { transform: rotate(180deg) translateX(50%); }
.blade:nth-child(4) { transform: rotate(270deg) translateX(50%); }

/* Centro minimalista */
.center {
  position: absolute;
  width: 10%;
  height: 10%;
  top: 50%;
  left: 50%;
  transform: translate(-50%,-50%);
  border-radius: 50%;
  background: rgba(255,255,255,0.1);
  box-shadow: 0 0 20px rgba(0,255,255,0.5), inset 0 0 10px rgba(255,255,255,0.2);
}

/* Animación */
@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

/* Contenido */
.hero-content {
  position: relative;
  z-index: 1;
  max-width: 90%;
}

.hero-title {
  font-size: 4rem;
  text-shadow: 2px 2px 15px rgba(0,0,0,0.7);
}

.hero-subtitle {
  font-size: 1.5rem;
  margin-top:1rem;
  text-shadow: 1px 1px 8px rgba(0,0,0,0.6);
}

/* Responsive */
@media (max-width:768px) {
  .hero-title{ font-size:3rem; }
  .hero-subtitle{ font-size:1.2rem; }
  .blade{ height:8%; }
}
/* ===== FLECHA ABAJO ===== */
.flecha-abajo {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 2.5rem;
  color: #fff;
  animation: mover 1.5s infinite;
  text-decoration: none;
  z-index: 2;
}

@keyframes mover {
  0%   { transform: translateX(-50%) translateY(0); }
  50%  { transform: translateX(-50%) translateY(12px); }
  100% { transform: translateX(-50%) translateY(0); }
}

.flecha-abajo:hover {
  color: #00ffd5;
}

</style>

    <!-- Header (aparece al hacer scroll) -->
    <header id="main-header">

    
        <div class="container">
            <div class="header-content">
                <a href="#" class="logo">Fresh Air Web</a>
                
                <nav>
                    <ul>
                        <li><a href="ventiladoregistro.php" class="login-superior">Iniciar Sesión</a></li>
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="#sobre-nosotros">Sobre Nosotros</a></li>
                        
                        
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main id="main-content">
        <div class="container">



        
            <!-- Sección de Inicio -->
            <section id="inicio">
                <h1>Bienvenido a Fresh Air Web</h1>
                <p>Somos un equipo apasionado por la tecnología y la sostenibilidad. En Fresh Air Web, nos dedicamos a crear soluciones innovadoras para mejorar la eficiencia energética y reducir el impacto ambiental de los dispositivos domésticos</p>
                
            </section>  




            <!-- Sobre nosotros -->
           
                
                
                    <!-- CARRUSEL -->
  


              <Section id="hero-2">
            <div>
                <button id="prev" class="arrow-button">&#10094;</button>
                <button id="next" class="arrow-button">&#10095;</button>
            </div>
              <!-- Carrusel -->
              <div class="hero-grid" id="heroGrid">
            
                <div class="text-grid">
                  <div class="text-slide active">
              
                    <h1>Sobre Nosotros</h1>
                    <p>Somos un equipo apasionado por la tecnología y la sostenibilidad. En Fresh Air Web, nos dedicamos a crear soluciones innovadoras para mejorar la eficiencia energética y reducir el impacto ambiental de los dispositivos domésticos.</p>
                  </div>
            
                  <div class="text-slide">
                    <h1>Nuestra Misión</h1>
                    <p>Desarrollar productos inteligentes y eficientes que cuiden del medio ambiente y hagan más cómodo tu hogar.</p>
                  </div>
            
                  <div class="text-slide">
                    <h1>Impacto Ambiental</h1>
                    <p>Reducimos el uso de materiales contaminantes, priorizamos eficiencia energética y promovemos hogares sostenibles.</p>
                  </div>
                </div>
            
                <div class="image-grid" id="imageGrid"></div>
                
              </div>
              </div>
            
              <script src="Vetilador.js"></script>
            </Section>
                



        </div>
    </main>




    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #006e53, #310069); color: white; padding: 25px 15px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
  <div style="max-width: 900px; margin: auto; display: flex; justify-content: space-around; flex-wrap: wrap; text-align: center; gap: 30px;">
        <!-- Sección: Sobre -->
        <div style="flex: 1 1 250px;">
          <h3 style="margin-bottom: 10px; font-size: 1.3rem; font-weight: bold; color:white">Fresh Air Web</h3>
          <p style="font-size: 1rem; line-height: 1.6; opacity: 0.9; color:white">
            Proyecto innovador para controlar tu ventilador desde la web de forma fácil y práctica.
          </p>
        </div>
        <!-- Sección: Contacto -->
        <div style="flex: 1 1 250px;">
          <h3 style="margin-bottom: 10px; font-size: 1.3rem; font-weight: bold; color:white">Contacto</h3>
          <p style="font-size: 1rem; line-height: 1.6; color:white">📧 freshairweb@gmail.com</p>
          <p style="font-size: 1rem; line-height: 1.6; color:white">📞 +57 300 123 4567</p>
          <p style="font-size: 1rem; line-height: 1.6; color:white">📍 Medellín, Colombia</p>
        </div>
      </div>
      <!-- Derechos -->
      <div style="text-align: center; margin-top: 20px; font-size: 0.9rem; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 12px; opacity: 0.85;">
        &copy; 2025 Fresh Air Web. Todos los derechos reservados.
      </div>
    </footer>

  </div>

  <!-- Derechos -->
  <div style="text-align: center; margin-top: 20px; font-size: 0.9rem; border-top: 1px solid rgba(255,255,255,0.3); padding-top: 12px; opacity: 0.85;">
    &copy; 2025 Fresh Air Web. Todos los derechos reservados.
  </div>
</footer>


    <!-- icono red social -->

   <div class="menu-flotante">
  <!-- Íconos que se expanden -->
  <a href="https://www.facebook.com/tu_pagina" class="icono red1" target="_blank">
  <i class="fab fa-facebook-f"></i>
</a>

<a href="https://www.instagram.com/tu_perfil" class="icono red2" target="_blank">
  <i class="fab fa-instagram"></i>
</a>

<a href="https://wa.me/573001234567" class="icono red3" target="_blank">
  <i class="fab fa-whatsapp"></i>
</a>

<a href="https://twitter.com/tu_usuario" class="icono red4" target="_blank">
  <i class="fa-brands fa-x-twitter"></i>
</a>

  <!-- Botón principal -->
  <div class="boton-principal" onclick="toggleMenu()">
    <i class="fas fa-plus"></i>
     </div>
     </div>
  
<script src="ventilador.js"></script>
  
</body>
</html>