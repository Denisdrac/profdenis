<?php
// test_login_alumno.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/constants.php';
require_once 'config/database.php';

echo "<h2>Test Login Alumno</h2>";

$pdo = Database::getInstance();

// Buscar alumno
$email = 'mateo@tecnif.com';
$stmt = $pdo->prepare("SELECT id, rol, email, password_hash, nombre, activo FROM usuarios WHERE email = ?");
$stmt->execute(array($email));
$user = $stmt->fetch();

if ($user) {
    echo "<p style='color:green'>✅ Usuario encontrado:</p>";
    echo "<ul>";
    echo "<li>ID: " . $user['id'] . "</li>";
    echo "<li>Rol: " . $user['rol'] . "</li>";
    echo "<li>Nombre: " . $user['nombre'] . "</li>";
    echo "<li>Email: " . $user['email'] . "</li>";
    echo "<li>Activo: " . ($user['activo'] ? 'Sí' : 'No') . "</li>";
    
    // Probar password
    $password = 'admin123';
    $verify = password_verify($password, $user['password_hash']);
    
    echo "<li>Password verify: " . ($verify ? '✅ CORRECTO' : '❌ INCORRECTO') . "</li>";
    echo "</ul>";
    
    if (!$verify) {
        echo "<p style='color:red'>⚠️ La contraseña no coincide. Actualizando...</p>";
        $new_hash = password_hash('admin123', PASSWORD_BCRYPT);
        $update = $pdo->prepare("UPDATE usuarios SET password_hash = ? WHERE email = ?");
        $update->execute(array($new_hash, $email));
        echo "<p style='color:green'>✅ Contraseña actualizada. Intenta login de nuevo.</p>";
    }
} else {
    echo "<p style='color:red'>❌ Usuario NO encontrado</p>";
}

echo "<p><a href='index.php'>Ir a login</a></p>";
?>