<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Réservation</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté pour réserver une place.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            }
            else if (!isset($_GET['id'])) {
                echo '<p class="message-erreur">Aucun événement sélectionné.</p>';
            }
            else {
                $id_evenement = (int) $_GET['id'];
                $id_utilisateur = $_SESSION['id'];

                $requete = $bdd->prepare('SELECT * FROM evenements WHERE id = ?');
                $requete->execute(array($id_evenement));
                $evenement = $requete->fetch();

                if (!$evenement) {
                    echo '<p class="message-erreur">Cet événement n’existe pas.</p>';
                }
                else {
                    $requete_deja = $bdd->prepare('SELECT COUNT(*) AS total FROM reservations WHERE id_utilisateur = ? AND id_evenement = ?');
                    $requete_deja->execute(array($id_utilisateur, $id_evenement));
                    $deja = $requete_deja->fetch();

                    if ($deja['total'] > 0) {
                        echo '<p class="message-erreur">Vous avez déjà réservé une place pour cet événement.</p>';
                    }
                    else {
                        $requete_places = $bdd->prepare('SELECT COUNT(*) AS total FROM reservations WHERE id_evenement = ?');
                        $requete_places->execute(array($id_evenement));
                        $places = $requete_places->fetch();

                        if ($places['total'] >= $evenement['capacite_max']) {
                            echo '<p class="message-erreur">Cet événement est complet.</p>';
                        }
                        else {
                            $ajout = $bdd->prepare('INSERT INTO reservations(id_utilisateur, id_evenement) VALUES(?, ?)');
                            $ajout->execute(array($id_utilisateur, $id_evenement));

                            echo '<p class="message-succes">Votre réservation a bien été enregistrée.</p>';
                            echo '<p>Événement : <strong>' . htmlspecialchars($evenement['titre']) . '</strong></p>';
                        }
                    }
                }

                echo '<p><a href="index.php" class="bouton">Retour aux événements</a></p>';
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>