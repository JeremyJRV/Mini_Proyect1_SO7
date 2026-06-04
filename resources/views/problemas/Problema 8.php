<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';
use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;
 
// Mapa de estacion a rutas locales de imagenes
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
 
    // Sanitizar entrada (OWASP: nunca confiar en $_POST directamente)
    $fechaRaw = SecurityUtils::sanitize($_POST['fecha'] ?? '');
 
    // Validar formato YYYY-MM-DD que devuelve <input type="date">
    if (preg_match('/^\d{4}-(\d{2})-(\d{2})$/', $fechaRaw, $partes)) {
 
        $mes = (int) $partes[1];
        $dia = (int) $partes[2];
 
        // Verificar que sea una fecha calendario real
        if (checkdate($mes, $dia, 2000)) {
            $resultado  = MathUtils::obtenerEstacionPorFecha($dia, $mes);
            $imagen     = $imagenesEstacion[$resultado] ?? null;
            // Mostrar en formato legible dd-mm como la salida esperada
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
 
    <!-- El required fue removido para que PHP maneje la validacion -->
    <form method="POST" action="">
        <input type="date" name="fecha" class="form-control mb-2">
        <button type="submit" class="btn btn-dark w-100">Mostrar</button>
    </form>
 
    <?php if ($error): ?>
        <!-- Mensaje generico: no expone detalles internos (OWASP: gestion segura de errores) -->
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
            <!-- Se muestra la imagen local asociada a la estacion -->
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