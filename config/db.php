<?php
/**
 * Huellitas & Co. - Conexión de Base de Datos (Estructura)
 * 
 * NOTA IMPORTANTE:
 * Este archivo simula la conexión a la base de datos para que el frontend funcione de inmediato.
 * Puedes descomentar el código real de abajo para conectarlo con tu MySQL en XAMPP.
 * 
 * -------------------------------------------------------------
 * INSTRUCCIONES PARA LA BASE DE DATOS (CREAR EN PHPMYADMIN):
 * -------------------------------------------------------------
 * 1. Crea una base de datos llamada: `mascotas_db`
 * 2. Ejecuta la siguiente consulta SQL para crear la tabla de usuarios:
 * 
 * CREATE TABLE IF NOT EXISTS usuarios (
 *     id INT AUTO_INCREMENT PRIMARY KEY,
 *     nombre VARCHAR(100) NOT NULL,
 *     correo VARCHAR(100) NOT NULL UNIQUE,
 *     contrasena VARCHAR(255) NOT NULL,
 *     foto_perfil VARCHAR(255) DEFAULT 'default-avatar.png',
 *     creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 * 
 * 3. Ejecuta la siguiente consulta SQL para la tabla de mensajes del buzón:
 * 
 * CREATE TABLE IF NOT EXISTS mensajes (
 *     id INT AUTO_INCREMENT PRIMARY KEY,
 *     nombre VARCHAR(100) NOT NULL,
 *     correo VARCHAR(100) NOT NULL,
 *     asunto VARCHAR(150) NOT NULL,
 *     mensaje TEXT NOT NULL,
 *     fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
 * ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
 * -------------------------------------------------------------
 */

// Datos de conexión (Modifícalos según tu configuración de XAMPP)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'mascotas_db');

$conn = null;

try {
    // Para conectar con MySQL, descomenta las siguientes líneas:
    /*
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        throw new Exception("Error de conexión: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    */
    
    // MOCK: Si no está activa la base de datos real, crearemos usuarios temporales en la sesión para pruebas rápidas
    if (!isset($_SESSION['mock_users'])) {
        $_SESSION['mock_users'] = [
            [
                'id' => 1,
                'nombre' => 'María Pérez',
                'correo' => 'maria@ejemplo.com',
                'contrasena' => password_hash('password123', PASSWORD_BCRYPT), // Contraseña: password123
                'foto_perfil' => 'avatar1.png'
            ],
            [
                'id' => 2,
                'nombre' => 'Carlos López',
                'correo' => 'carlos@ejemplo.com',
                'contrasena' => password_hash('password123', PASSWORD_BCRYPT), // Contraseña: password123
                'foto_perfil' => 'avatar2.png'
            ]
        ];
    }
    
} catch (Exception $e) {
    // Si la conexión real falla, se podría redirigir a una pantalla de error.
    error_log($e->getMessage());
}
?>
