<!DOCTYPE html>
<html>
<head>
    <title>Ma première page HTML avec du PHP dedans</title>
    <meta charset="utf-8" />
</head>
<body>
    <h1>Affichage de texte avec PHP</h1>
    <p>
        Cette ligne a été écrite entièrement en HTML.<br />
        <?php echo "Celle-ci a été écrite entièrement en PHP.<br />"; ?>
    </p>
    <p>
        La date d'aujourd'hui est : <br />
        <?php echo date("l F d, Y"); ?>
    </p>
</body>
</html>
