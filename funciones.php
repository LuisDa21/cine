<?php
include("conexion.php");
if (isset ($_POST ['crear'])){

    $codigo  = $_POST['codigo'];
    $fecha = $_POST['fecha'];
    $pelicula  = $_POST['pelicula'];
    $sala  = $_POST['sala'];

    $check1 = $conexion->query("SELECT *FROM  peliculas WHERE id = $pelicula");
    $check2 = $conexion->query("SELECT *FROM  salas WHERE id = $sala");

    if ($check1 -> num_rows == 0 || $check2 -> num_rows == 0){
        echo "Datos incorrectos";
    } 
    else {
        $sql = "SELECT COUNT (*) as total FROM funciones 
        WHERE pelicula_id = $pelicula AND DATE (fecha) = DATE ('$fecha')";
        $res = $conexion->query($sql);
        $row = $res->fetch_assoc();
        
        if ($row['total'] >= 3){
        echo "Max 3 funciones al dia";
        }else {
            $conexion->query("INSERT INTO funciones (codigo, fecha, pelicula_id, sala_id
        VALUES ('$codigo','$fecha','$pelicula','$sala')");
        echo "La funcion ha sido creada!!";
    }

    }
}
    ?>
    <!DOCTYPE html>
<html>
<body>

<h2>Funciones</h2>

<form method="POST">
    Código: <input type="text" name="codigo"><br>
    Fecha: <input type="datetime-local" name="fecha"><br>
    ID Película: <input type="number" name="pelicula"><br>
    ID Sala: <input type="number" name="sala"><br>
    <button name="crear">Crear</button>
</form>

</body>
</html>