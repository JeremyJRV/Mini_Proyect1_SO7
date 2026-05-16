<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';
use App\Utils\MathUtils;
use App\Utils\NavigationUtils;

$resultado = MathUtils::sumaParesImpares200();

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P4: Suma de Pares e Impares (1 al 200)</h3>
    <div class="alert alert-info mt-3">
        <p><strong>Suma de Números Pares:</strong> <?php echo number_format($resultado['pares']); ?></p>
        <p><strong>Suma de Números Impares:</strong> <?php echo number_format($resultado['impares']); ?></p>
    </div>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>