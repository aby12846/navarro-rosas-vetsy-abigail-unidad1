<?php
/**
 * Huellitas & Co. - Formulario de Contacto (contact.php)
 */
require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? clean_input($_POST['nombre']) : '';
    $email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
    $asunto = isset($_POST['asunto']) ? clean_input($_POST['asunto']) : '';
    $mensaje = isset($_POST['mensaje']) ? clean_input($_POST['mensaje']) : '';
    
    // 1. Validar campos vacíos
    if (empty($nombre) || empty($email) || empty($asunto) || empty($mensaje)) {
        header("Location: error.php?type=empty_fields");
        exit;
    }

    // 2. Validar correo electrónico
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['contact_error'] = "Por favor, ingresa un correo electrónico válido.";
        header("Location: contact.php");
        exit;
    }

    // 3. Simular guardado de mensaje (Guardamos en la sesión en un buzón mock)
    if (!isset($_SESSION['inbox_messages'])) {
        $_SESSION['inbox_messages'] = [];
    }

    $_SESSION['inbox_messages'][] = [
        'id' => count($_SESSION['inbox_messages']) + 1,
        'remitente' => $nombre,
        'correo' => $email,
        'asunto' => $asunto,
        'mensaje' => $mensaje,
        'fecha' => date('d/m/Y H:i')
    ];

    $_SESSION['contact_success'] = "¡Mensaje enviado con éxito! Lo verás reflejado en el Buzón de mensajes.";
    $_SESSION['contact_success_class'] = "success";
    header("Location: contact.php");
    exit;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 50px 0;">
    <div class="section-header">
        <h1>Contáctanos ✉️</h1>
        <p>¿Tienes dudas, sugerencias o comentarios? Escríbenos y te responderemos lo antes posible.</p>
    </div>

    <div class="profile-grid" style="margin-top: 40px; grid-template-columns: 1fr 1.5fr;">
        <!-- Información de Contacto -->
        <div class="profile-sidebar" style="text-align: left; height: fit-content;">
            <h3 style="margin-bottom: 20px; font-family: 'Outfit', sans-serif;">Nuestras Oficinas</h3>
            <div class="footer-contact-info" style="gap: 20px; font-size: 1rem; color: var(--text-main);">
                <p>📍 <strong>Dirección:</strong><br>Av. de las Mascotas 123, Colonia Paws, Ciudad de México, CP 12345</p>
                <p>📞 <strong>Teléfono:</strong><br>+52 55 1234 5678</p>
                <p>✉️ <strong>Correo Electrónico:</strong><br>contacto@huellitasco.com</p>
                <p>⏰ <strong>Horario de Atención:</strong><br>Lunes a Viernes de 9:00 AM a 6:00 PM</p>
            </div>
        </div>

        <!-- Formulario -->
        <div class="profile-content">
            <h3 class="profile-section-title">Escríbenos un Mensaje</h3>
            
            <form action="contact.php" method="POST" id="contact-form" novalidate>
                <!-- Nombre -->
                <div class="form-group">
                    <label for="nombre">Nombre Completo</label>
                    <input type="text" name="nombre" id="nombre" class="form-input" placeholder="Tu nombre" required>
                    <span class="form-error-msg"></span>
                </div>

                <!-- Correo Electrónico -->
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" name="email" id="email" class="form-input" placeholder="correo@ejemplo.com" required>
                    <span class="form-error-msg"></span>
                </div>

                <!-- Asunto -->
                <div class="form-group">
                    <label for="asunto">Asunto</label>
                    <input type="text" name="asunto" id="asunto" class="form-input" placeholder="Tema de consulta" required>
                    <span class="form-error-msg"></span>
                </div>

                <!-- Mensaje -->
                <div class="form-group">
                    <label for="mensaje">Mensaje</label>
                    <textarea name="mensaje" id="mensaje" class="form-input" placeholder="Escribe tu mensaje aquí..." style="min-height: 120px; resize: vertical;" required></textarea>
                    <span class="form-error-msg"></span>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">Enviar Mensaje</button>
            </form>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
