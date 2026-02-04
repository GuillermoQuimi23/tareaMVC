<?php
// Mostrar errores en pantalla (útil en desarrollo)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// $producto debe venir del controlador
// $errores también puede venir si hubo validación
$producto = $producto ?? null;
$errores = $errores ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
</head>
<body>

<h1>Editar Producto</h1>

<?php if (!$producto): ?>
    <p style="color:red;">Producto no encontrado.</p>
    <p><a href="index.php?controller=producto&action=listar">Volver al listado</a></p>
<?php else: ?>

    <?php if (!empty($errores)): ?>
        <div style="color:red;">
            <ul>
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?controller=producto&action=actualizar">
        <input type="hidden" name="id" value="<?= htmlspecialchars($producto['id']) ?>">

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required><br><br>

        <label>Descripción:</label><br>
        <textarea name="descripcion" required><?= htmlspecialchars($producto['descripcion']) ?></textarea><br><br>

        <label>Precio:</label><br>
        <input type="number" step="0.01" name="precio" value="<?= htmlspecialchars($producto['precio']) ?>" required><br><br>

        <label>Stock:</label><br>
        <input type="number" name="stock" value="<?= htmlspecialchars($producto['stock']) ?>" required><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <p><a href="index.php?controller=producto&action=listar">Volver al listado</a></p>

<?php endif; ?>

</body>
</html>
