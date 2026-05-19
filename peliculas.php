<?php
include("conexion.php");
if (isset ($_POST ['crear'])){

    $nombre = $_POST['nombre'];
    $codigo  = $_POST['codigo'];
    $clasificacion  = $_POST['clasificacion'];

    $conexion->query("INSERT INTO peliculas(nombre, codigo, clasificacion)
    VALUES ('$nombre', '$codigo', '$clasificacion')"); 
    echo "--La pelicula ha sido añadida!--";
    }
    if (isset($_GET['eliminar'])){
        $id = $_GET['eliminar'];
        $res = $conexion->query("SELECT * FROM funciones WHERE pelicula_id = $id"); 
        if ($res -> num_rows > 0 ){
            echo "--No se puede eliminar esta pelicula!--";
        }
        else{
            $conexion->query("DELETE FROM peliculas WHERE id = $id");
            echo "--La pelicula ha sido eliminada!--";
        }

    }
    ?>
    <!DOCTYPE html>
<html>
<body>

<h2>Películas</h2>

<form method="POST">
    Nombre: <input type="text" name="nombre" placeholder ="Nombre"><br>
    Código: <input type="text" name="codigo" placeholder ="codigo"><br>
    Clasificación:
    <select name="clasificacion">
        <option>TP</option>
        <option>7</option>
        <option>12</option>
        <option>15</option>
        <option>18</option>
    </select><br>

    <button name="crear">Crear</button>
</form>

<h3>Lista</h3>

<?php
$res = $conexion->query("SELECT * FROM peliculas");
while ($row = $res->fetch_assoc()) {
    echo $row['nombre'] . " 
    <a href='peliculas.php?eliminar=".$row['id']."'>Eliminar</a><br>";
}
?>

</body>
</html>
