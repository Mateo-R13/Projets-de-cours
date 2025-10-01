<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html" ; charset="utf-8" />
    <!-- <link rel="stylesheet" type="text/css" href="styles.css"> -->
    <title>Liste des articles</title>
</head>

<body>

    <?php

    if (!empty($_GET)) {
        $articleid = $_GET['id'];
    }

    $connect = new PDO('mysql:host=localhost;dbname=lesupercoin', 'root', '');

    //Ceci est une démo de ce qu'il ne faut surtout pas faire.
    $result = $connect->query('SELECT * FROM articles where id='. $articleid . '');
    $lignes = $result->fetchall();

    if (!$lignes) {
        echo 'Aucun article trouvé.';
    } else {
    ?>

        <h1>Article sélectionné</h1>

        <?php

        foreach ($lignes as $ligne) {
        ?>

            <p>
                Id :<em><?= $ligne['id'] ?></em><br>
                Nom de l'article : <em><?= $ligne['articleName'] ?></em><br>
                Description de l'article : <em><?= $ligne['articleDescription'] ?></em>
            </p>
        <?php
        }
        ?>


    <?php
    }
    ?>
    <a href="liste_articles">Retour à la liste</a>
</body>

</html>