<?php
/**
 * Huellitas & Co. - Recuperación de Contraseña (recovery.php)
 */
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/conexion.php';

// Redirigir al perfil si ya está autenticado
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
    
    // 1. Validar vacío (Backend)
    if (empty($email)) {
        header("Location: error.php?type=empty_fields");
        exit;
    }

    // 2. Validar formato de correo electrónico
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['recovery_error'] = "Por favor, ingresa un correo electrónico válido.";
        header("Location: recovery.php");
        exit;
    }

    // 3. Simular éxito de recuperación
    $_SESSION['login_error'] = "Hemos enviado un enlace de restauración a: " . $email . " (Simulado)";
    $_SESSION['login_error_class'] = "success";
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container auth-page">
    <div class="auth-card fade-in">
        <div class="auth-header">
            <h2>Recuperar Contraseña 🔑</h2>
            <p>Ingresa tu correo para enviarte las instrucciones de restauración.</p>
        </div>

        <?php echo flash_message('recovery_error', '', 'danger'); ?>

        <form action="recovery.php" method="POST" id="recovery-form" novalidate>
            <!-- Correo Electrónico -->
            <div class="form-group">
                <label for="email">Correo Electrónico Registrado</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="email" class="form-input" placeholder="correo@ejemplo.com" required>
                </div>
                <span class="form-error-msg"></span>
            </div>

            <!-- Botón Recuperar -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; margin-bottom: 20px;">Enviar Enlace</button>
        </form>

        <div style="text-align: center; font-size: 0.95rem; color: var(--text-muted);">
            ¿Recordaste tu contraseña? <a href="<?php echo BASE_URL; ?>login.php" class="auth-link">Inicia sesión</a>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
