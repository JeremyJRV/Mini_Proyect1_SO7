<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $notas = [];
    for($i=1; $i<=5; $i++) { 
        $notas[] = SecurityUtils::sanitize($_POST["nota$i"]); 
    }
    $resultado = MathUtils::calcularEstadisticas($notas);
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P7: Calculadora de Notas Estudiantiles</h3>
    <p class="text-muted">Ingrese las 5 notas finales para obtener el promedio y la desviación del grupo.</p>
    <form method="POST" class="row g-2">
        <?php for($i=1; $i<=5; $i++): ?>
            <div class="col">
                <input type="number" step="any" name="nota<?php echo $i; ?>" class="form-control" placeholder="Nota <?php echo $i; ?>" required>
            </div>
        <?php endfor; ?>
        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">Procesar Notas</button>
        </div>
    </form>

    <?php if($resultado): ?>
        <div class="alert alert-success mt-3">
            <strong>Promedio del Grupo:</strong> <?php echo number_format($resultado['media'], 2); ?><br>
            <strong>Desviación Estándar:</strong> <?php echo number_format($resultado['desviacion'], 2); ?>
        </div>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>