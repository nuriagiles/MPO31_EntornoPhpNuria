<?php
// Número inicial asignado en la hoja
$numeroInicial = 15;

$enigma1 = "";
$enigma2 = "";
$resultadoNumero = null;
$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enviado = true;
    $enigma1 = trim($_POST["enigma1"] ?? "");
    $enigma2 = trim($_POST["enigma2"] ?? "");

    // Ejemplo de cálculo usando el número inicial y las respuestas:
    // Puedes adaptar esta fórmula según las reglas de tu clase.
    $puntosEnigma1 = (strtolower($enigma1) === "creeper") ? 10 : strlen($enigma1);
    $puntosEnigma2 = (!empty($enigma2)) ? strlen(str_replace(" ", "", $enigma2)) : 0;

    $resultadoNumero = $numeroInicial + $puntosEnigma1 + $puntosEnigma2;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario PHP - Número <?php echo $numeroInicial; ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; line-height: 1.5; }
        .bloque { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input[type="text"] { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 18px; cursor: pointer; }
        .resultado { margin-top: 25px; padding: 15px; background: #f4f4f4; border-left: 4px solid #333; }
    </style>
</head>
<body>

    <h1>NÚMERO <?php echo htmlspecialchars((string)$numeroInicial); ?></h1>

    <form method="POST" action="">
        <div class="bloque">
            <label for="enigma1">ENIGMA 1: Mmmmmmmm .Cuidado, si te acercas exploto ¿Cómo me llaman?</label>
            <input type="text" id="enigma1" name="enigma1" value="<?php echo htmlspecialchars($enigma1); ?>" required>
        </div>

        <div class="bloque">
            <label for="enigma2">ENIGMA 2: Comparto cositas con Jason. Me gusta robar y he pasado por prisión. ¿Cuál es mi nombre?</label>
            <input type="text" id="enigma2" name="enigma2" value="<?php echo htmlspecialchars($enigma2); ?>" required>
        </div>

        <button type="submit">Calcular resultado</button>
    </form>

    <?php if ($enviado): ?>
        <div class="resultado">
            <h2>Resultado</h2>
            <p><strong>Número inicial:</strong> <?php echo htmlspecialchars((string)$numeroInicial); ?></p>
            <p><strong>Respuesta Enigma 1:</strong> <?php echo htmlspecialchars($enigma1); ?></p>
            <p><strong>Respuesta Enigma 2:</strong> <?php echo htmlspecialchars($enigma2); ?></p>
            <p><strong>Número obtenido:</strong> <?php echo htmlspecialchars((string)$resultadoNumero); ?></p>
        </div>
    <?php endif; ?>

</body>
</html>