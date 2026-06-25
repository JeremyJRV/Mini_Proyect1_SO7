<?php
/**
 * Problema 8 - ¿Qué estación del año es?
 *
 * El usuario ingresa una fecha y el programa determina
 * a qué estación del año pertenece según el día y mes.
 *
 * Autores : Luis Deleon (3-750-2425)
 *           Jeremy Rodríguez (8-992-2180)
 *           Daniel Comrie (8-984-1565)
 * Fecha   : 24/06/2026
 */
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';
use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;
 
// Relaciona cada estación con su imagen representativa
$imagenesEstacion = [
    'Invierno'  => '/Mini_Proyect1_SO7/img/Invierno.jpg',
    'Primavera' => '/Mini_Proyect1_SO7/img/Primavera.jpg',
    'Verano'    => '/Mini_Proyect1_SO7/img/Verano.jpg',
    'Otoño'     => '/Mini_Proyect1_SO7/img/Otoño.jpg',
];
 
$resultado  = null;
$imagen     = null;
$fechaTexto = null;
$error      = null;
 
if ($_SERVER["REQUEST_METHOD"] === "POST") {
 
    // Se limpia el dato recibido antes de procesarlo
    $fechaRaw = SecurityUtils::sanitize($_POST['fecha'] ?? '');
 
    // Valida que la fecha tenga el formato YYYY-MM-DD
    if (preg_match('/^\d{4}-(\d{2})-(\d{2})$/', $fechaRaw, $partes)) {
 
        $mes = (int) $partes[1];
        $dia = (int) $partes[2];
 
        // Verifica que la combinación día/mes exista en el calendario
        if (checkdate($mes, $dia, 2000)) {
            $resultado  = MathUtils::obtenerEstacionPorFecha($dia, $mes);
            $imagen     = $imagenesEstacion[$resultado] ?? null;
            // Formato de salida legible: dd-mm
            $fechaTexto = sprintf('%02d-%02d', $dia, $mes);
        } else {
            $error = 'La fecha ingresada no es válida.';
        }
 
    } else {
        $error = 'Formato de fecha incorrecto. Use el selector de fecha.';
    }
}
 
include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P8: ¿Qué estación es?</h3>
 
    <form method="POST" action="">
        <input type="date" name="fecha" class="form-control mb-2">
        <button type="submit" class="btn btn-dark w-100">Mostrar</button>
    </form>
 
    <?php if ($error): ?>
        <div class="alert alert-danger mt-3">
            <?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?>
        </div>
    <?php endif; ?>
 
    <?php if ($resultado): ?>
        <div class="alert alert-primary mt-3 text-center">
            <p>Fecha ingresada: <strong><?php echo htmlspecialchars($fechaTexto, ENT_QUOTES, 'UTF-8'); ?></strong></p>
            <p>La estacion es: <strong><?php echo htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8'); ?></strong></p>
        </div>
        <?php if ($imagen): ?>
            <img
                src="<?php echo htmlspecialchars($imagen, ENT_QUOTES, 'UTF-8'); ?>"
                alt="Imagen de <?php echo htmlspecialchars($resultado, ENT_QUOTES, 'UTF-8'); ?>"
                class="img-fluid rounded mt-2"
                style="max-height: 400px; object-fit: cover; width: 100%;"
            >
        <?php endif; ?>
    <?php endif; ?>
 
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>