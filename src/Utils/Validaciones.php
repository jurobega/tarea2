<?php


namespace App\Utils;

use App\BaseDatos\Usuario;

class Validaciones
{

    public static function campoValido(string $valor): string
    {
        return htmlspecialchars(trim($valor));
    }

    public static function longitudCampoValida(string $valor, string $nombreCampo, int $min, int $max): bool
    {
        if (strlen($valor) < $min || strlen($valor) > $max) {
            $_SESSION["err_$nombreCampo"] = "***Error el $nombreCampo campo esperava un valor entre $min y $max";
            return false;
        }
        return true;
    }

    public static function emailValido(string $email): bool
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        }
        $_SESSION["err_email"] = "***Error el email no es valido";
        return false;
    }

    public static function precioValido(float $valor, float $min, float $max): bool
    {
        if ($valor < $min || $valor > $max) {
            $_SESSION["err_precio"] = "***Error el precio tiene que estar entre $min y $max";
            return false;
        }
        return true;
    }

    public static function tipoValido(string $valor)
    {
        $opciones = ['Coche', 'Moto', 'Camión', 'Furgoneta', 'Otro'];
        if (!in_array($valor, $opciones)) {
            $_SESSION["err_tipo"] = "***Error el tipo no es valido o no lo ha sido seleccionado";
            return false;
        }
        return true;
    }

    public static function loginValido(string $email, string $password): bool
    {
        if (Usuario::loginValido($email, $password)) {
            return true;
        }
        $_SESSION["err_login"] = "***Error el email o la contraseña no son correctos.";
        return false;
    }

    public static function pintarError(string $nombre)
    {
        if (isset($_SESSION[$nombre])) {
            echo "<p class = 'text-red-500 mt-1 italic text-sm'>{$_SESSION[$nombre]}</p> ";
            unset($_SESSION[$nombre]);
        }
    }
}
