<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';
use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $limite = SecurityUtils::sanitize($_POST['limite']);
    $resultado = MathUtils::obtenerMultiplos4($limite);
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P3: Múltiplos de 4</h3>
    <form method="POST">
        <input type="number" name="limite" class="form-control mb-2" placeholder="Ingrese el límite" required>
        <button type="submit" class="btn btn-dark">Calcular</button>
    </form>
    <?php if($resultado): ?>
        <div class="mt-3">
            <strong>Múltiplos encontrados:</strong> 
            <?php echo implode(", ", $resultado); ?>
        </div>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>