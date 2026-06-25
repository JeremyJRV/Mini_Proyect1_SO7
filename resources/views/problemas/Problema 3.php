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
    try {
        $limiteRaw = $_POST['limite'] ?? null;
        $limite = SecurityUtils::sanitize($limiteRaw);

        // Validaciones: no vacío, numérico y entero positivo
        if ($limite === null || $limite === '' || !SecurityUtils::validateNumber($limite)) {
            throw new \InvalidArgumentException('Ingrese un número válido mayor o igual a 0.');
        }
        $limiteInt = (int)$limite;
        if ($limiteInt < 1) {
            throw new \InvalidArgumentException('El límite debe ser un entero positivo mayor o igual a 1.');
        }

        $resultado = MathUtils::obtenerMultiplos4($limiteInt);
    } catch (\Throwable $e) {
        $error = $e->getMessage();
    }
}

include __DIR__ . '/../components/header.php';
?>
<div class="card p-4">
    <h3>P3: Múltiplos de 4</h3>
    <form method="POST">
        <input type="number" name="limite" class="form-control mb-2" placeholder="Ingrese el límite" required>
        <button type="submit" class="btn btn-dark">Calcular</button>
    </form>
    <?php if ($error): ?>
        <div class="alert alert-danger mt-3"><?php echo SecurityUtils::sanitize($error); ?></div>
    <?php elseif (is_array($resultado) && count($resultado) > 0): ?>
        <div class="mt-3">
            <strong>Múltiplos encontrados:</strong>
            <?php echo implode(", ", $resultado); ?>
        </div>
    <?php elseif ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <div class="mt-3"><em>No se encontraron múltiplos.</em></div>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>