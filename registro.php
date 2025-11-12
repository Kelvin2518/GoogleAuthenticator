<?php
// 1. Inclusión de clases y librerías
// ------------------------------------
// Asegúrate de que las rutas sean correctas
require_once 'Sanitizer.php'; 
require_once 'RegistrationForm.php'; 

// REQUIERE ESTOS DOS ARCHIVOS PARA EL 2FA
require_once 'vendor/sonata-project/google-authenticator/src/GoogleAuthenticator.php';
require_once 'vendor/sonata-project/google-authenticator/src/GoogleQrUrl.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;
use Sonata\GoogleAuthenticator\GoogleQrUrl; // <--- NUEVA CLASE PARA GENERAR EL QR

// Iniciar sesión para guardar el secreto 2FA temporalmente
session_start();

// 2. Comprobar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Procesar los datos con la clase de mínima responsabilidad
    $registrationHandler = new RegistrationForm();
    $result = $registrationHandler->processRegistration($_POST);

    // 4. Manejo del Resultado (Éxito o Error)
    if ($result['success']) {
        
        // --- Flujo de Éxito: Generación y Muestra del Código QR ---
        $secret = $result['secret_2fa'];
        $email = $result['email'];
        $accountName = $result['email'];
        $issuer = 'UNIVERSIDAD TECNOLÓGICA DE PANAMÁ'; // Nombre de la institución

        // 5. Generar URL del QR usando GoogleQrUrl
        // [CORRECCIÓN FINAL]: Usamos la clase estática GoogleQrUrl para generar la URL.
        $qrCodeUrl = GoogleQrUrl::generate($accountName, $secret, $issuer); 
        
        // 6. Guardar el secreto en sesión y redirigir

        // Guardar el secreto en sesión para mostrarlo en qr_display.php
        $_SESSION['registration_secret'] = $secret;
        
        // Redirigir a una página limpia para mostrar el QR
        header('Location: qr_display.php?qr=' . urlencode($qrCodeUrl));
        exit();

    } else {
        // --- Flujo de Error: Mostrar los errores de validación ---
        $errors = $result['errors'];
        // Muestra los errores en pantalla
        echo "<!DOCTYPE html><html><head><title>Errores de Registro</title><style>body{font-family:Arial;text-align:center;margin-top:50px;}p{color:red;padding:5px;border:1px solid red;border-radius:4px;width:fit-content;margin:10px auto;}</style></head><body>";
        echo "<h1>❌ Errores de Registro:</h1>";
        foreach ($errors as $error) {
            echo "<p>" . htmlspecialchars($error) . "</p>";
        }
        echo "<p><a href='index.php' style='color:#007bff;text-decoration:none;'>Volver al formulario de registro</a></p>";
        echo "</body></html>";
    }

} else {
    // Si se accede directamente sin POST, redirigir al formulario
    header('Location: index.php');
    exit();
}