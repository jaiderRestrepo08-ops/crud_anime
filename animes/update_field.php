<?php

include "../config/conexion.php";

$con=Conexion();

$id=$_GET['id'];
$sql="SELECT * FROM animes WHERE id='$id'";
$query=mysqli_query($con, $sql);
$filas=mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/update_field.css">
    <title>Document</title>
</head>
<body>

<div class="container_edit_field">
    <h2> Editar personaje de anime</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="id" value="<?= $filas['id'] ?>">
        <input type="text" name="nombre" placeholder="nombre" value="<?= $filas['nombre'] ?>">
        <input type="text" name="duracion" placeholder="duracion" value="<?= $filas['duracion'] ?>">
        <input type="text" name="anio" placeholder="año" value="<?= $filas['anio'] ?>">
        <input type="text" name="genero" placeholder="genero" value="<?= $filas['genero'] ?>">
        <input type="text" name="sinopsis" placeholder="sinopsis" value="<?= $filas['sinopsis'] ?>">

        <input type="submit" value="Terminar">
    </form>
</div>

</body>
</html>