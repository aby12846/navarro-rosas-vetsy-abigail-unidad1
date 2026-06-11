<?php
/**
 * Huellitas & Co. - Inicio de Sesión (login.php)
 */
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/conexion.php';

// Procesar cierre de sesión (logout)
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Limpiar variables de sesión del usuario
    unset($_SESSION['user']);
    $_SESSION['login_error'] = "Has cerrado sesión correctamente.";
    $_SESSION['login_error_class'] = "success";
    header("Location: login.php");
    exit;
}

// Redirigir al perfil si ya está autenticado
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}

// Procesamiento de formulario de inicio de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
    $password = isset($_POST['password']) ? clean_input($_POST['password']) : '';
    
    // 1. Validar campos vacíos (Backend)
    if (empty($email) || empty($password)) {
        header("Location: error.php?type=empty_fields");
        exit;
    }

    // 3. Buscar usuario en MySQL
    $user_found = null;
    
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user_found = $result->fetch_assoc();
    }
    $stmt->close();

    // 4. Validar existencia de usuario
    if (!$user_found) {
        header("Location: error.php?type=user_incorrect");
        exit;
    }

    // 5. Validar contraseña
    if (!password_verify($password, $user_found['contrasena'])) {
        header("Location: error.php?type=password_incorrect");
        exit;
    }

    // 6. Si es correcto, guardar en sesión
    $_SESSION['user'] = [
        'id' => $user_found['id'],
        'nombre' => $user_found['nombre'],
        'correo' => $user_found['correo'],
        'foto_perfil' => $user_found['foto_perfil'],
        'rol' => 'Miembro Amigo'
    ];

    // Manejo de "Recordar usuario" (Cookie básica de 7 días)
    if (isset($_POST['remember'])) {
        setcookie("user_remember", $email, time() + (3600 * 24 * 7), "/");
    } else {
        setcookie("user_remember", "", time() - 3600, "/");
    }

    // Redirigir al perfil
    header("Location: profile.php");
    exit;
}

// Obtener correo recordado si existe
$remembered_email = isset($_COOKIE['user_remember']) ? htmlspecialchars($_COOKIE['user_remember']) : '';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container auth-page">
    <div class="auth-card fade-in">
        <div class="auth-header">
            <h2>¡Hola de nuevo! 🐾</h2>
            <p>Ingresa tus datos para acceder a tu panel de mascota.</p>
        </div>

        <form action="login.php" method="POST" id="login-form" novalidate>
            <!-- Correo Electrónico -->
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="email" class="form-input" placeholder="correo@ejemplo.com" value="<?php echo $remembered_email; ?>" required>
                </div>
                <span class="form-error-msg"></span>
            </div>

            <!-- Contraseña -->
            <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-wrapper">
                    <input type="password" name="password" id="password" class="form-input" placeholder="Mínimo 8 caracteres" required>
                </div>
                <span class="form-error-msg"></span>
            </div>

            <!-- Mock reCAPTCHA Checkbox (Solo Visual) -->
            <div class="mock-captcha-container" style="margin-bottom: 25px; display: flex; justify-content: center;">
                <div style="display: flex; align-items: center; justify-content: space-between; width: 302px; height: 76px; padding: 10px 12px 10px 14px; border: 1px solid #d3d3d3; border-radius: 3px; background-color: #f9f9f9; box-shadow: 0 0 4px rgba(0,0,0,0.05); font-family: Roboto, helvetica, arial, sans-serif;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="position: relative; width: 24px; height: 24px;">
                            <input type="checkbox" id="mock-captcha-check" style="position: absolute; opacity: 0; cursor: pointer; height: 0; width: 0;" onchange="this.nextElementSibling.style.display = this.checked ? 'block' : 'none';">
                            <span onclick="document.getElementById('mock-captcha-check').click()" style="display: block; width: 24px; height: 24px; border: 2px solid #c1c1c1; border-radius: 2px; background-color: #fff; cursor: pointer; transition: background 0.2s;"></span>
                            <span style="display: none; position: absolute; left: 9px; top: 4px; width: 5px; height: 10px; border: solid #009d57; border-width: 0 3px 3px 0; transform: rotate(45deg); pointer-events: none;"></span>
                        </div>
                        <label for="mock-captcha-check" style="font-size: 14px; color: #2d2d2d; cursor: pointer; user-select: none; font-weight: normal; margin: 0;">No soy un robot</label>
                    </div>
                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;">
                        <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" alt="reCAPTCHA" style="width: 32px; height: 32px;">
                        <span style="font-size: 8px; color: #555; margin-top: 2px; font-weight: 500;">reCAPTCHA</span>
                        <div style="display: flex; gap: 4px; font-size: 7px; color: #777; margin-top: 1px;">
                            <a href="#" onclick="return false;" style="text-decoration: none; color: inherit;">Privacidad</a>
                            <span>-</span>
                            <a href="#" onclick="return false;" style="text-decoration: none; color: inherit;">Condiciones</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Opciones adicionales -->
            <div class="auth-options">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" <?php echo !empty($remembered_email) ? 'checked' : ''; ?>>
                    Recordar usuario
                </label>
                <a href="<?php echo BASE_URL; ?>recovery.php" class="auth-link">¿Olvidaste tu contraseña?</a>
            </div>

            <!-- Botón Iniciar Sesión -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; margin-bottom: 20px;">Iniciar Sesión</button>
        </form>

        <div style="text-align: center; font-size: 0.95rem; color: var(--text-muted);">
            ¿Aún no tienes cuenta? <a href="<?php echo BASE_URL; ?>registro.php" class="auth-link">Regístrate aquí</a>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
