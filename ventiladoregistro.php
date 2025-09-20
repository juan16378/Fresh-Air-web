<?php
// ventiladorregistro.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio de Sesión - Fresh Air Web</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #019772 0%, #1b0066 100%);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.8);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .modal-contenido {
      background: white;
      padding: 40px;
      border-radius: 15px;
      width: 90%;
      max-width: 450px;
      position: relative;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
      animation: slideIn 0.5s ease-out;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: scale(0.8) translateY(-50px);
      }
      to {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    .cerrar {
      position: absolute;
      top: 15px;
      right: 20px;
      font-size: 28px;
      cursor: pointer;
      color: #666;
      transition: all 0.3s;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }

    .cerrar:hover {
      color: #019772;
      background: rgba(1, 151, 114, 0.1);
      transform: rotate(90deg);
    }

    .tabs {
      display: flex;
      margin-bottom: 30px;
      border-bottom: 2px solid #f0f0f0;
      border-radius: 8px 8px 0 0;
      overflow: hidden;
    }

    .tab {
      flex: 1;
      padding: 16px 20px;
      background: #f8f9fa;
      border: none;
      cursor: pointer;
      font-size: 16px;
      font-weight: 500;
      color: #666;
      transition: all 0.3s ease;
      position: relative;
    }

    .tab:first-child {
      border-radius: 8px 0 0 0;
    }

    .tab:last-child {
      border-radius: 0 8px 0 0;
    }

    .tab.activo {
      background: linear-gradient(135deg, #019772, #1b0066);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(1, 151, 114, 0.3);
    }

    .formulario {
      display: none;
    }

    .formulario.visible {
      display: block;
      animation: fadeInUp 0.4s ease-out;
    }

    @keyframes fadeInUp {
      from { 
        opacity: 0; 
        transform: translateY(20px); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0); 
      }
    }

    .form-group {
      margin-bottom: 24px;
      position: relative;
    }

    .form-group input {
      width: 100%;
      padding: 16px;
      border: 2px solid #e1e5e9;
      border-radius: 10px;
      font-size: 16px;
      transition: all 0.3s ease;
      background: #fafbfc;
    }

    .form-group input:focus {
      outline: none;
      border-color: #019772;
      background: white;
      box-shadow: 0 0 0 3px rgba(1, 151, 114, 0.1);
      transform: translateY(-1px);
    }

    .campo-password {
      position: relative;
    }

    .toggle-password {
      position: absolute;
      right: 16px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 18px;
      color: #666;
      transition: color 0.3s;
      user-select: none;
    }

    .toggle-password:hover {
      color: #019772;
    }

    .boton-entrar {
      width: 100%;
      padding: 16px;
      background: linear-gradient(135deg, #019772, #1b0066);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .boton-entrar::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s ease;
    }

    .boton-entrar:hover::before {
      left: 100%;
    }

    .boton-entrar:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(1, 151, 114, 0.4);
    }

    .error-message {
      color: #dc3545;
      font-size: 14px;
      margin-top: 8px;
      display: none;
    }

    .success-message {
      color: #28a745;
      font-size: 14px;
      margin-top: 8px;
      display: none;
    }

    @media (max-width: 480px) {
      .modal-contenido {
        margin: 20px;
        padding: 30px 25px;
      }

      .tab {
        padding: 14px 16px;
        font-size: 14px;
      }

      .form-group input {
        padding: 14px;
        font-size: 15px;
      }
    }
  </style>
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
      window.location.href = 'ventilador.php';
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