<?php

use App\BaseDatos\{Usuario, Vehiculo};

session_start();

require __DIR__ . "/../vendor/autoload.php";

if (!isset($_SESSION["email"])) {
    header("Location:index.php");
    die();
}

$email = $_SESSION["email"];
$id_vehiculo = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if ($id_vehiculo) {
    //me traigo el id del usuario
    $id_usuario = Usuario::devolverIds($email)[0];
    if (!Vehiculo::vehiculoPerteneceUsuario($id_usuario, $id_vehiculo)) {
        $_SESSION["mensaje"] = "Accion prohibida";
        header("Location:vehiculos.php");
        die();
    }

    Vehiculo::delete($id_vehiculo);
    $_SESSION["mensaje"] = "Vehiculo borrado con exito";
    header("Location:vehiculos.php");
    die();
}