<?php
/**
 * Huellitas & Co. - Registro de Usuarios (registro.php)
 */
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/conexion.php';

// Redirigir al perfil si ya está autenticado
if (isset($_SESSION['user'])) {
    header("Location: profile.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? clean_input($_POST['nombre']) : '';
    $email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
    $password = isset($_POST['password']) ? clean_input($_POST['password']) : '';
    $confirm_password = isset($_POST['confirm_password']) ? clean_input($_POST['confirm_password']) : '';
    
    // 1. Validar campos vacíos (excepto foto de perfil)
    if (empty($nombre) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: error.php?type=empty_fields");
        exit;
    }

    // 2. Validar formato de correo electrónico
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['register_error'] = "El formato de correo electrónico no es válido.";
        header("Location: registro.php");
        exit;
    }

    // 3. Validar longitud de contraseña (mínimo 8 caracteres)
    if (strlen($password) < 8) {
        $_SESSION['register_error'] = "La contraseña debe tener al menos 8 caracteres.";
        header("Location: registro.php");
        exit;
    }

    // 4. Validar coincidencia de contraseña
    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = "Las contraseñas ingresadas no coinciden.";
        header("Location: registro.php");
        exit;
    }

    // 5. Validar usuario duplicado (Backend)
    $email_taken = false;
    
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $email_taken = true;
    }
    $stmt->close();

    if ($email_taken) {
        // Redirigir a página de error indicando usuario existente (duplicado)
        header("Location: error.php?type=user_duplicate");
        exit;
    }

    // 6. Procesar foto de perfil opcional
    $foto_perfil = 'default-avatar.png';
    
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto_perfil']['tmp_name'];
        $file_name = $_FILES['foto_perfil']['name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_ext, $allowed_exts)) {
            // Asegurar que la carpeta de uploads exista
            $upload_dir = __DIR__ . '/uploads/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generar nombre único para la imagen
            $new_file_name = uniqid('avatar_', true) . '.' . $file_ext;
            $dest_path = $upload_dir . $new_file_name;
            
            if (move_uploaded_file($file_tmp, $dest_path)) {
                $foto_perfil = $new_file_name;
            }
        } else {
            $_SESSION['register_error'] = "Formato de imagen no permitido. Usa JPG, PNG, GIF o WEBP.";
            header("Location: registro.php");
            exit;
        }
    }

    // Hash de la contraseña
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // 7. Guardar usuario
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, contrasena, foto_perfil) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $hashed_password, $foto_perfil);
    $stmt->execute();
    $stmt->close();

    $_SESSION['register_success'] = "¡Usuario registrado correctamente! Inicia sesión ahora.";
    $_SESSION['register_success_class'] = "success";
    header("Location: login.php");
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container auth-page">
    <div class="auth-card fade-in">
        <div class="auth-header">
            <h2>Crear Cuenta 🐾</h2>
            <p>Únete hoy a la comunidad de amigos de las mascotas.</p>
        </div>

        <form action="registro.php" method="POST" id="register-form" enctype="multipart/form-data" novalidate>
            <!-- Nombre Completo -->
            <div class="form-group">
                <label for="nombre">Nombre Completo</label>
                <div class="input-wrapper">
                    <input type="text" name="nombre" id="nombre" class="form-input" placeholder="Ej. Juan Pérez" required>
                </div>
                <span class="form-error-msg"></span>
            </div>

            <!-- Correo Electrónico -->
            <div class="form-group">
                <label for="email">Correo Electrónico</label>
                <div class="input-wrapper">
                    <input type="email" name="email" id="email" class="form-input" placeholder="correo@ejemplo.com" required>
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

            <!-- Confirmar Contraseña -->
            <div class="form-group">
                <label for="confirm_password">Confirmar Contraseña</label>
                <div class="input-wrapper">
                    <input type="password" name="confirm_password" id="confirm_password" class="form-input" placeholder="Repite la contraseña" required>
                </div>
                <span class="form-error-msg"></span>
            </div>

            <!-- Foto de Perfil Opcional -->
            <div class="avatar-upload-wrapper">
                <?php
                    $default_avatar = BASE_URL . 'css/default-avatar.png';
                ?>
                <img src="<?php echo $default_avatar; ?>" alt="Previsualización" class="avatar-preview" id="avatar-preview">
                <div>
                    <span style="display:block; font-size:0.9rem; font-weight:600; margin-bottom:5px;">Foto de Perfil (Opcional)</span>
                    <label class="avatar-upload-btn">
                        Subir Foto
                        <input type="file" name="foto_perfil" id="avatar-input" accept="image/*">
                    </label>
                </div>
            </div>

            <!-- Botón Registrarse -->
            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px; margin-bottom: 20px;">Registrarse</button>
        </form>

        <div style="text-align: center; font-size: 0.95rem; color: var(--text-muted);">
            ¿Ya tienes cuenta? <a href="<?php echo BASE_URL; ?>login.php" class="auth-link">Inicia sesión aquí</a>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
