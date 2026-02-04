<?php


require_once __DIR__ . "/../models/Producto.php";

class ProductoController
{
    public function listar()
    {
        $productos = Producto::obtenerTodos();
        require __DIR__ . "/../views/productos/listar.php";
    }

    public function crearForm()
    {
        require __DIR__ . "/../views/productos/crear.php";
    }

    public function crear()
    {
        $nombre = $_POST["nombre"] ?? "";
        $descripcion = $_POST["descripcion"] ?? "";
        $precio = $_POST["precio"] ?? 0;
        $stock = $_POST["stock"] ?? 0;

        $errores = [];
        if (strlen($nombre) < 3) $errores[] = "El nombre debe tener mínimo 3 caracteres.";
        if ($precio <= 0) $errores[] = "El precio debe ser mayor que 0.";
        if ($stock < 0) $errores[] = "El stock no puede ser negativo.";

        if (!empty($errores)) {
            require __DIR__ . "/../views/productos/crear.php";
            return;
        }

        Producto::crear($nombre, $descripcion, $precio, $stock);
        header("Location: index.php?controller=producto&action=listar");
        exit;
    }

    public function editarForm()
    {
        $id = $_GET["id"] ?? 0;
        $producto = Producto::obtenerPorId($id);
        require __DIR__ . "/../views/productos/editar.php";
    }

    public function actualizar()
    {
        $id = $_POST["id"] ?? 0;
        $nombre = $_POST["nombre"] ?? "";
        $descripcion = $_POST["descripcion"] ?? "";
        $precio = $_POST["precio"] ?? 0;
        $stock = $_POST["stock"] ?? 0;

        $errores = [];
        if (strlen($nombre) < 3) $errores[] = "El nombre debe tener mínimo 3 caracteres.";
        if ($precio <= 0) $errores[] = "El precio debe ser mayor que 0.";
        if ($stock < 0) $errores[] = "El stock no puede ser negativo.";

        if (!empty($errores)) {
            $producto = ["id"=>$id,"nombre"=>$nombre,"descripcion"=>$descripcion,"precio"=>$precio,"stock"=>$stock];
            require __DIR__ . "/../views/productos/editar.php";
            return;
        }

        Producto::actualizar($id, $nombre, $descripcion, $precio, $stock);
        header("Location: index.php?controller=producto&action=listar");
        exit;
    }

    public function eliminar()
    {
        $id = $_GET["id"] ?? 0;
        if(isset($_GET['confirm']) && $_GET['confirm'] == 'yes'){
            Producto::eliminar($id);
            header("Location: index.php?controller=producto&action=listar");
            exit;
        } else {
            $producto = Producto::obtenerPorId($id);
            require __DIR__ . "/../views/productos/eliminar.php";
        }
    }
}
