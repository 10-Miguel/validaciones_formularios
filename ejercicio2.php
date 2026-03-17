<?php
// Ejercicio 2: Calculadora de IMC
// Objetivo: Aplicar fórmulas matemáticas y condicionales múltiples

if (isset($_POST['calcular'])) {
    $nombre = $_POST['nombre'];
    $peso = floatval($_POST['peso']);
    $altura = floatval($_POST['altura']);

    // Cálculo del IMC: peso dividido altura al cuadrado
    $imc = $peso / ($altura * $altura);
    $estado = "";

    if ($imc < 18.5) $estado = "Bajo peso";
    elseif ($imc < 25) $estado = "Normal";
    elseif ($imc < 30) $estado = "Sobrepeso";
    else $estado = "Obesidad";

    echo "Hola $nombre, tu IMC es " . round($imc, 2) . " ($estado)";
}
?>
<form method="POST">
    Nombre: <input type="text" name="nombre"><br>
    Peso (kg): <input type="number" step="0.1" name="peso"><br>
    Altura (m): <input type="number" step="0.01" name="altura"><br>
    <button name="calcular">Calcular IMC</button>
</form>