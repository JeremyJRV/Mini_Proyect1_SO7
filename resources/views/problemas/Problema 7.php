<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$paso = 1;
$cantidadNotas = 0;
$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['cantidad_notas'])) {
        $cantidadNotas = (int)SecurityUtils::sanitize($_POST['cantidad_notas']);
        if ($cantidadNotas > 0) $paso = 2;
    } 
    elseif (isset($_POST['notas'])) {
        $notasRecibidas = $_POST['notas'];
        $notasSanitizadas = [];
        $cantidadNotas = count($notasRecibidas);
        
        foreach ($notasRecibidas as $nota) {
            $val = SecurityUtils::sanitize($nota);
            
            // NUEVO: Validación estricta de nota real (0 a 100)
            if (!SecurityUtils::validateRango($val, 0, 100)) {
                $errores[] = "La nota ingresada ($val) no es válida. Debe estar entre 0 y 100.";
            } else {
                $notasSanitizadas[] = (float)$val;
            }
        }
        
        if (empty($errores)) {
            $resultado = MathUtils::calcularEstadisticas($notasSanitizadas);
            $paso = 3; 
        } else {
            $paso = 2; // Lo devolvemos al formulario si hay error
        }
    }
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4 shadow-sm">
    <h3>P7: Calculadora Dinámica de Notas</h3>

    <?php if (!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach($errores as $error) echo "<li>$error</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <?php if ($paso === 1): ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">¿Cuántas notas desea ingresar?</label>
                <input type="number" name="cantidad_notas" class="form-control" min="1" required>
            </div>
            <button type="submit" class="btn btn-primary">Siguiente</button>
        </form>

    <?php elseif ($paso === 2): ?>
        <form method="POST" class="row g-3">
            <p>Ingrese las <?php echo $cantidadNotas; ?> notas (Valores de 0 a 100):</p>
            <?php for($i = 1; $i <= $cantidadNotas; $i++): ?>
                <div class="col-md-2 col-sm-4">
                    <input type="number" step="any" name="notas[]" class="form-control" placeholder="Nota <?php echo $i; ?>" required>
                </div>
            <?php endfor; ?>
            <div class="col-12"><button type="submit" class="btn btn-success mt-3">Calcular Resultados</button></div>
        </form>

    <?php elseif ($paso === 3 && $resultado): ?>
        <div class="alert alert-success mt-3">
            <div class="row text-center">
                <div class="col-md-3"><strong>Promedio:</strong><br><?php echo number_format($resultado['media'], 2); ?></div>
                <div class="col-md-3"><strong>Desviación:</strong><br><?php echo number_format($resultado['desviacion'], 2); ?></div>
                <div class="col-md-3"><strong>Mínima:</strong><br><?php echo number_format($resultado['min'], 2); ?></div>
                <div class="col-md-3"><strong>Máxima:</strong><br><?php echo number_format($resultado['max'], 2); ?></div>
            </div>
        </div>
        <a href="Problema 7.php" class="btn btn-outline-primary mt-3">Calcular nuevas notas</a>
    <?php endif; ?>

    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>