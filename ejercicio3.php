<?php
// Ejercicio 3: Simulador de Préstamo
// Objetivo: Cálculo de interés simple y cuotas mensuales

if (isset($_POST['simular'])) {
    $monto = $_POST['monto'];
    $años = $_POST['años'];
    $interes_fijo = 0.12; // 12% anual

    $total_con_interes = $monto + ($monto * $interes_fijo * $años);
    $cuota_mensual = $total_con_interes / ($años * 12);

    echo "Total a pagar con intereses: $" . number_format($total_con_interes) . "<br>";
    echo "Cuota mensual: $" . number_format($cuota_mensual);
}
?>
<form method="POST">
    Monto: <input type="number" name="monto"><br>
    Plazo (años): <input type="number" name="años"><br>
    <button name="simular">Simular</button>
</form>