<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes billets - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Mes billets</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté pour voir vos billets.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            } else {
                $id_utilisateur = $_SESSION['id'];

                $requete = $bdd->prepare(
                    'SELECT evenements.*, reservations.date_reservation
                     FROM reservations
                     INNER JOIN evenements
                     ON reservations.id_evenement = evenements.id
                     WHERE reservations.id_utilisateur = ?
                     ORDER BY evenements.date_evenement ASC'
                );

                $requete->execute(array($id_utilisateur));

                $a_des_billets = false;

                while ($billet = $requete->fetch()) {
                    $a_des_billets = true;
            ?>
                    <article class="carte-evenement">
                        <h3><?php echo htmlspecialchars($billet['titre']); ?></h3>

                        <p>
                            <strong>Date :</strong>
                            <?php echo htmlspecialchars($billet['date_evenement']); ?>
                        </p>

                        <p>
                            <strong>Lieu :</strong>
                            <?php echo htmlspecialchars($billet['lieu']); ?>
                        </p>

                        <p>
                            <strong>Catégorie :</strong>
                            <?php echo htmlspecialchars($billet['categorie']); ?>
                        </p>

                        <p>
                            <strong>Association :</strong>
                            <?php echo htmlspecialchars($billet['association']); ?>
                        </p>

                        <p>
                            <strong>Réservé le :</strong>
                            <?php echo htmlspecialchars($billet['date_reservation']); ?>
                        </p>
                    </article>
            <?php
                }

                if (!$a_des_billets) {
                    echo '<p>Vous n’avez pas encore réservé de billet.</p>';
                    echo '<p><a href="index.php" class="bouton">Voir les événements</a></p>';
                }

                $requete->closeCursor();
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>