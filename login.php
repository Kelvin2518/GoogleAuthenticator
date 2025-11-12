<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - UTP</title>
    <style>
        /* Estilos generales */
        body { 
            font-family: 'Arial', sans-serif; 
            background-color: #e9ecef; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .login-container { 
            background-color: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 6px 25px rgba(0,0,0,0.2); 
            max-width: 400px; 
            width: 90%; 
            transition: transform 0.3s ease;
        }
        .login-container:hover {
            transform: translateY(-5px);
        }
        h2 { 
            color: #007bff; /* Color principal de la UTP o institucional */
            margin-bottom: 30px; 
            text-align: center; 
            font-weight: 600;
        }
        .form-group { 
            margin-bottom: 25px; 
            text-align: left; 
        }
        label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold; 
            color: #495057; 
        }
        /* Estilo para inputs */
        input[type="text"], input[type="password"] { 
            width: 100%; 
            padding: 14px; 
            border: 2px solid #ced4da; 
            border-radius: 8px; 
            box-sizing: border-box; 
            transition: all 0.3s ease; 
            font-size: 1em;
        }
        input[type="text"]:focus, input[type="password"]:focus { 
            border-color: #007bff; 
            outline: none; 
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.4); 
        }
        /* Estilo para el botón de envío */
        .btn-submit { 
            width: 100%; 
            background-color: #28a745; /* Un verde institucional o de acción */
            color: white; 
            padding: 15px; 
            border: none; 
            border-radius: 8px; 
            font-size: 1.1em; 
            cursor: pointer; 
            transition: background-color 0.3s, box-shadow 0.3s; 
            font-weight: 600;
        }
        .btn-submit:hover { 
            background-color: #1e7e34; 
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
        }
        /* Enlace de registro */
        .register-link { 
            display: block; 
            text-align: center; 
            margin-top: 20px; 
            font-size: 0.9em; 
            color: #6c757d;
        }
        .register-link a { 
            color: #007bff; 
            text-decoration: none; 
            font-weight: bold;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        /* Estilo para mensajes de error */
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            margin-bottom: 15px;
            text-align: center;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🚀 Acceso de Usuario UTP</h2>
        
        <?php
        // Mostrar mensaje de error si existe (lo envía login_process.php al fallar)
        if (isset($_GET['error']) && $_GET['error'] === 'credenciales_invalidas') {
            echo '<div class="error-message">❌ Error: Usuario o Contraseña incorrectos.</div>';
        }
        // Este error se mostraría si falla la verificación 2FA (viene de 2fa_verify.php o 2fa_process.php)
        if (isset($_GET['error']) && $_GET['error'] === 'reintentar_login') {
            echo '<div class="error-message">⚠️ La sesión 2FA expiró o hubo un error. Vuelve a ingresar tus credenciales.</div>';
        }
        
        // Mensaje de éxito después del registro
        if (isset($_GET['registered']) && $_GET['registered'] === 'true') {
            echo '<div class="error-message" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb;">✅ ¡Registro exitoso! Por favor, inicia sesión.</div>';
        }
        ?>

        <form action="login_process.php" method="POST">
            <div class="form-group">
                <label for="usuario">Usuario o Correo Electrónico:</label>
                <!-- Usamos autofocus para mejorar la experiencia de usuario -->
                <input type="text" id="usuario" name="usuario" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn-submit">Ingresar al Sistema</button>
        </form>
        
        <p class="register-link">¿No tienes cuenta? <a href="index.php">Regístrate aquí</a></p>
    </div>
</body>
</html>