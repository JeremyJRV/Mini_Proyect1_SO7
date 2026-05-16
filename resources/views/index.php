<?php include 'components/header.php'; ?>

<div class="container mt-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold">Menú de Problemas - Mini Proyecto #1</h1>
        <p class="lead">Implementación de Estructuras de Control y Clases Estáticas</p>
    </div>
    
    <div class="row g-4">
        <?php
        $problemas = [
            1 => "Media y Desviación Estándar",
            2 => "Suma del 1 al 1,000",
            3 => "Múltiplos de 4",
            4 => "Suma Pares e Impares (1-200)",
            5 => "Clasificación de Edades",
            6 => "Presupuesto Hospitalario",
            7 => "Calculadora de Notas",
            8 => "Estaciones del Año",
            9 => "Tabla de Potencias"
        ];

        foreach ($problemas as $id => $nombre): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 bg-white">
                    <div class="card-body text-center">
                        <h5 class="card-title">Problema #<?php echo $id; ?></h5>
                        <p class="card-text small"><?php echo $nombre; ?></p>
                        <a href="problemas/Problema%20<?php echo $id; ?>.php" class="btn btn-dark w-100">Abrir Problema</a>
                    </div>
                </div>          
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'components/footer.php'; ?>
