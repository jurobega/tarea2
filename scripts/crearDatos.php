<?php

require __DIR__ . "/../vendor/autoload.php";

use App\BaseDatos\Usuario;
use App\BaseDatos\Vehiculo;

Usuario::deleteAll();
Vehiculo::deleteAll();
Usuario::crearUsuarios(10);
Vehiculo::crearVehiculos(50);
echo "Datos creados ......... ";