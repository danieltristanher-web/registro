<?php
// =====================================================
// ARCHIVO: config.php
// Configuración de conexión a la base de datos
// =====================================================

// IMPORTANTE: Cambia estos valores según tu servidor
// Para servidor local (XAMPP/WAMP):
define('DB_HOST', 'localhost');        // Servidor de BD
define('DB_USER', 'root');             // Usuario (por defecto 'root')
define('DB_PASS', '');                 // Contraseña (vacía en local)
define('DB_NAME', 'registro_usuarios'); // Nombre de la base de datos

// Para servidor gratuito (InfinityFree, 000webhost, etc):
// define('DB_HOST', 'sqlXXX.infinityfree.com');  // Te lo da tu hosting
// define('DB_USER', 'epiz_XXXXXXXX');            // Usuario que te dan
// define('DB_PASS', 'tu_contraseña');            // Contraseña que creaste
// define('DB_NAME', 'epiz_XXXXXXXX_registro');   // Nombre de tu BD

// Función para conectar a la base de datos
function conectarDB() {
    // Crear conexión
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Verificar conexión
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
    
    // Establecer charset UTF-8 para caracteres especiales
    $conn->set_charset("utf8mb4");
    
    return $conn;
}
?>