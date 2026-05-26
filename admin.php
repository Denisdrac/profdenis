<?php
// admin.php - COMPLETO Y FUNCIONAL
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/constants.php';
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$pdo = Database::getInstance();
$current_view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';

$stats = array(
    'total_alumnos' => $pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol='alumno' AND activo=1")->fetchColumn(),
    'dietas_activas' => $pdo->query("SELECT COUNT(*) FROM dietas_asignadas WHERE activa=1")->fetchColumn(),
    'pagos_mes' => $pdo->query("SELECT COUNT(*) FROM pagos WHERE estado='pagado' AND MONTH(fecha_pago)=MONTH(CURRENT_DATE())")->fetchColumn()
);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - TECNIF</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f4f8; }
        .top-bar { background: white; padding: 1rem; display: flex; align-items: center; gap: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); flex-wrap: wrap; }
        .top-bar h1 { color: #0c4a6e; font-size: 1.25rem; }
        .badge { background: #0c4a6e; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.75rem; }
        .container { padding: 1.5rem; max-width: 1200px; margin: 0 auto; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-bottom: 1.5rem; }
        .card { background: white; padding: 1.5rem; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 1rem; }
        .stat-number { font-size: 2rem; font-weight: bold; color: #1e293b; }
        .menu { background: white; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .menu a { padding: 0.5rem 1rem; background: #f1f5f9; color: #0c4a6e; text-decoration: none; border-radius: 6px; }
        .menu a:hover, .menu a.active { background: #0c4a6e; color: white; }
        h2 { color: #0c4a6e; margin-bottom: 1rem; }
        .btn { display: inline-block; padding: 0.75rem 1.5rem; background: #0c4a6e; color: white; border: none; border-radius: 8px; cursor: pointer; text-decoration: none; }
        .btn:hover { background: #075985; }
        .text-muted { color: #64748b; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: bold; color: #1e293b; }
        .form-control { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 6px; font-size: 1rem; }
        .resultado { padding: 1rem; border-radius: 6px; margin-top: 1rem; display: none; }
        .resultado.success { background: #dcfce7; color: #166534; }
        .resultado.error { background: #fee2e2; color: #991b1b; }
        @media (max-width: 768px) {
            .grid { grid-template-columns: 1fr; }
            .top-bar { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>
    <div class="top-bar">
        <h1>⚽ TECNIF <span class="badge">ADMIN</span></h1>
        <div>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></div>
        <div style="margin-left: auto;">
            <a href="index.php" style="color: #64748b; margin-right: 0.5rem;">🏠 Inicio</a>
            <a href="api/auth.php?action=logout" style="color: #dc2626;">🚪 Salir</a>
        </div>
    </div>

    <div class="container">
        <div class="menu">
            <a href="?view=dashboard" class="<?= $current_view === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
            <a href="?view=alumnos" class="<?= $current_view === 'alumnos' ? 'active' : '' ?>">👥 Alumnos</a>
            <a href="admin_alumno_detalle.php?id=<?= $a['id'] ?>" class="btn btn-sm" style="background: #0c4a6e; color: white; text-decoration: none; display: inline-block; padding: 0.5rem 1rem; border-radius: 6px;">👁️ Ver Ficha Completa</a>
            <a href="?view=dietas" class="<?= $current_view === 'dietas' ? 'active' : '' ?>">🥗 Dietas</a>
            <a href="?view=pagos" class="<?= $current_view === 'pagos' ? 'active' : '' ?>">💰 Pagos</a>
            <a href="?view=calendario" class="<?= $current_view === 'calendario' ? 'active' : '' ?>">📅 Calendario</a>
            <a href="?view=evaluaciones" class="<?= $current_view === 'evaluaciones' ? 'active' : '' ?>">📈 Evaluaciones</a>
            <a href="?view=asistencia" class="<?= $current_view === 'asistencia' ? 'active' : '' ?>">📋 Asistencia</a>
            <a href="?view=galeria" class="<?= $current_view === 'galeria' ? 'active' : '' ?>">🖼️ Galería</a>
            <a href="?view=torneos" class="<?= $current_view === 'torneos' ? 'active' : '' ?>">🏆 Torneos</a>
            <a href="?view=whatsapp" class="<?= $current_view === 'whatsapp' ? 'active' : '' ?>">💬 WhatsApp</a>
        </div>

        <?php if ($current_view === 'dashboard'): ?>
            <h2>📊 Dashboard</h2>
            <div class="grid">
                <div class="card">
                    <div class="stat-number"><?= $stats['total_alumnos'] ?></div>
                    <div class="text-muted">Alumnos Activos</div>
                </div>
                <div class="card">
                    <div class="stat-number"><?= $stats['dietas_activas'] ?></div>
                    <div class="text-muted">Dietas Asignadas</div>
                </div>
                <div class="card">
                    <div class="stat-number"><?= $stats['pagos_mes'] ?></div>
                    <div class="text-muted">Pagos este Mes</div>
                </div>
            </div>
            <div class="card">
                <h3>🎯 Acciones Rápidas</h3>
                <div style="margin-top: 1rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <a href="?view=alumnos" class="btn">➕ Nuevo Alumno</a>
                    <a href="?view=dietas" class="btn" style="background: #16a34a;">🥗 Asignar Dieta</a>
                    <a href="?view=pagos" class="btn" style="background: #ca8a04;">💳 Registrar Pago</a>
                </div>
            </div>

        <?php elseif ($current_view === 'dietas'): ?>
            <h2>🥗 Asignar Dieta Boliviana</h2>
            
            <div class="card">
                <h3>🎯 Nueva Asignación</h3>
                <form id="form-dieta">
                    <div class="form-group">
                        <label>Alumno *</label>
                        <select name="alumno_id" id="select-alumno" class="form-control" required>
                            <option value="">Cargando alumnos...</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Tipo de Dieta *</label>
                        <select name="plantilla_id" id="select-dieta" class="form-control" required>
                            <option value="">Cargando dietas...</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Observaciones</label>
                        <textarea name="observaciones" rows="2" class="form-control" placeholder="Alergias, preferencias..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn" style="background: #16a34a;">💾 Asignar Dieta</button>
                </form>
                
                <div id="resultado" class="resultado"></div>
            </div>

            <div class="card">
                <h3>📋 Información</h3>
                <p class="text-muted">Las dietas incluyen comida boliviana: api, pique macho, silpancho, quinua, etc.</p>
                <p class="text-muted">Duración: 10, 17, 25 o 30 días según el plan seleccionado.</p>
            </div>

            <script>
            // Cargar alumnos
            fetch('api/dietas.php?action=get_alumnos')
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    var select = document.getElementById('select-alumno');
                    select.innerHTML = '<option value="">Seleccionar alumno...</option>';
                    if (data.success && data.data && data.data.length > 0) {
                        for (var i = 0; i < data.data.length; i++) {
                            var a = data.data[i];
                            select.innerHTML += '<option value="' + a.id + '">' + a.nombre + ' ' + a.apellido + '</option>';
                        }
                    }
                })
                .catch(function(err) {
                    console.error('Error cargando alumnos:', err);
                });

            // Cargar dietas
            fetch('api/dietas.php?action=get_plantillas')
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    var select = document.getElementById('select-dieta');
                    select.innerHTML = '<option value="">Seleccionar dieta...</option>';
                    if (data.success && data.data && data.data.length > 0) {
                        for (var i = 0; i < data.data.length; i++) {
                            var d = data.data[i];
                            var tipo = d.tipo.charAt(0).toUpperCase() + d.tipo.slice(1);
                            select.innerHTML += '<option value="' + d.id + '">' + tipo + ' - ' + d.duracion_dias + ' días (' + d.hidratacion_litros + 'L)</option>';
                        }
                    }
                })
                .catch(function(err) {
                    console.error('Error cargando dietas:', err);
                });

            // Enviar formulario
            document.getElementById('form-dieta').addEventListener('submit', function(e) {
                e.preventDefault();
                
                var formData = new FormData(this);
                formData.append('action', 'asignar_dieta');
                
                var btn = this.querySelector('button');
                var originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '⏳ Procesando...';
                
                fetch('api/dietas.php', {
                    method: 'POST',
                    body: formData
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    var resultado = document.getElementById('resultado');
                    resultado.style.display = 'block';
                    resultado.className = 'resultado ' + (data.success ? 'success' : 'error');
                    resultado.innerHTML = '<strong>' + (data.success ? '✅' : '❌') + ' ' + data.message + '</strong>';
                    
                    if (data.success) {
                        document.getElementById('form-dieta').reset();
                    }
                    
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                })
                .catch(function(err) {
                    alert('Error: ' + err.message);
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            });
            </script>

        <?php elseif ($current_view === 'alumnos'): ?>
            <h2>👥 Alumnos</h2>
            <div class="card">
                <p>Total de alumnos: <strong><?= $stats['total_alumnos'] ?></strong></p>
                <p class="text-muted">Módulo en desarrollo</p>
            </div>
            <!-- LISTA DE ALUMNOS CON BOTONES -->
            <div class="card" style="margin-top: 1rem;">
                <h3>📋 Lista de Alumnos</h3>
                <?php 
                $stmt_lista = $pdo->query("SELECT id, nombre, apellido, puesto, edad, telefono1, activo FROM usuarios WHERE rol='alumno' ORDER BY nombre ASC");
                $lista_alumnos = $stmt_lista->fetchAll();
                
                if (count($lista_alumnos) > 0): 
                ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; margin-top: 1rem;">
                        <?php foreach ($lista_alumnos as $al): ?>
                            <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; border-left: 4px solid #0c4a6e;">
                                <div style="display: flex; justify-content: space-between; align-items: start;">
                                    <div>
                                        <strong style="color: #0c4a6e;"><?= htmlspecialchars($al['nombre'] . ' ' . $al['apellido']) ?></strong>
                                        <div style="font-size: 0.85rem; color: #64748b; margin-top: 0.25rem;">
                                            <?= htmlspecialchars($al['puesto']) ?> | <?= $al['edad'] ?> años
                                        </div>
                                        <div style="font-size: 0.8rem; color: #64748b; margin-top: 0.25rem;">
                                            📞 <?= htmlspecialchars($al['telefono1']) ?>
                                        </div>
                                    </div>
                                    <span style="padding: 0.25rem 0.5rem; border-radius: 12px; font-size: 0.7rem; background: <?= $al['activo'] ? '#dcfce7' : '#fee2e2' ?>; color: <?= $al['activo'] ? '#166534' : '#991b1b' ?>;">
                                        <?= $al['activo'] ? '✅' : '❌' ?>
                                    </span>
                                </div>
                                <div style="margin-top: 0.75rem;">
                                    <a href="admin_alumno_detalle.php?id=<?= $al['id'] ?>" style="display: inline-block; padding: 0.4rem 0.8rem; background: #0c4a6e; color: white; text-decoration: none; border-radius: 6px; font-size: 0.8rem;">
                                        👁️ Ver Ficha Completa
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="color: #64748b; text-align: center; padding: 1rem;">No hay alumnos registrados.</p>
                <?php endif; ?>
            </div>
                <?php elseif ($current_view === 'pagos'): ?>
            <h2>💰 Gestión de Pagos</h2>
            
            <div class="card">
                <h3>💳 Registrar Nuevo Pago</h3>
                <form id="form-pago">
                    <div class="form-group">
                        <label>Alumno *</label>
                        <select name="alumno_id" id="select-alumno-pago" class="form-control" required>
                            <option value="">Cargando alumnos...</option>
                        </select>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="form-group">
                            <label>Monto (Bs) *</label>
                            <input type="number" step="0.01" name="monto" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label>Mes / Periodo *</label>
                            <input type="month" name="periodo" class="form-control" value="<?= date('Y-m') ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Concepto</label>
                        <select name="concepto" class="form-control">
                            <option value="Mensualidad">Mensualidad</option>
                            <option value="Inscripción">Inscripción</option>
                            <option value="Uniforme">Uniforme</option>
                            <option value="Torneo">Torneo</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn" style="background: #16a34a;">💾 Registrar y Generar Recibo</button>
                </form>
                <div id="resultado-pago" class="resultado"></div>
            </div>

            <div class="card">
                <h3>📋 Últimos Pagos</h3>
                <div id="lista-pagos" class="text-muted">Cargando...</div>
            </div>

            <script>
            // Cargar Alumnos
            fetch('api/dietas.php?action=get_alumnos')
                .then(res => res.json())
                .then(data => {
                    var s = document.getElementById('select-alumno-pago');
                    s.innerHTML = '<option value="">Seleccionar...</option>';
                    if (data.success) {
                        data.data.forEach(function(a) {
                            s.innerHTML += '<option value="'+a.id+'">'+a.nombre+' '+a.apellido+'</option>';
                        });
                    }
                });

            // Registrar Pago
            document.getElementById('form-pago').addEventListener('submit', function(e) {
                e.preventDefault();
                var fd = new FormData(this);
                fd.append('action', 'registrar');
                
                var btn = this.querySelector('button');
                btn.innerHTML = '⏳ Procesando...';
                btn.disabled = true;

                fetch('api/pagos.php', { method: 'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        // Abrir recibo en nueva pestaña
                        window.open('pdf/recibo.php?id=' + data.id_pago, '_blank');
                        alert('✅ Pago registrado');
                        this.reset();
                        cargarPagos();
                    } else {
                        alert('Error: ' + data.message);
                    }
                    btn.innerHTML = '💾 Registrar y Generar Recibo';
                    btn.disabled = false;
                });
            });

            function cargarPagos() {
                fetch('api/pagos.php?action=listar')
                .then(res => res.json())
                .then(data => {
                    var div = document.getElementById('lista-pagos');
                    if (data.success && data.data.length > 0) {
                        var html = '<table style="width:100%; border-collapse: collapse;">';
                        data.data.forEach(function(p) {
                            html += '<tr style="border-bottom: 1px solid #eee; padding: 10px;">';
                            html += '<td style="padding: 10px;"><strong>'+p.nombre+' '+p.apellido+'</strong><br><small>'+p.concepto+'</small></td>';
                            html += '<td style="padding: 10px; text-align:right;"><strong>'+p.monto+' Bs</strong><br><a href="pdf/recibo.php?id='+p.id+'" target="_blank" style="color:#0c4a6e; font-size:12px;">📄 Ver Recibo</a></td>';
                            html += '</tr>';
                        });
                        html += '</table>';
                        div.innerHTML = html;
                    } else {
                        div.innerHTML = 'No hay pagos recientes.';
                    }
                });
            }
            cargarPagos();
            </script>
            
            <script>
// Funciones para Alumnos
window.openModalAlumno = function() {
    document.getElementById('modal-title').textContent = '➕ Nuevo Alumno';
    document.getElementById('form-alumno').reset();
    document.getElementById('form-action').value = 'crear';
    document.getElementById('alumno-id').value = '';
    document.getElementById('modal-alumno').classList.remove('hidden');
};

window.editarAlumno = async function(id) {
    try {
        const response = await fetch(`api/alumnos.php?action=obtener&id=${id}`);
        const data = await response.json();
        
        if (data.success) {
            const a = data.data;
            document.getElementById('modal-title').textContent = '✏️ Editar Alumno';
            document.getElementById('form-action').value = 'actualizar';
            document.getElementById('alumno-id').value = a.id;
            document.getElementById('alumno-nombre').value = a.nombre;
            document.getElementById('alumno-apellido').value = a.apellido;
            document.getElementById('alumno-apodo').value = a.apodo || '';
            document.getElementById('alumno-puesto').value = a.puesto;
            document.getElementById('alumno-edad').value = a.edad;
            document.getElementById('alumno-club').value = a.club || '';
            document.getElementById('alumno-tel1').value = a.telefono1;
            document.getElementById('alumno-tel2').value = a.telefono2 || '';
            document.getElementById('alumno-email').value = a.email || '';
            document.getElementById('modal-alumno').classList.remove('hidden');
        }
    } catch (error) {
        alert('Error al cargar alumno: ' + error.message);
    }
};

window.toggleActivo = async function(id, activo) {
    if (!confirm('¿Cambiar estado de este alumno?')) return;
    
    const formData = new FormData();
    formData.append('action', 'toggle_activo');
    formData.append('id', id);
    formData.append('activo', activo);
    
    try {
        const response = await fetch('api/alumnos.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    } catch (error) {
        alert('Error: ' + error.message);
    }
};

// Submit form alumno
document.getElementById('form-alumno')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const action = document.getElementById('form-action').value;
    formData.append('action', action);
    
    const btn = this.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '⏳ Guardando...';
    
    try {
        const response = await fetch('api/alumnos.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            let msg = data.message;
            if (data.password) {
                msg += '\n\nContraseña: ' + data.password;
            }
            alert(msg);
            location.reload();
        } else {
            alert('Error: ' + data.message);
            btn.disabled = false;
            btn.innerHTML = originalText;
        }
    } catch (error) {
        alert('Error de conexión: ' + error.message);
        btn.disabled = false;
        btn.innerHTML = originalText;
    }
});
</script>
                    <?php elseif ($current_view === 'calendario'): ?>
            <!-- 📅 CALENDARIO DE ACTIVIDADES -->
            <h2>📅 Calendario de Entrenamientos</h2>
            
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                    <button onclick="cambiarMes(-1)" class="btn" style="padding: 0.5rem 1rem; background: #f1f5f9; color: #0c4a6e;">◀ Mes Anterior</button>
                    <h3 id="mes-titulo" style="margin: 0; color: #0c4a6e; text-transform: uppercase;"></h3>
                    <button onclick="cambiarMes(1)" class="btn" style="padding: 0.5rem 1rem; background: #f1f5f9; color: #0c4a6e;">Mes Siguiente ▶</button>
                </div>
                
                <!-- Grid del Calendario -->
                <div id="calendario-grid" style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; margin-bottom: 1rem;">
                    <!-- Se llena con JS -->
                </div>
                
                <div id="lista-actividades-dia" style="background: #f8fafc; padding: 1rem; border-radius: 8px; min-height: 50px;">
                    <p class="text-muted" style="text-align: center;">Selecciona un día del calendario para ver detalles</p>
                </div>
            </div>

            <div class="card">
                <h3>➕ Agregar Actividad</h3>
                <form id="form-calendario">
                    <div class="form-group">
                        <label>Fecha *</label>
                        <input type="date" name="fecha" id="cal-fecha" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Color / Tipo *</label>
                        <select name="color_id" class="form-control" required>
                            <option value="1">🔴 Físico</option>
                            <option value="2">🟠 Técnico</option>
                            <option value="3">🟡 Táctica</option>
                            <option value="4">🟢 Velocidad</option>
                            <option value="5">🔵 Fuerza</option>
                            <option value="6">🔷 Resistencia</option>
                            <option value="7">🟣 Flexibilidad</option>
                            <option value="8">🩷 Descanso</option>
                            <option value="9">⚫ Partido</option>
                            <option value="10">⚫ Evaluación</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Título del Entrenamiento *</label>
                        <input type="text" name="titulo" class="form-control" placeholder="Ej: Circuito de velocidad" required>
                    </div>

                    <button type="submit" class="btn" style="background: #16a34a;">💾 Guardar Actividad</button>
                </form>
            </div>

            <script>
            let fechaActual = new Date();
            let actividadesMes = [];

            // 1. Renderizar Calendario
            function renderizarCalendario() {
                const year = fechaActual.getFullYear();
                const month = fechaActual.getMonth();
                
                const meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                document.getElementById('mes-titulo').textContent = meses[month] + ' ' + year;

                const primerDia = new Date(year, month, 1).getDay();
                const diasEnMes = new Date(year, month + 1, 0).getDate();
                
                let html = '';
                // Cabeceras días
                ['Dom','Lun','Mar','Mié','Jue','Vie','Sáb'].forEach(d => {
                    html += `<div style="text-align:center; font-weight:bold; padding:10px; color:#64748b;">${d}</div>`;
                });

                // Espacios vacíos antes del día 1
                for(let i=0; i<primerDia; i++) {
                    html += `<div style="background:#f1f5f9; min-height:80px; border-radius:4px;"></div>`;
                }

                // Días del mes
                for(let dia=1; dia<=diasEnMes; dia++) {
                    const fechaStr = `${year}-${String(month+1).padStart(2,'0')}-${String(dia).padStart(2,'0')}`;
                    
                    // Buscar actividad para este día
                    const act = actividadesMes.find(a => a.fecha === fechaStr);
                    let bg = 'white';
                    let content = `<strong>${dia}</strong>`;
                    
                    if(act) {
                        const colores = ['#ef4444','#f97316','#eab308','#22c55e','#06b6d4','#3b82f6','#8b5cf6','#ec4899','#64748b','#0c4a6e'];
                        bg = colores[parseInt(act.color_id)-1] || '#0c4a6e';
                        content = `<strong style="color:white">${dia}</strong><br><small style="color:white; font-size:10px;">${act.titulo}</small>`;
                    }
                    
                    html += `<div onclick="verDetalleDia('${fechaStr}')" style="background:${bg}; border:1px solid #e2e8f0; min-height:80px; border-radius:4px; padding:5px; cursor:pointer; transition:0.2s;">${content}</div>`;
                }
                
                document.getElementById('calendario-grid').innerHTML = html;
            }

            // 2. Cargar Datos de API
            function cargarCalendario() {
                const mesStr = `${fechaActual.getFullYear()}-${String(fechaActual.getMonth()+1).padStart(2,'0')}`;
                fetch('api/calendario.php?action=get_actividades&mes=' + mesStr)
                    .then(res => res.json())
                    .then(data => {
                        if(data.success) {
                            actividadesMes = data.data;
                            renderizarCalendario();
                        }
                    });
            }

            // 3. Cambiar Mes
            window.cambiarMes = function(dir) {
                fechaActual.setMonth(fechaActual.getMonth() + dir);
                cargarCalendario();
            };

            // 4. Ver Detalle
            window.verDetalleDia = function(fecha) {
                const acts = actividadesMes.filter(a => a.fecha === fecha);
                const div = document.getElementById('lista-actividades-dia');
                
                if(acts.length > 0) {
                    let html = `<h4 style="color:#0c4a6e;">📅 Actividades del ${fecha}</h4><ul>`;
                    acts.forEach(a => {
                        html += `<li style="margin-bottom:5px; padding:5px; background:white; border-left: 4px solid #0c4a6e;"><strong>${a.titulo}</strong><br><small>Color ID: ${a.color_id}</small></li>`;
                    });
                    html += '</ul>';
                    div.innerHTML = html;
                } else {
                    div.innerHTML = `<p class="text-muted">No hay actividades para el ${fecha}</p>`;
                }
            };

            // 5. Guardar Actividad
            document.getElementById('form-calendario').addEventListener('submit', function(e) {
                e.preventDefault();
                const fd = new FormData(this);
                fd.append('action', 'agregar');
                
                fetch('api/calendario.php', { method:'POST', body: fd })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        alert('✅ Actividad guardada');
                        this.reset();
                        cargarCalendario();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            });

            // Iniciar
            cargarCalendario();
            </script>
                    <?php elseif ($current_view === 'evaluaciones'): ?>
            <h2>📈 Evaluaciones y Progreso</h2>
            
            <div class="grid" style="grid-template-columns: 1fr 1fr;">
                <div class="card">
                    <h3>📝 Nueva Evaluación</h3>
                    <form id="form-evaluacion">
                        <div class="form-group">
                            <label>Alumno *</label>
                            <select name="alumno_id" id="eval-alumno" class="form-control" required onchange="cargarUltimaEvaluacion(this.value)">
                                <option value="">Seleccionar...</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Fecha</label>
                            <input type="date" name="fecha" id="eval-fecha" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>

                        <h4 style="color: #0c4a6e; margin: 1rem 0 0.5rem;">Métricas (%)</h4>
                        <div class="form-group">
                            <label>💪 Potencia: <span id="val-potencia">0</span>%</label>
                            <input type="range" name="potencia" min="0" max="100" class="form-control" value="50" oninput="document.getElementById('val-potencia').textContent=this.value">
                        </div>
                        <div class="form-group">
                            <label>⚡ Velocidad: <span id="val-velocidad">0</span>%</label>
                            <input type="range" name="velocidad" min="0" max="100" class="form-control" value="50" oninput="document.getElementById('val-velocidad').textContent=this.value">
                        </div>
                        <div class="form-group">
                            <label>⚡ Reacción: <span id="val-reaccion">0</span>%</label>
                            <input type="range" name="reaccion" min="0" max="100" class="form-control" value="50" oninput="document.getElementById('val-reaccion').textContent=this.value">
                        </div>
                        <div class="form-group">
                            <label>🎯 Técnica: <span id="val-tecnica">0</span>%</label>
                            <input type="range" name="tecnica" min="0" max="100" class="form-control" value="50" oninput="document.getElementById('val-tecnica').textContent=this.value">
                        </div>

                        <h4 style="color: #0c4a6e; margin: 1rem 0 0.5rem;">Circuito (segundos)</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.5rem;">
                            <div class="form-group">
                                <label>Circuito 1</label>
                                <input type="number" name="circuito_1" class="form-control" placeholder="Segundos">
                            </div>
                            <div class="form-group">
                                <label>Circuito 2</label>
                                <input type="number" name="circuito_2" class="form-control" placeholder="Segundos">
                            </div>
                            <div class="form-group">
                                <label>Circuito 3</label>
                                <input type="number" name="circuito_3" class="form-control" placeholder="Segundos">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Notas</label>
                            <textarea name="notas" rows="2" class="form-control" placeholder="Observaciones..."></textarea>
                        </div>
                        
                        <button type="submit" class="btn" style="background: #16a34a;">💾 Guardar Evaluación</button>
                    </form>
                </div>

                <div class="card">
                    <h3>📊 Gráfico de Progreso</h3>
                    <canvas id="radarChart" style="max-width: 100%;"></canvas>
                    <div id="info-evaluacion" style="margin-top: 1rem; padding: 1rem; background: #f8fafc; border-radius: 8px;">
                        <p class="text-muted" style="text-align: center;">Selecciona un alumno para ver su progreso</p>
                    </div>
                </div>
            </div>

            <!-- Script con Chart.js para el radar -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
            let radarChart = null;

            // Cargar alumnos
            fetch('api/dietas.php?action=get_alumnos')
                .then(res => res.json())
                .then(data => {
                    const select = document.getElementById('eval-alumno');
                    select.innerHTML = '<option value="">Seleccionar alumno...</option>';
                    if (data.success) {
                        data.data.forEach(a => {
                            select.innerHTML += `<option value="${a.id}">${a.nombre} ${a.apellido}</option>`;
                        });
                    }
                });

            // Cargar última evaluación
            window.cargarUltimaEvaluacion = function(alumnoId) {
                if (!alumnoId) return;
                
                fetch(`api/evaluaciones.php?action=ultima&alumno_id=${alumnoId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.data) {
                            const e = data.data;
                            document.querySelector('[name="potencia"]').value = e.potencia;
                            document.querySelector('[name="velocidad"]').value = e.velocidad;
                            document.querySelector('[name="reaccion"]').value = e.reaccion;
                            document.querySelector('[name="tecnica"]').value = e.tecnica;
                            document.querySelector('[name="circuito_1"]').value = e.circuito_1_seg;
                            document.querySelector('[name="circuito_2"]').value = e.circuito_2_seg;
                            document.querySelector('[name="circuito_3"]').value = e.circuito_3_seg;
                            document.querySelector('[name="notas"]').value = e.notas || '';
                            
                            document.getElementById('val-potencia').textContent = e.potencia;
                            document.getElementById('val-velocidad').textContent = e.velocidad;
                            document.getElementById('val-reaccion').textContent = e.reaccion;
                            document.getElementById('val-tecnica').textContent = e.tecnica;
                            
                            cargarGrafico(alumnoId);
                        } else {
                            document.getElementById('info-evaluacion').innerHTML = '<p class="text-muted">Sin evaluaciones previas</p>';
                        }
                    });
            };

            // Cargar gráfico de radar
            function cargarGrafico(alumnoId) {
                fetch(`api/evaluaciones.php?action=get_alumno&alumno_id=${alumnoId}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success && data.data.length > 0) {
                            const ultimas = data.data.slice(0, 3); // Últimas 3 evaluaciones
                            
                            const labels = ultimas.map(e => e.fecha).reverse();
                            const potencia = ultimas.map(e => e.potencia).reverse();
                            const velocidad = ultimas.map(e => e.velocidad).reverse();
                            const reaccion = ultimas.map(e => e.reaccion).reverse();
                            const tecnica = ultimas.map(e => e.tecnica).reverse();
                            
                            const ctx = document.getElementById('radarChart').getContext('2d');
                            
                            if (radarChart) radarChart.destroy();
                            
                            radarChart = new Chart(ctx, {
                                type: 'radar',
                                data: {
                                    labels: ['Potencia', 'Velocidad', 'Reacción', 'Técnica'],
                                    datasets: [
                                        {
                                            label: 'Potencia',
                                            data: potencia,
                                            borderColor: '#ef4444',
                                            backgroundColor: 'rgba(239, 68, 68, 0.2)',
                                        },
                                        {
                                            label: 'Velocidad',
                                            data: velocidad,
                                            borderColor: '#22c55e',
                                            backgroundColor: 'rgba(34, 197, 94, 0.2)',
                                        }
                                    ]
                                },
                                options: {
                                    scales: {
                                        r: {
                                            beginAtZero: true,
                                            max: 100
                                        }
                                    }
                                }
                            });
                            
                            // Info
                            const ultima = data.data[0];
                            document.getElementById('info-evaluacion').innerHTML = `
                                <h4>Última Evaluación: ${ultima.fecha}</h4>
                                <p>💪 Potencia: ${ultima.potencia}%</p>
                                <p>⚡ Velocidad: ${ultima.velocidad}%</p>
                                <p>⚡ Reacción: ${ultima.reaccion}%</p>
                                <p>🎯 Técnica: ${ultima.tecnica}%</p>
                                <p><strong>Circuitos:</strong> ${ultima.circuito_1_seg}s | ${ultima.circuito_2_seg}s | ${ultima.circuito_3_seg}s</p>
                                
                            `;
                        }
                    });
            }

            // Guardar evaluación
            document.getElementById('form-evaluacion').addEventListener('submit', function(e) {
                e.preventDefault();
                const fd = new FormData(this);
                fd.append('action', 'guardar');
                
                const btn = this.querySelector('button');
                btn.innerHTML = '⏳ Guardando...';
                btn.disabled = true;
                
                fetch('api/evaluaciones.php', { method: 'POST', body: fd })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ ' + data.message);
                            const alumnoId = document.getElementById('eval-alumno').value;
                            if (alumnoId) cargarUltimaEvaluacion(alumnoId);
                        } else {
                            alert('Error: ' + data.message);
                        }
                        btn.innerHTML = '💾 Guardar Evaluación';
                        btn.disabled = false;
                    });
            });
            </script>
                <?php elseif ($current_view === 'galeria'): ?>
            <h2>🖼️ Galería de Entrenamientos</h2>
            
            <div class="card">
                <h3>📤 Subir Contenido</h3>
                <form id="form-galeria" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Tipo *</label>
                        <select name="tipo" class="form-control" required>
                            <option value="foto">📷 Foto</option>
                            <option value="video">🎥 Video</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Alumno</label>
                        <select name="alumno_id" class="form-control">
                            <option value="0">General (todos)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Archivo *</label>
                        <input type="file" name="archivo" class="form-control" accept="image/*,video/*" required>
                    </div>
                    <div class="form-group">
                        <label>Descripción</label>
                        <textarea name="descripcion" rows="2" class="form-control" placeholder="Descripción del entrenamiento..."></textarea>
                    </div>
                    <div class="form-group">
                        <label>Privacidad</label>
                        <select name="privacidad" class="form-control">
                            <option value="publico">Público (todos ven)</option>
                            <option value="privado">Privado (solo el alumno)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn" style="background: #16a34a;">📤 Subir</button>
                </form>
            </div>

            <div class="card">
                <h3>📂 Contenido Reciente</h3>
                <div id="galeria-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;"></div>
            </div>

            <script>
            // Cargar alumnos
            fetch('api/dietas.php?action=get_alumnos')
                .then(res => res.json())
                .then(data => {
                    const select = document.querySelector('#form-galeria select[name="alumno_id"]');
                    if (data.success) {
                        data.data.forEach(a => {
                            select.innerHTML += `<option value="${a.id}">${a.nombre} ${a.apellido}</option>`;
                        });
                    }
                });

            // Subir archivo
            document.getElementById('form-galeria').addEventListener('submit', function(e) {
                e.preventDefault();
                const fd = new FormData(this);
                fd.append('action', 'subir');
                
                const btn = this.querySelector('button');
                btn.innerHTML = '⏳ Subiendo...';
                btn.disabled = true;
                
                fetch('api/galeria.php', { method: 'POST', body: fd })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert('✅ Subido correctamente');
                            this.reset();
                            cargarGaleria();
                        } else {
                            alert('Error: ' + data.message);
                        }
                        btn.innerHTML = '📤 Subir';
                        btn.disabled = false;
                    });
            });

            function cargarGaleria() {
                fetch('api/galeria.php?action=obtener&limit=20')
                    .then(res => res.json())
                    .then(data => {
                        const container = document.getElementById('galeria-container');
                        if (data.success && data.data.length > 0) {
                            let html = '';
                            data.data.forEach(item => {
                                if (item.tipo === 'foto') {
                                    html += `<div style="position: relative;"><img src="assets/uploads/galeria/${item.url}" style="width: 100%; border-radius: 8px;"><p style="font-size: 0.85rem; margin-top: 0.5rem;">${item.descripcion || ''}</p></div>`;
                                } else {
                                    html += `<div style="position: relative;"><video src="assets/uploads/galeria/${item.url}" controls style="width: 100%; border-radius: 8px;"></video><p style="font-size: 0.85rem; margin-top: 0.5rem;">${item.descripcion || ''}</p></div>`;
                                }
                            });
                            container.innerHTML = html;
                        } else {
                            container.innerHTML = '<p class="text-muted">No hay contenido</p>';
                        }
                    });
            }
            cargarGaleria();
            </script>
                    <?php elseif ($current_view === 'whatsapp'): ?>
            <h2>💬 WhatsApp Business</h2>
            
            <div class="grid">
                <div class="card">
                    <h3>📱 Enviar Mensaje Individual</h3>
                    <form id="form-wa">
                        <div class="form-group">
                            <label>Alumno</label>
                            <select name="alumno_id" class="form-control" required></select>
                        </div>
                        <div class="form-group">
                            <label>Mensaje</label>
                            <textarea name="mensaje" rows="4" class="form-control" required> Hola, te escribimos de TECNIF - Prof. Denis Alvarado.

</textarea>
                        </div>
                        <button type="submit" class="btn" style="background: #25D366;">📱 Enviar por WhatsApp</button>
                    </form>
                </div>

                <div class="card">
                    <h3>📢 Mensaje Masivo</h3>
                    <form id="form-wa-masivo">
                        <div class="form-group">
                            <label>Mensaje para todos los alumnos</label>
                            <textarea name="mensaje" rows="6" class="form-control" required> Hola, te informamos sobre las próximas actividades de TECNIF.

¡Gracias por ser parte!</textarea>
                        </div>
                        <button type="submit" class="btn" style="background: #25D366;">📢 Enviar a Todos</button>
                    </form>
                    <div id="wa-masivo-result" style="margin-top: 1rem;"></div>
                </div>
            </div>

            <script>
            // Cargar alumnos
            fetch('api/dietas.php?action=get_alumnos')
                .then(res => res.json())
                .then(data => {
                    const select = document.querySelector('#form-wa select');
                    if (data.success) {
                        data.data.forEach(a => {
                            select.innerHTML += `<option value="${a.id}">${a.nombre} ${a.apellido}</option>`;
                        });
                    }
                });

            // Individual
            document.getElementById('form-wa').addEventListener('submit', function(e) {
                e.preventDefault();
                const fd = new FormData(this);
                fd.append('action', 'enviar');
                
                fetch('api/whatsapp.php', { method: 'POST', body: fd })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.open(data.wa_link, '_blank');
                        }
                    });
            });

            // Masivo
            document.getElementById('form-wa-masivo').addEventListener('submit', function(e) {
                e.preventDefault();
                const fd = new FormData(this);
                fd.append('action', 'masivo');
                
                fetch('api/whatsapp.php', { method: 'POST', body: fd })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            let html = `<p>✅ Se abrirán ${data.total} ventanas de WhatsApp. Autoriza las ventanas emergentes.</p>`;
                            html += '<div style="max-height: 300px; overflow-y: auto;">';
                            data.links.forEach((item, i) => {
                                setTimeout(() => {
                                    window.open(item.link, '_blank');
                                }, i * 1000);
                                html += `<p>${i+1}. ${item.nombre} <a href="${item.link}" target="_blank">Abrir</a></p>`;
                            });
                            html += '</div>';
                            document.getElementById('wa-masivo-result').innerHTML = html;
                        }
                    });
            });
            </script>
                    <?php elseif ($current_view === 'torneos'): ?>
            <h2>🏆 Torneos y Partidos</h2>
            
            <div class="card">
                <h3>📊 Tabla de Posiciones</h3>
                <?php
                $stmt = $pdo->query("SELECT p.rival, p.goles_tecnif, p.goles_rival, p.resultado, p.fecha 
                                    FROM partidos p 
                                    ORDER BY p.fecha DESC");
                $partidos = $stmt->fetchAll();
                
                $ganados = $empatados = $perdidos = $gf = $gc = 0;
                foreach ($partidos as $p) {
                    if ($p['resultado'] === 'ganado') $ganados++;
                    elseif ($p['resultado'] === 'empatado') $empatados++;
                    else $perdidos++;
                    $gf += $p['goles_tecnif'];
                    $gc += $p['goles_rival'];
                }
                $pj = count($partidos);
                $pts = ($ganados * 3) + $empatados;
                ?>
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="background: #0c4a6e; color: white;">
                        <th style="padding: 10px;">PJ</th>
                        <th style="padding: 10px;">G</th>
                        <th style="padding: 10px;">E</th>
                        <th style="padding: 10px;">P</th>
                        <th style="padding: 10px;">GF</th>
                        <th style="padding: 10px;">GC</th>
                        <th style="padding: 10px;">PTS</th>
                    </tr>
                    <tr style="text-align: center; font-size: 1.2rem; font-weight: bold;">
                        <td style="padding: 10px;"><?= $pj ?></td>
                        <td style="padding: 10px; color: #16a34a;"><?= $ganados ?></td>
                        <td style="padding: 10px; color: #ca8a04;"><?= $empatados ?></td>
                        <td style="padding: 10px; color: #dc2626;"><?= $perdidos ?></td>
                        <td style="padding: 10px;"><?= $gf ?></td>
                        <td style="padding: 10px;"><?= $gc ?></td>
                        <td style="padding: 10px; color: #0c4a6e;"><?= $pts ?></td>
                    </tr>
                </table>
            </div>

            <div class="card">
                <h3>⚽ Últimos Partidos</h3>
                <?php if ($partidos): foreach ($partidos as $p): ?>
                <div style="padding: 1rem; border-bottom: 1px solid #f0f4f8; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <strong><?= date('d/m/Y', strtotime($p['fecha'])) ?></strong> vs <?= htmlspecialchars($p['rival']) ?>
                    </div>
                    <div style="font-weight: bold; font-size: 1.2rem;">
                        <?= $p['goles_tecnif'] ?> - <?= $p['goles_rival'] ?>
                        <span style="font-size: 0.85rem; color: <?= $p['resultado'] === 'ganado' ? '#16a34a' : ($p['resultado'] === 'empatado' ? '#ca8a04' : '#dc2626') ?>">
                            (<?= ucfirst($p['resultado']) ?>)
                        </span>
                    </div>
                </div>
                <?php endforeach; else: ?>
                <p class="text-muted">No hay partidos registrados</p>
                <?php endif; ?>
            </div>
                 <?php endif; ?>

        <div style="margin-top: 2rem; text-align: center; color: #64748b; font-size: 0.85rem; padding: 1rem;">
            © <?= date('Y') ?> TECNIF - Prof. Denis Alvarado
        </div>
    </div>
</body>
</html>