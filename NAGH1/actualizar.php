<?php
require_once "dwes.php";

if (isset($_POST['cancelar'])) {
    header("Location: listado.php");
    exit;
}

if (isset($_POST['actualizar'])) {
    $cod = $_POST['cod'];
    $nombre_corto = $_POST['nombre_corto'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $PVP = $_POST['PVP'];

    try {
        $stmt = $conexion->prepare("UPDATE producto SET nombre_corto = ?, nombre = ?, descripcion = ?, PVP = ? WHERE cod = ?");
        $stmt->execute([$nombre_corto, $nombre, $descripcion, $PVP, $cod]);

        $mensaje = "Se han actualizado los datos.";
    } catch (PDOException $e) {
        $mensaje = "Error al actualizar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualización</title>
    <link rel="stylesheet" href="styles.css">
    <meta http-equiv="refresh" content="3; url=listado.php">
</head>
<body>
<h1 id="encabezado">Actualización de producto</h1>
<p><?php echo htmlspecialchars($mensaje); ?></p>

<form method="get" action="listado.php">
    <button type="submit">Continuar</button>
</form>
</body>
</html>