<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Créer un compte</h2>

            <?php
            if (
                isset($_POST['nom']) &&
                isset($_POST['prenom']) &&
                isset($_POST['email']) &&
                isset($_POST['mot_de_passe'])
            ) {
                $nom = $_POST['nom'];
                $prenom = $_POST['prenom'];
                $email = $_POST['email'];
                $mot_de_passe = $_POST['mot_de_passe'];

                if ($nom != '' && $prenom != '' && $email != '' && $mot_de_passe != '') {
                    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

                    $verification = $bdd->prepare('SELECT id FROM utilisateurs WHERE email = ?');
                    $verification->execute(array($email));

                    if ($verification->fetch()) {
                        echo '<p class="message-erreur">Cet email est déjà utilisé.</p>';
                    } else {
                        $requete = $bdd->prepare('INSERT INTO utilisateurs(nom, prenom, email, mot_de_passe) VALUES(?, ?, ?, ?)');
                        $requete->execute(array($nom, $prenom, $email, $mot_de_passe_hash));

                        echo '<p class="message-succes">Compte créé avec succès. Vous pouvez maintenant vous connecter.</p>';
                    }

                    $verification->closeCursor();
                } else {
                    echo '<p class="message-erreur">Tous les champs doivent être remplis.</p>';
                }
            }
            ?>

            <form method="post" action="inscription.php" class="formulaire">
                <p>
                    <label for="nom">Nom :</label>
                    <input type="text" name="nom" id="nom">
                </p>

                <p>
                    <label for="prenom">Prénom :</label>
                    <input type="text" name="prenom" id="prenom">
                </p>

                <p>
                    <label for="email">Email :</label>
                    <input type="email" name="email" id="email">
                </p>

                <p>
                    <label for="mot_de_passe">Mot de passe :</label>
                    <input type="password" name="mot_de_passe" id="mot_de_passe">
                </p>

                <p>
                    <input type="submit" value="Créer mon compte" class="bouton">
                </p>
            </form>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
