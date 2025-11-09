<?php

use App\BaseDatos\Vehiculo;
use App\Utils\Codigo;

session_start();
require __DIR__ . "/../vendor/autoload.php";

$vehiculos = Vehiculo::read();

if (!isset($_SESSION["email"])) {
    header("Location:index.php");
    die();
}
$email = $_SESSION["email"];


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

<body class="bg-blue-200">
    <?php
    Codigo::pintarNav("Vehiculos")
        ?>
    <div class="flex justify-end mt-4 mb-4">
        <a href="nuevo.php"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg shadow-md transition">
            <i class="fas fa-plus"></i> Nuevo
        </a>
    </div>
    <div class="overflow-x-auto rounded-xl shadow">
        <table class="min-w-full border-collapse">
            <thead class="bg-gray-900 text-white">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Marca</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Modelo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Tipo</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Precio</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Descripción</th>
                    <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider">Usuario</th>
                    <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <?php foreach ($vehiculos as $item):
                $color = ($item->email == $email) ? "bg-gray-100 shadow-sm" : "hover:bg-gray-50";
                ?>

                <tbody class="bg-white divide-y divide-gray-200">
                    <!-- Fila ejemplo 1 -->
                    <tr class="hover:bg-gray-50 <?= $color ?>">
                        <td class="px-4 py-3 text-sm text-gray-700"><?= $item->id ?></td>
                        <td class="px-4 py-3 text-sm font-medium"><?= $item->marca ?></td>
                        <td class="px-4 py-3 text-sm"><?= $item->modelo ?></td>
                        <td class="px-4 py-3">
                            <span
                                class="inline-flex items-center gap-1 text-xs font-semibold px-2 py-1 rounded-full bg-indigo-100 text-indigo-700">
                                <i class="fas fa-shapes"></i> <?= $item->tipo ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm font-semibold"><?= $item->precio ?>€</td>
                        <td class="px-4 py-3 text-sm text-gray-600"><?= $item->descripcion ?></td>
                        <td class="px-4 py-3 text-sm"><?= $item->email ?></td>
                        <td class="px-4 py-3">
                            <!-- Botones de borrar y Editar-->
                            <?php
                            $pintar = ($item->email == $email);
                            Codigo::pintarBotones($item->id, $pintar);
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
    if ($_SESSION["mensaje"]) {
        echo <<<TXT
        <script>
            Swal.fire({
            icon: "success",
            title: "{$_SESSION["mensaje"]}",
            showConfirmButton: false,
            timer: 1500
            });
        </script>
TXT;
        unset($_SESSION["mensaje"]);
    }



    ?>
</body>

</html>