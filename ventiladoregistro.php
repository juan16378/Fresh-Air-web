<?php
// ventiladorregistro.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio de Sesión - Fresh Air Web</title>
  <link rel="stylesheet" href="css/registro.css">
</head>
<body>
  <!-- MODAL LOGIN -->
  <div class="overlay" id="modalLogin">
    <div class="modal-contenido">
      <span class="cerrar" onclick="cerrarModal()">&times;</span>

      <!-- Tabs -->
      <div class="tabs">
        <button class="tab activo" onclick="mostrarFormulario('login')">Iniciar Sesión</button>
        <button class="tab" onclick="mostrarFormulario('registro')">Registro</button>
      </div>

      <!-- Formulario Iniciar Sesión -->
      <form id="formLogin" class="formulario visible" action="login.php" method="POST">
        <div class="form-group">
          <input type="email" id="loginCorreo" name="correo" placeholder="Correo electrónico" required>
          <div class="error-message" id="loginEmailError"></div>
        </div>
        
        <div class="form-group campo-password">
          <input type="password" id="loginPassword" name="contrasena" placeholder="Contraseña" required>
          <span class="toggle-password" onclick="togglePassword('loginPassword', this)">👁️</span>
          <div class="error-message" id="loginPasswordError"></div>
        </div>
        
        <button type="submit" class="boton-entrar">Entrar</button>
        <div class="success-message" id="loginSuccess"></div>
      </form>

      <!-- Formulario Registro -->
      <form id="formRegistro" class="formulario" action="registro.php" method="POST">
        <div class="form-group">
          <input type="text" id="nombre" name="nombre" placeholder="Nombre" required>
        </div>
        
        <div class="form-group">
          <input type="text" id="apellido" name="apellido" placeholder="Apellido" required>
        </div>
        
        <div class="form-group">
          <input type="email" id="correo" name="correo" placeholder="Correo electrónico" required>
        </div>
        
        <div class="form-group campo-password">
          <input type="password" id="registroPassword" name="contrasena" placeholder="Contraseña (mínimo 6 caracteres)" required>
          <span class="toggle-password" onclick="togglePassword('registroPassword', this)">👁️</span>
        </div>
        
        <button type="submit" class="boton-entrar">Registrarse</button>
        
      </form>
    </div>
  </div>

  <script>
    // Función para mostrar/ocultar contraseña
    function togglePassword(inputId, icon) {
      const input = document.getElementById(inputId);
      if (input.type === 'password') {
        input.type = 'text';
        icon.textContent = '🙈';
      } else {
        input.type = 'password';
        icon.textContent = '👁️';
      }
    }

    // Función para cambiar entre formularios
    function mostrarFormulario(tipo) {
      const loginForm = document.getElementById('formLogin');
      const registroForm = document.getElementById('formRegistro');
      const tabs = document.querySelectorAll('.tab');

      // Limpiar mensajes de error
      document.querySelectorAll('.error-message, .success-message').forEach(msg => {
        msg.style.display = 'none';
        msg.textContent = '';
      });

      // Remover clases activas
      tabs.forEach(tab => tab.classList.remove('activo'));
      loginForm.classList.remove('visible');
      registroForm.classList.remove('visible');

      if (tipo === 'login') {
        loginForm.classList.add('visible');
        tabs[0].classList.add('activo');
      } else {
        registroForm.classList.add('visible');
        tabs[1].classList.add('activo');
      }
    }

    // Función para cerrar modal
    function cerrarModal() {
      window.location.href = 'ventilador.html';
    }

    // Limpiar errores
    function limpiarErrores() {
      document.querySelectorAll('.error-message, .success-message').forEach(msg => {
        msg.style.display = 'none';
        msg.textContent = '';
      });
    }

  </script>
</body>
</html>