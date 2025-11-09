<?php

namespace App\BaseDatos;

use Faker\Factory;
use \PDO;
use \PDOException;

class Vehiculo extends Conexion
{

    private int $id;
    private string $marca;
    private string $modelo;
    private string $tipo;
    private float $precio;
    private string $descripcion;
    private int $usuario_id;


    private static function executeQuery(string $q, array $opciones = [], bool $dvolverAlgo = false)
    {
        $stmt = self::getConexion()->prepare($q);
        try {
            (count($opciones)) ? $stmt->execute($opciones) : $stmt->execute();
        } catch (PDOException $ex) {
            throw new PDOException("Error. " . $ex->getMessage());
        }
        if ($dvolverAlgo) {
            return $stmt;
        }
    }


    //Aqui hacemos el crud

    public function create()
    {
        $q = "insert into vehiculo(marca , modelo,tipo, precio , descripcion , usuario_id) values(:ma , :mo , :t , :p , :d , :ui)";
        self::executeQuery($q, [
            ":ma" => $this->marca,
            ":mo" => $this->modelo,
            ":t" => $this->tipo,
            ":p" => $this->precio,
            ":d" => $this->descripcion,
            ":ui" => $this->usuario_id,
        ]);
    }

    public static function read(?int $id = null)
    {
        $q = ($id == null) ? "select vehiculo.* , email from vehiculo , usuario where usuario_id=usuario.id order by vehiculo.id desc" : "select * from vehiculo where id=:i";
        $opciones = ($id == null) ? [] : [":i" => $id];
        $stmt = self::executeQuery($q, $opciones, true);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function update(int $id)
    {
        $q = "update vehiculo set marca=:ma , modelo=:mo , tipo=:t , precio=:p , descripcion=:d where id=:i ";
        self::executeQuery($q, [
            ":ma" => $this->marca,
            ":mo" => $this->modelo,
            ":t" => $this->tipo,
            ":p" => $this->precio,
            ":d" => $this->descripcion,
            ":i" => $id
        ]);
    }

    public static function delete(int $id)
    {
        $q = "delete from vehiculo where id=:i";
        self::executeQuery($q, [":i" => $id]);
    }




    //otros metodos


    public static function deleteAll()
    {
        $q = "delete from vehiculo";
        self::executeQuery($q);
    }

    public static function crearVehiculos(int $cantidad)
    {
        $tipos = ['Coche', 'Moto', 'Camión', 'Furgoneta', 'Otro'];
        $faker = Factory::create("es_ES");
        $id_usuario = Usuario::devolverIds();
        for ($i = 0; $i < $cantidad; $i++) {
            $marca = $faker->word();
            $modelo = $faker->word();
            $tipo = $faker->randomElement($tipos);
            $precio = $faker->randomFloat(2, 10, 999999);
            $descripcion = $faker->sentence(15);
            $usuario_id = $faker->randomElement($id_usuario);
            (new Vehiculo())
                ->setMarca($marca)
                ->setModelo($modelo)
                ->setTipo($tipo)
                ->setPrecio($precio)
                ->setDescripcion($descripcion)
                ->setUsuario_id($usuario_id)
                ->create();
        }
    }

    public static function vehiculoPerteneceUsuario(int $id_usuario, int $id_vehiculo): bool
    {
        $q = "select id from vehiculo where id=:iv and usuario_id=:iu";
        $stmt = self::executeQuery($q, [
            ":iu" => $id_usuario,
            ":iv" => $id_vehiculo
        ], true);
        $pertenece = $stmt->fetch(PDO::FETCH_OBJ);
        return ($pertenece) ? true : false;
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
     * Get the value of marca
     */
    public function getMarca()
    {
        return $this->marca;
    }

    /**
     * Set the value of marca
     *
     * @return  self
     */
    public function setMarca($marca)
    {
        $this->marca = $marca;

        return $this;
    }

    /**
     * Get the value of modelo
     */
    public function getModelo()
    {
        return $this->modelo;
    }

    /**
     * Set the value of modelo
     *
     * @return  self
     */
    public function setModelo($modelo)
    {
        $this->modelo = $modelo;

        return $this;
    }

    /**
     * Get the value of tipo
     */
    public function getTipo()
    {
        return $this->tipo;
    }

    /**
     * Set the value of tipo
     *
     * @return  self
     */
    public function setTipo($tipo)
    {
        $this->tipo = $tipo;

        return $this;
    }

    /**
     * Get the value of precio
     */
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * Set the value of precio
     *
     * @return  self
     */
    public function setPrecio($precio)
    {
        $this->precio = $precio;

        return $this;
    }

    /**
     * Get the value of descripcion
     */
    public function getDescripcion()
    {
        return $this->descripcion;
    }

    /**
     * Set the value of descripcion
     *
     * @return  self
     */
    public function setDescripcion($descripcion)
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    /**
     * Get the value of usuario_id
     */
    public function getUsuario_id()
    {
        return $this->usuario_id;
    }

    /**
     * Set the value of usuario_id
     *
     * @return  self
     */
    public function setUsuario_id($usuario_id)
    {
        $this->usuario_id = $usuario_id;

        return $this;
    }
}