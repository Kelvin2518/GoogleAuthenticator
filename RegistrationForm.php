<?php

// ⚠️ Asegúrate de que esta ruta sea correcta para tu proyecto
require_once 'Sanitizer.php'; 

// ⚠️ Asegúrate de que esta ruta sea correcta para tu librería de 2FA
require_once 'vendor/sonata-project/google-authenticator/src/GoogleAuthenticator.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator; 

class RegistrationForm {
    
    // Método principal para el flujo de registro
    public function processRegistration(array $formData): array {
        
        // 1. Sanitizar los datos de entrada
        $sanitizedData = $this->sanitizeInputs($formData);
        
        // 2. Ejecutar validaciones (campos requeridos, contraseñas, formatos)
        $errors = $this->validateInputs($sanitizedData, $formData);

        if (empty($errors)) {
            // 3. Validar duplicados de usuario/correo
            if (!$this->checkDuplicates($sanitizedData['usuario'], $sanitizedData['correo'])) {
                
                // 4. Generar hash de contraseña 
                // Se usa la contraseña NO SANEADA, pero sí validada, antes de hashearla. [cite: 17]
                $hashedPassword = password_hash($formData['password'], PASSWORD_DEFAULT);
                
                // 5. Generar secreto 2FA
                $gAuthenticator = new GoogleAuthenticator();
                $secret2FA = $gAuthenticator->generateSecret();

                // 6. Guardar el usuario y el secreto 2FA en la DB
                $this->saveUserToDatabase($sanitizedData, $hashedPassword, $secret2FA);
                
                return ['success' => true, 'secret_2fa' => $secret2FA, 'email' => $sanitizedData['correo']];
            } else {
                // Validación de duplicados 
                $errors[] = "El usuario o correo electrónico ya están registrados.";
            }
        }
        
        return ['success' => false, 'errors' => $errors];
    }
    
    // Método de mínima responsabilidad: Sanear
    private function sanitizeInputs(array $data): array {
        $data['nombre'] = Sanitizer::sanitizeText($data['nombre'] ?? '');
        $data['apellido'] = Sanitizer::sanitizeText($data['apellido'] ?? '');
        $data['usuario'] = Sanitizer::sanitizeUsername($data['usuario'] ?? ''); // Usa sanitizeUsername si lo creaste en Sanitizer
        $data['correo'] = Sanitizer::sanitizeEmail($data['correo'] ?? '');
        // Las contraseñas se dejan en $formData para el hashing y validación de coincidencia.
        return $data;
    }

    // Método de mínima responsabilidad: Validar
    private function validateInputs(array $sanitizedData, array $originalData): array {
        $errors = [];
        
        // Validación de campos requeridos (ejemplo)
        if (empty($sanitizedData['usuario'])) { $errors[] = "El usuario es requerido."; }
        
        // Validación de correo (uso de FILTER_VALIDATE_EMAIL) [cite: 17, 57]
        if (!filter_var($sanitizedData['correo'], FILTER_VALIDATE_EMAIL)) { 
            $errors[] = "El formato del correo no es válido."; 
        }
        
        // Validación de coincidencia y longitud de contraseñas
        if ($originalData['password'] !== $originalData['confirm_password']) { 
            $errors[] = "Las contraseñas no coinciden."; 
        }
        if (strlen($originalData['password']) < 8) {
             $errors[] = "La contraseña debe tener al menos 8 caracteres.";
        }
        
        return $errors;
    }

    // Método de mínima responsabilidad: Verificar duplicados (requiere conexión a DB)
    private function checkDuplicates(string $usuario, string $correo): bool {
        // ⚠️ IMPLEMENTAR LÓGICA DE CONEXIÓN A LA DB AQUÍ
        // DEBES BUSCAR SI EXISTE ALGUNA FILA CON ESE 'usuario' O ESE 'correo'
        
        /* Ejemplo de SQL (usando PDO):
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = :user OR correo = :email");
        $stmt->execute(['user' => $usuario, 'email' => $correo]);
        return ($stmt->fetchColumn() > 0); */

        return false; // Simulación: asume que no hay duplicados por ahora
    }

    // Método de mínima responsabilidad: Guardar en DB (requiere conexión a DB)
    private function saveUserToDatabase(array $data, string $hashedPassword, string $secret2FA): void {
        // ⚠️ IMPLEMENTAR LÓGICA DE CONEXIÓN A LA DB AQUÍ
        // DEBES USAR EL USUARIO DE DB CON PRIVILEGIOS MÍNIMOS 
        
        /* Ejemplo de SQL (usando PDO):
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, apellido, usuario, correo, HashMagic, secret_2fa) 
                                VALUES (:n, :a, :u, :c, :h, :s)");
        $stmt->execute([
            'n' => $data['nombre'], 
            'a' => $data['apellido'], 
            'u' => $data['usuario'], 
            'c' => $data['correo'], 
            'h' => $hashedPassword, 
            's' => $secret2FA
        ]); */
    }
}