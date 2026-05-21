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
                    'SELECT evenements.*, reservations.id AS id_reservation, reservations.date_reservation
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

                        <p>
                            <a href="annuler_reservation.php?id=<?php echo $billet['id_reservation']; ?>" class="bouton bouton-danger">
                                Annuler ma réservation
                            </a>
                        </p>
                    </article>

            <?php
                }

                $requete->closeCursor();

                $requete_attente = $bdd->prepare(
                    'SELECT evenements.*, waiting_list.created_at
                     FROM waiting_list
                     INNER JOIN evenements
                     ON waiting_list.event_id = evenements.id
                     WHERE waiting_list.user_id = ? AND waiting_list.status = "waiting"
                     ORDER BY waiting_list.created_at ASC'
                );
                $requete_attente->execute(array($id_utilisateur));

                $a_des_attentes = false;

                while ($attente = $requete_attente->fetch()) {
                    $a_des_attentes = true;
            ?>

                    <article class="carte-evenement">
                        <h3><?php echo htmlspecialchars($attente['titre']); ?></h3>

                        <p class="message-succes">Vous êtes dans la file d’attente.</p>

                        <p>
                            <strong>Date :</strong>
                            <?php echo htmlspecialchars($attente['date_evenement']); ?>
                        </p>

                        <p>
                            <strong>Lieu :</strong>
                            <?php echo htmlspecialchars($attente['lieu']); ?>
                        </p>

                        <p>
                            <strong>Inscrit dans la file le :</strong>
                            <?php echo htmlspecialchars($attente['created_at']); ?>
                        </p>

                        <p>
                            <a href="evenement.php?id=<?php echo $attente['id']; ?>" class="bouton">
                                Voir le détail
                            </a>
                        </p>
                    </article>

            <?php
                }

                if (!$a_des_billets && !$a_des_attentes) {
                    echo '<p>Vous n’avez pas encore réservé de billet.</p>';
                    echo '<p><a href="index.php" class="bouton">Voir les événements</a></p>';
                }

                $requete_attente->closeCursor();
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
