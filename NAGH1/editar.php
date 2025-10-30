<?php
require_once "dwes.php";

if (!isset($_POST['cod'])) {
    header("Location: listado.php");
    exit;
}

$cod = $_POST['cod'];

try {
    $stmt = $pdo->prepare("SELECT *FROM producto WHERE cod = ?");
    $stmt->execute([$cod]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        die("<p class='warning'>PRODUCTO NO ENCONTRADO.</p>");
    }
} catch (PDOException $e) {
    die("<p class='warning'>ERROR AL CARGAR EL PRODUCTO:" . $e->getMessage(). "</p>");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h1 id="encabezado">Editar producto</h1>

<form method="post" action="actualizar.php">
    <input type="hidden" name="cod" value="<?php echo htmlspecialchars($producto['cod']); ?>">

    <label>Nombre corto:</label>
    <input type="text" name="nombre_corto" required value="<?php echo htmlspecialchars($producto['nombre_corto']); ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>">

    <label>Descripción:</label>
    <textarea name="descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>

    <label>PVP (€):</label>
    <input type="number" step="0.01" name="PVP" required value="<?php echo htmlspecialchars($producto['PVP']); ?>">

    <button type="submit" name="actualizar">Actualizar</button>
    <button type="submit" name="cancelar">Cancelar</button>
</form>
</body>
</html>