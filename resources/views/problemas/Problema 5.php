<?php
require_once __DIR__ . '/../../../app/Utils/MathUtils.php';
require_once __DIR__ . '/../../../app/Utils/SecurityUtils.php';
require_once __DIR__ . '/../../../app/Utils/NavigationUtils.php';

use App\Utils\MathUtils;
use App\Utils\SecurityUtils;
use App\Utils\NavigationUtils;

$resultado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $edadesInput = [];
    for($i=1; $i<=5; $i++) {
        $edadesInput[] = (int)SecurityUtils::sanitize($_POST["edad$i"]);
    }
    // Toda la lógica de negocio ocurre en la clase estática
    $resultado = MathUtils::analizarEdades($edadesInput);
}

include __DIR__ . '/../components/header.php';
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card p-4 shadow-sm">
    <h3>P5: Clasificador de Edades y Estadísticas</h3>
    <form method="POST" class="row g-2 mb-4">
        <?php for($i=1; $i<=5; $i++): ?>
            <div class="col">
                <input type="number" min="0" max="120" name="edad<?php echo $i; ?>" class="form-control" placeholder="Edad <?php echo $i; ?>" required>
            </div>
        <?php endfor; ?>
        <div class="col-12"><button type="submit" class="btn btn-dark w-100 mt-2">Clasificar y Graficar</button></div>
    </form>

    <?php if($resultado): ?>
        <div class="row">
            <div class="col-md-6">
                <h5>Resultados Individuales:</h5>
                <ul class="list-group mb-3">
                    <?php foreach($resultado['detalle'] as $idx => $item): ?>
                        <li class="list-group-item">
                            Persona <?php echo $idx + 1; ?> (<?php echo $item['edad']; ?> años): <strong><?php echo $item['categoria']; ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <h5>Análisis de Repeticiones:</h5>
                <?php if (!empty($resultado['repetidas'])): ?>
                    <div class="alert alert-warning">
                        Se detectaron edades repetidas:<br>
                        <ul>
                            <?php foreach($resultado['repetidas'] as $edad => $cantidad): ?>
                                <li>La edad de <strong><?php echo $edad; ?> años</strong> se repitió <strong><?php echo $cantidad; ?> veces</strong>.</li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success">No se encontraron edades repetidas en este grupo.</div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-6">
                <canvas id="graficaEdades"></canvas>
            </div>
        </div>

        <script>
            const ctx = document.getElementById('graficaEdades');
            new Chart(ctx, {
                type: 'pie', // Gráfico circular para mejor representación de grupos
                data: {
                    labels: ['Niño', 'Adolescente', 'Adulto', 'Adulto Mayor'],
                    datasets: [{
                        data: [
                            <?php echo $resultado['categorias']['Niño']; ?>, 
                            <?php echo $resultado['categorias']['Adolescente']; ?>, 
                            <?php echo $resultado['categorias']['Adulto']; ?>, 
                            <?php echo $resultado['categorias']['Adulto Mayor']; ?>
                        ],
                        backgroundColor: ['#ff9999', '#66b3ff', '#99ff99', '#ffcc99'],
                    }]
                }
            });
        </script>
    <?php endif; ?>
    <?php echo NavigationUtils::btnVolver(); ?>
</div>
<?php include __DIR__ . '/../components/footer.php'; ?>