<?php
require_once __DIR__ . '/config.php';
$pdo = db();

$error = '';
$success = '';
$active_tab = 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action_type'] ?? '';

    // =========================================================
    // 1. PROCESAR INICIO DE SESIÓN (LOGIN)
    // =========================================================
    if ($action === 'login') {
        $active_tab = 'login';
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Por favor, introduce tu correo y contraseña.';
        } else {
            $stmt = $pdo->prepare("SELECT id, full_name, password, rol FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_rol']  = $user['rol'];

                if ($user['rol'] === 'admin') {
                    header('Location: admin.php');
                } else {
                    header('Location: index.php');
                }
                exit;
            } else {
                $error = 'Correo electrónico o contraseña incorrectos.';
            }
        }

    // =========================================================
    // 2. PROCESAR CREACIÓN DE CUENTA (REGISTER)
    // =========================================================
    } elseif ($action === 'register') {
        $active_tab = 'register';
        $full_name = trim($_POST['full_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $password  = $_POST['password'] ?? '';
        $confirm   = $_POST['password_confirm'] ?? '';

        if (empty($full_name) || empty($email) || empty($password)) {
            $error = 'Todos los campos son obligatorios.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'El formato del correo electrónico no es válido.';
        } elseif ($password !== $confirm) {
            $error = 'Las contraseñas no coinciden.';
        } elseif (strlen($password) < 8) {
            $error = 'La contraseña debe tener al menos 8 caracteres.';
        } else {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);

            if ($stmt->fetch()) {
                $error = 'Este correo electrónico ya está registrado.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insert = $pdo->prepare("INSERT INTO usuarios (full_name, email, password, rol) VALUES (?, ?, ?, 'cliente')");

                if ($insert->execute([$full_name, $email, $hashedPassword])) {
                    $success = '¡Cuenta creada con éxito! Ya puedes iniciar sesión.';
                    $active_tab = 'login';
                } else {
                    $error = 'Error al registrar la cuenta. Inténtalo de nuevo.';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Footmarts - Acceso y Registro</title>
        <style>
            :root {
                --bg-main: #121212;
                --bg-card: #241914;
                --bg-card-hover: #2e201a;
                --bg-input: #181311;
                --accent-orange: #ff6600;
                --accent-orange-hover: #ff7a22;
                --text-white: #ffffff;
                --text-muted: #9e9e9e;
                --border-subtle: rgba(255, 255, 255, 0.08);
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            }

            ::selection {
                background-color: var(--accent-orange);
                color: var(--text-white);
            }

            body {
                background-color: var(--bg-main);
                color: var(--text-white);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                -webkit-font-smoothing: antialiased;
            }

            /* ================= HEADER MINIMALISTA ================= */
            .header {
                width: 100%;
                padding: 20px;
                border-bottom: 1px solid var(--border-subtle);
            }

            .header-inner {
                max-width: 1200px;
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .logo {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-decoration: none;
                flex-shrink: 0;
            }

            .logo-icon {
                width: 36px;
                height: 24px;
                transition: transform 0.2s ease;
            }

            .logo:hover .logo-icon {
                transform: scale(1.05);
            }

            .logo-text {
                font-size: 11px;
                font-weight: 700;
                letter-spacing: 1px;
                color: #d1d1d1;
                margin-top: 2px;
            }

            /* ================= CONTENIDO CENTRAL Y TARJETA ================= */
            .main-content {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 28px 20px 48px 20px;
                width: 100%;
            }

            .auth-card {
                width: 100%;
                max-width: 440px;
                background: linear-gradient(160deg, #2a1e18 0%, var(--bg-card) 100%);
                border: 1px solid var(--border-subtle);
                border-radius: 22px;
                padding: 28px 22px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
            }

            /* ================= PESTAÑAS SIN JAVASCRIPT ================= */
            .tab-radio {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }

            .auth-tabs {
                display: flex;
                gap: 28px;
                margin-bottom: 24px;
                border-bottom: 1px solid var(--border-subtle);
                padding-bottom: 14px;
            }

            .tab-label {
                display: flex;
                flex-direction: column;
                cursor: pointer;
                user-select: none;
                position: relative;
                color: var(--text-muted);
            }

            .tab-title {
                font-size: 20px;
                font-weight: 700;
                margin-bottom: 4px;
                transition: color 0.2s ease;
            }

            .tab-label:hover .tab-title {
                color: var(--accent-orange);
            }

            .tab-subtitle {
                font-size: 11px;
                color: var(--text-muted);
                transition: color 0.2s ease;
            }

            .tab-indicator {
                display: none;
                position: absolute;
                bottom: -15px;
                left: 0;
                width: 36px;
                height: 3px;
                background-color: var(--accent-orange);
                border-radius: 2px;
            }

            #tab-login:checked ~ .auth-tabs label[for="tab-login"],
            #tab-register:checked ~ .auth-tabs label[for="tab-register"] {
                color: var(--accent-orange);
            }

            #tab-login:checked ~ .auth-tabs label[for="tab-login"] .tab-subtitle,
            #tab-register:checked ~ .auth-tabs label[for="tab-register"] .tab-subtitle {
                color: #cccccc;
            }

            #tab-login:checked ~ .auth-tabs label[for="tab-login"] .tab-indicator,
            #tab-register:checked ~ .auth-tabs label[for="tab-register"] .tab-indicator {
                display: block;
            }

            /* ================= ALERTAS PHP ================= */
            .alert-box {
                padding: 14px;
                border-radius: 12px;
                font-size: 13px;
                margin-bottom: 18px;
                display: flex;
                align-items: center;
                gap: 10px;
                line-height: 1.4;
            }

            .alert-error {
                background-color: rgba(255, 77, 77, 0.12);
                border: 1px solid rgba(255, 77, 77, 0.35);
                color: #ff8080;
            }

            .alert-success {
                background-color: rgba(46, 204, 113, 0.12);
                border: 1px solid rgba(46, 204, 113, 0.35);
                color: #6ee7a0;
            }

            /* ================= FORMULARIOS ================= */
            .auth-form {
                display: none;
                flex-direction: column;
                gap: 16px;
            }

            #tab-login:checked ~ #form-login,
            #tab-register:checked ~ #form-register {
                display: flex;
            }

            .form-group {
                display: flex;
                flex-direction: column;
                gap: 7px;
            }

            .form-label {
                font-size: 13px;
                font-weight: 600;
                color: #e0e0e0;
            }

            .input-wrapper {
                position: relative;
                display: flex;
                align-items: center;
                background-color: var(--bg-input);
                border: 1px solid var(--border-subtle);
                border-radius: 14px;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }

            .input-wrapper:focus-within {
                border-color: var(--accent-orange);
                box-shadow: 0 0 0 3px rgba(255, 102, 0, 0.15);
            }

            .input-icon {
                width: 18px;
                height: 18px;
                color: var(--text-muted);
                margin-left: 14px;
                flex-shrink: 0;
            }

            .form-input {
                width: 100%;
                background: transparent;
                border: none;
                outline: none;
                color: var(--text-white);
                font-size: 14px;
                padding: 13px 14px;
            }

            .form-input::placeholder {
                color: #6e6e6e;
            }

            /* ================= OPCIONES EXTRA Y CHECKBOXES ================= */
            .form-options {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 8px;
                margin-top: 2px;
            }

            .checkbox-label {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                cursor: pointer;
                font-size: 12px;
                color: var(--text-muted);
                user-select: none;
            }

            .checkbox-terms {
                align-items: flex-start;
                line-height: 1.5;
            }

            .checkbox-input {
                width: 16px;
                height: 16px;
                border-radius: 4px;
                background-color: var(--bg-input);
                accent-color: var(--accent-orange);
                cursor: pointer;
                flex-shrink: 0;
            }

            .checkbox-terms .checkbox-input {
                margin-top: 2px;
            }

            .text-link {
                color: var(--accent-orange);
                text-decoration: none;
                font-size: 12px;
                font-weight: 500;
            }

            .text-link:hover {
                text-decoration: underline;
                opacity: 0.9;
            }

            /* ================= BOTÓN PRINCIPAL ================= */
            .submit-btn {
                width: 100%;
                background-color: var(--accent-orange);
                color: var(--text-white);
                border: none;
                border-radius: 14px;
                padding: 14px 20px;
                font-size: 15px;
                font-weight: 700;
                cursor: pointer;
                margin-top: 6px;
                box-shadow: 0 8px 20px rgba(255, 102, 0, 0.25);
                transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            }

            .submit-btn:hover {
                background-color: var(--accent-orange-hover);
                transform: translateY(-2px);
                box-shadow: 0 10px 24px rgba(255, 102, 0, 0.35);
            }

            .submit-btn:active {
                transform: translateY(0);
            }

            /* ================= INICIO DE SESIÓN SOCIAL ================= */
            .divider {
                display: flex;
                align-items: center;
                gap: 12px;
                margin-top: 22px;
                margin-bottom: 16px;
                color: var(--text-muted);
                font-size: 12px;
            }

            .divider-line {
                flex: 1;
                height: 1px;
                background-color: var(--border-subtle);
            }

            .social-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }

            .social-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
                background-color: var(--bg-input);
                border: 1px solid var(--border-subtle);
                border-radius: 14px;
                padding: 12px;
                color: var(--text-white);
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                cursor: pointer;
                transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
            }

            .social-btn svg {
                width: 18px;
                height: 18px;
            }

            .social-btn:hover {
                background-color: var(--bg-card-hover);
                border-color: rgba(255, 255, 255, 0.18);
                transform: translateY(-2px);
            }

            @media (min-width: 768px) {
                .header {
                    padding: 18px 32px;
                }

                .auth-card {
                    padding: 36px 34px;
                }

                .tab-title {
                    font-size: 22px;
                }
            }
        </style>
    </head>
    <body>
        <!-- ================= HEADER MINIMALISTA ================= -->
        <header class="header">
            <div class="header-inner">
                <a href="index.php" class="logo" aria-label="Ir a inicio de Footmarts">
                    <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="#ff6600" stroke-width="2">
                        <path d="M3 16h18v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2zM4 16l3-7 4 3 5-5 5 9"></path>
                    </svg>
                    <span class="logo-text">FOOTMARTS</span>
                </a>
            </div>
        </header>

        <!-- ================= CONTENIDO CENTRAL ================= -->
        <main class="main-content">
            <section class="auth-card" aria-label="Autenticación de usuario">
                
                <!-- Radios ocultos controlados por PHP según la pestaña activa -->
                <input type="radio" name="auth-tab" id="tab-login" class="tab-radio" <?= $active_tab === 'login' ? 'checked' : '' ?>>
                <input type="radio" name="auth-tab" id="tab-register" class="tab-radio" <?= $active_tab === 'register' ? 'checked' : '' ?>>

                <!-- Pestañas -->
                <nav class="auth-tabs" aria-label="Seleccionar modo de acceso">
                    <label for="tab-login" class="tab-label">
                        <span class="tab-title">Iniciar Sesión</span>
                        <span class="tab-subtitle">Accede a tu cuenta</span>
                        <span class="tab-indicator"></span>
                    </label>

                    <label for="tab-register" class="tab-label">
                        <span class="tab-title">Crear Cuenta</span>
                        <span class="tab-subtitle">Únete a Footmarts</span>
                        <span class="tab-indicator"></span>
                    </label>
                </nav>

                <!-- Alertas dinámicas de PHP -->
                <?php if (!empty($error)): ?>
                    <div class="alert-box alert-error" role="alert">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert-box alert-success" role="status">
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <!-- =========================================================
                     FORMULARIO 1: INICIAR SESIÓN (LOGIN)
                     ========================================================= -->
                <form id="form-login" class="auth-form" action="auth.php" method="POST">
                    <input type="hidden" name="action_type" value="login">

                    <div class="form-group">
                        <label for="login-email" class="form-label">Correo electrónico</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <input 
                                type="email" 
                                id="login-email" 
                                name="email" 
                                class="form-input" 
                                placeholder="ejemplo@correo.com" 
                                autocomplete="email" 
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="login-password" class="form-label">Contraseña</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input 
                                type="password" 
                                id="login-password" 
                                name="password" 
                                class="form-input" 
                                placeholder="••••••••" 
                                autocomplete="current-password" 
                                minlength="8"
                                required>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remember_me" value="1" class="checkbox-input">
                            <span>Recordarme</span>
                        </label>
                        <a href="recuperar_password.php" class="text-link">¿Olvidaste tu contraseña?</a>
                    </div>

                    <button type="submit" class="submit-btn">
                        Iniciar Sesión
                    </button>
                </form>

                <!-- =========================================================
                     FORMULARIO 2: CREAR CUENTA (REGISTER)
                     ========================================================= -->
                <form id="form-register" class="auth-form" action="auth.php" method="POST">
                    <input type="hidden" name="action_type" value="register">

                    <div class="form-group">
                        <label for="reg-name" class="form-label">Nombre completo</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <input 
                                type="text" 
                                id="reg-name" 
                                name="full_name" 
                                class="form-input" 
                                placeholder="Alex Martínez" 
                                autocomplete="name" 
                                minlength="2"
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reg-email" class="form-label">Correo electrónico</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <input 
                                type="email" 
                                id="reg-email" 
                                name="email" 
                                class="form-input" 
                                placeholder="ejemplo@correo.com" 
                                autocomplete="email" 
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reg-password" class="form-label">Contraseña</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>
                            <input 
                                type="password" 
                                id="reg-password" 
                                name="password" 
                                class="form-input" 
                                placeholder="Mínimo 8 caracteres" 
                                autocomplete="new-password" 
                                minlength="8"
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="reg-confirm" class="form-label">Confirmar contraseña</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <input 
                                type="password" 
                                id="reg-confirm" 
                                name="password_confirm" 
                                class="form-input" 
                                placeholder="Repite tu contraseña" 
                                autocomplete="new-password" 
                                minlength="8"
                                required>
                        </div>
                    </div>

                    <label class="checkbox-label checkbox-terms">
                        <input type="checkbox" id="reg-terms" name="accept_terms" value="1" class="checkbox-input" required>
                        <span>Acepto los <a href="terminos.php" class="text-link">Términos y Condiciones</a> y la <a href="privacidad.php" class="text-link">Política de Privacidad</a>.</span>
                    </label>

                    <button type="submit" class="submit-btn">
                        Crear Cuenta
                    </button>
                </form>

                <!-- ================= INICIO DE SESIÓN SOCIAL ================= -->
                <div class="divider">
                    <span class="divider-line"></span>
                    <span>O continúa con</span>
                    <span class="divider-line"></span>
                </div>

                <div class="social-grid">
                    <a href="auth/google.php" class="social-btn" aria-label="Continuar con Google">
                        <svg viewBox="0 0 24 24">
                            <path fill="#EA4335" d="M12 5c1.6 0 3 .6 4.1 1.7l3.1-3.1C17.3 1.8 14.8 1 12 1 7.4 1 3.5 3.6 1.6 7.4l3.7 2.8C6.2 7.2 8.9 5 12 5z"/>
                            <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.7-.2-2.5H12v4.8h6.5c-.3 1.5-1.1 2.8-2.4 3.6l3.7 2.9c2.2-2 3.7-5 3.7-8.8z"/>
                            <path fill="#FBBC05" d="M5.3 14.8c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3L1.6 7.4C.6 9.4 0 11.6 0 14s.6 4.6 1.6 6.6l3.7-2.8z"/>
                            <path fill="#34A853" d="M12 23c3.2 0 6-1.1 8-3l-3.7-2.9c-1.1.7-2.5 1.2-4.3 1.2-3.1 0-5.8-2.1-6.7-5l-3.7 2.8C3.5 20.4 7.4 23 12 23z"/>
                        </svg>
                        <span>Google</span>
                    </a>

                    <a href="auth/apple.php" class="social-btn" aria-label="Continuar con Apple">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M17.05 20.28c-.98.95-2.05.8-3.08.35-1.09-.46-2.09-.48-3.24 0-1.44.62-2.2.44-3.06-.35C2.79 15.25 3.51 7.59 9.05 7.31c1.35.07 2.29.74 3.08.8 1.18-.24 2.31-.93 3.57-.84 1.51.12 2.65.72 3.4 1.8-3.12 1.87-2.38 5.98.48 7.13-.57 1.5-1.31 2.99-2.54 4.09l.01-.01zM12.03 7.25c-.15-2.23 1.66-4.07 3.74-4.25.29 2.58-2.34 4.5-3.74 4.25z"/>
                        </svg>
                        <span>Apple</span>
                    </a>
                </div>

            </section>
        </main>
    </body>
</html>