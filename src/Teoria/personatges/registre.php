<?php
    require_once 'config.php';
    
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $nom = $_POST['nom'];
        $correu = $_POST['correu'];
        $contrasenya = $_POST['contrasenya'];
        if($nom === '' || $correu === '' || $contrasenya === ''){
            echo 'Tots els camps són obligatoris';

        }else{
            //Nos conectamos a pdo que es quien sabe llegar a bbdd e interactuar
            $pdo = db();
            //Guardo en la variable la consulta que quiero hacer pero con marcadores
            $sql = 'INSERT INTO usuaris (nom, email, contrasenya) VALUES (:nom, :correu, :contrasenya)';
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':nom' => $nom,
                ':correu' => $correu,
                ':contrasenya' => password_hash($contrasenya, PASSWORD_DEFAULT)
            ]);
            echo 'Usuari registrat correctament';
        }
    }

?>
<!-- AQUI VA EL FORM DE REGISTRE HTML -->
<h1>REGISTRO DAW</h1>
<form method="post">
    Nom<input type="text" name="nom" required>
    Email<input type="email" name="correu" required>
    Contrasenya<input type="password" name="contrasenya" required minlength="8">
    <button type="submit">REGISTER</button>
</form>

<a href="login.php">JA TINC UN COMPTE CREAT</a>