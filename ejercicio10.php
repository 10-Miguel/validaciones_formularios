<?php
// Ejercicio 10: Carrito Básico
if (isset($_POST['comprar'])) {
    $precios = ["Mouse" => 40000, "Teclado" => 80000, "Monitor" => 700000, "Audifonos" => 120000];
    $subtotal = 0;
    
    if(!empty($_POST['productos'])) {
        foreach($_POST['productos'] as $prod) {
            $subtotal += $precios[$prod];
        }
    }

    $iva = $subtotal * 0.19;
    $total = $subtotal + $iva;

    echo "Subtotal: $$subtotal <br> IVA (19%): $$iva <br> <strong>Total: $$total</strong>";
}
?>
<form method="POST">
    <input type="checkbox" name="productos[]" value="Mouse"> Mouse ($40k)<br>
    <input type="checkbox" name="productos[]" value="Teclado"> Teclado ($80k)<br>
    <input type="checkbox" name="productos[]" value="Monitor"> Monitor ($700k)<br>
    <button name="comprar">Comprar</button>
</form>