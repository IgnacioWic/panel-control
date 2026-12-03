<?php

session_start();
if(!isset($_SESSION['usuario'])){
    $_SESSION['mensaje']="No estás logueado";
    header('Location: index.php');
}

$titulo='Principal';
$vista='principal';

require '../html/plantilla.html.php';
