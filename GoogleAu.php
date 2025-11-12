<?php
// Inicia la sesión para simular el almacenamiento del secreto en la BD
session_start(); 

// ---------------------------------------------------------------------
// 1. REQUIRE CORREGIDO: Esta ruta funciona si el archivo está junto a la carpeta 'vendor'.
// ---------------------------------------------------------------------
require 'vendor/autoload.php'; 

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

// ---------------------------------------------------------------------
// 2. FUNCIÓN PARA EL PASO 4 (Simulación de guardarSecretEnBaseDeDatos)
// ---------------------------------------------------------------------
function guardarSecretEnBaseDeDatos($usuario_id, $secret) {
    // Para el LAB, lo guardamos en la sesión para la verificación posterior:
    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['secret_2fa'] = $secret;
    return true; 
}


// ---------------------------------------------------------------------
// 3. LÓGICA DE GENERACIÓN DEL QR
// ---------------------------------------------------------------------

// Variables requeridas (Simulación)
$usuario_id = 1; 
$correo = 'kelvin.fernandez@utp.ac.pa';    
$app = 'UTP-Login';             

// Generación y Guardado del Secreto
$g = new GoogleAuthenticator();
$secret = $g->generateSecret();
guardarSecretEnBaseDeDatos($usuario_id, $secret); 

// Generar URL y QR
$url = GoogleQrUrl::generate($correo, $secret, $app);
$qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($url);

// ---------------------------------------------------------------------
// 4. OUTPUT HTML
// ---------------------------------------------------------------------
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generación de QR 2FA</title>
</head>
<body>
    <h1>Paso 4: Generación de QR</h1>
    <p>Escanea este código con tu app **Google Authenticator**.</p>
    
    <div style="text-align: center;">
        <img src="<?php echo htmlspecialchars($qr_url); ?>" alt="Código QR para Google Authenticator" style="border: 1px solid #000;"> 
    </div>
    
    <p>Código Secreto: <strong><?php echo htmlspecialchars($secret); ?></strong></p>
    
</body>
</html>