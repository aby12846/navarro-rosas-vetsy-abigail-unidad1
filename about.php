<?php
/**
 * Huellitas & Co. - Sobre Mascotas (about.php)
 */
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="section-header">
        <h1>Sobre Mascotas 🐾</h1>
        <p>Aprende sobre las necesidades, características y curiosidades de los compañeros animales más comunes.</p>
    </div>

    <!-- Grid de Mascotas -->
    <div class="features-grid" style="margin-top: 40px;">
        <!-- Perros -->
        <div class="feature-card fade-in">
            <div style="font-size: 3rem; margin-bottom: 15px;">🐶</div>
            <h3>Perros (Caninos)</h3>
            <p>Conocidos como los mejores amigos del hombre. Son animales sociales, leales y activos que requieren caminatas diarias, socialización oportuna y una dieta rica en nutrientes según su tamaño y edad.</p>
            <div style="margin-top: 15px; font-size: 0.9rem; color: var(--text-muted);">
                <strong>Esperanza de vida:</strong> 10-15 años<br>
                <strong>Carácter:</strong> Protector, juguetón, cariñoso
            </div>
        </div>

        <!-- Gatos -->
        <div class="feature-card fade-in" style="animation-delay: 0.1s;">
            <div style="font-size: 3rem; margin-bottom: 15px;">🐱</div>
            <h3>Gatos (Felinos)</h3>
            <p>Independientes, curiosos y ágiles. Los gatos son mascotas ideales para interiores. Necesitan estimulación mental (juguetes y rascadores), cuidado de su pelaje y cajas de arena limpias en ubicaciones tranquilas.</p>
            <div style="margin-top: 15px; font-size: 0.9rem; color: var(--text-muted);">
                <strong>Esperanza de vida:</strong> 12-18 años<br>
                <strong>Carácter:</strong> Independiente, curioso, territorial
            </div>
        </div>

        <!-- Conejos -->
        <div class="feature-card fade-in" style="animation-delay: 0.2s;">
            <div style="font-size: 3rem; margin-bottom: 15px;">🐰</div>
            <h3>Conejos y Roedores</h3>
            <p>Pequeños y sociables. Los conejos, cobayas y hámsters son excelentes compañeros. Requieren jaulas espaciosas y ventiladas, heno fresco ilimitado para su desgaste dental y manipulación suave.</p>
            <div style="margin-top: 15px; font-size: 0.9rem; color: var(--text-muted);">
                <strong>Esperanza de vida:</strong> 5-10 años<br>
                <strong>Carácter:</strong> Asustadizo, sociable, dócil
            </div>
        </div>

        <!-- Aves -->
        <div class="feature-card fade-in" style="animation-delay: 0.3s;">
            <div style="font-size: 3rem; margin-bottom: 15px;">🦜</div>
            <h3>Aves y Loros</h3>
            <p>Inteligentes y de colores vibrantes. Las aves domésticas como periquitos o ninfas necesitan jaulas amplias para estirar sus alas, juguetes de madera para morder y una mezcla variada de semillas y frutas frescas.</p>
            <div style="margin-top: 15px; font-size: 0.9rem; color: var(--text-muted);">
                <strong>Esperanza de vida:</strong> 8-20+ años<br>
                <strong>Carácter:</strong> Cantarín, inteligente, enérgico
            </div>
        </div>
    </div>

    <!-- Sección de Curiosidades -->
    <div style="background-color: var(--surface); padding: 40px; border-radius: var(--radius-lg); margin-top: 60px; border: 1px solid var(--border);">
        <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.5rem; margin-bottom: 20px; color: var(--primary);">💡 ¿Sabías qué?</h3>
        <ul style="list-style: none; display: flex; flex-direction: column; gap: 15px; color: var(--text-muted);">
            <li>🐕 El sentido del olfato de un perro es hasta 100,000 veces más potente que el de los humanos.</li>
            <li>🐈 Los gatos pasan aproximadamente el 70% de sus vidas durmiendo para reponer energías.</li>
            <li>🐇 Los dientes de los conejos nunca dejan de crecer, por lo que masticar heno es vital para limarlos.</li>
            <li>🦜 Algunas especies de loros tienen una capacidad mental equivalente a la de un niño de 5 años.</li>
        </ul>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
