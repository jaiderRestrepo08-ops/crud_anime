<?php

function Conexion(){
    $localhost="localhost";
    $user="root";
    $pass="";
    $db="crud_animes";

    $con=mysqli_connect($localhost, $user, $pass, $db);
    return $con;
}

?>