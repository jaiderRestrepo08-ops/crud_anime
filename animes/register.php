<?php
include "../config/conexion.php";
$con=Conexion();

$id=null;
$nombre=$_POST['nombre'];
$duracion=$_POST['duracion'];
$anio=$_POST['anio'];
$genero=$_POST['genero'];
$sinopsis=$_POST['sinopsis'];

$sql="INSERT INTO animes(nombre, duracion, anio, genero, sinopsis)
                        VALUE('$nombre', $duracion, $anio, '$genero', '$sinopsis')";

$query= mysqli_query($con, $sql);

if ($query) {
    header("location:../index.php?msg=register");
    exit();
}

?>