<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;
$error = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $monto = SecurityUtils::sanitize($_POST['monto']);
    if (SecurityUtils::validateNumber($monto) && $monto > 0) {
        // Lógica centralizada en MathUtils [cite: 27]
        $resultado = MathUtils::calcularPresupuestoHospital($monto);
    } else {
        $error = "Ingrese un monto válido mayor a 0.";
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

    <?php if ($error): ?>
        <div class="alert alert-danger mt-3">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($resultado): ?>
        <div class="alert alert-info mt-3">
            <ul>
                <li>Ginecología: $<?php echo number_format($resultado['Ginecología (40%)'], 2); ?></li>
                <li>Traumatología: $<?php echo number_format($resultado['Traumatología (35%)'], 2); ?></li>
                <li>Pediatría: $<?php echo number_format($resultado['Pediatría (25%)'], 2); ?></li>
            </ul>
        </div>
        <div class="mt-4" style="max-width: 360px; margin: 0 auto;">
            <canvas id="presupuestoChart"></canvas>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('presupuestoChart').getContext('2d');
            const presupuestoChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Ginecología', 'Traumatología', 'Pediatría'],
                    datasets: [{
                        data: [
                            <?php echo $resultado['Ginecología (40%)']; ?>,
                            <?php echo $resultado['Traumatología (35%)']; ?>,
                            <?php echo $resultado['Pediatría (25%)']; ?>
                        ],
                        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'Distribución del Presupuesto Hospitalario'
                        }
                    }
                }
            });
        </script>
    <?php endif; ?>

    <?php echo NavigationUtils::btnVolver(); // Requerimiento de navegación[cite: 35]
    ?>
</div>

<?php include __DIR__ . '/../components/footer.php'; ?>