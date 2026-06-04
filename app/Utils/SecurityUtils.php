<?php
namespace App\Utils;

class SecurityUtils {
    /**
     * Sanitiza entradas para evitar ataques XSS
     */
    public static function sanitize($data) {
        $data = trim($data);
        $data = stripslashes($data);
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Valida que una entrada sea un número positivo
     */
    public static function validateNumber($value) {
        return is_numeric($value) && $value >= 0;
    }

    /**
     * Valida que un número esté dentro de un rango permitido (Ej: 0 a 100)
     */
    public static function validateRango($value, $min, $max) {
        if (!is_numeric($value)) return false;
        return ($value >= $min && $value <= $max);
    }

    /**
     * Valida que una entrada contenga solo letras y espacios
     */
    public static function validarSoloLetras($value) {
        return is_string($value) && preg_match('/^[a-zA-Z\s]+$/', $value) === 1;
    }
}