<?php
require_once('config.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correu = $_POST['correu'];
    $contrasenya = $_POST['contrasenya'];

    if (!isset($correu) || !isset($contrasenya) || $correu === '' || $contrasenya === '') {
        echo 'Tots els camps són obligatoris';
    } else {
        $pdo = db();
        $sql = 'SELECT id, nom, email, contrasenya, rol FROM usuaris WHERE email = :correu';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':correu' => $correu]);
        //todos los datos del usuario que ha hecho login
        $usuari = $stmt->fetch();

        if ($usuari && password_verify($contrasenya, $usuari['contrasenya'])) {
            
            $_SESSION['usuari_id'] = $usuari['id'];
            $_SESSION['usuari_nom'] = $usuari['nom'];
            $_SESSION['usuari_email'] = $usuari['email'];
            $_SESSION['usuari_rol'] = $usuari['rol'];

            header('Location: inicio.php');
            exit();
            
        } else {
            echo 'Correu o contrasenya incorrectes';
        }
    }
}
?>

<h1>Inici de Sessió DAW</h1>
<form method="post">
    Nom<input type="text" name="nom" required>
    Email<input type="email" name="correu" required>
    Contrasenya<input type="password" name="contrasenya" required minlength="8">
    <button type="submit">LOGIN</button>
</form>