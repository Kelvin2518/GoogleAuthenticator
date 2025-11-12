<?php
session_start();

// 1. Verificación de Sesión Temporal (Requisito de la rúbrica)
// Si el usuario no tiene la sesión temporal 'user_id_temp', no puede estar aquí.
if (!isset($_SESSION['user_id_temp'])) {
    // Redirigir al login si no se ha validado usuario/contraseña previamente
    header('Location: login.php?error=reintentar_login');
    exit();
}

$username = $_SESSION['username'] ?? 'Usuario'; // Nombre del usuario validado temporalmente
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación de Dos Factores</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            background-color: #f8f9fa; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .container { 
            background-color: white; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
            max-width: 450px; 
            width: 90%; 
            text-align: center; 
        }
        h2 { 
            color: #dc3545; /* Rojo para advertir de seguridad */
            margin-bottom: 20px; 
            font-weight: 600; 
        }
        p { 
            color: #6c757d; 
            margin-bottom: 30px; 
        }
        .form-group { 
            margin-bottom: 25px; 
        }
        label { 
            display: block; 
            margin-bottom: 10px; 
            font-weight: bold; 
            color: #343a40; 
        }
        input[type="text"] { 
            width: 100%; 
            padding: 15px; 
            border: 2px solid #ced4da; 
            border-radius: 8px; 
            box-sizing: border-box; 
            font-size: 1.5em; /* Código más grande para facilidad de lectura */
            text-align: center;
            letter-spacing: 5px; /* Espaciado entre dígitos */
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            border-color: #dc3545;
            outline: none;
        }
        .btn-submit { 
            width: 100%; 
            background-color: #007bff; 
            color: white; 
            padding: 15px; 
            border: none; 
            border-radius: 8px; 
            font-size: 1.1em; 
            cursor: pointer; 
            transition: background-color 0.3s;
            font-weight: 600;
        }
        .btn-submit:hover { 
            background-color: #0056b3; 
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            margin-top: 20px;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔒 Verificación 2FA Requerida</h2>
        <p>Hola, **<?php echo htmlspecialchars($username); ?>**. Para completar el inicio de sesión, introduce el código de 6 dígitos generado por tu aplicación de autenticación.</p>
        
        <?php
        // Muestra errores si vienen de 2fa_process.php
        if (isset($_GET['error']) && $_GET['error'] === 'codigo_invalido') {
            echo '<div class="error-message">❌ Código 2FA incorrecto o expirado. Asegúrate de que el reloj de tu teléfono esté sincronizado e inténtalo de nuevo.</div>';
        }
        ?>

        <form action="2fa_process.php" method="POST">
            <div class="form-group">
                <label for="code">Código de Autenticación (TOTP):</label>
                <!-- El patrón es importante para asegurar 6 dígitos -->
                <input type="text" id="code" name="code" pattern="\d{6}" maxlength="6" required autofocus>
            </div>
            <button type="submit" class="btn-submit">Verificar Código</button>
        </form>
    </div>
</body>
</html>