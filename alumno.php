<?php
// alumno.php - Portal del Alumno
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/constants.php';
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'alumno') {
    header("Location: index.php");
    exit;
}

$pdo = Database::getInstance();
$alumno_id = $_SESSION['user_id'];

// Datos del alumno
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$alumno_id]);
$alumno = $stmt->fetch();

// Dieta actual
$stmt = $pdo->prepare("SELECT da.*, dp.tipo, dp.hidratacion_litros 
    FROM dietas_asignadas da 
    JOIN dietas_plantillas dp ON da.plantilla_id = dp.id 
    WHERE da.alumno_id = ? AND da.activa = 1 
    ORDER BY da.fecha_inicio DESC LIMIT 1");
$stmt->execute([$alumno_id]);
$dieta_actual = $stmt->fetch();

// Pagos del alumno
$stmt = $pdo->prepare("SELECT * FROM pagos WHERE alumno_id = ? ORDER BY fecha_pago DESC LIMIT 5");
$stmt->execute([$alumno_id]);
$pagos = $stmt->fetchAll();

// Última evaluación
$stmt = $pdo->prepare("SELECT * FROM evaluaciones WHERE alumno_id = ? ORDER BY fecha DESC LIMIT 1");
$stmt->execute([$alumno_id]);
$ultima_eval = $stmt->fetch();

$view = isset($_GET['view']) ? $_GET['view'] : 'perfil';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Portal - TECNIF</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f4f8; padding-bottom: 70px; }
        .header { background: #0c4a6e; color: white; padding: 1rem; text-align: center; }
        .header h1 { font-size: 1.5rem; }
        .header p { font-size: 0.9rem; opacity: 0.8; }
        .container { padding: 1rem; max-width: 800px; margin: 0 auto; }
        .card { background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 1rem; }
        .card h3 { color: #0c4a6e; margin-bottom: 1rem; border-bottom: 2px solid #f0f4f8; padding-bottom: 0.5rem; }
        .menu-bottom { position: fixed; bottom: 0; left: 0; right: 0; background: white; display: flex; justify-content: space-around; padding: 0.5rem 0; box-shadow: 0 -2px 10px rgba(0,0,0,0.1); z-index: 100; }
        .menu-bottom a { text-decoration: none; color: #64748b; font-size: 0.75rem; text-align: center; padding: 0.5rem; }
        .menu-bottom a.active { color: #0c4a6e; font-weight: bold; }
        .menu-bottom svg { width: 24px; height: 24px; display: block; margin: 0 auto 4px; }
        .btn-logout { display: inline-block; margin-top: 1rem; padding: 0.75rem 1.5rem; background: #dc2626; color: white; text-decoration: none; border-radius: 8px; }
        .info-row { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid #f0f4f8; }
        .info-label { color: #64748b; font-weight: bold; }
        .info-value { color: #1e293b; }
        .dia-card { background: #f8fafc; padding: 1rem; border-radius: 8px; margin-bottom: 0.5rem; border-left: 4px solid #0c4a6e; }
        .dia-card h4 { color: #0c4a6e; margin-bottom: 0.5rem; }
        .comida { margin-bottom: 0.5rem; }
        .comida strong { color: #0c4a6e; }
        .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.85rem; font-weight: bold; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .chart-container { position: relative; height: 300px; }
        @media (max-width: 768px) {
            .container { padding: 0.75rem; }
            .card { padding: 1rem; }
        }
    </style>
</head>
<body>
    <header class="header">
        <h1>⚽ Hola, <?= htmlspecialchars($alumno['nombre']) ?>!</h1>
        <p><?= htmlspecialchars($alumno['puesto']) ?> | <?= $alumno['edad'] ?> años</p>
    </header>

    <div class="container">
        <?php if ($view === 'perfil'): ?>
            <!-- PERFIL -->
            <div class="card">
                <h3>👤 Mi Información</h3>
                <div class="info-row">
                    <span class="info-label">Nombre Completo</span>
                    <span class="info-value"><?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Apodo</span>
                    <span class="info-value"><?= htmlspecialchars($alumno['apodo'] ?: '-') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Club</span>
                    <span class="info-value"><?= htmlspecialchars($alumno['club'] ?: '-') ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Puesto</span>
                    <span class="info-value"><?= htmlspecialchars($alumno['puesto']) ?></span>
                </div>
                <div class="info-row">
                    <span class="info-label">Teléfono</span>
                    <span class="info-value"><?= htmlspecialchars($alumno['telefono1']) ?></span>
                </div>
                <a href="api/auth.php?action=logout" class="btn-logout">🚪 Cerrar Sesión</a>
            </div>

        <?php elseif ($view === 'dieta' && $dieta_actual): ?>
            <!-- MI DIETA -->
            <div class="card">
                <h3>🥗 Mi Dieta Actual</h3>
                <p><strong>Tipo:</strong> <?= ucfirst($dieta_actual['tipo']) ?></p>
                <p><strong>Inicio:</strong> <?= $dieta_actual['fecha_inicio'] ?></p>
                <p><strong>Fin:</strong> <?= $dieta_actual['fecha_fin'] ?></p>
                <p><strong>💧 Hidratación recomendada:</strong> <?= $dieta_actual['hidratacion_litros'] ?> litros/día</p>
                
                <?php if ($dieta_actual['observaciones']): ?>
                <p style="background: #fef3c7; padding: 0.75rem; border-radius: 6px; margin-top: 1rem;">
                    📝 <?= htmlspecialchars($dieta_actual['observaciones']) ?>
                </p>
                <?php endif; ?>
            </div>

            <div class="card">
                <h3>📅 Plan Diario</h3>
                <?php
                // Obtener detalles de la dieta
                $stmt = $pdo->prepare("SELECT * FROM dietas_detalle WHERE plantilla_id = ? ORDER BY dia");
                $stmt->execute([$dieta_actual['plantilla_id']]);
                $dias = $stmt->fetchAll();
                
                if ($dias):
                    foreach ($dias as $d): ?>
                    <div class="dia-card">
                        <h4>Día <?= $d['dia'] ?></h4>
                        <div class="comida"><strong>☀️ Desayuno:</strong> <?= htmlspecialchars($d['desayuno']) ?></div>
                        <div class="comida"><strong>🍽️ Almuerzo:</strong> <?= htmlspecialchars($d['almuerzo']) ?></div>
                        <?php if ($d['merienda']): ?>
                        <div class="comida"><strong>🍎 Merienda:</strong> <?= htmlspecialchars($d['merienda']) ?></div>
                        <?php endif; ?>
                        <div class="comida"><strong>🌙 Cena:</strong> <?= htmlspecialchars($d['cena']) ?></div>
                        <?php if ($d['notas_adicionales']): ?>
                        <div style="margin-top: 0.5rem; font-size: 0.9rem; color: #64748b;">💡 <?= htmlspecialchars($d['notas_adicionales']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; 
                else: 
                    echo '<p class="text-muted">No hay detalles disponibles para esta dieta.</p>';
                endif; 
                ?>
            </div>

        <?php elseif ($view === 'dieta' && !$dieta_actual): ?>
            <div class="card" style="text-align: center;">
                <h3>🥗 No tienes dieta asignada</h3>
                <p class="text-muted">Contacta al Prof. Denis para que te asigne un plan nutricional.</p>
            </div>

        <?php elseif ($view === 'pagos'): ?>
            <!-- MIS PAGOS -->
            <div class="card">
                <h3>💰 Historial de Pagos</h3>
                <?php if ($pagos): ?>
                    <?php foreach ($pagos as $p): ?>
                    <div class="info-row">
                        <div>
                            <div class="info-value"><?= htmlspecialchars($p['concepto']) ?></div>
                            <div style="font-size: 0.85rem; color: #64748b;"><?= date('d/m/Y', strtotime($p['fecha_pago'])) ?></div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: bold; color: #16a34a;"><?= number_format($p['monto'], 2) ?> Bs</div>
                            <span class="badge <?= $p['estado'] === 'pagado' ? 'badge-success' : 'badge-warning' ?>">
                                <?= $p['estado'] === 'pagado' ? '✅ Pagado' : '⏳ Pendiente' ?>
                            </span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-muted" style="text-align: center;">No hay pagos registrados.</p>
                <?php endif; ?>
            </div>

        <?php elseif ($view === 'progreso'): ?>
            <!-- MI PROGRESO -->
            <div class="card">
                <h3>📈 Mi Progreso</h3>
                <?php if ($ultima_eval): ?>
                    <p><strong>Última evaluación:</strong> <?= $ultima_eval['fecha'] ?></p>
                    <div class="info-row">
                        <span class="info-label">💪 Potencia</span>
                        <span class="info-value"><?= $ultima_eval['potencia'] ?>%</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">⚡ Velocidad</span>
                        <span class="info-value"><?= $ultima_eval['velocidad'] ?>%</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">⚡ Reacción</span>
                        <span class="info-value"><?= $ultima_eval['reaccion'] ?>%</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">🎯 Técnica</span>
                        <span class="info-value"><?= $ultima_eval['tecnica'] ?>%</span>
                    </div>
                    <div style="margin-top: 1rem;">
                        <strong>Circuito 1:</strong> <?= $ultima_eval['circuito_1_seg'] ?>s | 
                        <strong>Circuito 2:</strong> <?= $ultima_eval['circuito_2_seg'] ?>s | 
                        <strong>Circuito 3:</strong> <?= $ultima_eval['circuito_3_seg'] ?>s
                    </div>
                <?php else: ?>
                    <p class="text-muted" style="text-align: center;">Aún no tienes evaluaciones registradas.</p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
                    <div class="card">
                <h3>📊 Mi Asistencia</h3>
                <div id="mi-asistencia-stats">
                    <p>Cargando...</p>
                </div>
            </div>
            
            <script>
            // Cargar stats de asistencia
            fetch('api/asistencia.php?action=mis_stats')
                .then(res => res.json())
                .then(data => {
                    const div = document.getElementById('mi-asistencia-stats');
                    if (data.success) {
                        let color = data.porcentaje >= 80 ? '#16a34a' : '#dc2626';
                        div.innerHTML = `
                            <div style="text-align: center;">
                                <div style="font-size: 3rem; font-weight: bold; color: ${color};">${data.porcentaje}%</div>
                                <p>Presentismo total</p>
                                <div style="display: flex; justify-content: space-around; margin-top: 1rem;">
                                    <div><strong>${data.presentes}</strong> Asistencias</div>
                                    <div><strong>${data.total - data.presentes}</strong> Faltas/Tardanzas</div>
                                </div>
                            </div>
                        `;
                    }
                });
            </script>
    </div>

    <!-- Menú Inferior -->
    <nav class="menu-bottom">
        <a href="?view=perfil" class="<?= $view === 'perfil' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            Perfil
        </a>
        <a href="?view=dieta" class="<?= $view === 'dieta' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
            Dieta
        </a>
        <a href="?view=pagos" class="<?= $view === 'pagos' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Pagos
        </a>
        <a href="?view=progreso" class="<?= $view === 'progreso' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            Progreso
        </a>
    </nav>
</body>
</html>