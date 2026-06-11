<?php
/**
 * Huellitas & Co. - Cuidados y Consejos (tips.php)
 */
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="section-header">
        <h1>Cuidados y Consejos para Mascotas 🩺</h1>
        <p>Aprende de la mano de expertos las mejores pautas sobre alimentación, salud y comportamiento animal.</p>
    </div>

    <!-- Grid de Consejos -->
    <div class="tips-grid">
        <!-- Alimentación -->
        <div class="tip-card fade-in">
            <div class="tip-card-img" style="font-size: 4rem; color: var(--primary);">🥩</div>
            <div class="tip-card-content">
                <span class="tip-tag nutrition">Nutrición</span>
                <h3>Dieta Balanceada en Cachorros</h3>
                <p>Durante los primeros meses, los cachorros necesitan proteínas de alta calidad y calcio para el desarrollo óseo. Evita darles alimentos procesados para humanos o lácteos que alteren su digestión.</p>
                <div style="font-size: 0.85rem; color: var(--text-muted);">⏱️ Lectura: 4 min | Por: Vet. Lucas R.</div>
            </div>
        </div>

        <!-- Higiene -->
        <div class="tip-card fade-in" style="animation-delay: 0.1s;">
            <div class="tip-card-img" style="font-size: 4rem; color: var(--secondary);">🛁</div>
            <div class="tip-card-content">
                <span class="tip-tag hygiene">Higiene</span>
                <h3>El Baño Ideal en Perros y Gatos</h3>
                <p>Los perros deben bañarse cada 4-6 semanas con champú especial para PH canino. Los gatos saludables se asean solos, pero se benefician del cepillado semanal para evitar nudos y bolas de pelo.</p>
                <div style="font-size: 0.85rem; color: var(--text-muted);">⏱️ Lectura: 5 min | Por: Peluquera Marta D.</div>
            </div>
        </div>

        <!-- Salud -->
        <div class="tip-card fade-in" style="animation-delay: 0.2s;">
            <div class="tip-card-img" style="font-size: 4rem; color: #f1c40f;">🏥</div>
            <div class="tip-card-content">
                <span class="tip-tag health">Salud</span>
                <h3>Calendario de Vacunación Anual</h3>
                <p>Mantener las vacunas al día contra la rabia, parvovirus y moquillo es fundamental. Agenda visitas semestrales de control veterinario y desparasita internamente cada 3 meses.</p>
                <div style="font-size: 0.85rem; color: var(--text-muted);">⏱️ Lectura: 6 min | Por: Dra. Sofía Silva</div>
            </div>
        </div>

        <!-- Comportamiento -->
        <div class="tip-card fade-in" style="animation-delay: 0.3s;">
            <div class="tip-card-img" style="font-size: 4rem; color: #9b59b6;">🎾</div>
            <div class="tip-card-content">
                <span class="tip-tag behavior">Comportamiento</span>
                <h3>Cómo Reducir la Ansiedad por Separación</h3>
                <p>Si tu mascota llora o rompe objetos cuando te vas, practica ausencias cortas de 5 minutos, déjale juguetes interactivos rellenos de comida y evita las despedidas dramáticas.</p>
                <div style="font-size: 0.85rem; color: var(--text-muted);">⏱️ Lectura: 8 min | Por: Adiestrador Pedro M.</div>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
