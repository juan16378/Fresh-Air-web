<?php
session_start();
include 'db.php';

// Verificar si está logueado y si es admin
if (!isset($_SESSION['id'])) {
    header("Location: ventiladoregistro.php");
    exit();
}

// Verificar rol
$stmt = $conexion->prepare("SELECT rol FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$stmt->bind_result($rol);
$stmt->fetch();
$stmt->close();

if ($rol !== 'admin') {
    echo "❌ No tienes permisos para acceder a esta página.";
    exit();
}

// === Agregar usuario ===
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar_usuario'])) {
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';
    $rolNuevo = $_POST['rol'] ?? 'usuario';

    if ($nombre && $apellido && $correo && $contrasena) {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, apellido, correo, contrasena, rol) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $nombre, $apellido, $correo, $hash, $rolNuevo);
        $stmt->execute();
        $stmt->close();
        header("Location: admin.php");
        exit();
    }
}

// === Eliminar usuario ===
if (isset($_GET['eliminar'])) {
    $idEliminar = intval($_GET['eliminar']);
    if ($idEliminar !== $_SESSION['id']) {
        $conexion->query("DELETE FROM usuarios WHERE id = $idEliminar");
    }
    header("Location: admin.php");
    exit();
}

// === Editar usuario ===
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['editar_usuario'])) {
    $idEditar = intval($_POST['id']);
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $rolNuevo = $_POST['rol'] ?? 'usuario';
    $contrasena = $_POST['contrasena'] ?? '';

    if ($idEditar && $nombre && $apellido && $correo) {
        if ($contrasena) {
            $hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, apellido=?, correo=?, contrasena=?, rol=? WHERE id=?");
            $stmt->bind_param("sssssi", $nombre, $apellido, $correo, $hash, $rolNuevo, $idEditar);
        } else {
            $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, apellido=?, correo=?, rol=? WHERE id=?");
            $stmt->bind_param("ssssi", $nombre, $apellido, $correo, $rolNuevo, $idEditar);
        }
        $stmt->execute();
        $stmt->close();
        header("Location: admin.php");
        exit();
    }
}

// Obtener todos los usuarios
$result = $conexion->query("SELECT id, nombre, apellido, correo, fecha_registro, rol FROM usuarios");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel de Administrador</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #006e53, #310069);
        color: #fff;
        min-height: 100vh;
        line-height: 1.6;
        overflow-x: hidden;
    }

    /* Animación de fondo */
    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255,255,255,0.03) 0%, transparent 50%),
            radial-gradient(circle at 40% 80%, rgba(255,255,255,0.02) 0%, transparent 50%);
        z-index: -1;
        animation: float 20s infinite ease-in-out;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        33% { transform: translateY(-20px) rotate(1deg); }
        66% { transform: translateY(10px) rotate(-1deg); }
    }

    /* Header mejorado */
    header {
        background: rgba(0,0,0,0.2);
        backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255,255,255,0.1);
        padding: 25px 0;
        text-align: center;
        position: sticky;
        top: 0;
        z-index: 100;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    }

    header h1 {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 8px;
        background: linear-gradient(45deg, #00cec9, #55efc4);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 0 30px rgba(0,206,201,0.3);
        animation: glow 3s ease-in-out infinite alternate;
    }

    @keyframes glow {
        from { filter: drop-shadow(0 0 5px rgba(0,206,201,0.3)); }
        to { filter: drop-shadow(0 0 15px rgba(0,206,201,0.6)); }
    }

    header p {
        font-size: 1.1rem;
        opacity: 0.85;
        font-weight: 300;
    }

    /* Contenedor principal */
    .main-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    /* Card principal */
    .admin-card {
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(25px);
        border-radius: 25px;
        padding: 35px;
        box-shadow: 
            0 20px 60px rgba(0,0,0,0.3),
            inset 0 1px 0 rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.1);
        position: relative;
        overflow: hidden;
    }

    .admin-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #00cec9, #55efc4, #00cec9);
        background-size: 200% 100%;
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    /* Formulario mejorado */
    .form-section {
        background: rgba(255,255,255,0.05);
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 35px;
        border: 1px solid rgba(255,255,255,0.08);
    }

    .form-title {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 25px;
        color: #00cec9;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .input-group {
        position: relative;
    }

    .form-input {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid rgba(255,255,255,0.1);
        border-radius: 15px;
        background: rgba(255,255,255,0.9);
        color: #333;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-input:focus {
        border-color: #00cec9;
        box-shadow: 0 0 20px rgba(0,206,201,0.3);
        transform: translateY(-2px);
    }

    .form-select {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid rgba(255,255,255,0.1);
        border-radius: 15px;
        background: rgba(255,255,255,0.9);
        color: #333;
        font-size: 15px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        outline: none;
    }

    .form-select:focus {
        border-color: #00cec9;
        box-shadow: 0 0 20px rgba(0,206,201,0.3);
    }

    /* Botones mejorados */
    .btn {
        padding: 15px 25px;
        border: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }

    .btn:hover::before {
        left: 100%;
    }

    .btn-add {
        background: linear-gradient(135deg, #2ecc71, #27ae60);
        color: white;
    }

    .btn-add:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 25px rgba(46,204,113,0.4);
    }

    .btn-edit {
        background: linear-gradient(135deg, #f1c40f, #d4ac0d);
        color: #2c3e50;
    }

    .btn-edit:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 6px 20px rgba(241,196,15,0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
    }

    .btn-delete:hover {
        transform: translateY(-2px) scale(1.05);
        box-shadow: 0 6px 20px rgba(231,76,60,0.4);
    }

    /* Tabla mejorada */
    .table-container {
        background: rgba(255,255,255,0.05);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        border: 1px solid rgba(255,255,255,0.08);
    }

    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: linear-gradient(135deg, rgba(0,0,0,0.4), rgba(0,0,0,0.6));
        padding: 20px 15px;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-bottom: 2px solid rgba(0,206,201,0.3);
    }

    td {
        padding: 18px 15px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        transition: all 0.3s ease;
    }

    tr {
        transition: all 0.3s ease;
    }

    tr:nth-child(even) {
        background: rgba(255,255,255,0.03);
    }

    tr:hover {
        background: rgba(0,206,201,0.1);
        transform: scale(1.01);
    }

    .role-admin {
        color: #00cec9;
        font-weight: 700;
        text-shadow: 0 0 10px rgba(0,206,201,0.3);
    }

    .role-user {
        color: #55efc4;
        font-weight: 700;
        text-shadow: 0 0 10px rgba(85,239,196,0.3);
    }

    /* Formulario de edición */
    .edit-form {
        background: linear-gradient(135deg, rgba(0,206,201,0.1), rgba(85,239,196,0.1));
        border-top: 2px solid rgba(0,206,201,0.3);
    }

    .edit-form td {
        padding: 25px 15px;
    }

    .edit-form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
        align-items: end;
    }

    /* Logout mejorado */
    .logout-container {
        text-align: center;
        margin-top: 40px;
    }

    .logout {
        display: inline-block;
        padding: 18px 35px;
        background: linear-gradient(135deg, #34495e, #2c3e50);
        color: white;
        text-decoration: none;
        border-radius: 15px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 6px 20px rgba(52,73,94,0.3);
        position: relative;
        overflow: hidden;
    }

    .logout::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
        transition: left 0.5s;
    }

    .logout:hover::before {
        left: 100%;
    }

    .logout:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 10px 30px rgba(52,73,94,0.5);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .main-container {
            padding: 20px 15px;
        }

        .admin-card {
            padding: 25px;
            border-radius: 20px;
        }

        header h1 {
            font-size: 2.2rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .btn {
            width: 100%;
            margin: 5px 0;
        }

        .edit-form-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Animaciones adicionales */
    .admin-card {
        animation: slideUp 0.8s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .table-container {
        animation: fadeIn 1s ease-out 0.3s both;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<script>
function confirmarEliminacion(id) {
    if(confirm("⚠️ ¿Seguro que quieres eliminar este usuario?")) {
        window.location.href = "admin.php?eliminar=" + id;
    }
}

function mostrarEdicion(id) {
    let form = document.getElementById("formEditar"+id);
    let isVisible = form.style.display !== "none";
    
    // Ocultar todos los formularios de edición
    document.querySelectorAll('.edit-form').forEach(f => f.style.display = 'none');
    
    // Mostrar/ocultar el formulario actual
    if (!isVisible) {
        form.style.display = "table-row";
        form.style.animation = "slideDown 0.5s ease";
    }
}

// Animación para los formularios de edición
const style = document.createElement('style');
style.textContent = `
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);
</script>
</head>
<body>

<header>
    <h1>⚙️ Panel de Administración</h1>
    <p>Gestión avanzada de usuarios en Fresh Air Web</p>
</header>

<div class="main-container">
    <div class="admin-card">
        
        <!-- SECCIÓN AGREGAR USUARIO -->
        <div class="form-section">
            <div class="form-title">
                ➕ Agregar Nuevo Usuario
            </div>
            <form method="POST">
                <div class="form-grid">
                    <div class="input-group">
                        <input type="text" name="nombre" placeholder="Nombre" class="form-input" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="apellido" placeholder="Apellido" class="form-input" required>
                    </div>
                    <div class="input-group">
                        <input type="email" name="correo" placeholder="Correo electrónico" class="form-input" required>
                    </div>
                    <div class="input-group">
                        <input type="password" name="contrasena" placeholder="Contraseña" class="form-input" required>
                    </div>
                    <div class="input-group">
                        <select name="rol" class="form-select">
                            <option value="usuario">Usuario</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <button type="submit" name="agregar_usuario" class="btn btn-add">
                            ➕ Crear Usuario
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- TABLA DE USUARIOS -->
        <div class="table-container">
            <div class="table-responsive">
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
                                <button class="btn btn-edit" onclick="mostrarEdicion(<?= $row['id'] ?>)">
                                    ✏️ Editar
                                </button>
                                <button class="btn btn-delete" onclick="confirmarEliminacion(<?= $row['id'] ?>)">
                                    🗑️ Eliminar
                                </button>
                                <?php else: ?>
                                <span style="color: #00cec9; font-weight: bold;">🔐 (Tu cuenta)</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr id="formEditar<?= $row['id'] ?>" class="edit-form" style="display: none;">
                            <td colspan="7">
                                <form method="POST">
                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                    <div class="edit-form-grid">
                                        <input type="text" name="nombre" value="<?= htmlspecialchars($row['nombre']) ?>" class="form-input" placeholder="Nombre" required>
                                        <input type="text" name="apellido" value="<?= htmlspecialchars($row['apellido']) ?>" class="form-input" placeholder="Apellido" required>
                                        <input type="email" name="correo" value="<?= htmlspecialchars($row['correo']) ?>" class="form-input" placeholder="Correo" required>
                                        <input type="password" name="contrasena" placeholder="Nueva contraseña (opcional)" class="form-input">
                                        <select name="rol" class="form-select">
                                            <option value="usuario" <?= $row['rol']=='usuario'?'selected':'' ?>>Usuario</option>
                                            <option value="admin" <?= $row['rol']=='admin'?'selected':'' ?>>Admin</option>
                                        </select>
                                        <button type="submit" name="editar_usuario" class="btn btn-add">
                                            💾 Guardar Cambios
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="logout-container">
            <a href="ventilador.php" class="logout">🚪 Cerrar Sesión</a>
        </div>

    </div>
</div>

</body>
</html>

<?php $conexion->close(); ?>