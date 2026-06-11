<?php
/**
 * Huellitas & Co. - Chat de Asesoría (chat.php)
 */
require_once __DIR__ . '/conexion.php';

// El chat se permite tanto a usuarios registrados como no registrados (como demo),
// pero si está registrado muestra su avatar personalizado de la sesión.
$nombre_usuario = is_logged_in() ? $_SESSION['user']['nombre'] : 'Invitado';
$avatar_user = is_logged_in() ? $_SESSION['user']['foto_perfil'] : 'default-avatar.png';

$avatar_path = (file_exists(__DIR__ . '/uploads/' . $avatar_user) && !empty($avatar_user)) ? BASE_URL . 'uploads/' . $avatar_user : BASE_URL . 'css/default-avatar.png';
if (strpos($avatar_user, 'avatar') !== false) {
    $avatar_path = BASE_URL . 'css/' . $avatar_user;
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container" style="padding: 40px 0;">
    <div class="section-header" style="margin-bottom: 30px;">
        <h1>Asistente de Mascotas 💬</h1>
        <p>Conversa de forma inmediata con nuestro chat interactivo de cuidados animales.</p>
    </div>

    <!-- Contenedor del Chat -->
    <div class="chat-container fade-in">
        <!-- Sidebar del Chat (Canales / Asesores) -->
        <div class="chat-sidebar">
            <div class="chat-sidebar-header">
                <h4 style="font-size: 1.1rem; color: var(--primary);">Salas de Consulta</h4>
            </div>
            <ul class="chat-users-list">
                <li class="chat-user-item active">
                    <div style="font-size: 1.8rem; background-color: var(--primary-light); padding: 5px; border-radius: 50%;">🩺</div>
                    <div class="chat-user-info">
                        <h5>Asesor de Salud</h5>
                        <p>Vacunas, síntomas, desparasitación</p>
                    </div>
                </li>
                <li class="chat-user-item">
                    <div style="font-size: 1.8rem; background-color: var(--secondary-light); padding: 5px; border-radius: 50%;">🥩</div>
                    <div class="chat-user-info">
                        <h5>Experto Nutrición</h5>
                        <p>Dietas, alimentos tóxicos, porciones</p>
                    </div>
                </li>
                <li class="chat-user-item">
                    <div style="font-size: 1.8rem; background-color: #fef9e7; padding: 5px; border-radius: 50%;">🎾</div>
                    <div class="chat-user-info">
                        <h5>Entrenador Canino</h5>
                        <p>Comportamiento, juegos, obediencia</p>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Área Principal de Mensajes -->
        <div class="chat-main">
            <!-- Encabezado de la Conversación Activa -->
            <div class="chat-header">
                <div style="font-size: 1.8rem; background-color: var(--primary-light); padding: 8px; border-radius: 50%;">🩺</div>
                <div>
                    <h4 style="font-size: 1.1rem; line-height: 1.2;">Asistente Virtual (Cuidados)</h4>
                    <span style="font-size: 0.8rem; color: var(--success); font-weight:600; display:flex; align-items:center; gap:5px;">
                        <span style="width: 8px; height: 8px; background-color: var(--success); border-radius: 50%; display:inline-block;"></span> Activo Ahora
                    </span>
                </div>
            </div>

            <!-- Feed de Mensajes -->
            <div class="chat-messages" id="chat-messages-container">
                <!-- Mensaje Inicial Bot -->
                <div class="chat-bubble bot fade-in">
                    ¡Hola! Soy tu asistente inteligente de Huellitas & Co. 🐾 ¿En qué puedo ayudarte hoy con respecto al cuidado, salud o alimentación de tus mascotas?
                    <span class="chat-time"><?php echo date('H:i'); ?></span>
                </div>
            </div>

            <!-- Entrada de Texto -->
            <div class="chat-input-area">
                <input type="text" id="chat-msg-input" class="chat-text-input" placeholder="Escribe tu mensaje aquí..." aria-label="Mensaje para el chat">
                <button type="button" id="chat-send-btn" class="btn btn-primary" style="padding: 10px 24px;">Enviar</button>
            </div>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
