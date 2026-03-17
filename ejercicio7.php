<?php
// Ejercicio 7: Encuesta Dinámica
// Uso de arrays y foreach

if (isset($_POST['enviar'])) {
    if (!empty($_POST['techs'])) {
        $seleccionadas = $_POST['techs'];
        echo "Tecnologías conocidas: <ul>";
        foreach ($seleccionadas as $t) {
            echo "<li>$t</li>";
        }
        echo "</ul>Total seleccionadas: " . count($seleccionadas);
    } else {
        echo "No seleccionaste ninguna.";
    }
}
?>
<form method="POST">
    <p>¿Qué conoces?</p>
    <input type="checkbox" name="techs[]" value="PHP"> PHP<br>
    <input type="checkbox" name="techs[]" value="Java"> Java<br>
    <input type="checkbox" name="techs[]" value="Python"> Python<br>
    <button name="enviar">Enviar</button>
</form>