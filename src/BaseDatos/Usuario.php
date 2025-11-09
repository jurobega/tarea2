<?php


namespace App\BaseDatos;

use Faker\Factory;
use \PDOException;
use \PDO;



class Usuario extends Conexion
{

    private int $id;
    private string $email;
    private string $password;

    private static function executeQuery(string $q, array $parametros = [], bool $devolverAlgo = false)
    {
        $stmt = self::getConexion()->prepare($q);
        try {
            (count($parametros)) ? $stmt->execute($parametros) : $stmt->execute();
        } catch (PDOException $ex) {
            throw new PDOException("Error" . $ex->getMessage());
        }
        if ($devolverAlgo) {
            return $stmt;
        }
    }


    public function create()
    {
        $q = "insert into usuario(email,password) values(:e,:p)";
        self::executeQuery($q, [
            ":e" => $this->email,
            ":p" => $this->password,
        ]);
    }


    public static function deleteAll()
    {
        $q = "delete from usuario";
        self::executeQuery($q);
    }


    public static function crearUsuarios(int $cantidad)
    {
        $faker = Factory::create("es_ES");
        for ($i = 0; $i < $cantidad; $i++) {
            $email = $faker->unique()->freeEmail();
            $password = "secret0";
            (new Usuario())->setEmail($email)->setPassword($password)->create();
        }
    }

    public static function devolverIds(?string $email = null)
    {
        $q = ($email) ?  "select id from usuario where email=:e" : "select id from usuario";
        $opciones = ($email) ? [":e" => $email] : [];
        $stmt = self::executeQuery($q, $opciones, true);
        $filas = $stmt->fetchAll(PDO::FETCH_OBJ);
        $ids = [];
        foreach ($filas as $fila) {
            $ids[] = $fila->id;
        }
        return $ids;
    }


    public static function loginValido(string $email, string $pass): bool
    {
        $q = "select password from usuario where email=:e ";
        $stmt = self::executeQuery(
            $q,
            [
                ":e" => $email,
            ],
            true
        );
        $aux = $stmt->fetch(PDO::FETCH_OBJ);
        return ($aux && password_verify($pass, $aux->password));
    }


    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     *
     * @return  self
     */
    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get the value of email
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set the value of email
     *
     * @return  self
     */
    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get the value of password
     */
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * Set the value of password
     *
     * @return  self
     */
    public function setPassword($password)
    {
        $this->password = password_hash($password, PASSWORD_DEFAULT);

        return $this;
    }
}
