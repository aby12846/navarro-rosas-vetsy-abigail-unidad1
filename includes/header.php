<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../conexion.php';

// Detectar página actual para poner la clase active
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Sitio de Mascotas Moderno</title>
    <!-- Meta SEO -->
    <meta name="description" content="Huellitas & Co. es el portal definitivo para el cuidado, consejos, chat y galería de tus mascotas preferidas.">
    <!-- CSS principal -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>style.css">
</head>
<body>

    <!-- Encabezado y Navegación -->
    <header class="navbar-header">
        <div class="container navbar-container">
            <!-- Logo con SVG de huella -->
            <a href="<?php echo BASE_URL; ?>index.php" class="logo" id="site-logo">
                <svg viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                    <path d="M256 224c35.3 0 64-28.7 64-64s-28.7-64-64-64s-64 28.7-64 64s28.7 64 64 64zm-128-8c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48zm256 0c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48zm-19.4 122c-7.9-19-27.2-30.8-47.5-29.4l-75.1 5.4c-20.3-1.4-39.6 10.4-47.5 29.4c-9.5 22.8-31 36.6-54.8 36.6H72c-26.5 0-48 21.5-48 48v24c0 39.8 32.2 72 72 72h320c39.8 0 72-32.2 72-72v-24c0-26.5-21.5-48-48-48h-11.2c-23.8 0-45.3-13.8-54.8-36.6z"/>
                </svg>
                <span>Huellitas</span>
            </a>

            <!-- Buscador dentro del sitio -->
            <div class="search-box">
                <svg class="search-icon" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                    <path d="M505 442.7L405.3 343c-4.5-4.5-10.6-7-17-7H372c27.6-35.3 44-79.7 44-128C416 93.1 322.9 0 208 0S0 93.1 0 208s93.1 208 208 208c48.3 0 92.7-16.4 128-44v16.3c0 6.4 2.5 12.5 7 17l99.7 99.7c9.4 9.4 24.6 9.4 33.9 0l28.3-28.3c9.4-9.4 9.4-24.6.1-34zM208 336c-70.7 0-128-57.2-128-128 0-70.7 57.2-128 128-128 70.7 0 128 57.2 128 128 0 70.7-57.2 128-128 128z"/>
                </svg>
                <input type="text" id="site-search" class="search-input" placeholder="Buscar en la web..." aria-label="Buscador del sitio">
            </div>

            <!-- Botón toggle para menú móvil -->
            <button class="menu-toggle" id="menu-mobile-btn" aria-label="Toggle navegación">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Menú de navegación principal -->
            <nav>
                <ul class="nav-menu">
                    <li><a href="<?php echo BASE_URL; ?>index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Inicio</a></li>
                    <li><a href="<?php echo BASE_URL; ?>about.php" class="nav-link <?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">Sobre Mascotas</a></li>
                    <li><a href="<?php echo BASE_URL; ?>tips.php" class="nav-link <?php echo ($current_page == 'tips.php') ? 'active' : ''; ?>">Cuidados</a></li>
                    <li><a href="<?php echo BASE_URL; ?>gallery.php" class="nav-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">Galería</a></li>
                    <li><a href="<?php echo BASE_URL; ?>contact.php" class="nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contáctanos</a></li>
                    <li><a href="<?php echo BASE_URL; ?>help.php" class="nav-link <?php echo ($current_page == 'help.php') ? 'active' : ''; ?>">Ayuda</a></li>
                    <li><a href="<?php echo BASE_URL; ?>sitemap.php" class="nav-link <?php echo ($current_page == 'sitemap.php') ? 'active' : ''; ?>">Mapa del Sitio</a></li>
                    <li><a href="<?php echo BASE_URL; ?>chat.php" class="nav-link <?php echo ($current_page == 'chat.php') ? 'active' : ''; ?>">Chat</a></li>
                    
                    <?php if (!is_logged_in()): ?>
                        <li><a href="<?php echo BASE_URL; ?>recovery.php" class="nav-link <?php echo ($current_page == 'recovery.php') ? 'active' : ''; ?>">Recuperar Contraseña</a></li>
                        <li><a href="<?php echo BASE_URL; ?>login.php" class="btn btn-outline" id="btn-login-header">Iniciar Sesión</a></li>
                        <li><a href="<?php echo BASE_URL; ?>registro.php" class="btn btn-primary" id="btn-register-header">Registrarse</a></li>
                    <?php else: ?>
                        <!-- Si está autenticado se muestra acceso a perfil y cerrar sesión -->
                        <li><a href="<?php echo BASE_URL; ?>messages.php" class="nav-link <?php echo ($current_page == 'messages.php') ? 'active' : ''; ?>">Buzón</a></li>
                        <li><a href="<?php echo BASE_URL; ?>settings.php" class="nav-link <?php echo ($current_page == 'settings.php') ? 'active' : ''; ?>">Configuración</a></li>
                        
                        <!-- Elementos de Perfil de Usuario -->
                        <li class="user-controls">
                            <a href="<?php echo BASE_URL; ?>profile.php">
                                <?php 
                                    $avatar = !empty($_SESSION['user']['foto_perfil']) ? $_SESSION['user']['foto_perfil'] : 'default-avatar.png';
                                    // Verificamos si existe en uploads o si es mock
                                    $avatar_path = (file_exists(__DIR__ . '/../uploads/' . $avatar) && !empty($avatar)) ? BASE_URL . 'uploads/' . $avatar : BASE_URL . 'css/default-avatar.png';
                                    if (strpos($avatar, 'avatar') !== false) {
                                        // Es un avatar mockeado
                                        $avatar_path = BASE_URL . 'css/' . $avatar;
                                    }
                                ?>
                                <img src="<?php echo $avatar_path; ?>" alt="Avatar" class="user-avatar" title="Ir a Perfil: <?php echo $_SESSION['user']['nombre']; ?>">
                            </a>
                            <a href="<?php echo BASE_URL; ?>login.php?action=logout" class="btn btn-outline" id="btn-logout-header" style="padding: 8px 16px;">Salir</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Contenedor Principal para Mensajes Flash -->
    <div class="container" style="margin-top: 20px;">
        <?php 
            echo flash_message('login_error');
            echo flash_message('register_error');
            echo flash_message('register_success');
            echo flash_message('recovery_success');
            echo flash_message('contact_success');
            echo flash_message('profile_success');
        ?>
    </div>
