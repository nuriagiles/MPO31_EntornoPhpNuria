<?php
require_once('config.php');
$pdo = db();


//1. PROCESAR EL FORMULARIO (ELIMINAR / DELETE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';

    if (!empty($id)) {
        $sql = 'DELETE FROM personatges WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        echo '<p>Personaje eliminado correctamente!</p>';
    }
}

// 2. OBTENER PERSONATGES PARA EL SELECT
$personatges = $pdo->query('SELECT id, nom FROM personatges ORDER BY nom')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Personatge</title>
</head>
<body>
    <h2>Eliminar Personatge</h2>
    <form method="POST">
        <label>
            Personaje a eliminar:
            <select name="id" required>
                <?php foreach ($personatges as $personatge): ?>
                    <option value="<?= htmlspecialchars($personatge['id']) ?>">
                        <?= htmlspecialchars($personatge['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <br><br>
        <button type="submit">Eliminar</button>
    </form>
</body>
</html>