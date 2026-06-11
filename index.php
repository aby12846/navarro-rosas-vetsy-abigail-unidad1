<?php
/**
 * Huellitas & Co. - Página de Inicio (index.php)
 */
require_once __DIR__ . '/includes/header.php';
?>

<!-- Sección Hero -->
<section class="hero-section fade-in">
    <div class="container hero-grid">
        <div class="hero-content">
            <h1>¡El hogar digital para los amantes de las mascotas!</h1>
            <p>Descubre consejos prácticos de alimentación y cuidados, comparte fotos de tus compañeros favoritos en nuestra galería y chatea en vivo con expertos en bienestar animal.</p>
            <div class="hero-buttons">
                <?php if (!is_logged_in()): ?>
                    <a href="<?php echo BASE_URL; ?>registro.php" class="btn btn-primary">Registrarse Gratis</a>
                    <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-outline">Iniciar Sesión</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>profile.php" class="btn btn-primary">Ver mi Perfil</a>
                    <a href="<?php echo BASE_URL; ?>chat.php" class="btn btn-secondary">Chatear con un Asesor</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="hero-image-wrapper">
            <!-- Cargamos la imagen hero generada -->
            <?php 
                $hero_img = BASE_URL . 'css/hero_mascotas.png';
            ?>
            <img src="<?php echo $hero_img; ?>" alt="Perro y Gato felices juntos - Huellitas" class="hero-image">
        </div>
    </div>
    <!-- Huellitas de fondo decorativas -->
    <svg class="paw-bg" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
        <path d="M256 224c35.3 0 64-28.7 64-64s-28.7-64-64-64s-64 28.7-64 64s28.7 64 64 64zm-128-8c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48zm256 0c26.5 0 48-21.5 48-48s-21.5-48-48-48s-48 21.5-48 48s21.5 48 48 48zm-19.4 122c-7.9-19-27.2-30.8-47.5-29.4l-75.1 5.4c-20.3-1.4-39.6 10.4-47.5 29.4c-9.5 22.8-31 36.6-54.8 36.6H72c-26.5 0-48 21.5-48 48v24c0 39.8 32.2 72 72 72h320c39.8 0 72-32.2 72-72v-24c0-26.5-21.5-48-48-48h-11.2c-23.8 0-45.3-13.8-54.8-36.6z"/>
    </svg>
</section>

<!-- Sección de Secciones Principales -->
<section class="features-section">
    <div class="container">
        <div class="section-header">
            <h2>Explora nuestro sitio</h2>
            <p>Todo lo que necesitas para que tu mascota viva feliz y saludable está a solo un clic de distancia.</p>
        </div>
        
        <div class="features-grid">
            <!-- Sobre Mascotas -->
            <div class="feature-card fade-in">
                <div class="feature-icon-wrapper">
                    🐾
                </div>
                <h3>Sobre Mascotas</h3>
                <p>Aprende las características principales, historia y comportamiento de perros, gatos, aves y roedores para entenderlos mejor.</p>
                <a href="<?php echo BASE_URL; ?>about.php" class="auth-link" style="margin-top: 15px; display: inline-block;">Saber más &rarr;</a>
            </div>

            <!-- Cuidados y Consejos -->
            <div class="feature-card fade-in" style="animation-delay: 0.1s;">
                <div class="feature-icon-wrapper">
                    🥗
                </div>
                <h3>Cuidados y Consejos</h3>
                <p>Información experta sobre nutrición balanceada, higiene, visitas médicas periódicas y entrenamiento en casa.</p>
                <a href="<?php echo BASE_URL; ?>tips.php" class="auth-link" style="margin-top: 15px; display: inline-block;">Ver consejos &rarr;</a>
            </div>

            <!-- Galería de Mascotas -->
            <div class="feature-card fade-in" style="animation-delay: 0.2s;">
                <div class="feature-icon-wrapper">
                    📸
                </div>
                <h3>Galería de Fotos</h3>
                <p>Disfruta de las fotos más tiernas subidas por nuestra comunidad. ¡Incluso puedes subir las de tu propio amigo peludo!</p>
                <a href="<?php echo BASE_URL; ?>gallery.php" class="auth-link" style="margin-top: 15px; display: inline-block;">Ver galería &rarr;</a>
            </div>

            <!-- Chat de Consulta -->
            <div class="feature-card fade-in" style="animation-delay: 0.3s;">
                <div class="feature-icon-wrapper">
                    💬
                </div>
                <h3>Chat Interactivo</h3>
                <p>¿Tienes dudas urgentes sobre el comportamiento o juego de tu mascota? Resuelve tus dudas con nuestro asesor automático de inmediato.</p>
                <a href="<?php echo BASE_URL; ?>chat.php" class="auth-link" style="margin-top: 15px; display: inline-block;">Iniciar chat &rarr;</a>
            </div>
        </div>
    </div>
</section>

<!-- Sección Call to Action -->
<section class="container" style="margin-bottom: 80px;">
    <div style="background-color: var(--primary-light); padding: 50px; border-radius: var(--radius-lg); text-align: center; border: 1px solid var(--border);">
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 2.2rem; margin-bottom: 15px; color: var(--text-main);">¿Quieres ser parte de la comunidad?</h2>
        <p style="color: var(--text-muted); max-width: 600px; margin: 0 auto 30px; font-size: 1.05rem;">
            Crea una cuenta para personalizar tu perfil, cambiar la foto, interactuar en el buzón y llevar un registro de tus consejos favoritos.
        </p>
        <?php if (!is_logged_in()): ?>
            <a href="<?php echo BASE_URL; ?>registro.php" class="btn btn-primary">Registrarse Ahora</a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>profile.php" class="btn btn-primary">Ir a mi Panel de Control</a>
        <?php endif; ?>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
