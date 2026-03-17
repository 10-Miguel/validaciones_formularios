<?php
// Ejercicio 5: Conversor de Moneda
// Uso de constantes para tasas de cambio

define("USD", 4000);
define("EUR", 4300);
define("MXN", 230);

if (isset($_POST['convertir'])) {
    $cop = $_POST['cop'];
    $moneda = $_POST['destino'];
    
    // El valor final depende de la constante elegida
    $resultado = $cop / constant($moneda);

    echo "Resultado: " . number_format($resultado, 2) . " $moneda";
}
?>
<form method="POST">
    Pesos COP: <input type="number" name="cop">
    Moneda: 
    <select name="destino">
        <option value="USD">Dólar</option>
        <option value="EUR">Euro</option>
        <option value="MXN">Peso Mexicano</option>
    </select>
    <button name="convertir">Convertir</button>
</form>