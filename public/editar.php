<?php

use App\BaseDatos\{Usuario, Vehiculo};
use App\Utils\Validaciones;

session_start();
require __DIR__ . "/../vendor/autoload.php";

if (!isset($_SESSION["email"])) {
    header("Location:index.php");
    die();
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
if (!$id) {
    header("Location:vehiculos.php");
    die();
}

$email = $_SESSION["email"];
$vehiculo = Vehiculo::read($id)[0];
$tipoVehiculo = $vehiculo->tipo;


$selCoche = ($tipoVehiculo === "Coche") ? "selected" : "";
$selMoto = ($tipoVehiculo === "Moto") ? "selected" : "";
$selCamion = ($tipoVehiculo === "Camión") ? "selected" : "";
$selFurgoneta = ($tipoVehiculo === "Furgoneta") ? "selected" : "";
$selOtro = ($tipoVehiculo === "Otro") ? "selected" : "";
if (isset($_POST["marca"])) {
    //1-Saneamos los campos
    $marca = Validaciones::campoValido($_POST["marca"]);
    $modelo = Validaciones::campoValido($_POST["modelo"]);
    $precio = Validaciones::campoValido($_POST["precio"]);
    $precio = (float) $precio;
    $tipo = $_POST["tipo"] ?? "ERROR";
    $tipo = Validaciones::campoValido($tipo);
    $descripcion = Validaciones::campoValido($_POST["descripcion"]);
    //2-Comprovamos si hay algun error
    $errores = false;
    if (!Validaciones::longitudCampoValida($marca, "marca", 2, 100)) {
        $errores = true;
    }
    if (!Validaciones::longitudCampoValida($modelo, "modelo", 2, 100)) {
        $errores = true;
    }
    if (!Validaciones::precioValido($precio, 1, 999999.99)) {
        $errores = true;
    }
    if (!Validaciones::tipoValido($tipo)) {
        $errores = true;
    }
    if (!Validaciones::longitudCampoValida($descripcion, "descripcion", 5, 200)) {
        $errores = true;
    }

    if ($errores) {
        header("Location:{$_SERVER['PHP_SELF']}?id=$id");
        die();
    }
    // si hemos llegado aqui entonces lo insertamos en la base de datos
    $id_usuario = Usuario::devolverIds($email)[0];
    (new Vehiculo)
        ->setMarca($marca)
        ->setModelo($modelo)
        ->setPrecio($precio)
        ->setTipo($tipo)
        ->setDescripcion($descripcion)
        ->setUsuario_id($id_usuario)
        ->update($id);
    $_SESSION["mensaje"] = "Vehiculo editado correctamente";
    header("Location:vehiculos.php");
}


?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN Tailwindcss -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- CDN FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CDn SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <title>Document</title>
</head>

<body class="min-h-screen bg-gray-100 flex items-center justify-center p-6">
    <form action="<?= $_SERVER["PHP_SELF"] . "?id=$id" ?>" method="post"
        class="w-full max-w-2xl bg-white p-8 rounded-2xl shadow-lg space-y-5">

        <h2 class="text-2xl font-bold flex items-center gap-2 text-gray-800 mb-4">
            <i class="fas fa-car"></i> Editar Vehículo
        </h2>

        <!-- Marca -->
        <div>
            <label for="marca" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-industry mr-1 text-gray-500"></i> Marca
            </label>
            <input type="text" id="marca" name="marca" value="<?= $vehiculo->marca ?>"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <?php Validaciones::pintarError("err_marca") ?>
        </div>

        <!-- Modelo -->
        <div>
            <label for="modelo" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-car-side mr-1 text-gray-500"></i> Modelo
            </label>
            <input type="text" id="modelo" name="modelo" value="<?= $vehiculo->modelo ?>"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <?php Validaciones::pintarError("err_modelo") ?>
        </div>

        <!-- Tipo -->
        <div>
            <label for="tipo" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-list-ul mr-1 text-gray-500"></i> Tipo
            </label>
            <select id="tipo" name="tipo"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <option value="Coche" <?= $selCoche ?>>Coche</option>
                <option value="Moto" <?= $selMoto ?>>Moto</option>
                <option value="Camión" <?= $selCamion ?>>Camión</option>
                <option value="Furgoneta" <?= $selFurgoneta ?>>Furgoneta</option>
                <option value="Otro" <?= $selOtro ?>>Otro</option>
            </select>
            <?php Validaciones::pintarError("err_tipo") ?>
        </div>

        <!-- Precio -->
        <div>
            <label for="precio" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-euro-sign mr-1 text-gray-500"></i> Precio
            </label>
            <input type="number" id="precio" name="precio" step="0.01" min="0" max="999999.99"
                value="<?= $vehiculo->precio ?>"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <?php Validaciones::pintarError("err_precio") ?>

        <!-- Descripción -->
        <div>
            <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">
                <i class="fas fa-align-left mr-1 text-gray-500"></i> Descripción
            </label>
            <textarea id="descripcion" name="descripcion" rows="4"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"><?= $vehiculo->descripcion ?></textarea>
            <?php Validaciones::pintarError("err_descripcion") ?>
        </div>

        <!-- Botones -->
        <div class="flex justify-end gap-3 pt-4">
            <a href="vehiculos.php"
                class="inline-flex items-center gap-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-4 py-2 rounded-lg transition">
                <i class="fas fa-times"></i> Cancelar
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg transition">
                <i class="fas fa-edit"></i> Editar
            </button>
        </div>

    </form>
</body>

</html>