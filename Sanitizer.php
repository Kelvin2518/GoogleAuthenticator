<?php

class Sanitizer {

    /**
     * Sanea texto general (Nombres, Apellidos) para prevenir XSS.
     * Convierte caracteres especiales a entidades HTML y elimina etiquetas.
     * @param string $data
     * @return string
     */
    public static function sanitizeText($data) {
        // Elimina etiquetas HTML (strip_tags)
        $data = strip_tags($data); 
        // Convierte caracteres especiales a entidades HTML (htmlspecialchars)
        $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        // Quita espacios excesivos
        $data = trim($data);
        return $data;
    }

    /**
     * Sanea el nombre de usuario (solo letras, números y guiones bajos).
     * Esto evita caracteres peligrosos o especiales no deseados en el nombre de usuario.
     * @param string $username
     * @return string
     */
    public static function sanitizeUsername($username) {
        // Elimina etiquetas HTML y caracteres especiales.
        $username = strip_tags($username);
        $username = trim($username);
        // Permite solo letras (a-z, A-Z), números (0-9) y guiones bajos (_).
        // Si necesitas tildes, deberías usar un patrón regex más complejo.
        $username = preg_replace('/[^a-zA-Z0-9_]/', '', $username); 
        return $username;
    }

    /**
     * Sanea la dirección de correo electrónico.
     * Utiliza FILTER_SANITIZE_EMAIL para eliminar caracteres no permitidos.
     * @param string $email
     * @return string
     */
    public static function sanitizeEmail($email) {
        // Elimina espacios, comas y ciertos caracteres especiales.
        $email = filter_var($email, FILTER_SANITIZE_EMAIL); 
        return $email;
    }

    /**
     * Sanea el secreto 2FA (aunque es generado por la app, asegura que sea válido).
     * @param string $secret
     * @return string
     */
    public static function sanitizeSecret($secret) {
        // Asegura solo caracteres Base32 válidos (A-Z, 2-7, =).
        $secret = preg_replace('/[^A-Z2-7=]/', '', $secret);
        return $secret;
    }
}