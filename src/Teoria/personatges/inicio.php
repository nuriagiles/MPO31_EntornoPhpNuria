<?php
    require_once('config.php');
    
    if (!isset($_SESSION['usuari_nom'])) {
        header('Location: login.php');
        exit();
    }

    if(isset($_SESSION['usuari_rol']) && $_SESSION['usuari_rol'] == 'admin'){
        header('Location: admin.php');
        exit();
    }

    //Conexio a la base de dades
    try{
        $pdo = db();
    }catch(PDOException $e){
        die('ERRROR DE CONEXIO!!! AMB BBDD'. $e->getMessage());
    }
        $sql = "SELECT * FROM personatges";
        $stmt = $pdo->query($sql);

    //uso el metodo el fetchAll para convertir este objeto en un array ITERABLE
    $personatges = $stmt->fetchAll();
?>

<?php
require_once('config.php');
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom = $_POST['nom'];
  $descripcio = $_POST['descripcio'];
  $videojocId = $_POST['videojoc_id'];
  $sql = '
    INSERT INTO personatges
    (usuari_id, videojoc_id, nom, descripcio)
    VALUES
    (:usuari_id, :videojoc_id, :nom, :descripcio)
  ';
  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    'usuari_id' => 1,
    'videojoc_id' => $videojocId,
    'nom' => $nom,
    'descripcio' => $descripcio
]);
  echo '<p>Personatge creat correctament!</p>';
}
$sql = 'SELECT id, nom FROM videojocs ORDER BY nom';
$stmt = $pdo->query($sql);
$videojocs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        div{
            width: 100px;
            height: 90px;
            border: 1px solid grey;
        }
    </style>
</head>
<body>
    <h1>Personatges</h1>
    <?php foreach($personatges as $personatge):?>
    <div>
        <h2><?= $personatge['nom'] ?></h2>
            <p>
                <?= $personatge['descripcio'] ?>
            </p>
    </div>
    <?php endforeach;?>

    <form method="post">
        <label>
            Nom:
            <input type="text" name="nom">
        </label>

        <label>
            Descripció:
            <textarea name="descripcio"></textarea>
        </label>
        <select name="videojoc_id">
            <?php foreach ($videojocs as $videojoc): ?>
                <option value="<?= $videojoc['id'] ?>">
                    <?= $videojoc['nom'] ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">crear personatge</button>
    </form>
</body>
</html>