<?php
// Ejercicio 6: Validación Completa
// Uso de filtros de PHP y expresiones regulares

if (isset($_POST['validar'])) {
    $errores = [];
    $email = $_POST['email'];
    $edad = $_POST['edad'];
    $pass = $_POST['pass'];

    if (empty($_POST['nombre'])) $errores[] = "Nombre es obligatorio.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errores[] = "Email no es válido.";
    if ($edad < 18) $errores[] = "Debes ser mayor de 18 años.";
    if (strlen($pass) < 6) $errores[] = "Contraseña muy corta (mínimo 6).";

    if (empty($errores)) {
        echo "¡Registro exitoso!";
    } else {
        foreach($errores as $e) echo "<p style='color:red;'>$e</p>";
    }
}
?>
<form method="POST">
    Nombre: <input type="text" name="nombre"><br>
    Email: <input type="text" name="email"><br>
    Edad: <input type="number" name="edad"><br>
    Contraseña: <input type="password" name="pass"><br>
    <button name="validar">Registrar</button>
</form>