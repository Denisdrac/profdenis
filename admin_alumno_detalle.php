<?php
// admin_alumno_detalle.php - Ficha Maestra (Versión Estable)
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config/constants.php';
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$pdo = Database::getInstance();
$alumno_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$alumno_id) { die("⚠️ ID de alumno no válido en la URL."); }

$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND rol='alumno'");
$stmt->execute([$alumno_id]);
$alumno = $stmt->fetch();

if (!$alumno) { die("⚠️ Alumno no encontrado en la base de datos."); }

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'general';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($alumno['nombre']) ?> - Ficha</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: system-ui, sans-serif; background: #f1f5f9; margin: 0; padding: 20px; color: #1e293b; }
        .header { background: #0c4a6e; color: white; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; font-size: 1.25rem; }
        .header a { color: #cbd5e1; text-decoration: none; }
        .tabs { display: flex; gap: 8px; margin-bottom: 20px; background: white; padding: 10px; border-radius: 10px; overflow-x: auto; }
        .tab { padding: 8px 16px; background: #e2e8f0; border-radius: 6px; text-decoration: none; color: #475569; font-weight: 500; white-space: nowrap; }
        .tab.active { background: #0c4a6e; color: white; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 15px; }
        .btn { display: inline-block; padding: 10px 16px; background: #0c4a6e; color: white; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; font-size: 0.9rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; }
        .info-item { padding: 10px; background: #f8fafc; border-radius: 6px; }
        .info-label { font-size: 0.8rem; color: #64748b; text-transform: uppercase; }
        .info-value { font-weight: 600; font-size: 1.1rem; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2>👤 <?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido']) ?></h2>
            <small><?= htmlspecialchars($alumno['puesto']) ?> | <?= $alumno['edad'] ?> años</small>
        </div>
        <a href="admin.php?view=alumnos">← Volver</a>
    </div>

    <div class="tabs">
        <a href="?id=<?= $alumno_id ?>&tab=general" class="tab <?= $tab=='general'?'active':'' ?>">📋 General</a>
        <a href="?id=<?= $alumno_id ?>&tab=metricas" class="tab <?= $tab=='metricas'?'active':'' ?>">📊 Métricas</a>
        <a href="?id=<?= $alumno_id ?>&tab=medidas" class="tab <?= $tab=='medidas'?'active':'' ?>">📏 Medidas</a>
        <a href="?id=<?= $alumno_id ?>&tab=pdi" class="tab <?= $tab=='pdi'?'active':'' ?>">🎯 PDI</a>
    </div>

    <?php if ($tab === 'general'): ?>
        <div class="grid">
            <div class="info-item">
                <div class="info-label">Email</div>
                <div class="info-value"><?= htmlspecialchars($alumno['email'] ?: 'No registrado') ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Teléfono</div>
                <div class="info-value"><?= htmlspecialchars($alumno['telefono1'] ?: '-') ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Club</div>
                <div class="info-value"><?= htmlspecialchars($alumno['club'] ?: '-') ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Estado</div>
                <div class="info-value"><?= $alumno['activo'] ? '✅ Activo' : '❌ Inactivo' ?></div>
            </div>
        </div>
        <div class="card" style="margin-top: 15px;">
            <button class="btn" onclick="alert('🔧 Función en desarrollo: Resetear contraseña')">🔑 Resetear Contraseña</button>
            <button class="btn" style="background: #64748b; margin-left: 10px;" onclick="alert('🔧 Función en desarrollo: Editar perfil')">✏️ Editar Datos</button>
        </div>

    <?php elseif ($tab === 'metricas'): ?>
        <div class="card">
            <h3>📈 Radar de Habilidades</h3>
            <canvas id="radarChart" style="max-width: 500px; margin: 0 auto;"></canvas>
            <script>
                new Chart(document.getElementById('radarChart'), {
                    type: 'radar',
                    data: {
                        labels: ['Potencia', 'Velocidad', 'Reacción', 'Técnica'],
                        datasets: [{
                            label: 'Última Evaluación',
                            data: [70, 65, 80, 75],
                            backgroundColor: 'rgba(12, 74, 110, 0.2)',
                            borderColor: '#0c4a6e',
                            pointBackgroundColor: '#0c4a6e'
                        }]
                    },
                    options: { scales: { r: { beginAtZero: true, max: 100 } } }
                });
            </script>
        </div>

    <?php elseif ($tab === 'medidas'): ?>
        <div class="card">
            <h3>📏 Medidas Corporales</h3>
            <p>✅ Módulo cargado correctamente. Próximamente: formulario de registro de peso, altura, IMC, % grasa.</p>
        </div>

    <?php elseif ($tab === 'pdi'): ?>
        <div class="card">
            <h3>🎯 Plan de Desarrollo Individual</h3>
            <p>✅ Módulo cargado correctamente. Próximamente: editor de objetivos y ejercicios personalizados.</p>
        </div>
    <?php endif; ?>
</body>
</html>