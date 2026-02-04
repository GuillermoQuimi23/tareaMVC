<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// $producto debe venir del controlador
$producto = $producto ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Producto</title>
</head>
<body>

<h1>Eliminar Producto</h1>

<?php if (!$producto): ?>
    <p style="color:red;">Producto no encontrado.</p>
    <p><a href="index.php?controller=producto&action=listar">Volver al listado</a></p>
<?php else: ?>

    <p>¿Estás seguro que deseas eliminar el producto: <strong><?= htmlspecialchars($producto['nombre']) ?></strong>?</p>

    <p>
        <a href="index.php?controller=producto&action=eliminar&id=<?= $producto['id'] ?>&confirm=yes">
            Sí, eliminar
        </a> |
        <a href="index.php?controller=producto&action=listar">No, volver</a>
    </p>

<?php endif; ?>

</body>
</html>
