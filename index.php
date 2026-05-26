<?php
// index.php - Landing + Login/Registro (Mobile-First)
session_start();
require_once 'config/database.php';

// Redirigir si ya está logueado
if (isset($_SESSION['user_id'])) {
    $redirect = ($_SESSION['rol'] === 'admin') ? 'admin.php' : 'alumno.php';
    header("Location: " . BASE_URL . $redirect);
    exit;
}

// 🎲 Mensaje motivacional aleatorio
$pdo = Database::getInstance();
$stmt = $pdo->prepare("SELECT texto FROM mensajes_motivacionales WHERE activo = TRUE ORDER BY RAND() LIMIT 1");
$stmt->execute();
$mensaje = $stmt->fetchColumn() ?: "¡Tu esfuerzo de hoy construye tu futuro! ⚽";

// Mensaje de bienvenida único por sesión
$welcome = !isset($_SESSION['first_visit']) 
    ? "¡Bienvenido a TECNIF! Tu camino hacia la élite comienza hoy." 
    : $mensaje;
if (!isset($_SESSION['first_visit'])) $_SESSION['first_visit'] = true;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="<?= PWA_THEME_COLOR ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title><?= PWA_NAME ?></title>
    
    <!-- Preload crítico -->
    <link rel="preload" href="<?= ASSETS_URL ?>css/base.css" as="style">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/base.css">
    <link rel="stylesheet" href="<?= ASSETS_URL ?>css/components.css">
    
    <!-- PWA -->
    <link rel="manifest" href="<?= BASE_URL ?>assets/pwa/manifest.json">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= ASSETS_URL ?>img/icon-192.png">
    <link rel="apple-touch-icon" href="<?= ASSETS_URL ?>img/icon-192.png">
    <link rel="manifest" href="assets/pwa/manifest.json">
    <meta name="theme-color" content="#0c4a6e">
    <style>
        /* Landing específica */
        .landing { min-height: 100vh; display: flex; flex-direction: column; }
        
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white; padding: 2rem 1rem 3rem;
            text-align: center; position: relative;
            overflow: hidden;
        }
        .hero::after {
            content: ''; position: absolute; bottom: -50px; left: 0; right: 0;
            height: 100px; background: var(--bg);
            border-radius: 50% 50% 0 0;
        }
        .hero h1 { font-size: 2rem; margin-bottom: 0.5rem; font-weight: 800; }
        .hero p { font-size: 1.1rem; opacity: 0.95; margin-bottom: 1rem; }
        
        .auth-container {
            flex: 1; display: flex; align-items: center; justify-content: center;
            padding: 1rem; margin-top: -2rem; position: relative; z-index: 10;
        }
        .auth-card {
            width: 100%; max-width: 420px;
            background: var(--surface); border-radius: var(--radius);
            box-shadow: var(--shadow-lg); padding: 1.5rem;
            animation: slideUp 0.4s ease;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .auth-tabs { display: flex; margin-bottom: 1.25rem; }
        .auth-tab {
            flex: 1; padding: 0.75rem; text-align: center;
            cursor: pointer; font-weight: 500; color: var(--text-muted);
            border-bottom: 3px solid transparent; transition: var(--transition);
            font-size: 0.95rem;
        }
        .auth-tab.active {
            color: var(--primary); border-bottom-color: var(--primary);
        }
        .auth-form { display: none; }
        .auth-form.active { display: block; animation: fadeIn 0.3s; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .footer-landing {
            text-align: center; padding: 1.5rem 1rem 4rem; /* espacio para bottom-nav si se muestra */
            color: var(--text-muted); font-size: 0.85rem;
        }
        .footer-landing a { color: var(--primary); text-decoration: none; font-weight: 500; }
        
        /* Tablet: ajustar padding */
        @media (min-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .auth-card { padding: 2rem; }
            .footer-landing { padding-bottom: 1.5rem; }
        }
    </style>
</head>
<script>
// Registrar Service Worker
if ('serviceWorker' in navigator) {
  navigator.serviceWorker.register('assets/pwa/sw.js')
    .then(() => console.log('✅ PWA instalada'));
}
</script>
<body>
    <div class="landing">
        <!-- Hero con branding + mensaje -->
        <header class="hero">
            <h1>⚽ TECNIF</h1>
            <p>Tecnificación Deportiva de Élite</p>
            <span class="motivational-badge">💬 <?= htmlspecialchars($welcome) ?></span>
        </header>

        <!-- Autenticación -->
        <main class="auth-container">
            <div class="auth-card">
                <!-- Pestañas -->
                <div class="auth-tabs">
                    <div class="auth-tab active" data-target="login" role="tab" aria-selected="true">Iniciar Sesión</div>
                    <div class="auth-tab" data-target="register" role="tab" aria-selected="false">Registrarse</div>
                </div>

                <!-- Login Form -->
                <form id="login-form" class="auth-form active" method="POST" action="<?= API_URL ?>auth.php">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="form-group">
                        <label class="form-label" for="login-email">Correo Electrónico</label>
                        <input type="email" id="login-email" name="email" class="form-input" 
                               placeholder="ej: alumno@ejemplo.com" required autocomplete="email"
                               inputmode="email">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="login-password">Contraseña</label>
                        <input type="password" id="login-password" name="password" class="form-input" 
                               placeholder="••••••••" required minlength="6" autocomplete="current-password">
                    </div>
                    
                    <button type="submit" class="btn btn-block" id="btn-login">
                        🔐 Ingresar al Sistema
                    </button>
                    
                    <p class="text-center mt-2" style="font-size: 0.85rem; color: var(--text-muted)">
                        <a href="#" id="recover-link" style="color: var(--primary)">¿Olvidaste tu contraseña?</a>
                    </p>
                </form>

                <!-- Register Form -->
                <form id="register-form" class="auth-form" method="POST" action="<?= API_URL ?>auth.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="register">
                    <input type="hidden" name="rol" value="alumno">
                    
                    <div class="form-group">
                        <label class="form-label">Nombre Completo</label>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem">
                            <input type="text" name="nombre" class="form-input" placeholder="Nombre *" required autocomplete="given-name">
                            <input type="text" name="apellido" class="form-input" placeholder="Apellido *" required autocomplete="family-name">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <input type="text" name="apodo" class="form-input" placeholder="Apodo (opcional)" autocomplete="nickname">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Datos Deportivos</label>
                        <select name="puesto" class="form-select" required>
                            <option value="">Puesto *</option>
                            <option value="Portero">Portero</option>
                            <option value="Defensa">Defensa</option>
                            <option value="Mediocampista">Mediocampista</option>
                            <option value="Delantero">Delantero</option>
                            <option value="Polifuncional">Polifuncional</option>
                        </select>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem">
                        <div class="form-group">
                            <input type="number" name="edad" class="form-input" placeholder="Edad *" min="6" max="25" required inputmode="numeric">
                        </div>
                        <div class="form-group">
                            <input type="text" name="club" class="form-input" placeholder="Club actual" autocomplete="organization">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Contacto</label>
                        <input type="tel" name="telefono1" class="form-input" placeholder="Teléfono 1 *" required 
                               pattern="[0-9\s\+\-\(\)]{8,15}" inputmode="tel">
                        <input type="tel" name="telefono2" class="form-input mt-1" placeholder="Teléfono 2 (opcional)" inputmode="tel">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Foto de Perfil</label>
                        <input type="file" name="foto" class="form-input" accept="image/*" required 
                               capture="environment" style="padding: 0.5rem;">
                        <small style="color: var(--text-muted); display: block; margin-top: 0.25rem">
                            Máx. 500KB • JPG/PNG • Se redimensiona automáticamente
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Cuenta de Acceso</label>
                        <input type="email" name="email" class="form-input" placeholder="Correo electrónico *" required autocomplete="email">
                        <input type="password" name="password" class="form-input mt-1" placeholder="Contraseña *" required minlength="6" autocomplete="new-password">
                        <small style="color: var(--text-muted)">Mínimo 6 caracteres</small>
                    </div>
                    
                    <button type="submit" class="btn btn-block" style="background: var(--primary-light)" id="btn-register">
                        ✨ Crear mi Cuenta
                    </button>
                </form>
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer-landing">
            <p>© <?= date('Y') ?> <strong>TECNIF</strong> - Prof. Denis Alvarado<br>
            Formación Formativa - Competitiva 🇧🇴</p>
            <a href="<?= BASE_URL ?>sobre.php">Conoce Nuestro Trabajo →</a>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="<?= ASSETS_URL ?>js/app.js"></script>
    <script src="<?= ASSETS_URL ?>js/auth.js"></script>
</body>
</html>