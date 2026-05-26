<?php
// test_login.php - Debug de login
require_once 'config/constants.php';
require_once 'config/database.php';

echo "<h2>🔍 Debug Login</h2>";

// Verificar si existe el admin
$pdo = Database::getInstance();
$stmt = $pdo->prepare("SELECT id, email, rol, password_hash, nombre, activo FROM usuarios WHERE email = ?");
$stmt->execute(array('admin@tecnif.com'));
$user = $stmt->fetch();

if (!$user) {
    echo "<p style='color:red'>❌ Usuario NO existe en la BD</p>";
    echo "<p><strong>Solución:</strong> Ejecuta este SQL:</p>";
    echo "<pre>";
    echo "INSERT INTO usuarios (rol, email, password_hash, nombre, apellido, puesto, edad, telefono1, activo) 
    VALUES ('admin', 'admin@tecnif.com', '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Denis', 'Alvarado', 'Polifuncional', 35, '59170000000', 1);";
    echo "</pre>";
} else {
    echo "<p style='color:green'>✅ Usuario existe:</p>";
    echo "<ul>";
    echo "<li>ID: " . $user['id'] . "</li>";
    echo "<li>Email: " . $user['email'] . "</li>";
    echo "<li>Rol: " . $user['rol'] . "</li>";
    echo "<li>Nombre: " . $user['nombre'] . "</li>";
    echo "<li>Activo: " . ($user['activo'] ? 'Sí' : 'No') . "</li>";
    echo "<li>Hash en BD: " . substr($user['password_hash'], 0, 30) . "...</li>";
    echo "</ul>";
    
    // Probar password
    $password = 'admin123';
    $hash_correcto = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    
    echo "<p><strong>🔑 Prueba de password:</strong></p>";
    echo "<ul>";
    echo "<li>Password a probar: $password</li>";
    echo "<li>Hash esperado: " . substr($hash_correcto, 0, 30) . "...</li>";
    echo "<li>Hash en BD coincide: " . ($user['password_hash'] === $hash_correcto ? '✅ SÍ' : '❌ NO') . "</li>";
    echo "<li>password_verify: " . (password_verify($password, $user['password_hash']) ? '✅ CORRECTO' : '❌ INCORRECTO') . "</li>";
    echo "</ul>";
    
    if (!password_verify($password, $user['password_hash'])) {
        echo "<p style='color:orange'><strong>⚠️ El hash NO coincide. Actualízalo con:</strong></p>";
        echo "<pre>";
        echo "UPDATE usuarios SET password_hash = '\$2y\$10\$92IXUNpkjO0rOQ5byMi.Ye