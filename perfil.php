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
<link rel="stylesheet" href="css/perfill.css">
</head>
<body>

<!-- ===== HEADER ===== -->
<header>
  <div class="pageTitle">✨ Mi Perfil</div>
  <nav><a href="ventilador.html">🚪 Cerrar Sesión</a></nav>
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
    <h2>Mis horarios </h2>
    <div id="tablaHorarios"></div>
  </section>

  <section class="card sectionCard">
     <h2> Mis Compras</h2>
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
        <h3 id="panelTitle">👤 Información </h3>
        <button class="closeBtn">✖</button>
      </div>

      <!-- Panel Información -->
      <div class="settingsPanel active" id="panel-info">
        <form action="updateProfile.php" method="post">                     
          <label>📝 Nombre de usuario</label>
          <input type="text" name="nombre" value="<?php echo $_SESSION['nombre'] ?? ''; ?>" required placeholder="Ingresa tu nombre">
          <br>
          <label>📧 Correo electrónico</label>

          <input type="email" name="correo" value="<?php echo $_SESSION['correo'] ?? ''; ?>" required placeholder="Ingresa tu correo">
          <br>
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
            <div>No tienes compras registradas<div/>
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