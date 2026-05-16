<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = [];
    for($i=1; $i<=5; $i++) { $numeros[] = SecurityUtils::sanitize($_POST["n$i"]); }
    $resultado = MathUtils::calcularEstadisticas($numeros);
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P1: Media y Desviación Estándar</h3>
    <form method="POST" class="row g-2">
        <?php for($i=1; $i<=5; $i++): ?>
            <div class="col"><input type="number" step="any" name="n<?php echo $i; ?>" class="form-control" placeholder="Val <?php echo $i; ?>" required></div>
        <?php endfor; ?>
        <div class="col-12"><button type="submit" class="btn btn-dark w-100">Calcular</button></div>
    </form>
    <?php if($resultado): ?>
        <div class="alert alert-info mt-3">
            Media: <?php echo number_format($resultado['media'], 2); ?> | 
            Desviación: <?php echo number_format($resultado['desviacion'], 2); ?>
        </div>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>