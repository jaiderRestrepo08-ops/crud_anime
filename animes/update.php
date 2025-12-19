<?php
include "../config/conexion.php";
$con=Conexion();


$id=$_POST['id'];
$nombre=$_POST['nombre'];
$duracion=$_POST['duracion'];
$anio=$_POST['anio'];
$genero=$_POST['genero'];
$sinopsis=$_POST['sinopsis'];




$sql="UPDATE animes SET nombre='$nombre', duracion='$duracion', anio='$anio',
genero='$genero', sinopsis='$sinopsis' WHERE id='$id'";

$query= mysqli_query($con, $sql);

if ($query) {
    header("location:../index.php?msg=update");
    exit();
}else {
    header("location: ../index.php?msg=error");
}

?>