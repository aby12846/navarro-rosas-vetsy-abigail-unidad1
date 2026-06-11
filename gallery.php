<?php
/**
 * Huellitas & Co. - Galería de Mascotas (gallery.php)
 */
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="section-header">
        <h1>Galería de Mascotas 📸</h1>
        <p>Conoce a los encantadores compañeros que forman parte de la gran familia de Huellitas & Co.</p>
    </div>

    <!-- Barra de Filtros -->
    <div class="gallery-filter-bar">
        <button class="filter-btn active" data-filter="all">Todos</button>
        <button class="filter-btn" data-filter="perro">Perros</button>
        <button class="filter-btn" data-filter="gato">Gatos</button>
        <button class="filter-btn" data-filter="otro">Otros</button>
    </div>

    <!-- Grid de Fotos -->
    <div class="gallery-grid">
        <!-- Tarjeta 1 - Perro -->
        <div class="gallery-card fade-in" data-category="perro">
            <div class="gallery-img-wrapper">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #fce4ec, #f8bbd0); font-size: 5rem;">🐕</div>
                <span class="gallery-overlay">Perro</span>
            </div>
            <div class="gallery-info">
                <h4>Max (Golden Retriever)</h4>
                <p>Amante del agua y de correr por el parque tras la pelota.</p>
            </div>
        </div>

        <!-- Tarjeta 2 - Gato -->
        <div class="gallery-card fade-in" data-category="gato" style="animation-delay: 0.1s;">
            <div class="gallery-img-wrapper">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #e8f5e9, #c8e6c9); font-size: 5rem;">🐈</div>
                <span class="gallery-overlay">Gato</span>
            </div>
            <div class="gallery-info">
                <h4>Luna (Siamés)</h4>
                <p>Muy cariñosa, le encanta acurrucarse en las mañanas frías.</p>
            </div>
        </div>

        <!-- Tarjeta 3 - Otro -->
        <div class="gallery-card fade-in" data-category="otro" style="animation-delay: 0.2s;">
            <div class="gallery-img-wrapper">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #fff3e0, #ffe0b2); font-size: 5rem;">🐇</div>
                <span class="gallery-overlay">Conejo</span>
            </div>
            <div class="gallery-info">
                <h4>Tambor (Cabeza de León)</h4>
                <p>Adora comer hojas de diente de león y saltar por la alfombra.</p>
            </div>
        </div>

        <!-- Tarjeta 4 - Perro -->
        <div class="gallery-card fade-in" data-category="perro" style="animation-delay: 0.3s;">
            <div class="gallery-img-wrapper">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #e1f5fe, #b3e5fc); font-size: 5rem;">🐾</div>
                <span class="gallery-overlay">Perro</span>
            </div>
            <div class="gallery-info">
                <h4>Rocky (Pug)</h4>
                <p>El perro más sociable y juguetón del vecindario.</p>
            </div>
        </div>

        <!-- Tarjeta 5 - Gato -->
        <div class="gallery-card fade-in" data-category="gato" style="animation-delay: 0.4s;">
            <div class="gallery-img-wrapper">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f3e5f5, #e1bee7); font-size: 5rem;">🐱</div>
                <span class="gallery-overlay">Gato</span>
            </div>
            <div class="gallery-info">
                <h4>Simba (Naranja Tabby)</h4>
                <p>Su pasatiempo favorito es cazar sombras e insectos en el jardín.</p>
            </div>
        </div>

        <!-- Tarjeta 6 - Otro -->
        <div class="gallery-card fade-in" data-category="otro" style="animation-delay: 0.5s;">
            <div class="gallery-img-wrapper">
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #efebe9, #d7ccc8); font-size: 5rem;">🦜</div>
                <span class="gallery-overlay">Loro</span>
            </div>
            <div class="gallery-info">
                <h4>Paco (Ninfa)</h4>
                <p>Sabe silbar la canción de la familia Adams a la perfección.</p>
            </div>
        </div>
    </div>

    <!-- Botón para subir (Placeholder) -->
    <div style="text-align: center; margin-top: 50px;">
        <p style="color: var(--text-muted); margin-bottom: 20px;">¿Quieres ver a tu mascota en la galería?</p>
        <?php if (is_logged_in()): ?>
            <a href="<?php echo BASE_URL; ?>profile.php" class="btn btn-primary">Subir Foto en mi Perfil</a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>registro.php" class="btn btn-primary">Regístrate para Subir Fotos</a>
        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
