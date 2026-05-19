<?php
include("conexion.php");
if ($_SERVER ["REQUEST_METHOD"] == "POST"){

    $nombre = $_POST['nombre'];
    $username  = $_POST['username'];
    $password  = $_POST['password'];
    $correo  = $_POST['correo'];


    $sql = "SELECT COUNT(*) as total FROM administradores";
    $res = $conexion->query($sql); 
    $row = $res->fetch_assoc();

        if ($row['total'] >= 3){
        echo "Max 3 administradores";
        }else {
        $sql = "INSERT INTO administradores(nombre, username, password, correo)
        VALUES ('$nombre','$username','$password','$correo')";
        $conexion->query($sql);
        echo "Administrador creado";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Crear administrador!</h2>

<form method="POST">
    nombre: <input type="text" name="nombre" placeholder = "Nombre"><br><br>
    username: <input type="text" name="username" placeholder = "user"><br><br>
    Contraseña: <input type="password" name="password" placeholder = "contraseña"><br><br>
    correo: <input type="email" name="correo" placeholder = "correo"><br><br>

    <button type="submit">Ingresar</button>
</form>

</body>
</html>

