<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $base = SecurityUtils::sanitize($_POST['base']);
    $resultado = MathUtils::calcularPotencias($base);
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P9: Potencias del 1 al 15</h3>
    <form method="POST">
        <input type="number" name="base" class="form-control mb-2" placeholder="Ingrese la base" required>
        <button type="submit" class="btn btn-dark">Generar Tabla</button>
    </form>
    <?php if($resultado): ?>
        <table class="table mt-3">
            <thead><tr><th>Exponente</th><th>Resultado</th></tr></thead>
            <tbody>
                <?php foreach($resultado as $exp => $val): ?>
                    <tr><td><?php echo $exp; ?></td><td><?php echo number_format($val); ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>