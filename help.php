<?php
/**
 * Huellitas & Co. - Sección de Ayuda (help.php)
 */
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="section-header">
        <h1>Centro de Ayuda y Soporte 🆘</h1>
        <p>Encuentra respuestas rápidas para navegar por nuestro sitio web sobre mascotas.</p>
    </div>

    <div class="features-grid" style="margin-top: 40px;">
        <!-- Registro e Inicio de Sesión -->
        <div class="feature-card fade-in">
            <div style="font-size: 2.5rem; margin-bottom: 10px;">🔐</div>
            <h3>Registro e Inicio de Sesión</h3>
            <p>Para registrarte, haz clic en el botón "Registrarse" del menú, ingresa tus datos y sube una foto opcional. Si ya tienes una cuenta, pulsa en "Iniciar Sesión" y resuelve el CAPTCHA de seguridad.</p>
            <a href="<?php echo BASE_URL; ?>registro.php" class="auth-link">Registrarse &rarr;</a>
        </div>

        <!-- Chat Interactivo -->
        <div class="feature-card fade-in" style="animation-delay: 0.1s;">
            <div style="font-size: 2.5rem; margin-bottom: 10px;">💬</div>
            <h3>Uso del Chat de Consultas</h3>
            <p>Nuestra sección de chat simula un asesoramiento para mascotas en tiempo real. Escribe una consulta sobre salud o nutrición y el bot te responderá de forma instantánea.</p>
            <a href="<?php echo BASE_URL; ?>chat.php" class="auth-link">Ir al Chat &rarr;</a>
        </div>

        <!-- Perfil y Configuración -->
        <div class="feature-card fade-in" style="animation-delay: 0.2s;">
            <div style="font-size: 2.5rem; margin-bottom: 10px;">⚙️</div>
            <h3>Perfil y Configuración</h3>
            <p>Una vez logueado, puedes ver tu panel en la sección "Perfil". Para cambiar tu contraseña, actualizar tus datos o modificar tu foto de avatar, ve a "Configuración" desde el menú de usuario.</p>
            <a href="<?php echo BASE_URL; ?>login.php" class="auth-link">Ver Configuración &rarr;</a>
        </div>

        <!-- Preguntas Frecuentes -->
        <div class="feature-card fade-in" style="animation-delay: 0.3s;">
            <div style="font-size: 2.5rem; margin-bottom: 10px;">❓</div>
            <h3>Preguntas Frecuentes</h3>
            <p>Revisa la sección de FAQ para responder inquietudes recurrentes de la comunidad de forma directa con nuestro menú de acordeón interactivo.</p>
            <a href="<?php echo BASE_URL; ?>faq.php" class="auth-link">Ver FAQs &rarr;</a>
        </div>
    </div>

    <!-- Guía del Sitemap -->
    <div style="background-color: var(--surface); padding: 40px; border-radius: var(--radius-lg); margin-top: 60px; border: 1px solid var(--border); text-align: center;">
        <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.5rem; margin-bottom: 15px; color: var(--text-main);">¿No encuentras una sección?</h3>
        <p style="color: var(--text-muted); margin-bottom: 25px;">Revisa nuestro Mapa del Sitio para ver un índice estructurado de todas las URL y directorios disponibles.</p>
        <a href="<?php echo BASE_URL; ?>sitemap.php" class="btn btn-outline">Ver Mapa del Sitio</a>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
