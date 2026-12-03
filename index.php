<?php
// Conexion a la base de datos
$db = new mysqli('localhost', 'crud', 'crud1234', 'Paises_7B');
$db->set_charset('utf8mb4');

// Procesar formularios (crear, editar, borrar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $mensaje = '';

    try {
        if ($accion === 'crear') {
            $desc = trim($_POST['descripcion'] ?? '');
            if ($desc === '') {
                $mensaje = 'Error: la descripcion no puede estar vacia';
            } else {
                // Calcula el proximo id (maximo + 1)
                $n = $db->query("SELECT COALESCE(MAX(pais_id),0)+1 AS n FROM paises")->fetch_assoc()['n'];
                $st = $db->prepare("INSERT INTO paises (pais_id, pais_descripcion) VALUES (?, ?)");
                $st->bind_param('is', $n, $desc);
                $st->execute();
                $mensaje = "Pais creado con id $n";
            }
        } elseif ($accion === 'editar') {
            $id = (int)$_POST['id'];
            $desc = trim($_POST['descripcion'] ?? '');
            if ($desc === '') {
                $mensaje = 'Error: la descripcion no puede estar vacia';
            } else {
                $st = $db->prepare("UPDATE paises SET pais_descripcion = ? WHERE pais_id = ?");
                $st->bind_param('si', $desc, $id);
                $st->execute();
                $mensaje = "Pais $id modificado";
            }
        } elseif ($accion === 'borrar') {
            $id = (int)$_POST['id'];
            $st = $db->prepare("DELETE FROM paises WHERE pais_id = ?");
            $st->bind_param('i', $id);
            $st->execute();
            $mensaje = "Pais $id borrado";
        }
    } catch (mysqli_sql_exception $e) {
        $mensaje = 'Error de MySQL: ' . $e->getMessage();
    }

    // Redirige para que al recargar no se repita la accion
    header('Location: index.php?msg=' . urlencode($mensaje));
    exit;
}

// Si se hizo clic en "Editar", se busca ese pais
$editando = null;
if (isset($_GET['editar'])) {
    $id = (int)$_GET['editar'];
    $st = $db->prepare("SELECT pais_id, pais_descripcion FROM paises WHERE pais_id = ?");
    $st->bind_param('i', $id);
    $st->execute();
    $editando = $st->get_result()->fetch_assoc();
}

// Leer todos los paises
$paises = $db->query("SELECT pais_id, pais_descripcion FROM paises ORDER BY pais_id");

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD de Paises</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 30px auto; padding: 0 15px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #eee; }
        .msg { background: #e7f3ff; border: 1px solid #99c9ff; padding: 10px; margin: 15px 0; }
        form.inline { display: inline; }
        input[type=text] { padding: 6px; width: 250px; }
        button { padding: 6px 12px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>CRUD de Paises</h1>

    <?php if (!empty($_GET['msg'])): ?>
        <div class="msg"><?= h($_GET['msg']) ?></div>
    <?php endif; ?>

    <?php if ($editando): ?>
        <h2>Editar pais <?= h($editando['pais_id']) ?></h2>
        <form method="post">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id" value="<?= h($editando['pais_id']) ?>">
            <input type="text" name="descripcion" maxlength="50" value="<?= h($editando['pais_descripcion']) ?>">
            <button type="submit">Guardar cambios</button>
            <a href="index.php">Cancelar</a>
        </form>
    <?php else: ?>
        <h2>Agregar pais</h2>
        <form method="post">
            <input type="hidden" name="accion" value="crear">
            <input type="text" name="descripcion" maxlength="50" placeholder="Nombre del pais">
            <button type="submit">Agregar</button>
        </form>
    <?php endif; ?>

    <table>
        <tr><th>ID</th><th>Pais</th><th>Acciones</th></tr>
        <?php while ($fila = $paises->fetch_assoc()): ?>
        <tr>
            <td><?= h($fila['pais_id']) ?></td>
            <td><?= h($fila['pais_descripcion']) ?></td>
            <td>
                <a href="index.php?editar=<?= h($fila['pais_id']) ?>">Editar</a>
                <form method="post" class="inline" onsubmit="return confirm('Borrar este pais?');">
                    <input type="hidden" name="accion" value="borrar">
                    <input type="hidden" name="id" value="<?= h($fila['pais_id']) ?>">
                    <button type="submit">Borrar</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
