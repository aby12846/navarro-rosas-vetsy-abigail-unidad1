<?php
/**
 * Huellitas & Co. - Mapa del Sitio (sitemap.php)
 */
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="section-header">
        <h1>Mapa del Sitio 🗺️</h1>
        <p>Estructura general y directorios de todas las secciones disponibles en Huellitas & Co.</p>
    </div>

    <!-- Árbol del Mapa del Sitio -->
    <div class="sitemap-tree fade-in">
        <!-- Páginas Principales -->
        <div class="sitemap-section">
            <h3>Secciones Principales</h3>
            <ul class="sitemap-links-list">
                <li><a href="<?php echo BASE_URL; ?>index.php" class="sitemap-item-link">🏠 Inicio (Home)</a></li>
                <li><a href="<?php echo BASE_URL; ?>about.php" class="sitemap-item-link">🐾 Sobre Mascotas</a></li>
                <li><a href="<?php echo BASE_URL; ?>tips.php" class="sitemap-item-link">🥗 Cuidados y Consejos</a></li>
                <li><a href="<?php echo BASE_URL; ?>gallery.php" class="sitemap-item-link">📸 Galería de Fotos</a></li>
                <li><a href="<?php echo BASE_URL; ?>contact.php" class="sitemap-item-link">✉️ Contáctanos</a></li>
                <li><a href="<?php echo BASE_URL; ?>help.php" class="sitemap-item-link">🆘 Ayuda y Soporte</a></li>
            </ul>
        </div>

        <!-- Autenticación y Cuenta -->
        <div class="sitemap-section">
            <h3>Gestión de Usuarios</h3>
            <ul class="sitemap-links-list">
                <li><a href="<?php echo BASE_URL; ?>login.php" class="sitemap-item-link">🔑 Iniciar Sesión</a></li>
                <li><a href="<?php echo BASE_URL; ?>registro.php" class="sitemap-item-link">📝 Registro de Usuarios</a></li>
                <li><a href="<?php echo BASE_URL; ?>recovery.php" class="sitemap-item-link">📨 Recuperar Contraseña</a></li>
                <li><a href="<?php echo BASE_URL; ?>profile.php" class="sitemap-item-link">👤 Perfil del Usuario</a></li>
                <li><a href="<?php echo BASE_URL; ?>settings.php" class="sitemap-item-link">⚙️ Configuración de Cuenta</a></li>
            </ul>
        </div>

        <!-- Secciones de Utilidad -->
        <div class="sitemap-section" style="margin-bottom: 0;">
            <h3>Interacciones y Ayuda</h3>
            <ul class="sitemap-links-list">
                <li><a href="<?php echo BASE_URL; ?>chat.php" class="sitemap-item-link">💬 Chat de Asesoría</a></li>
                <li><a href="<?php echo BASE_URL; ?>messages.php" class="sitemap-item-link">📥 Buzón de Mensajes</a></li>
                <li><a href="<?php echo BASE_URL; ?>faq.php" class="sitemap-item-link">❓ Preguntas Frecuentes</a></li>
                <li><a href="<?php echo BASE_URL; ?>error.php?type=404" class="sitemap-item-link">❌ Página de Error (404)</a></li>
            </ul>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
