<?php 
session_start(); // Inicia la sesión
include 'db.php'; // Conecta con la base de datos

// =========================
// 🔹 Verificar si está logueado y si es admin
// =========================
if (!isset($_SESSION['id'])) { 
    // Si no hay sesión activa, redirige al login
    header("Location: ventiladoregistro.php");
    exit();
}

// =========================
// 🔹 Verificar el rol del usuario logueado
// =========================
$stmt = $conexion->prepare("SELECT rol FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($rol);
$stmt->fetch();
$stmt->close();

// Si el usuario no es admin, bloquea el acceso
if ($rol !== 'admin') {     
    echo "❌ No tienes permisos para acceder a esta página.";     
    exit(); 
}  

// =========================
// 🔹 Agregar usuario
// =========================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar_usuario'])) {     
    $nombre = $_POST['nombre'] ?? '';     
    $apellido = $_POST['apellido'] ?? '';     
    $correo = $_POST['correo'] ?? '';     
    $contrasena = $_POST['contrasena'] ?? '';     
    $rolNuevo = $_POST['rol'] ?? 'usuario';     

    // Si los campos no están vacíos
    if ($nombre && $apellido && $correo && $contrasena) {         
        // Cifrar la contraseña
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);         

        // Insertar usuario en la BD
        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, apellido, correo, contrasena, rol) VALUES (?, ?, ?, ?, ?)");         
        $stmt->bind_param("sssss", $nombre, $apellido, $correo, $hash, $rolNuevo);         
        $stmt->execute();         
        $stmt->close();         

        // Recargar página
        header("Location: admin.php");         
        exit();     
    } 
}  

// =========================
// 🔹 Eliminar usuario
// =========================
if (isset($_GET['eliminar'])) {     
    $idEliminar = intval($_GET['eliminar']);     

    // No se puede eliminar a sí mismo
    if ($idEliminar !== $_SESSION['id']) {         
        $conexion->query("DELETE FROM usuarios WHERE id = $idEliminar");     
    }     

    // Recargar página
    header("Location: admin.php");     
    exit(); 
}  

// =========================
// 🔹 Editar usuario
// =========================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar_usuario'])) {     
    $idEditar = intval($_POST['id']);     
    $nombre = $_POST['nombre'] ?? '';     
    $apellido = $_POST['apellido'] ?? '';     
    $correo = $_POST['correo'] ?? '';     
    $rolNuevo = $_POST['rol'] ?? 'usuario';     
    $contrasena = $_POST['contrasena'] ?? '';     

    // Si los campos obligatorios no están vacíos
    if ($idEditar && $nombre && $apellido && $correo) {         
        if ($contrasena) { // Si cambia la contraseña             
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);             
            $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, apellido=?, correo=?, contrasena=?, rol=? WHERE id=?");             
            $stmt->bind_param("sssssi", $nombre, $apellido, $correo, $hash, $rolNuevo, $idEditar);         
        } else { // Si NO cambia la contraseña             
            $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, apellido=?, correo=?, rol=? WHERE id=?");             
            $stmt->bind_param("ssssi", $nombre, $apellido, $correo, $rolNuevo, $idEditar);         
        }         
        $stmt->execute();         
        $stmt->close();         
        header("Location: admin.php");         
        exit();     
    } 
}  

// =========================
// 🔹 Obtener todos los usuarios
// =========================
$result = $conexion->query("SELECT id, nombre, apellido, correo, fecha_registro, rol FROM usuarios"); 
?>  

<!DOCTYPE html> 
<html lang="es"> 
<head> 
<meta charset="UTF-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1.0"> 
<title>Panel de Administrador</title> 

<!-- Fuente moderna -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"> 
<link rel="stylesheet" href="css\admin.css">



<script> 
// =========================
// 🔹 Confirmar eliminación
// =========================
function confirmarEliminacion(id) {     
    if(confirm("⚠️ ¿Seguro que quieres eliminar este usuario?")) {         
        window.location.href = "admin.php?eliminar=" + id;     
    } 
}  

// =========================
// 🔹 Mostrar formulario edición
// =========================
function mostrarEdicion(id) {     
    let form = document.getElementById("formEditar"+id);     
    let isVisible = form.style.display !== "none";          

    // Ocultar todos los formularios
    document.querySelectorAll('.edit-form').forEach(f => f.style.display = 'none');          

    // Mostrar el formulario actual
    if (!isVisible) {         
        form.style.display = "table-row";         
        form.style.animation = "slideDown 0.5s ease";     
    } 
}  
</script> 
</head> 

<body>  

<!-- =========================
     🔹 ENCABEZADO
     ========================= -->
<header>     
    <h1>⚙️ Panel de Administración</h1>     
    <p>Gestión avanzada de usuarios en Fresh Air Web</p> 
</header>  

<div class="main-container">     
    <div class="admin-card">                  

        <!-- =========================
             🔹 FORMULARIO AGREGAR USUARIO
             ========================= -->
        <div class="form-section">             
            <div class="form-title"> ➕ Agregar Nuevo Usuario </div>             
            <form method="POST">                 
                <div class="form-grid">                     
                    <input type="text" name="nombre" placeholder="Nombre" class="form-input" required>                     
                    <input type="text" name="apellido" placeholder="Apellido" class="form-input" required>                     
                    <input type="email" name="correo" placeholder="Correo electrónico" class="form-input" required>                     
                    <input type="password" name="contrasena" placeholder="Contraseña" class="form-input" required>                     
                    <select name="rol" class="form-select">                         
                        <option value="usuario">Usuario</option>                         
                        <option value="admin">Administrador</option>                     
                    </select>                     
                    <button type="submit" name="agregar_usuario" class="btn btn-add"> ➕ Crear Usuario </button>                 
                </div>             
            </form>         
        </div>          

        <!-- =========================
             🔹 TABLA DE USUARIOS
             ========================= -->
        <div class="table-container">             
            <table>                 
                <thead>                     
                    <tr>                         
                        <th>ID</th>                         
                        <th>Nombre</th>                         
                        <th>Apellido</th>                         
                        <th>Correo</th>                         
                        <th>Fecha Registro</th>                         
                        <th>Rol</th>                         
                        <th>Acciones</th>                     
                    </tr>                 
                </thead>                 
                <tbody>                     
                    <?php while($row = $result->fetch_assoc()): ?>                     
                    <tr>                         
                        <td><?= $row['id'] ?></td>                         
                        <td><?= htmlspecialchars($row['nombre']) ?></td>                         
                        <td><?= htmlspecialchars($row['apellido']) ?></td>                         
                        <td><?= htmlspecialchars($row['correo']) ?></td>                         
                        <td><?= date('d/m/Y', strtotime($row['fecha_registro'])) ?></td>                         
                        <td>                             
                            <span class="<?= $row['rol']=='admin'?'role-admin':'role-user' ?>">                                 
                                <?= $row['rol']=='admin'?'👑 Admin':'👤 Usuario' ?>                             
                            </span>                         
                        </td>                         
                        <td>                             
                            <?php if($row['id'] != $_SESSION['id']): ?>                             
                                <button class="btn btn-edit" onclick="mostrarEdicion(<?= $row['id'] ?>)"> ✏️ Editar </button>                             
                                <button class="btn btn-delete" onclick="confirmarEliminacion(<?= $row['id'] ?>)"> 🗑️ Eliminar </button>                             
                            <?php else: ?>                             
                                <span style="color: #00cec9; font-weight: bold;">🔐 (Tu cuenta)</span>                             
                            <?php endif; ?>                         
                        </td>                     
                    </tr>                     

                    <!-- 🔹 FORMULARIO EDICIÓN (oculto) -->
                    <tr id="formEditar<?= $row['id'] ?>" class="edit-form" style="display: none;">                         
                        <td colspan="7">                             
                            <form method="POST">                                 
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">                                 
                                <div class="form-grid">                                     
                                    <input type="text" name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" class="form-input" required>                                     
                                    <input type="text" name="apellido" value="<?= htmlspecialchars($row['apellido']) ?>" class="form-input" required>                                     
                                    <input type="email" name="correo" value="<?= htmlspecialchars($row['correo']) ?>" class="form-input" required>                                     
                                    <input type="password" name="contrasena" placeholder="Nueva contraseña (opcional)" class="form-input">                                     
                                    <select name="rol" class="form-select">                                         
                                        <option value="usuario" <?= $row['rol']=='usuario'?'selected':'' ?>>Usuario</option>                                         
                                        <option value="admin" <?= $row['rol']=='admin'?'selected':'' ?>>Administrador</option>                                     
                                    </select>                                     
                                    <button type="submit" name="editar_usuario" class="btn btn-edit"> 💾 Guardar Cambios </button>                                 
                                </div>                             
                            </form>                         
                        </td>                     
                    </tr>                     

                    <?php endwhile; ?>                 
                </tbody>             
            </table>         
        </div>          

        <!-- =========================
             🔹 LOGOUT
             ========================= -->
        <div class="logout-container">             
            <a href="ventilador.html" class="logout"> 🚪 Cerrar Sesión </a>         
        </div>      

    </div> 
</div>  

</body> 
</html>
