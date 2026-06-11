<?php
/**
 * Huellitas & Co. - Buzón de Mensajes (messages.php)
 */
require_once __DIR__ . '/conexion.php';

// Redireccionar si no está autenticado
if (!is_logged_in()) {
    header("Location: error.php?type=access_denied");
    exit;
}

// Obtener mensajes de la sesión
$mensajes = isset($_SESSION['inbox_messages']) ? $_SESSION['inbox_messages'] : [];

require_once __DIR__ . '/includes/header.php';
?>

<div class="container profile-grid">
    <!-- Barra Lateral -->
    <div class="profile-sidebar fade-in">
        <h3>Buzón de Entrada</h3>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 5px;">Revisa las consultas que enviaste a través de nuestro formulario de contacto.</p>
        
        <div style="margin-top: 30px;">
            <a href="<?php echo BASE_URL; ?>profile.php" class="btn btn-outline" style="width: 100%;">Volver al Perfil</a>
        </div>
    </div>

    <!-- Contenido del Buzón -->
    <div class="profile-content fade-in" style="animation-delay: 0.1s;">
        <h2 class="profile-section-title">Buzón de Mensajes</h2>

        <?php if (empty($mensajes)): ?>
            <div style="text-align: center; padding: 40px 20px; background-color: var(--background); border-radius: var(--radius-md); border: 2px dashed var(--border);">
                <div style="font-size: 3rem; margin-bottom: 15px;">📨</div>
                <h4 style="margin-bottom: 5px;">Tu buzón está vacío</h4>
                <p style="color: var(--text-muted); font-size: 0.95rem; max-width: 400px; margin: 0 auto 20px;">No has enviado ningún mensaje desde el formulario de contacto o no se han guardado mensajes aún.</p>
                <a href="<?php echo BASE_URL; ?>contact.php" class="btn btn-primary">Ir a Contacto</a>
            </div>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php foreach (array_reverse($mensajes) as $msg): ?>
                    <div style="background-color: var(--background); padding: 25px; border-radius: var(--radius-md); border: 1px solid var(--border); border-left: 5px solid var(--primary);">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                            <div>
                                <h4 style="color: var(--text-main); font-size: 1.1rem;"><?php echo htmlspecialchars($msg['asunto']); ?></h4>
                                <span style="font-size: 0.85rem; color: var(--text-muted);">
                                    De: <strong><?php echo htmlspecialchars($msg['remitente']); ?></strong> (<?php echo htmlspecialchars($msg['correo']); ?>)
                                </span>
                            </div>
                            <span style="font-size: 0.8rem; color: var(--text-muted); background-color: var(--surface); padding: 4px 10px; border-radius: 12px; border: 1px solid var(--border);">
                                📅 <?php echo $msg['fecha']; ?>
                            </span>
                        </div>
                        <p style="color: var(--text-main); font-size: 0.95rem; white-space: pre-line; background-color: var(--surface); padding: 15px; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                            <?php echo htmlspecialchars($msg['mensaje']); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
