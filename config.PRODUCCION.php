<?php
/**
 * CONFIGURACIÓN PARA PRODUCCIÓN
 * 
 * Instrucciones:
 * 1. Copia este archivo como config.php (sobrescribe el existente)
 * 2. Edita los valores con tus datos reales del hosting
 * 3. Sube al hosting
 */

// ===== BASE DE DATOS =====
// Estos datos los obtienes de tu hosting (cPanel, Plesk, etc.)
define('DB_HOST', 'localhost');           // Normalmente es 'localhost'
define('DB_USER', 'TU_USUARIO_BD');       // Usuario de tu base de datos
define('DB_PASS', 'TU_CONTRASEÑA_BD');    // Contraseña de tu base de datos
define('DB_NAME', 'TU_BASE_DE_DATOS');    // Nombre de tu base de datos

// ===== URL DEL SITIO =====
// CAMBIAR POR TU DOMINIO REAL
define('SITE_URL', 'https://tudominio.com');  // Ej: https://zedasleepwear.com
define('ADMIN_URL', SITE_URL . '/admin');

// ===== SUBIDA DE IMÁGENES =====
define('UPLOAD_DIR', __DIR__ . '/uploads/productos/');
define('UPLOAD_URL', SITE_URL . '/uploads/productos/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB máximo
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// ===== FUNCIÓN DE CONEXIÓN =====
function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        die("❌ Error de conexión: " . $conn->connect_error);
    }
    
    $conn->set_charset("utf8mb4");
    return $conn;
}

// ===== SESIONES =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===== FUNCIONES DE ADMIN =====
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']) && isset($_SESSION['admin_username']);
}

function requireLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . ADMIN_URL . '/login.php');
        exit;
    }
}

function escape($conn, $string) {
    return $conn->real_escape_string($string);
}

function formatPrice($price) {
    return '$' . number_format($price, 2);
}

// ===== SUBIDA DE IMÁGENES =====
function uploadImage($file, $filename = null) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Error en la subida: ' . $file['error']];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'El archivo excede el tamaño máximo (5MB)'];
    }
    
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'error' => 'Extensión no permitida. Use: jpg, jpeg, png, gif, webp'];
    }
    
    if (!$filename) {
        $filename = uniqid('prod_') . '.' . $extension;
    }
    
    $filepath = UPLOAD_DIR . $filename;
    
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'error' => 'Error al mover el archivo'];
}

function deleteImage($filename) {
    if ($filename && file_exists(UPLOAD_DIR . $filename)) {
        return unlink(UPLOAD_DIR . $filename);
    }
    return false;
}
?>
