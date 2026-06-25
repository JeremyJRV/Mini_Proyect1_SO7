</div>

<footer class="text-center mt-5 py-3 border-top">
    <p>
        Fecha actual: <?php date_default_timezone_set('America/Panama'); echo date('d/m/Y'); ?>
        &nbsp;|&nbsp;
        Hora: <span id="reloj"></span>
        <button onclick="toggleFormato()" class="btn btn-sm btn-outline-secondary ms-2" id="btnFormato">12h</button>
    </p>
    <p>Luis Deleon (3-750-2425) &nbsp;|&nbsp; Jeremy Rodríguez (8-992-2180) &nbsp;|&nbsp; Daniel Comrie (8-984-1565)</p>
    <p>&copy; 2026 - Universidad Tecnológica de Panamá</p>
</footer>
//Aqui se agrega el script para el reloj y el cambio de formato
<script>
    let formato24 = true; // Inicia en formato 24 horas

    function actualizarReloj() {
        const ahora    = new Date();
        let horas      = ahora.getHours();
        const minutos  = String(ahora.getMinutes()).padStart(2, '0');
        const segundos = String(ahora.getSeconds()).padStart(2, '0');
        
        let texto;
        if (formato24) {
            texto = String(horas).padStart(2, '0') + ':' + minutos + ':' + segundos;
        } else {
            const periodo = horas >= 12 ? 'PM' : 'AM';
            horas = horas % 12 || 12;
            texto = horas + ':' + minutos + ':' + segundos + ' ' + periodo;
        }

        document.getElementById('reloj').textContent = texto;
    }
    
    function toggleFormato() {
        formato24 = !formato24;
        document.getElementById('btnFormato').textContent = formato24 ? '12h' : '24h';
        actualizarReloj();
    }

    actualizarReloj();
    setInterval(actualizarReloj, 1000);
</script>

</body>
</html>