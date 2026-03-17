<?php
// Ejercicio 4: Registro Académico
// Objetivo: Procesar promedios y clasificación

if (isset($_POST['promediar'])) {
    $n1 = $_POST['n1']; $n2 = $_POST['n2']; $n3 = $_POST['n3'];
    $promedio = ($n1 + $n2 + $n3) / 3;

    if ($promedio >= 4.5) $estado = "Excelente";
    elseif ($promedio >= 3.5) $estado = "Bueno";
    elseif ($promedio >= 3.0) $estado = "Aprobado";
    else $estado = "Reprobado";

    echo "Promedio: " . round($promedio, 1) . " - Estado: $estado";
}
?>
<form method="POST">
    Nota 1: <input type="number" step="0.1" name="n1"><br>
    Nota 2: <input type="number" step="0.1" name="n2"><br>
    Nota 3: <input type="number" step="0.1" name="n3"><br>
    <button name="promediar">Calcular</button>
</form>