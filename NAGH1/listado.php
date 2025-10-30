<?php
include 'dwes.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Productos</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <div id="encabezado">
        <h1> Gestinar Productos</h1>

        <form method="post" action="">
            <label for="familia">Seleccione una Familia </label>
            <select name="familia" id="familia">
                <?php
                try {
                    $stmt = $pdo->query("SELECT cod,nombre FROM familia ORDER BY nombre");
                    while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $codEsc = htmlspecialchars($fila['cod'], ENT_QUOTES, 'UTF-8');
                        $nomEsc = htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8');

                        $selected = (isset($_POST['familia']) && $_POST['familia'] == $fila['cod']) ? "selected" : "";
                        echo "<option value='{$codEsc}' {$selected}>{$nomEsc}</option>";
                    }
                } catch (PDOException $e) {
                    echo "<option>Error al cargar familias</option>";
                }
                ?>
            </select>
            <button type="submit" name="mostrar">Mostrar</button>
        </form>
    </div>

    <div id="contenido">
        <h2>Productos de la familia</h2>
        <?php
        if(isset($_POST['mostrar'])){
            $familia = $_POST['familia'];
            try {
                $stmt = $pdo->prepare("SELECT cod, nombre_corto, PVP FROM producto WHERE familia = ?");
                $stmt->execute([$familia]);

                echo "<table border='1' cellspacing='0' cellpadding='5'>";
                echo "<tr><th>Nombre corto</th><th>PVP</th><th>Acción</th></tr>";

                while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($fila['nombre_corto']) . "</td>";
                    echo "<td>" . htmlspecialchars(number_format($fila['PVP'], 2)) . " €</td>";
                    echo "<td>
                            <form action='editar.php' method='post'>
                                <input type='hidden' name='cod' value='" . htmlspecialchars($fila['cod']) . "'>
                                <input type='submit' value='Editar'>
                            </form>
                        </td>";
                    echo "</tr>";
                }

                echo "</table>";
            } catch ( PDOException $e){
                echo "<p class='warning'> ERROR AL OBTENER PRODUCTOS: " . $e->getMessage() . "</p>";
            }
        }
        ?>

    </div>
</body>
</html>

