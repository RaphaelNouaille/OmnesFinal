<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Connexion</h2>

            <?php
            if (isset($_POST['email']) && isset($_POST['mot_de_passe'])) {
                $email = $_POST['email'];
                $mot_de_passe = $_POST['mot_de_passe'];

                if ($email != '' && $mot_de_passe != '') {
                    $requete = $bdd->prepare('SELECT * FROM utilisateurs WHERE email = ?');
                    $requete->execute(array($email));

                    $utilisateur = $requete->fetch();

                    if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
                        $_SESSION['id'] = $utilisateur['id'];
                        $_SESSION['prenom'] = $utilisateur['prenom'];
                        $_SESSION['nom'] = $utilisateur['nom'];
                        $_SESSION['role'] = $utilisateur['role'];

                        header('Location: index.php');
                        exit();
                    } else {
                        echo '<p class="message-erreur">Email ou mot de passe incorrect.</p>';
                    }

                    $requete->closeCursor();
                } else {
                    echo '<p class="message-erreur">Veuillez remplir tous les champs.</p>';
                }
            }
            ?>

            <form method="post" action="connexion.php" class="formulaire">
                <p>
                    <label for="email">Email :</label>
                    <input type="email" name="email" id="email">
                </p>

                <p>
                    <label for="mot_de_passe">Mot de passe :</label>
                    <input type="password" name="mot_de_passe" id="mot_de_passe">
                </p>

                <p>
                    <input type="submit" value="Se connecter" class="bouton">
                </p>
            </form>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>