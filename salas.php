<?php
include("conexion.php");
if (isset ($_POST ['crear'])){

    $nombre = $_POST['nombre'];
    $codigo  = $_POST['codigo'];
    $capacidad  = $_POST['capacidad'];

    $conexion->query("INSERT INTO salas(nombre, codigo, capacidad)
    VALUES ('$nombre', '$codigo', '$capacidad')"); 
    echo "--La sala ha sido creada!--";
    }
    if (isset($_GET['eliminar'])){
        $id = $_GET['eliminar'];
        $res = $conexion->query("SELECT * FROM funciones WHERE sala_id = $id"); 
        if ($res -> num_rows > 0 ){
            echo "No se puede eliminar esta sala";
        }
        else{
            $conexion->query("DELETE FROM salas WHERE id = $id");
            echo "La sala ha sido eliminada";
        }

    }
    ?>
<!DOCTYPE html>
<html>
<body>

<h2>Salas</h2>

<form method="POST">
    Nombre: <input type="text" name="nombre"><br>
    Código: <input type="text" name="codigo"><br>
    Capacidad: <input type="number" name="capacidad"><br>
    <button name="crear">Crear</button>
</form>

<h3>Lista</h3>

<?php
$res = $conexion->query("SELECT * FROM salas");
while ($row = $res->fetch_assoc()) {
    echo $row['nombre'] . " 
    <a href='salas.php?eliminar=".$row['id']."'>Eliminar</a><br>";
}
?>

</body>
</html>