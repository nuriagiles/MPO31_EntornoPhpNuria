<?php
require_once('config.php');
$pdo = db();

//1. PROCESAR EL FORMULARIO (EDITAR / UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $descripcio = $_POST['descripcio'] ?? '';
    $videojocId = $_POST['videojoc_id'] ?? '';

    $sql = '
        UPDATE personatges
        SET videojoc_id = :videojoc_id,
            nom = :nom,
            descripcio = :descripcio
        WHERE id = :id
    ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'videojoc_id' => $videojocId,
        'nom' => $nom,
        'descripcio' => $descripcio,
        'id' => $id
    ]);

    echo '<p>Personaje editado correctamente!</p>';
}


//2. OBTENER PERSONATGES Y VIDEOJOCS PARA LOS SELECT

$personatges = $pdo->query('SELECT id, nom FROM personatges ORDER BY nom')->fetchAll();
$videojocs = $pdo->query('SELECT id, nom FROM videojocs ORDER BY nom')->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Personatge</title>
</head>
<body>
    <h2>Editar Personatge</h2>
    <form method="POST">
        <label>
            Personaje a editar:
            <select name="id" required>
                <?php foreach ($personatges as $personatge): ?>
                    <option value="<?= htmlspecialchars($personatge['id']) ?>">
                        <?= htmlspecialchars($personatge['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <br><br>
        <label>
            Nuevo Nom:
            <input type="text" name="nom" required>
        </label>

        <br><br>
        <label>
            Nueva Descripció:
            <input type="text" name="descripcio" required>
        </label>

        <br><br>
        <label>
            Nuevo Videojoc:
            <select name="videojoc_id" required>
                <?php foreach ($videojocs as $videojoc): ?>
                    <option value="<?= htmlspecialchars($videojoc['id']) ?>">
                        <?= htmlspecialchars($videojoc['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <br><br>
        <button type="submit">Editar</button>
    </form>
</body>
</html>