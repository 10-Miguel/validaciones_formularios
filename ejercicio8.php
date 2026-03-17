<?php
// Ejercicio 8: Login Simulado
if (isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    if ($user == "admin" && $pass == "12345") {
        echo "Acceso concedido";
    } else {
        echo "Acceso denegado";
    }
}
?>
<form method="POST">
    Usuario: <input type="text" name="user"><br>
    Clave: <input type="password" name="pass"><br>
    <button name="login">Entrar</button>
</form>