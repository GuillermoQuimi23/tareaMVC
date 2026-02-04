<?php
// Verificar si el archivo del controlador existe
if (!file_exists(__DIR__ . "/../app/controllers/ProductoController.php")) {
    die("Archivo ProductoController.php NO encontrado");
}

// Cargar la clase del controlador
require_once __DIR__ . "/../app/controllers/ProductoController.php";

// Instanciar el controlador
$controller = new ProductoController();

// Obtener la acción desde la URL, por ejemplo: ?action=listar
$action = $_GET['action'] ?? 'listar';

// Llamar al método correspondiente
switch($action){
    case 'listar':
        $controller->listar(); // Listar todos los productos
        break;

    case 'crearForm':
        $controller->crearForm(); // Formulario de creación
        break;

    case 'crear':
        $controller->crear(); // Guardar producto nuevo
        break;

    case 'editarForm':
        $controller->editarForm(); // Formulario de edición
        break;

    case 'actualizar':
        $controller->actualizar(); // Actualizar producto
        break;

    case 'eliminar':
        $controller->eliminar(); // Eliminar producto con confirmación
        break;

    default:
        echo "404 - Página no encontrada";
}
