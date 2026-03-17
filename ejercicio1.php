<?php
// Ejercicio 1: Cálculo de Descuento por Tipo de Cliente
// Objetivo: Uso de condicionales y método POST

if (isset($_POST['enviar'])) {
    $nombre = $_POST['nombre'];
    $valor = floatval($_POST['valor']);
    $tipo = $_POST['tipo'];
    $descuento_porcentaje = 0;

    // Estructura condicional para definir el porcentaje
    if ($tipo == "VIP") {
        $descuento_porcentaje = 0.10;
    } elseif ($tipo == "Mayorista") {
        $descuento_porcentaje = 0.20;
    }

    $descuento_valor = $valor * $descuento_porcentaje;
    $total = $valor - $descuento_valor;

    echo "<h3>Factura de Venta</h3>";
    echo "Cliente: $nombre <br> Tipo: $tipo <br>";
    echo "Subtotal: $" . number_format($valor) . "<br>";
    echo "Descuento: $" . number_format($descuento_valor) . "<br>";
    echo "<strong>Total a Pagar: $" . number_format($total) . "</strong>";
}
?>
<form method="POST">
    Nombre: <input type="text" name="nombre" required><br>
    Valor Compra: <input type="number" name="valor" required><br>
    Tipo: 
    <select name="tipo">
        <option value="Regular">Regular</option>
        <option value="VIP">VIP (10%)</option>
        <option value="Mayorista">Mayorista (20%)</option>
    </select><br>
    <button name="enviar">Calcular</button>
</form>