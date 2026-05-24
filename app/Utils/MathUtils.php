<?php

namespace App\Utils;

class MathUtils
{
    // P1 y P7: Media y Desviación
    public static function calcularEstadisticas(array $nums)
    {
        $n = count($nums);
        $suma = array_sum($nums);
        $media = $suma / $n;
        $varianza = 0;
        foreach ($nums as $num) {
            $varianza += pow($num - $media, 2);
        }
        return [
            'suma' => $suma,
            'media' => $media,
            'desviacion' => sqrt($varianza / $n)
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

    // P5: Categoría de Edad
    public static function clasificarEdad($edad)
    {
        if ($edad <= 12) return "Niño";
        if ($edad <= 17) return "Adolescente";
        if ($edad <= 29) return "Joven";
        if ($edad <= 59) return "Adulto";
        return "Adulto Mayor";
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

    // P8: Estaciones
    public static function obtenerEstacion($mes)
    {
        $mes = strtolower($mes);
        $estaciones = [
            'invierno' => ['diciembre', 'enero', 'febrero'],
            'primavera' => ['marzo', 'abril', 'mayo'],
            'verano' => ['junio', 'julio', 'agosto'],
            'otoño' => ['septiembre', 'octubre', 'noviembre']
        ];
        foreach ($estaciones as $estacion => $meses) {
            if (in_array($mes, $meses)) return ucfirst($estacion);
        }
        return "Mes no válido";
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
