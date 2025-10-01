<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Traitement formulaire</title>
        <link href="form_style.css" rel="stylesheet" type="text/css">
    </head>
    <body>
        <?php
        if (!empty($_POST)) {
            //var_dump($_POST);
        
        if (empty($_POST["nom"])) {
            echo"<p class='error'>Vous devez renseigner votre nom</p>";
        }
        if (empty($_POST["prenom"])) {
            echo"<p class='error'>Vous devez renseigner prénom</p>";
        }
        if (empty($_POST["email"])) {
            echo"<p class='error'>Vous devez renseigner votre adresse mail</p>";
        }
        if (empty($_POST["genre"])) {
            echo"<p class='error'>Vous devez renseigner votre genre</p>";
        }
        if (empty($_POST["datenaiss"])) {
            echo"<p class='error'>Vous devez renseigner votre date de naissance</p>";
        }
        if (!isset($_POST["pays"])) {
            echo"<p class='error'>Vous devez renseigner votre pays</p>";
        }
        if (!isset($_POST["interets"])) {
            echo"<p class='error'>Vous devez renseigner vos interets</p>";
        }
        if(!preg_match('/[a-zA-Z]+$/', $_POST["nom"] )){
            echo '<p class="error">Le nom ne doit pas contenir de chiffres ou de caractères spéciaux</p>';
        }
        if(!preg_match('/[a-zA-Z]+$/', $_POST["prenom"] )){
            echo '<p class="error">Le prénom ne doit pas contenir de chiffres ou de caractères spéciaux</p>';
        }
        if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)){
            echo '<p class="error">Le format d\'adresse mail n\'est pas valide</p>';
        }
        if (preg_match('/^(\d{4})\/((0[1-9])|(1[0-2]))\/((0[1-9])|(1\d)|(2\d)|(3[0-1]))$/', $_POST['datenaiss'])) {
            echo '<p class="error">Le format de la date de naissance n\'est pas valide</p>';
        }
        if ($_POST["datenaiss"] > date('Y/m/d')){
            echo '<p class="error">La date de naissance doit être antérieure à la date actuelle</p>';
        }
        if (!in_array($_POST["pays"], ["fr", "af", "es", "cat", "bre"])) {
            echo '<p class="error">Le pays renseigné ne correspond pas à ceux disponibles</p>';
        }
        if (isset($_POST['interets'])){
            $interets_valides = ["fosse", "chat", "paint", "gims"];
            foreach ($_POST['interets'] as $interet) {
                if (!in_array($interet, $interets_valides)) {
                    echo '<p class="error">Un des centres d\'intérêt sélectionnés n\'est pas valide</p>';
                    break;
                }
            }
        }
        }
            // Vérifications
            // ...

            
            // Test réussite ou échec
            // (à décommenter APRES avoir terminé l'exercice)
//            if (!isset($erreur)) {
//                header('Location: form_succes.php');
//            }
        ?>
        <form method="post" action="">
            <br>
            <fieldset>
                <legend>Identité</legend>
                <label for="nom">Nom</label>
                <input id="nom" name="nom" type="text">
                <label for="prenom">Prénom</label>
                <input id="prenom" name="prenom" type="text">
                <label for="email">Email</label>
                <input id="email" name="email" type="text">
                <label>Genre</label><br>
                <input type="radio" id="m" name="genre" value="homme">
                <label for="m">homme</label>
                <input type="radio" id="f" name="genre" value="femme">
                <label for="f">femme</label>
                <input type="radio" id="nd" name="genre" value="nd">
                <label for="nd">je ne sais pas</label><br>
                <label for="datenaiss">Date de naissance</label>
                <input id="datenaiss" name="datenaiss" type="date">
                <label for="pays">Pays d'origine</label>
                <select id="pays" name="pays">
                    <option value="">Sélectionnez un pays...</option>
                    <option value="fr">France</option>
                    <option value="af">Mordor</option>
                    <option value="es">Espagne</option>
                    <option value="cat">Naboo</option>
                    <option value="bre">Bretagne</option>
                </select>
            </fieldset>
            <br><br>
            <fieldset>
                <legend>Centres d'intérêts</legend>
                <div>
                    <input type="checkbox" id="plonge" name="interets[]" value="fosse">
                    <label for="plonge">Plongée en fosse septique</label>
                </div>
                <div>
                    <input type="checkbox" id="lancer" name="interets[]" value="chat">
                    <label for="lancer">Lancer de chat</label>
                </div>
                <div>
                    <input type="checkbox" id="realpaint" name="interets[]" value="paint">
                    <label for="realpaint">Paint-ball à balles réelles</label>
                </div>
                <div>
                    <input type="checkbox" id="mgims" name="interets[]" value="gims">
                    <label for="mgims">Métaphysique chez Maître Gims</label>
                </div>
            </fieldset>
            <input type="submit" value="Valider">
        </form>
    </body>
</html>