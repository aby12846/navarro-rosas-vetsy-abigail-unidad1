<?php
/**
 * Huellitas & Co. - Funciones de Utilidad (funciones.php)
 */

// Iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Función para sanitizar entradas de datos (Prevenir XSS y caracteres extraños)
if (!function_exists('clean_input')) {
    function clean_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
}

// Verificar si el usuario está autenticado
if (!function_exists('is_logged_in')) {
    function is_logged_in() {
        return isset($_SESSION['user']);
    }
}

// Redireccionar de forma segura
if (!function_exists('redirect')) {
    function redirect($page) {
        header("Location: " . BASE_URL . $page);
        exit;
    }
}

// Establecer o recuperar mensajes flash (notificaciones)
if (!function_exists('flash_message')) {
    function flash_message($name = '', $message = '', $class = 'info') {
        if (!empty($name)) {
            if (!empty($message) && empty($_SESSION[$name])) {
                $_SESSION[$name] = $message;
                $_SESSION[$name . '_class'] = $class;
            } elseif (empty($message) && !empty($_SESSION[$name])) {
                $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : 'info';
                $msg = $_SESSION[$name];
                unset($_SESSION[$name]);
                unset($_SESSION[$name . '_class']);
                return '<div class="alert alert-' . $class . ' fade-in">' . $msg . '</div>';
            }
        }
        return '';
    }
}
?>
