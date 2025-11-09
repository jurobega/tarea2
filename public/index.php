<?php

use App\Utils\Validaciones;

session_start();
require __DIR__ . "/../vendor/autoload.php";

if (isset($_POST["email"])) {
    //1-recogemos y limpiamos los comapos
    $email = Validaciones::campoValido($_POST["email"]);
    $password = Validaciones::campoValido($_POST["password"]);
    //2-Comprovamos que sean validos lso campos
    $error = false;
    if (!Validaciones::longitudCampoValida($password, "password", 3, 15)) {
        $error = true;
    }
    if (!Validaciones::emailValido($email)) {
        $error = true;
    }
    if (!Validaciones::loginValido($email, $password)) {
        $error = true;
    }
    //3.si hay errores los mostramos
    if ($error) {
        header("Location: {$_SERVER['PHP_SELF']}");
        die();
    }
    //Si no hay errores entonces segiomos por aqui
    $_SESSION["email"] = $email;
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
    <title>Login</title>
</head>

<body class="min-h-screen bg-gray-200 flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="bg-white shadow-xl rounded-2xl p-6">

            <!-- Encabezado -->
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-right-to-bracket text-indigo-600 text-2xl"></i>
                <h1 class="text-2xl font-semibold">Iniciar Sesión</h1>
            </div>

            <!-- Formulario -->
            <form action="<?= $_SERVER['PHP_SELF'] ?>" method="post" class="space-y-4" novalidate>

                <!-- Campo Email -->
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">
                        <i class="fas fa-envelope mr-1 text-gray-500"></i> Email
                    </label>
                    <input type="email" id="email" name="email" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="tucorreo@dominio.com">
                    <?= Validaciones::pintarError("err_email") ?>
                </div>

                <!-- Campo Contraseña -->
                <div>
                    <label for="password" class="block text-sm font-medium mb-1">
                        <i class="fas fa-key mr-1 text-gray-500"></i> Contraseña
                    </label>
                    <input type="password" id="password" name="password" required
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="••••••••">
                    <?= Validaciones::pintarError("err_password") ?>
                </div>

                <!-- Botón -->
                <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-lg transition">
                    <i class="fas fa-arrow-right-to-bracket"></i> Entrar
                </button>

                <?= Validaciones::pintarError("err_login") ?>
            </form>

            <!-- Pie del formulario -->
            <p class="text-xs text-gray-500 mt-4 text-center">
                Introduce tu correo y contraseña para acceder.
            </p>

        </div>
    </div>

</body>

</html>