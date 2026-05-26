<?php
// check_admin.php - Diagnóstico mínimo
echo "Content-Type: text/html\n\n";
echo "<h1>Test PHP</h1>";
echo "PHP Version: " . phpversion() . "<br>";

// Test 1: Session
echo "<h2>Test 1: Session</h2>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
    echo "✅ Session iniciada<br>";
} else {
    echo "✅ Session ya existía<br>";
}

// Test 2: Constants
echo "<h2>Test 2: Constants</h2>";
if (file_exists('config/constants.php')) {
    echo "✅ constants.php existe<br>";
    require_once 'config/constants.php';
    echo "✅ Constants cargados<br>";
    echo "DB_NAME: " . DB_NAME . "<br>";
} else {
    echo "❌ constants.php NO existe<br>";
}

// Test 3: Database
echo "<h2>Test 3: Database</h2>";
if (file_exists('config/database.php')) {
    echo "✅ database.php existe<br>";
    require_once 'config/database.php';
    echo "✅ Database class cargada<br>";
    
    try {
        $pdo = Database::getInstance();
        echo "✅ Conexión BD exitosa<br>";
    } catch (Exception $e) {
        echo "❌ Error BD: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ database.php NO existe<br>";
}

// Test 4: Includes
echo "<h2>Test 4: Includes</h2>";
$includes = array('includes/sidebar-admin.php', 'includes/bottom-nav.php');
foreach ($includes as $inc) {
    if (file_exists($inc)) {
        echo "✅ $inc existe<br>";
    } else {
        echo "❌ $inc NO existe<br>";
    }
}

echo "<h2>✅ FIN DEL TEST</h2>";
?>