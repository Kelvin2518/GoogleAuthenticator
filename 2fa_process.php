<?php
session_start();

// --- CORRECCIÓN CRÍTICA: Incluir el Autoloader de Composer ---
// Esto permite que PHP encuentre las clases con namespace, como GoogleAuthenticator.
require_once 'vendor/autoload.php';

// Inclusión de la librería Sanitizer (asumiendo que está al mismo nivel del script o en la ruta de inclusión de PHP)
require_once 'Sanitizer.php'; 

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

// 1. Verificar la Sesión Temporal (PASO DE SEGURIDAD CRÍTICO)
// Si no hay sesión temporal, el usuario no completó el Paso 1 (Login/Password) o la sesión expiró.
if (!isset($_SESSION['user_id_temp']) || !isset($_SESSION['2fa_secret'])) {
    // Redirigir al login para forzar el inicio desde el principio
    header('Location: login.php?error=reintentar_login');
    exit();
}

// 2. Obtener y Sanear el Código
$code = Sanitizer::sanitizeText($_POST['code'] ?? '');
$secret = $_SESSION['2fa_secret']; 

// 3. Validar el Formato del Código
if (empty($code) || strlen($code) !== 6 || !ctype_digit($code)) {
    // Redirigir si el código no tiene el formato esperado (6 dígitos)
    header('Location: 2fa_verify.php?error=codigo_invalido');
    exit();
}

// 4. Iniciar la Verificación con Google Authenticator
$gAuthenticator = new GoogleAuthenticator();

// checkCode(secret, code, discrepancy)
if ($gAuthenticator->checkCode($secret, $code, 1)) {
    
    // --- Autenticación Exitosa (Acceso Concedido) ---

    // 5. Transferir Sesiones Temporales a Sesiones Permanentes
    $_SESSION['authenticated'] = true; 
    $_SESSION['user_id'] = $_SESSION['user_id_temp']; 
    
    // 6. Limpiar Sesiones Temporales (CRUCIAL POR SEGURIDAD)
    unset($_SESSION['user_id_temp']);
    unset($_SESSION['2fa_secret']);
    
    // 7. Redirigir al área privada
    header('Location: dashboard.php');
    exit();
    
} else {
    // 8. Verificación Fallida
    
    // Redirigir al formulario de verificación para reintentar
    header('Location: 2fa_verify.php?error=codigo_invalido');
    exit();
}