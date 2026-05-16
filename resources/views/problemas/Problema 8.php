<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';
use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mes = SecurityUtils::sanitize($_POST['mes']);
    $resultado = MathUtils::obtenerEstacion($mes);
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P8: Estaciones del Año</h3>
    <form method="POST">
        <input type="text" name="mes" class="form-control mb-2" placeholder="Ingrese el nombre del mes (ej: Enero)" required>
        <button type="submit" class="btn btn-dark">Ver Estación</button>
    </form>
    <?php if($resultado): ?>
        <div class="alert alert-primary mt-3">
            La estación es: <strong><?php echo $resultado; ?></strong>
        </div>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>