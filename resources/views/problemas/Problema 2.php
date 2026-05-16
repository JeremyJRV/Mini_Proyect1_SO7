<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';
use App\Utils\MathUtils;
use App\Utils\NavigationUtils;

$resultado = MathUtils::suma1Al1000();

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P2: Suma de los números del 1 al 1,000</h3>
    <div class="alert alert-success mt-3">
        <strong>Resultado:</strong> El total de la suma es <?php echo number_format($resultado); ?>
    </div>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>