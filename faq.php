<?php
/**
 * Huellitas & Co. - Preguntas Frecuentes (faq.php)
 */
require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="section-header">
        <h1>Preguntas Frecuentes ❓</h1>
        <p>Resuelve tus dudas generales sobre el uso del sitio, cuentas, perfil y cuidados de mascotas.</p>
    </div>

    <!-- Lista de Preguntas Frecuentes -->
    <div class="faq-list">
        <!-- Pregunta 1 -->
        <div class="faq-item fade-in">
            <div class="faq-question">
                <span>¿Cómo me registro en el sitio?</span>
                <span class="faq-toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>Puedes registrarte pulsando en el botón "Registrarse" del menú principal. Rellena los campos obligatorios de tu nombre, correo y contraseña de mínimo 8 caracteres. Opcionalmente puedes subir una foto que se mostrará en tu perfil de usuario.</p>
            </div>
        </div>

        <!-- Pregunta 2 -->
        <div class="faq-item fade-in" style="animation-delay: 0.1s;">
            <div class="faq-question">
                <span>¿Qué hago si olvidé mi contraseña?</span>
                <span class="faq-toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>Ve a la sección "Recuperar Contraseña" desde el menú o el enlace del formulario de login. Introduce tu correo electrónico registrado y te enviaremos de forma simulada un enlace para restablecer tus credenciales de inmediato.</p>
            </div>
        </div>

        <!-- Pregunta 3 -->
        <div class="faq-item fade-in" style="animation-delay: 0.2s;">
            <div class="faq-question">
                <span>¿Este sitio web tiene pasarela de pago o carrito?</span>
                <span class="faq-toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>No. Este sitio web es puramente informativo e interactivo para la comunidad amante de las mascotas. No vendemos productos ni recopilamos datos de pago.</p>
            </div>
        </div>

        <!-- Pregunta 4 -->
        <div class="faq-item fade-in" style="animation-delay: 0.3s;">
            <div class="faq-question">
                <span>¿Cómo funciona la sección de chat?</span>
                <span class="faq-toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>El chat utiliza un simulador interactivo en JavaScript que te provee de consejos de salud, comportamiento o alimentación de forma automática y al instante tras enviar un mensaje de texto.</p>
            </div>
        </div>

        <!-- Pregunta 5 -->
        <div class="faq-item fade-in" style="animation-delay: 0.4s;">
            <div class="faq-question">
                <span>¿Qué tecnologías usa el sitio?</span>
                <span class="faq-toggle-icon">+</span>
            </div>
            <div class="faq-answer">
                <p>El sitio está estructurado en PHP para el backend y manejo de sesiones, estilizado con Vanilla CSS y animaciones fluidas, y potenciado con Vanilla JS para las validaciones y el buscador del sitio.</p>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
