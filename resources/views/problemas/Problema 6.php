<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = SecurityUtils::sanitize($_POST['monto']);
    if (SecurityUtils::validateNumber($monto)) {
        // Lógica centralizada en MathUtils [cite: 27]
        $resultado = MathUtils::calcularPresupuestoHospital($monto);
    }
}

include __DIR__ . '/../components/header.php';
?>

<div class="card p-4 shadow">
    <h3>Problema 6: Presupuesto Hospitalario</h3>
    [cite_start]<p>Distribución: Ginecología 40%, Traumatología 35%, Pediatría 25%[cite: 46].</p>

    <form method="POST">
        <input type="number" name="monto" class="form-control mb-3" placeholder="Monto anual" required>
        <button type="submit" class="btn btn-primary">Calcular</button>
    </form>

    <?php if ($resultado): ?>
        <div class="alert alert-info mt-3">
            <ul>
                <li>Ginecología: $<?php echo number_format($resultado['ginecologia'], 2); ?></li>
                <li>Traumatología: $<?php echo number_format($resultado['traumatologia'], 2); ?></li>
                <li>Pediatría: $<?php echo number_format($resultado['pediatria'], 2); ?></li>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo NavigationUtils::btnVolver();// Requerimiento de navegación[cite: 35]?>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>