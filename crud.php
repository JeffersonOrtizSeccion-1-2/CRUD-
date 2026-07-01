<?php
require_once "conexion.php";
require_once "Articulo.php";

class Crud {
    protected $sconn;

    public function __construct() {
        $obj = new Conexion();
        $this->sconn = $obj->conexion();
    }

    public function guardar(Articulo $producto) {
        $sql = "INSERT INTO articulo VALUES (
            '{$producto->id}', 
            '{$producto->descripcion}', 
            '{$producto->fecha_adquisicion}', 
            '{$producto->cantidad}', 
            '{$producto->precio}', 
            '{$producto->total}'
        )";
        return $this->sconn->query($sql);
    }

    public function actualizar(Articulo $producto) {
        $sql = "UPDATE articulo SET 
                descripcion = '{$producto->descripcion}', 
                fecha_adquisicion = '{$producto->fecha_adquisicion}', 
                cantidad = '{$producto->cantidad}', 
                precio = '{$producto->precio}', 
                total = '{$producto->total}' 
                WHERE idproducto = {$producto->id}";
        return $this->sconn->query($sql);
    }

    public function eliminar($id) {
        $sql = "DELETE FROM articulo WHERE idproducto = $id";
        return $this->sconn->query($sql);
    }

   
    public function mostrarProductos() {
        $sql = "SELECT * FROM articulo";
        $res = $this->sconn->query($sql);
        return $res->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerProdXId($id) {
        $sql = "SELECT * FROM articulo WHERE idproducto = $id";
        $res = $this->sconn->query($sql);
        return $res->fetch(PDO::FETCH_ASSOC);
    }
}
?>