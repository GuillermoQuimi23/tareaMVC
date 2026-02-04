<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Productos</title>
</head>
<body>

    <h1>Listado de Productos</h1>

    <p><a href="index.php?controller=producto&action=crearForm">Crear Producto</a></p>

    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p["id"]) ?></td>
                <td><?= htmlspecialchars($p["nombre"]) ?></td>
                <td><?= htmlspecialchars($p["descripcion"]) ?></td>
                <td><?= htmlspecialchars($p["precio"]) ?></td>
                <td><?= htmlspecialchars($p["stock"]) ?></td>
                <td>
                    <!-- Enlace corregido para edición -->
                    <a href="index.php?controller=producto&action=editarForm&id=<?= $p["id"] ?>">Editar</a>

                    <!-- Enlace para eliminar con confirmación -->
                    <a href="index.php?controller=producto&action=eliminar&id=<?= $p["id"] ?>" 
                       onclick="return confirm('¿Deseas eliminar este producto?')">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>

</body>
</html>
