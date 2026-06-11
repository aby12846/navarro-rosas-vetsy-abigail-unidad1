<?php
/**
 * Huellitas & Co. - Perfil de Usuario (profile.php)
 */
require_once __DIR__ . '/conexion.php';

// Redireccionar si no está autenticado (Acceso Denegado Backend)
if (!is_logged_in()) {
    header("Location: error.php?type=access_denied");
    exit;
}

$user = $_SESSION['user'];

require_once __DIR__ . '/includes/header.php';
?>

<div class="container profile-grid">
    <!-- Barra Lateral del Perfil -->
    <div class="profile-sidebar fade-in">
        <?php 
            $avatar = !empty($user['foto_perfil']) ? $user['foto_perfil'] : 'default-avatar.png';
            $avatar_path = (file_exists(__DIR__ . '/uploads/' . $avatar) && !empty($avatar)) ? BASE_URL . 'uploads/' . $avatar : BASE_URL . 'css/default-avatar.png';
            if (strpos($avatar, 'avatar') !== false) {
                $avatar_path = BASE_URL . 'css/' . $avatar;
            }
        ?>
        <img src="<?php echo $avatar_path; ?>" alt="Foto de perfil de <?php echo $user['nombre']; ?>" class="profile-pic-large">
        <h3><?php echo $user['nombre']; ?></h3>
        <span class="profile-role"><?php echo isset($user['rol']) ? $user['rol'] : 'Miembro Amigo'; ?></span>
        
        <div class="profile-meta">
            <div class="meta-item">
                <span class="meta-label">ID de Usuario:</span>
                <span class="meta-val">#<?php echo str_pad($user['id'], 5, '0', STR_PAD_LEFT); ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Correo:</span>
                <span class="meta-val"><?php echo $user['correo']; ?></span>
            </div>
            <div class="meta-item">
                <span class="meta-label">Miembro desde:</span>
                <span class="meta-val"><?php echo date('d/m/Y'); ?></span>
            </div>
        </div>

        <div style="margin-top: 30px; display: flex; flex-direction: column; gap: 10px;">
            <a href="<?php echo BASE_URL; ?>settings.php" class="btn btn-outline" style="width: 100%;">Editar Perfil</a>
            <a href="<?php echo BASE_URL; ?>login.php?action=logout" class="btn btn-primary" style="width: 100%; background-color: var(--error); border-color: var(--error); box-shadow: none;">Cerrar Sesión</a>
        </div>
    </div>

    <!-- Contenido Principal del Perfil -->
    <div class="profile-content fade-in" style="animation-delay: 0.1s;">
        <h2 class="profile-section-title">Panel de Control de Usuario</h2>
        
        <p style="color: var(--text-muted); margin-bottom: 30px;">¡Bienvenido a tu panel de Huellitas & Co.! Desde aquí puedes administrar la información de tus mascotas, ver tus mensajes del buzón y personalizar tu experiencia de usuario.</p>
        
        <div class="profile-details-grid">
            <!-- Bloque de Estadísticas/Info -->
            <div style="background-color: var(--background); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                <h4 style="margin-bottom: 10px; color: var(--primary);">📥 Mensajes del Buzón</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 15px;">Mira las respuestas a tus consultas del formulario de contacto.</p>
                <a href="<?php echo BASE_URL; ?>messages.php" class="auth-link" style="font-weight:600;">Ver mi buzón &rarr;</a>
            </div>

            <!-- Bloque de Ayuda Directa -->
            <div style="background-color: var(--background); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border);">
                <h4 style="margin-bottom: 10px; color: var(--secondary);">💬 Consultas de Salud</h4>
                <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 15px;">Chatea de forma interactiva con nuestro bot asistente de mascotas.</p>
                <a href="<?php echo BASE_URL; ?>chat.php" class="auth-link" style="font-weight:600;">Iniciar chat &rarr;</a>
            </div>
        </div>

        <div style="margin-top: 40px; border-top: 1px solid var(--border); padding-top: 30px;">
            <h3 style="font-family: 'Outfit', sans-serif; margin-bottom: 15px;">Tus Mascotas Registradas</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 20px;">Actualmente no has registrado ninguna mascota en tu cuenta. ¡Pronto añadiremos el soporte para subir fotos directamente aquí!</p>
            <a href="<?php echo BASE_URL; ?>gallery.php" class="btn btn-outline" style="padding: 10px 20px;">Explorar Galería Común</a>
        </div>
    </div>
</div>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
