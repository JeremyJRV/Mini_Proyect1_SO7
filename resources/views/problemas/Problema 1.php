<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numeros = [];
    for($i=1; $i<=5; $i++) { 
        $val = SecurityUtils::sanitize($_POST["n$i"]); 
        
        // Validación: Solo números y deben ser positivos
        if (!SecurityUtils::validateNumber($val)) {
            $errores[] = "El valor ingresado en la casilla $i no es un número positivo válido.";
        } else {
            $numeros[] = (float)$val;
        }
    }
    
    // Solo calculamos si no hay errores (Seguridad)
    if (empty($errores)) {
        $resultado = MathUtils::calcularEstadisticas($numeros);
    }
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4 shadow-sm">
    <h3>P1: Estadísticas de 5 Números Positivos</h3>
    
    <?php if(!empty($errores)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach($errores as $error) echo "<li>$error</li>"; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" class="row g-2">
        <?php for($i=1; $i<=5; $i++): ?>
            <div class="col">
                <input type="number" step="any" name="n<?php echo $i; ?>" class="form-control" placeholder="Val <?php echo $i; ?>" required>
            </div>
        <?php endfor; ?>
        <div class="col-12"><button type="submit" class="btn btn-dark w-100 mt-2">Calcular</button></div>
    </form>

    <?php if($resultado && empty($errores)): ?>
        <div class="alert alert-info mt-4">
            <div class="row text-center">
                <div class="col-md-3"><strong>Media:</strong><br><?php echo number_format($resultado['media'], 2); ?></div>
                <div class="col-md-3"><strong>Desviación:</strong><br><?php echo number_format($resultado['desviacion'], 2); ?></div>
                <div class="col-md-3"><strong>Mínimo:</strong><br><?php echo $resultado['min']; ?></div>
                <div class="col-md-3"><strong>Máximo:</strong><br><?php echo $resultado['max']; ?></div>
            </div>
        </div>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>