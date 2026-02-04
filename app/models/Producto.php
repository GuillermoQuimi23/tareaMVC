<?php
require_once __DIR__ . "/../../config/conexion.php";

class Producto
{
    public static function obtenerTodos()
    {
        $conn = Conexion::conectar();
        $res = $conn->query("SELECT * FROM productos ORDER BY id ASC");
        $productos = [];
        while ($fila = $res->fetch_assoc()) {
            $productos[] = $fila;
        }
        return $productos;
    }

    public static function obtenerPorId($id)
    {
        $conn = Conexion::conectar();
        $id = (int)$id;
        $res = $conn->query("SELECT * FROM productos WHERE id=$id LIMIT 1");
        return $res->fetch_assoc();
    }

    public static function crear($nombre, $descripcion, $precio, $stock)
    {
        $conn = Conexion::conectar();
        $nombre = $conn->real_escape_string($nombre);
        $descripcion = $conn->real_escape_string($descripcion);
        $precio = (float)$precio;
        $stock = (int)$stock;

        $sql = "INSERT INTO productos (nombre, descripcion, precio, stock)
                VALUES ('$nombre', '$descripcion', $precio, $stock)";
        return $conn->query($sql);
    }

    public static function actualizar($id, $nombre, $descripcion, $precio, $stock)
    {
        $conn = Conexion::conectar();
        $id = (int)$id;
        $nombre = $conn->real_escape_string($nombre);
        $descripcion = $conn->real_escape_string($descripcion);
        $precio = (float)$precio;
        $stock = (int)$stock;

        $sql = "UPDATE productos 
                SET nombre='$nombre', descripcion='$descripcion', precio=$precio, stock=$stock
                WHERE id=$id";
        return $conn->query($sql);
    }

    public static function eliminar($id)
    {
        $conn = Conexion::conectar();
        $id = (int)$id;
        return $conn->query("DELETE FROM productos WHERE id=$id");
    }
}
