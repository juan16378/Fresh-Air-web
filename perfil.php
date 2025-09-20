<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Perfil</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ===== Reset y Variables ===== */
* { 
  margin: 0; 
  padding: 0; 
  box-sizing: border-box; 
}

:root {
  --primary-gradient: linear-gradient(135deg, #1e3c72, #2a9d8f);
  --header-gradient: linear-gradient(90deg, #1e3c72, #2a9d8f);
  --button-gradient: linear-gradient(90deg, #2a9d8f, #1e3c72);
  --glass-bg: rgba(255,255,255,0.08);
  --glass-border: rgba(255,255,255,0.2);
  --text-primary: #fff;
  --text-secondary: #e0f7fa;
  --shadow-light: rgba(0,0,0,0.1);
  --shadow-medium: rgba(0,0,0,0.3);
  --shadow-heavy: rgba(0,0,0,0.5);
}

body {
  font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
  background: var(--primary-gradient);
  color: var(--text-primary);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  line-height: 1.6;
  overflow-x: hidden;
}

/* Fondo animado */
body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: 
    radial-gradient(circle at 25% 25%, rgba(255,255,255,0.05) 0%, transparent 50%),
    radial-gradient(circle at 75% 75%, rgba(255,255,255,0.03) 0%, transparent 50%),
    radial-gradient(circle at 50% 50%, rgba(255,255,255,0.02) 0%, transparent 50%);
  z-index: -1;
  animation: backgroundFloat 15s infinite ease-in-out;
}

@keyframes backgroundFloat {
  0%, 100% { transform: translateY(0px) rotate(0deg); }
  33% { transform: translateY(-10px) rotate(0.5deg); }
  66% { transform: translateY(5px) rotate(-0.5deg); }
}

/* ===== Header Mejorado ===== */
header {
  background: var(--header-gradient);
  padding: 25px 40px;
  display: flex; 
  justify-content: space-between; 
  align-items: center;
  box-shadow: 0 8px 32px var(--shadow-medium);
  position: sticky; 
  top: 0; 
  z-index: 1000;
  border-bottom-left-radius: 20px; 
  border-bottom-right-radius: 20px;
  backdrop-filter: blur(20px);
  border-bottom: 1px solid var(--glass-border);
}

header .pageTitle { 
  font-size: 2.5rem; 
  font-weight: 800; 
  background: linear-gradient(45deg, #fff, #e0f7fa);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  text-shadow: 0 0 20px rgba(255,255,255,0.3);
  letter-spacing: -0.5px;
}

header nav { 
  display: flex; 
  gap: 20px; 
}

header nav a {
  background: var(--glass-bg);
  backdrop-filter: blur(15px);
  padding: 15px 28px;
  border-radius: 15px;
  text-decoration: none; 
  font-weight: 600; 
  color: var(--text-primary);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  font-size: 1rem;
  border: 1px solid var(--glass-border);
  position: relative;
  overflow: hidden;
}

header nav a::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s;
}

header nav a:hover::before {
  left: 100%;
}

header nav a:hover { 
  background: rgba(255,255,255,0.2);
  transform: translateY(-2px) scale(1.05);
  box-shadow: 0 10px 25px var(--shadow-medium);
}

/* ===== Layout Principal Mejorado ===== */
main {
  display: grid;
  grid-template-columns: 350px 1fr 1fr;
  grid-template-rows: auto auto;
  gap: 35px;
  padding: 60px;
  width: 100%; 
  max-width: 1600px;
  margin: auto;
  animation: slideUpContent 0.8s ease-out;
}

@keyframes slideUpContent {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media(max-width: 1200px){
  main { 
    grid-template-columns: 1fr 1fr;
    grid-template-rows: auto auto auto;
  }
  
  .userContent {
    grid-column: 1 / -1;
  }
}

@media(max-width: 768px){
  main { 
    grid-template-columns: 1fr;
    padding: 30px 20px;
    gap: 25px;
  }
}

/* ===== Tarjetas Mejoradas ===== */
.card {
  background: var(--glass-bg);
  backdrop-filter: blur(25px);
  border-radius: 25px;
  padding: 40px 30px;
  box-shadow: 
    0 15px 35px var(--shadow-medium),
    inset 0 1px 0 rgba(255,255,255,0.1);
  border: 1px solid var(--glass-border);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
}

.card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg, #2a9d8f, #1e3c72, #2a9d8f);
  background-size: 200% 100%;
  animation: cardShimmer 3s infinite;
}

@keyframes cardShimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}

.card:hover { 
  transform: translateY(-8px) scale(1.02);
  box-shadow: 
    0 25px 50px var(--shadow-heavy),
    inset 0 1px 0 rgba(255,255,255,0.2);
}

/* ===== Perfil de Usuario Mejorado ===== */
.userContent {
  text-align: center;
  grid-row: span 2;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background: linear-gradient(145deg, var(--glass-bg), rgba(255,255,255,0.05));
}

.userAvatar {
  width: 140px; 
  height: 140px;
  border-radius: 50%;
  margin: 0 auto 25px auto;
  background: linear-gradient(145deg, rgba(255,255,255,0.15), rgba(255,255,255,0.05));
  display: flex; 
  align-items: center; 
  justify-content: center;
  font-size: 3.5rem; 
  font-weight: 800;
  border: 3px solid rgba(255,255,255,0.2);
  box-shadow: 
    0 15px 35px var(--shadow-medium),
    inset 0 2px 0 rgba(255,255,255,0.1);
  position: relative;
  overflow: hidden;
  animation: avatarPulse 2s infinite ease-in-out;
}

@keyframes avatarPulse {
  0%, 100% { 
    box-shadow: 
      0 15px 35px var(--shadow-medium),
      inset 0 2px 0 rgba(255,255,255,0.1),
      0 0 0 0 rgba(42, 157, 143, 0.4);
  }
  50% { 
    box-shadow: 
      0 15px 35px var(--shadow-medium),
      inset 0 2px 0 rgba(255,255,255,0.1),
      0 0 0 10px rgba(42, 157, 143, 0);
  }
}

.userContent h2 { 
  font-size: 2.2rem; 
  margin-bottom: 12px; 
  font-weight: 700;
  background: linear-gradient(45deg, #fff, #e0f7fa);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.userContent p { 
  font-size: 1.2rem; 
  margin-bottom: 35px; 
  color: var(--text-secondary);
  font-weight: 400;
  opacity: 0.9;
}

.editInfomation {
  padding: 16px 35px;
  border: none; 
  border-radius: 15px;
  background: var(--button-gradient);
  color: var(--text-primary); 
  font-weight: 600; 
  font-size: 1.1rem;
  cursor: pointer; 
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 8px 25px var(--shadow-medium);
  position: relative;
  overflow: hidden;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.editInfomation::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s;
}

.editInfomation:hover::before {
  left: 100%;
}

.editInfomation:hover {
  background: linear-gradient(90deg, #1e3c72, #2a9d8f);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 15px 40px var(--shadow-heavy);
}

/* ===== Secciones de Contenido Mejoradas ===== */
.sectionCard {
  animation: fadeInSection 1s ease-out;
}

.sectionCard:nth-child(2) {
  animation-delay: 0.2s;
}

.sectionCard:nth-child(3) {
  animation-delay: 0.4s;
}

@keyframes fadeInSection {
  from {
    opacity: 0;
    transform: translateX(30px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.sectionCard h2 {
  margin-bottom: 30px;
  font-size: 1.8rem;
  text-align: center;
  font-weight: 700;
  background: linear-gradient(45deg, #2a9d8f, #1e3c72);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  position: relative;
}

.sectionCard h2::after {
  content: '';
  position: absolute;
  bottom: -10px;
  left: 50%;
  transform: translateX(-50%);
  width: 60px;
  height: 3px;
  background: linear-gradient(90deg, #2a9d8f, #1e3c72);
  border-radius: 2px;
}

/* ===== Tablas Mejoradas ===== */
.sectionCard table {
  width: 100%; 
  border-collapse: collapse; 
  border-radius: 15px; 
  overflow: hidden;
  font-size: 1rem; 
  color: var(--text-primary); 
  text-align: center;
  box-shadow: 0 10px 25px var(--shadow-medium);
  background: rgba(255,255,255,0.03);
}

.sectionCard thead { 
  background: var(--header-gradient);
  position: relative;
}

.sectionCard thead::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 2px;
  background: linear-gradient(90deg, #2a9d8f, #1e3c72, #2a9d8f);
}

.sectionCard th, .sectionCard td { 
  padding: 18px 15px; 
  border-bottom: 1px solid rgba(255,255,255,0.1);
  transition: all 0.3s ease;
}

.sectionCard th {
  font-weight: 700;
  font-size: 1.1rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.sectionCard tbody tr {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  border-bottom: 1px solid rgba(255,255,255,0.05);
}

.sectionCard tbody tr:nth-child(even) { 
  background: rgba(255,255,255,0.03); 
}

.sectionCard tbody tr:hover { 
  background: linear-gradient(90deg, rgba(42, 157, 143, 0.1), rgba(30, 60, 114, 0.1));
  transform: scale(1.01);
  box-shadow: 0 5px 15px var(--shadow-medium);
}

/* ===== Botón Volver Mejorado ===== */
.btnVolver {
  position: fixed; 
  bottom: 30px; 
  right: 30px;
  background: var(--button-gradient);
  padding: 20px 30px; 
  border-radius: 25px;
  font-size: 1.1rem; 
  font-weight: 700; 
  color: var(--text-primary);
  text-decoration: none;
  box-shadow: 0 10px 30px var(--shadow-medium);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  backdrop-filter: blur(15px);
  border: 1px solid var(--glass-border);
  z-index: 999;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.btnVolver:hover {
  background: linear-gradient(90deg, #1e3c72, #2a9d8f);
  transform: translateY(-5px) scale(1.1);
  box-shadow: 0 20px 40px var(--shadow-heavy);
}

/* ===== Modal Mejorado ===== */
.settingsModal {
  position: fixed; 
  top: 0; 
  left: 0; 
  width: 100%; 
  height: 100%;
  background: rgba(30,60,114,0.9);
  backdrop-filter: blur(10px);
  display: none;
  justify-content: center; 
  align-items: center;
  z-index: 10000;
  animation: modalFadeIn 0.3s ease;
}

@keyframes modalFadeIn {
  from {
    opacity: 0;
    backdrop-filter: blur(0px);
  }
  to {
    opacity: 1;
    backdrop-filter: blur(10px);
  }
}

.settingsContainer {
  background: var(--glass-bg);
  backdrop-filter: blur(25px);
  width: 95%; 
  max-width: 1000px;
  border-radius: 25px;
  display: flex; 
  overflow: hidden;
  box-shadow: 0 25px 60px var(--shadow-heavy);
  border: 1px solid var(--glass-border);
  animation: modalSlideIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(50px) scale(0.9);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.settingsSidebar {
  width: 280px;
  background: var(--header-gradient);
  color: var(--text-primary); 
  padding: 40px 25px;
  display: flex; 
  flex-direction: column; 
  gap: 25px;
  position: relative;
}

.settingsSidebar::after {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  width: 1px;
  height: 100%;
  background: linear-gradient(180deg, transparent, rgba(255,255,255,0.2), transparent);
}

.settingsSidebar h3 { 
  font-size: 1.5rem; 
  margin-bottom: 25px; 
  font-weight: 700;
}

.settingsSidebar ul { 
  list-style: none; 
  display: flex; 
  flex-direction: column; 
  gap: 15px; 
}

.settingsSidebar ul li {
  cursor: pointer; 
  padding: 15px 20px;
  border-radius: 12px; 
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  font-size: 1.1rem;
  font-weight: 500;
  position: relative;
  overflow: hidden;
}

.settingsSidebar ul li::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  width: 0;
  height: 100%;
  background: rgba(255,255,255,0.1);
  transition: width 0.3s ease;
}

.settingsSidebar ul li.active::before,
.settingsSidebar ul li:hover::before {
  width: 100%;
}

.settingsSidebar ul li.active, 
.settingsSidebar ul li:hover {
  background: rgba(255,255,255,0.15);
  transform: translateX(5px);
}

.settingsContent { 
  flex: 1; 
  padding: 40px; 
  color: var(--text-primary); 
}

.settingsHeader {
  display: flex; 
  justify-content: space-between; 
  align-items: center;
  margin-bottom: 30px;
  padding-bottom: 20px;
  border-bottom: 1px solid var(--glass-border);
}

.settingsHeader h3 {
  font-size: 1.8rem;
  font-weight: 700;
  background: linear-gradient(45deg, #2a9d8f, #1e3c72);
  background-clip: text;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.closeBtn {
  border: none; 
  background: rgba(255,255,255,0.1);
  width: 45px;
  height: 45px;
  border-radius: 50%;
  font-size: 1.5rem; 
  cursor: pointer; 
  color: var(--text-primary);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  display: flex;
  align-items: center;
  justify-content: center;
}

.closeBtn:hover { 
  background: rgba(239, 68, 68, 0.2);
  color: #ef4444;
  transform: scale(1.1) rotate(90deg);
}

.settingsPanel {
  display: none; 
  flex-direction: column; 
  gap: 25px;
}

.settingsPanel.active { 
  display: flex; 
  animation: panelSlideIn 0.5s ease;
}

@keyframes panelSlideIn {
  from {
    opacity: 0;
    transform: translateX(20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.settingsPanel label { 
  font-weight: 600; 
  margin-bottom: 8px; 
  font-size: 1.1rem;
  color: var(--text-secondary);
}

.settingsPanel input {
  padding: 15px 20px; 
  border-radius: 12px;
  border: 2px solid rgba(255,255,255,0.2);
  font-size: 1.1rem;
  background: rgba(255,255,255,0.1); 
  color: var(--text-primary);
  backdrop-filter: blur(10px);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  outline: none;
}

.settingsPanel input:focus {
  border-color: #2a9d8f;
  background: rgba(255,255,255,0.15);
  box-shadow: 0 0 20px rgba(42, 157, 143, 0.3);
  transform: translateY(-2px);
}

.settingsPanel input::placeholder {
  color: rgba(255,255,255,0.5);
}

.btnSave {
  background: var(--button-gradient);
  color: var(--text-primary); 
  padding: 15px 30px;
  border: none; 
  border-radius: 12px;
  cursor: pointer; 
  font-weight: 700;
  font-size: 1.1rem;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
  align-self: flex-start;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  box-shadow: 0 8px 25px var(--shadow-medium);
  position: relative;
  overflow: hidden;
}

.btnSave::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s;
}

.btnSave:hover::before {
  left: 100%;
}

.btnSave:hover { 
  background: linear-gradient(90deg, #1e3c72, #2a9d8f);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 15px 40px var(--shadow-heavy);
}

/* Panel eliminar especial */
#panel-delete {
  text-align: center;
}

#panel-delete h4 {
  font-size: 1.4rem;
  margin-bottom: 25px;
  color: #ef4444;
  font-weight: 600;
}

#panel-delete .btnSave {
  background: linear-gradient(135deg, #ef4444, #dc2626);
  margin: 0 auto;
}

#panel-delete .btnSave:hover {
  background: linear-gradient(135deg, #dc2626, #b91c1c);
}

/* Responsive para modal */
@media(max-width: 768px) {
  .settingsContainer {
    flex-direction: column;
    width: 95%;
    max-height: 90vh;
    overflow-y: auto;
  }
  
  .settingsSidebar {
    width: 100%;
    flex-direction: row;
    padding: 20px;
    overflow-x: auto;
  }
  
  .settingsSidebar ul {
    flex-direction: row;
    min-width: max-content;
  }
  
  .settingsContent {
    padding: 30px 20px;
  }
}
</style>
</head>
<body>

<!-- ===== HEADER ===== -->
<header>
  <div class="pageTitle">✨ Mi Perfil</div>
  <nav><a href="ventilador.php">🚪 Cerrar Sesión</a></nav>
</header>

<!-- ===== CONTENIDO PRINCIPAL ===== -->
<main>
  <!-- Perfil del Usuario -->
  <aside class="card userContent">
    <div class="userAvatar">
      <?php echo strtoupper(substr($_SESSION['nombre'] ?? 'U',0,1)); ?>
    </div>
    <h2><?php echo $_SESSION['nombre'] ?? 'Usuario'; ?></h2>
    <p><?php echo $_SESSION['correo'] ?? 'usuario@ejemplo.com'; ?></p>
    <button class="editInfomation">⚙️ Editar Información</button>
  </aside>

  <!-- Horarios y Compras -->
  <section class="card sectionCard">
    <h2>🕒 Mis horarios programados</h2>
    <div id="tablaHorarios"></div>
  </section>

  <section class="card sectionCard">
    <h2>🛒 Mis Compras</h2>
    <div id="tablaCompras"></div>
  </section>
</main>

<!-- ===== BOTÓN VOLVER ===== -->
<a href="PrincipalVentilador.html" class="btnVolver">⬅ Volver</a>

<!-- ===== MODAL DE CONFIGURACIÓN ===== -->
<div class="settingsModal">
  <div class="settingsContainer">
    <!-- Sidebar de Opciones -->
    <aside class="settingsSidebar">
      <h3>🔧 Modificar Perfil</h3>
      <ul>
        <li class="active" data-panel="info">👤 Información</li>
        <li data-panel="password">🔒 Contraseña</li>
        <li data-panel="delete">🗑️ Eliminar Cuenta</li>
      </ul>
    </aside>

    <!-- Contenido del Modal -->
    <section class="settingsContent">
      <div class="settingsHeader">
        <h3 id="panelTitle">👤 Información</h3>
        <button class="closeBtn">✖</button>
      </div>

      <!-- Panel Información -->
      <div class="settingsPanel active" id="panel-info">
        <form action="updateProfile.php" method="post">                     
          <label>📝 Nombre de usuario</label>
          <input type="text" name="nombre" value="<?php echo $_SESSION['nombre'] ?? ''; ?>" required placeholder="Ingresa tu nombre">
          
          <label>📧 Correo electrónico</label>
          <input type="email" name="correo" value="<?php echo $_SESSION['correo'] ?? ''; ?>" required placeholder="Ingresa tu correo">
          
          <button type="submit" class="btnSave">💾 Guardar Cambios</button>
        </form>
      </div>

      <!-- Panel Contraseña -->
      <div class="settingsPanel" id="panel-password">
        <form action="updatePassword.php" method="post">
          <label>🔐 Nueva Contraseña</label>
          <input type="password" name="password" required placeholder="Ingresa una nueva contraseña">
          
          <button type="submit" class="btnSave">🔄 Cambiar Contraseña</button>
        </form>
      </div>

      <!-- Panel Eliminar Cuenta -->
      <div class="settingsPanel" id="panel-delete">
        <h4>⚠️ ¿Seguro que quieres eliminar tu cuenta?</h4>
        <p style="margin-bottom: 25px; opacity: 0.8;">Esta acción no se puede deshacer.</p>
        <form action="delete.php" method="POST">
          <button type="submit" class="btnSave" style="background: linear-gradient(135deg, #ef4444, #dc2626)">🗑️ Eliminar Definitivamente</button>
        </form>
      </div>
    </section>
  </div>
</div>

<script>
/* ===== Lógica del Modal y Navegación ===== */
const sidebarItems = document.querySelectorAll(".settingsSidebar ul li");
const panels = document.querySelectorAll(".settingsPanel");
const panelTitle = document.getElementById("panelTitle");
const modal = document.querySelector(".settingsModal");

// Mapeo de títulos con iconos
const panelTitles = {
  'info': '👤 Información',
  'password': '🔒 Contraseña',
  'delete': '🗑️ Eliminar Cuenta'
};

// Cambiar entre paneles del modal
sidebarItems.forEach(item => {
  item.addEventListener("click", () => {
    sidebarItems.forEach(i => i.classList.remove("active"));
    item.classList.add("active");
    const target = item.getAttribute("data-panel");
    panels.forEach(p => p.classList.remove("active"));
    document.getElementById(`panel-${target}`).classList.add("active");
    panelTitle.textContent = panelTitles[target];
  });
});

// Abrir y cerrar modal
document.querySelector(".editInfomation").addEventListener("click", () => {
  modal.style.display = "flex";
});

document.querySelector(".closeBtn").addEventListener("click", () => {
  modal.style.display = "none";
});

// Cerrar modal al hacer clic fuera
modal.addEventListener("click", (e) => {
  if (e.target === modal) {
    modal.style.display = "none";
  }
});

/* ===== Cargar Horarios desde PHP ===== */
async function cargarHorarios(){
  try {
    const res = await fetch('listar_horarios.php');
    const data = await res.json();
    
    let html = `
      <table>
        <thead>
          <tr>
            <th>🌅 Encendido</th>
            <th>🌙 Apagado</th>
          </tr>
        </thead>
        <tbody>
    `;
    
    if(data.length > 0) {
      data.forEach(h => {
        html += `
          <tr>
            <td>${h.hora_encendido}</td>
            <td>${h.hora_apagado}</td>
          </tr>
        `;
      });
    } else {
      html += `
        <tr>
          <td colspan="2" style="opacity: 0.7; font-style: italic;">
            📅 No tienes horarios programados
          </td>
        </tr>
      `;
    }
    
    html += '</tbody></table>';
    document.getElementById('tablaHorarios').innerHTML = html;
  } catch (error) {
    document.getElementById('tablaHorarios').innerHTML = `
      <div style="text-align: center; padding: 20px; opacity: 0.7;">
        ⚠️ Error al cargar los horarios
      </div>
    `;
  }
}

/* ===== Cargar Compras desde PHP ===== */
async function cargarCompras(){
  try {
    const res = await fetch('listar_compras.php');
    const data = await res.json();
    
    let html = `
      <table>
        <thead>
          <tr>
            <th>📦 Producto</th>
            <th>📊 Cantidad</th>
            <th>💰 Precio</th>
            <th>📅 Fecha</th>
          </tr>
        </thead>
        <tbody>
    `;
    
    if(data.length > 0){
      data.forEach(compra => {
        html += `
          <tr>
            <td>${compra.nombre}</td>
            <td>${compra.cantidad}</td>
            <td style="color: #2a9d8f; font-weight: 600;">${compra.precio}</td>
            <td>${new Date(compra.fecha).toLocaleDateString('es-ES')}</td>
          </tr>
        `;
      });
    } else {
      html += `
        <tr>
          <td colspan="4" style="opacity: 0.7; font-style: italic;">
            🛒 No tienes compras registradas
          </td>
        </tr>
      `;
    }
    
    html += '</tbody></table>';
    document.getElementById('tablaCompras').innerHTML = html;
  } catch (error) {
    document.getElementById('tablaCompras').innerHTML = `
      <div style="text-align: center; padding: 20px; opacity: 0.7;">
        ⚠️ Error al cargar las compras
      </div>
    `;
  }
}

// Cargar datos al iniciar
document.addEventListener('DOMContentLoaded', () => {
  cargarHorarios();
  cargarCompras();
});

// Animación de entrada para las tablas
function animateTableRows() {
  const rows = document.querySelectorAll('tbody tr');
  rows.forEach((row, index) => {
    row.style.opacity = '0';
    row.style.transform = 'translateY(20px)';
    setTimeout(() => {
      row.style.transition = 'all 0.5s ease';
      row.style.opacity = '1';
      row.style.transform = 'translateY(0)';
    }, index * 100);
  });
}

</script>
</body>
</html>