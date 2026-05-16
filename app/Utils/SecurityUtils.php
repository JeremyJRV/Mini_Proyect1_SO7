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
}