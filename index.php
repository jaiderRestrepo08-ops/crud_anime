<?php
include "config/conexion.php";
$con=Conexion();

$sql= "SELECT * FROM animes";
$query=mysqli_query($con, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <title>Inicio</title>
</head>
<body>

<div class="container_input">
    <h2>Registrar personaje de anime</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg']==="update"):?>
        <p style="color:greenyellow"> Peronaje actualizado con exito 😊</p>
    <?php endif;?>

    <?php if (isset($_GET['msg']) && $_GET['msg']==="register"):?>
        <p style="color:greenyellow"> Peronaje registrado con exito 😀</p>
    <?php endif;?>

    <?php if (isset($_GET['msg']) && $_GET['msg']==="eliminado"):?>
        <p style="color:greenyellow"> Peronaje eliminado con exito 😉</p>
    <?php endif;?>

    <form action="animes/register.php" method="post">
        <input type="text" name="nombre" placeholder="nombre" required>
        <input type="text" name="duracion" placeholder="duracion" required>
        <input type="text" name="anio" placeholder="año" required>
        <input type="text" name="genero" placeholder="genero" required>
        <input type="text" name="sinopsis" placeholder="sinopsis" required>
        <input type="submit" value="Registrar">
    </form>
</div>

<div class="tablas">
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>Nombre</th>
                <th>Duracion</th>
                <th>Año</th>
                <th>Genero</th>
                <th>Sinopsis</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($fila= mysqli_fetch_array($query)): ?>
            <tr>
                <th> <?= $fila['id'] ?> </th>
                <th> <?= $fila['nombre'] ?> </th>
                <th> <?= $fila['duracion'] ?> </th>
                <th> <?= $fila['anio'] ?> </th>
                <th> <?= $fila['genero'] ?> </th>
                <th> <?= $fila['sinopsis'] ?> </th>

                <th><a href="animes/delete.php?id=<?= $fila['id'] ?>">Eliminar</a></th>
                <th><a href="animes/update_field.php?id=<?= $fila['id'] ?>">Editar</a></th>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>