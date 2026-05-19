<?php
$conexion = new mysqli("localhost", "root", "", "cinedb");
if ($_SERVER ["REQUEST_METHOD"] == "POST"){
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $sql = "SELECT *FROM administradores
            WHERE username = '$user' AND password = '$pass'";
    $resultado = $conexion->query($sql); 

    if($resultado->num_rows > 0 ){
        echo "<h3> Bienvenidos </h3>";
    }
    else {
        echo "<h3> --DATOS INCORRECTOS!!!--";
    }
}
?> 

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="POST">
    Usuario: <input type="text" name="username"><br><br>
    Contraseña: <input type="password" name="password"><br><br>
    <button type="submit">Ingresar</button>
</form>

</body>
</html>
