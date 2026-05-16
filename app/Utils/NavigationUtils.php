<?php
namespace App\Utils;

class NavigationUtils {
    /**
     * Genera un enlace para volver al menú principal 
     */
    public static function btnVolver($url = "../index.php") {
    return "<div class='mt-4'><a href='$url' class='btn btn-secondary'>← Volver al Menú</a></div>";
      }  
}