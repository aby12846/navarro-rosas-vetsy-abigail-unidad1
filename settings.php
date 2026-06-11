<?php
/**
 * Huellitas & Co. - Configuración de Cuenta (settings.php)
 */
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/conexion.php';

// Redireccionar si no está autenticado (Acceso Denegado Backend)
if (!is_logged_in()) {
    header("Location: error.php?type=access_denied");
    exit;
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Procesar cambio de contraseña
    if (isset($_POST['action']) && $_POST['action'] === 'change_password') {
        $old_pass = isset($_POST['old_password']) ? clean_input($_POST['old_password']) : '';
        $new_pass = isset($_POST['new_password']) ? clean_input($_POST['new_password']) : '';
        $confirm_pass = isset($_POST['confirm_password']) ? clean_input($_POST['confirm_password']) : '';

        if (empty($old_pass) || empty($new_pass) || empty($confirm_pass)) {
            header("Location: error.php?type=empty_fields");
            exit;
        }

        if (strlen($new_pass) < 8) {
            $_SESSION['profile_success'] = "La nueva contraseña debe tener al menos 8 caracteres.";
            $_SESSION['profile_success_class'] = "danger";
            header("Location: settings.php");
            exit;
        }

        if ($new_pass !== $confirm_pass) {
            $_SESSION['profile_success'] = "La nueva contraseña y su confirmación no coinciden.";
            $_SESSION['profile_success_class'] = "danger";
            header("Location: settings.php");
            exit;
        }

        // Simular éxito
        $_SESSION['profile_success'] = "¡Contraseña actualizada con éxito! (Simulado)";
        $_SESSION['profile_success_class'] = "success";
        header("Location: settings.php");
        exit;
    }

    // Procesar actualización de datos personales
    if (isset($_POST['action']) && $_POST['action'] === 'update_profile') {
        $nombre = isset($_POST['nombre']) ? clean_input($_POST['nombre']) : '';
        $email = isset($_POST['email']) ? clean_input($_POST['email']) : '';

        if (empty($nombre) || empty($email)) {
            header("Location: error.php?type=empty_fields");
            exit;
        }

        // Actualizar sesión
        $_SESSION['user']['nombre'] = $nombre;
        $_SESSION['user']['correo'] = $email;

        $_SESSION['profile_success'] = "¡Información de perfil actualizada con éxito!";
        $_SESSION['profile_success_class'] = "success";
        header("Location: settings.php");
        exit;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container profile-grid">
    <!-- Barra Lateral -->
    <div class="profile-sidebar fade-in">
        <?php 
            $avatar = !empty($user['foto_perfil']) ? $user['foto_perfil'] : 'default-avatar.png';
            $avatar_path = (file_exists(__DIR__ . '/uploads/' . $avatar) && !empty($avatar)) ? BASE_URL . 'uploads/' . $avatar : BASE_URL . 'css/default-avatar.png';
            if (strpos($avatar, 'avatar') !== false) {
                $avatar_path = BASE_URL . 'css/' . $avatar;
            }
        ?>
        <img src="<?php echo $avatar_path; ?>" alt="Foto de perfil" class="profile-pic-large">
        <h3><?php echo $_SESSION['user']['nombre']; ?></h3>
        <p style="color: var(--text-muted); font-size: 0.9rem;"><?php echo $_SESSION['user']['correo']; ?></p>
        
        <div style="margin-top: 30px; display: flex; flex-direction: column; gap: 10px;">
            <a href="<?php echo BASE_URL; ?>profile.php" class="btn btn-outline" style="width: 100%;">Volver al Perfil</a>
        </div>
    </div>

    <!-- Contenido Configuración -->
    <div class="profile-content fade-in" style="animation-delay: 0.1s;">
        <h2 class="profile-section-title">Configuración de Cuenta</h2>

        <!-- Formulario 1: Datos Personales -->
        <h3 style="margin-bottom: 20px; font-family: 'Outfit', sans-serif;">Actualizar Información</h3>
        <form action="settings.php" method="POST" style="margin-bottom: 40px;" novalidate>
            <input type="hidden" name="action" value="update_profile">
            
            <div class="form-group">
                <label for="nombre">Nombre Completo</label>
                <input type="text" name="nombre" id="nombre" class="form-input" value="<?php echo $_SESSION['user']['nombre']; ?>" required>
            </div>

            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" name="email" id="email" class="form-input" value="<?php echo $_SESSION['user']['correo']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">Guardar Cambios</button>
        </form>

        <hr style="border: 0; border-top: 1px solid var(--border); margin-bottom: 30px;">

        <!-- Formulario 2: Cambiar Contraseña -->
        <h3 style="margin-bottom: 20px; font-family: 'Outfit', sans-serif;">Cambiar Contraseña</h3>
        <form action="settings.php" method="POST" id="change-pass-form" novalidate>
            <input type="hidden" name="action" value="change_password">
            
            <div class="form-group">
                <label for="old_password">Contraseña Actual</label>
                <input type="password" name="old_password" id="old_password" class="form-input" placeholder="Introduce tu contraseña actual" required>
            </div>

            <div class="form-group">
                <label for="new_password">Nueva Contraseña</label>
                <input type="password" name="new_password" id="new_password" class="form-input" placeholder="Mínimo 8 caracteres" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmar Nueva Contraseña</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-input" placeholder="Repite la contraseña nueva" required>
            </div>

            <button type="submit" class="btn btn-secondary" style="padding: 10px 24px;">Actualizar Contraseña</button>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
