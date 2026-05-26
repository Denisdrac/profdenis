<?php
// debug.php - Solo para diagnóstico
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "✅ PHP versión: " . PHP_VERSION . "<br>";
echo "📁 Ruta actual: " . __DIR__ . "<br>";

// Probar carga de constantes
if (file_exists(__DIR__ . '/config/constants.php')) {
    echo "📄 constants.php encontrado.<br>";
    require_once __DIR__ . '/config/constants.php';
    echo "🌐 BASE_URL: " . (defined('BASE_URL') ? BASE_URL : '❌ No definido') . "<br>";
} else {
    echo "❌ constants.php NO encontrado.<br>";
}

// Probar conexión a BD
if (class_exists('Database') || file_exists(__DIR__ . '/config/database.php')) {
    try {
        require_once __DIR__ . '/config/database.php';
        $pdo = Database::getInstance();
        echo "🗄️ Conexión a BD: ✅ Exitosa<br>";
        echo "📊 Base de datos: " . DB_NAME . "<br>";
    } catch (Exception $e) {
        echo "🗄️ Error BD: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ database.php NO encontrado.<br>";
}
?>