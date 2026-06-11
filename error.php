<?php
/**
 * Huellitas & Co. - Páginas de Error Personalizadas (error.php)
 */
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/conexion.php';

$error_type = isset($_GET['type']) ? clean_input($_GET['type']) : '404';

$error_code = "404";
$error_title = "Página No Encontrada";
$error_desc = "Lo sentimos, el enlace que intentas abrir no existe o ha sido movido a otra ubicación.";
$error_icon = "🔍";

switch ($error_type) {
    case 'user_incorrect':
        $error_code = "401";
        $error_title = "Usuario Incorrecto";
        $error_desc = "El correo electrónico ingresado no se encuentra registrado en nuestra base de datos. Por favor, verifica el correo o regístrate.";
        $error_icon = "👤";
        header("HTTP/1.1 401 Unauthorized");
        break;
        
    case 'password_incorrect':
        $error_code = "401";
        $error_title = "Contraseña Incorrecta";
        $error_desc = "La contraseña que has introducido no coincide con el correo registrado. Intenta recuperar tu contraseña si la has olvidado.";
        $error_icon = "🔑";
        header("HTTP/1.1 401 Unauthorized");
        break;

    case 'empty_fields':
        $error_code = "400";
        $error_title = "Campos Vacíos";
        $error_desc = "Has enviado un formulario con uno o más campos vacíos obligatorios. Recuerda completar todos los campos requeridos.";
        $error_icon = "⚠️";
        header("HTTP/1.1 400 Bad Request");
        break;

    case 'access_denied':
        $error_code = "403";
        $error_title = "Acceso Denegado";
        $error_desc = "No tienes permisos para ver esta sección. Debes iniciar sesión con tu cuenta para acceder a tu panel o configuraciones.";
        $error_icon = "🚫";
        header("HTTP/1.1 403 Forbidden");
        break;

    case 'user_duplicate':
        $error_code = "409";
        $error_title = "Usuario Duplicado";
        $error_desc = "El correo electrónico que intentas registrar ya existe en nuestra comunidad. Prueba iniciando sesión o recuperando tu contraseña.";
        $error_icon = "👥";
        header("HTTP/1.1 409 Conflict");
        break;

    case '404':
    default:
        $error_code = "404";
        $error_title = "Página No Encontrada";
        $error_desc = "El recurso o la sección a la que estás intentando acceder no se encuentra disponible en este momento.";
        $error_icon = "🐾";
        header("HTTP/1.1 404 Not Found");
        break;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 60px 0;">
    <div class="error-page-container fade-in">
        <div style="font-size: 4rem; margin-bottom: 10px;"><?php echo $error_icon; ?></div>
        <div class="error-code-badge"><?php echo $error_code; ?></div>
        <h2 class="error-title"><?php echo $error_title; ?></h2>
        <p class="error-desc"><?php echo $error_desc; ?></p>
        
        <div style="display: flex; justify-content: center; gap: 15px; flex-wrap: wrap;">
            <a href="javascript:history.back()" class="btn btn-outline">Volver Atrás</a>
            <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-primary">Ir al Inicio</a>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
