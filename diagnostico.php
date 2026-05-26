<?php
// diagnostico.php - Diagnóstico completo
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔍 Diagnóstico del Sistema</h2>";

// 1. Verificar PHP
echo "<p><strong>1. PHP Version:</strong> " . phpversion() . "</p>";

// 2. Verificar archivos
$archivos = array(
    'config/constants.php',
    'config/database.php',
    'index.php',
    'admin.php'
);

echo "<p><strong>2. Archivos:</strong></p><ul>";
foreach ($archivos as $archivo) {
    if (file_exists($archivo)) {
        echo "<li>✅ $archivo</li>";
    } else {
        echo "<li>❌ $archivo NO EXISTE</li>";
    }
}
echo "</ul>";

// 3. Cargar constants.php
echo "<p><strong>3. Cargando constants.php:</strong></p>";
if (file_exists('config/constants.php')) {
    try {
        require_once 'config/constants.php';
        echo "<ul>";
        echo "<li>✅ BASE_URL: " . (defined('BASE_URL') ? BASE_URL : 'NO DEFINIDO') . "</li>";
        echo "<li>✅ DB_NAME: " . (defined('DB_NAME') ? DB_NAME : 'NO DEFINIDO') . "</li>";
        echo "<li>✅ DB_USER: " . (defined('DB_USER') ? DB_USER : 'NO DEFINIDO') . "</li>";
        echo "</ul>";
    } catch (Exception $e) {
        echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
    }
}

// 4. Probar conexión a BD
echo "<p><strong>4. Conexión a Base de Datos:</strong></p>";
if (file_exists('config/database.php')) {
    require_once 'config/database.php';
    try {
        $pdo = Database::getInstance();
        echo "<p style='color:green'>✅ Conexión exitosa a MySQL</p>";
        
        // Verificar si existe la tabla usuarios
        $stmt = $pdo->query("SHOW TABLES LIKE 'usuarios'");
        if ($stmt->rowCount() > 0) {
            echo "<p>✅ Tabla 'usuarios' existe</p>";
            
            // Contar admins
            $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol='admin'");
            $count = $stmt->fetchColumn();
            echo "<p>👤 Admins registrados: $count</p>";
        } else {
            echo "<p style='color:orange'>⚠️ Tabla 'usuarios' NO existe. ¿Ejecutaste install.sql?</p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color:red'>❌ Error de conexión: " . $e->getMessage() . "</p>";
        echo "<p>💡 Verifica que:</p>";
        echo "<ul>";
        echo "<li>La base de datos '" . DB_NAME . "' exista</li>";
        echo "<li>El usuario '" . DB_USER . "' tenga permisos</li>";
        echo "<li>La contraseña sea correcta</li>";
        echo "</ul>";
    }
}

// 5. Verificar sesión
echo "<p><strong>5. Sesión:</strong></p>";
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "<p>✅ Sesión activa</p>";
    echo "<ul>";
    echo "<li>User ID: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'No seteado') . "</li>";
    echo "<li>Rol: " . (isset($_SESSION['rol']) ? $_SESSION['rol'] : 'No seteado') . "</li>";
    echo "</ul>";
} else {
    echo "<p>⚠️ No hay sesión activa</p>";
}

echo "<hr>";
echo "<p><a href='index.php'> Ir a index.php</a> | <a href='admin.php'>⚙️ Ir a admin.php</a></p>";
?>