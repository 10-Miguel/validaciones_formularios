<?php
// Ejercicio 9: Tabla Dinámica
// Uso del bucle for
if (isset($_POST['generar'])) {
    $num = $_POST['numero'];
    $limite = $_POST['limite'];

    echo "<h3>Tabla del $num</h3>";
    for ($i = 1; $i <= $limite; $i++) {
        echo "$num x $i = " . ($num * $i) . "<br>";
    }
}
?>
<form method="POST">
    Número: <input type="number" name="numero">
    Hasta: <input type="number" name="limite">
    <button name="generar">Generar</button>
</form>