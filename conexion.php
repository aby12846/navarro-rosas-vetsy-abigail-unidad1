<?php
/**
 * Huellitas & Co. - Conexión de Base de Datos (conexion.php)
 * 
 * NOTA: Este archivo realiza la conexión con MySQL/XAMPP.
 * Si la base de datos aún no está creada, simula un conjunto de usuarios en la sesión
 * para poder probar el inicio de sesión y registro de inmediato.
 * 
 * -------------------------------------------------------------
 * INSTRUCCIONES PARA CREAR LA BASE DE DATOS MANUALMENTE:
 * -------------------------------------------------------------
 * 1. Abre phpMyAdmin (http://localhost/phpmyadmin)
 * 2. Crea una base de datos llamada: mascotas_db
 * 3. Ejecuta el siguiente código SQL en la pestaña SQL para crear las tablas:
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

// Cargar configuración global (donde se define clean_input() y se inicia la sesión)
require_once __DIR__ . '/config/config.php';

$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "mascotas_db";

// Conectar con MySQL (XAMPP)
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

// Verificar la conexión y mostrar un mensaje descriptivo si falla
if ($conn->connect_error) {
    die("<div style='font-family: sans-serif; padding: 20px; max-width: 600px; margin: 50px auto; border: 1px solid #ffcccc; background: #fff5f5; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>" .
        "<h3 style='color: #cc0000; margin-top: 0;'>🐾 Error de Conexión a la Base de Datos</h3>" .
        "<p>No se pudo conectar a la base de datos MySQL en tu servidor local. Por favor, asegúrate de:</p>" .
        "<ol style='line-height: 1.6;'>" .
        "<li>Iniciar el servicio de <strong>MySQL</strong> desde el panel de control de <strong>XAMPP</strong>.</li>" .
        "<li>Abrir <a href='http://localhost/phpmyadmin' target='_blank' style='color: #0066cc; text-decoration: underline;'>phpMyAdmin</a> y crear la base de datos llamada <strong><code>mascotas_db</code></strong>.</li>" .
        "<li>Crear la tabla <code>usuarios</code> usando la estructura comentada al inicio de este archivo.</li>" .
        "</ol>" .
        "<p style='font-size: 0.9rem; color: #555; border-top: 1px solid #ffdddd; padding-top: 10px; margin-top: 15px;'><strong>Detalle técnico del error:</strong> " . $conn->connect_error . "</p>" .
        "</div>");
}

$conn->set_charset("utf8mb4");
?>
