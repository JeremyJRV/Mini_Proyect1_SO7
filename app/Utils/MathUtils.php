<?php

namespace App\Utils;

class MathUtils
{
    // P1 y P7: Media, Desviación, Min y Max
    public static function calcularEstadisticas(array $nums)
    {
        $n = count($nums);
        if ($n === 0) return null;

        $suma = array_sum($nums);
        $media = $suma / $n;
        
        $varianza = 0;
        foreach ($nums as $num) {
            $varianza += pow($num - $media, 2);
        }
        
        // Aplicamos n-1 para la desviación estándar muestral según la fórmula del PDF
        $desviacion = $n > 1 ? sqrt($varianza / ($n - 1)) : 0;

        return [
            'suma' => $suma,
            'media' => $media,
            'desviacion' => $desviacion,
            'min' => min($nums),
            'max' => max($nums)
        ];
    }

    // P2: Suma 1 al 1000
    public static function suma1Al1000()
    {
        return array_sum(range(1, 1000));
    }

    // P3: Múltiplos de 4 (hasta un límite)
    public static function obtenerMultiplos4($limite): array
    {
        $multiplos = [];

        // Iteramos desde 1 hasta N
        for ($i = 1; $i <= $limite; $i++) {
            // Multiplicamos la iteración actual por 4 y la agregamos al arreglo
            $multiplos[] = $i * 4;
        }

        return $multiplos;
    }


    // P4: Suma Pares e Impares 1-200
    public static function sumaParesImpares200()
    {
        $pares = 0;
        $impares = 0;
        for ($i = 1; $i <= 200; $i++) {
            if ($i % 2 == 0) $pares += $i;
            else $impares += $i;
        }
        return ['pares' => $pares, 'impares' => $impares];
    }

    // P5: Categoría de Edad Exacta
    public static function clasificarEdad($edad)
    {
        if ($edad >= 0 && $edad <= 12) return "Niño";
        if ($edad >= 13 && $edad <= 17) return "Adolescente";
        if ($edad >= 18 && $edad <= 64) return "Adulto";
        if ($edad >= 65) return "Adulto Mayor";
        return "Edad no válida";
    }

    // P5: Analizar arreglo de edades, clasificar y buscar repetidas
    public static function analizarEdades(array $edades)
    {
        $categorias = ['Niño' => 0, 'Adolescente' => 0, 'Adulto' => 0, 'Adulto Mayor' => 0];
        $detalle = [];
        
        // Contar cuántas veces se repite exactamente la misma edad
        $conteoEdades = array_count_values($edades);
        $repetidas = array_filter($conteoEdades, function($cant) { 
            return $cant > 1; 
        });

        foreach ($edades as $edad) {
            $cat = self::clasificarEdad($edad);
            if (isset($categorias[$cat])) {
                $categorias[$cat]++;
            }
            $detalle[] = ['edad' => $edad, 'categoria' => $cat];
        }

        return [
            'detalle' => $detalle,
            'categorias' => $categorias,
            'repetidas' => $repetidas
        ];
    }
    
    // P6: Presupuesto Hospitalario
    public static function calcularPresupuestoHospital(float $monto)
    {
        return [
            'Ginecología (40%)' => $monto * 0.40,
            'Traumatología (35%)' => $monto * 0.35,
            'Pediatría (25%)' => $monto * 0.25
        ];
    }

       // P8: Estación por fecha exacta según tabla del documento
    // Verano:    21 dic – 20 mar
    // Otoño:     21 mar – 21 jun
    // Invierno:  22 jun – 22 sep
    // Primavera: 23 sep – 20 dic
    public static function obtenerEstacionPorFecha(int $dia, int $mes): string
    {
        // Convertimos a número comparable: mes*100 + dia (ej: 15 mar = 315)
        $mmdd = $mes * 100 + $dia;
 
        if ($mmdd >= 1221 || $mmdd <= 320) return 'Verano';
        if ($mmdd >= 321  && $mmdd <= 621) return 'Otoño';
        if ($mmdd >= 622  && $mmdd <= 922) return 'Invierno';
        return 'Primavera';
    }

    // P9: Potencias
    public static function calcularPotencias($base)
    {
        $res = [];
        for ($i = 1; $i <= 15; $i++) {
            $res[$i] = pow($base, $i);
        }
        return $res;
    }
}
