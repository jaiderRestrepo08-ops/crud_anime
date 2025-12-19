<?php

include "../config/conexion.php";
$con=Conexion();

$id=$_GET['id'];
$sql="DELETE  FROM animes WHERE id='$id'";

$query=mysqli_query($con, $sql);

if ($query) {
    header("location: ../index.php?msg=eliminado");
}



?>