<?php
session_start();
include("includes/connexionBDD.php");
include("includes/waiting_list_functions.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annuler une réservation - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Annuler une réservation</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            }
            else if (!isset($_GET['id'])) {
                echo '<p class="message-erreur">Aucune réservation sélectionnée.</p>';
            }
            else {
                $id_reservation = (int) $_GET['id'];
                $id_utilisateur = $_SESSION['id'];

                $requete = $bdd->prepare(
                    'SELECT reservations.id, evenements.titre
                     FROM reservations
                     INNER JOIN evenements
                     ON reservations.id_evenement = evenements.id
                     WHERE reservations.id = ? AND reservations.id_utilisateur = ?'
                );

                $requete->execute(array($id_reservation, $id_utilisateur));
                $reservation = $requete->fetch();

                if (!$reservation) {
                    echo '<p class="message-erreur">Cette réservation n’existe pas ou ne vous appartient pas.</p>';
                    echo '<p><a href="mes_billets.php" class="bouton">Retour à mes billets</a></p>';
                }
                else {
                    if (isset($_POST['confirmation'])) {
                        try {
                            $bdd->beginTransaction();

                            $requete_transaction = $bdd->prepare(
                                'SELECT reservations.id, reservations.id_evenement, evenements.titre
                                 FROM reservations
                                 INNER JOIN evenements
                                 ON reservations.id_evenement = evenements.id
                                 WHERE reservations.id = ? AND reservations.id_utilisateur = ?
                                 FOR UPDATE'
                            );
                            $requete_transaction->execute(array($id_reservation, $id_utilisateur));
                            $reservation_transaction = $requete_transaction->fetch();

                            if (!$reservation_transaction) {
                                $bdd->rollBack();
                                echo '<p class="message-erreur">Cette réservation n’existe pas ou ne vous appartient pas.</p>';
                            }
                            else {
                                $verrou_evenement = $bdd->prepare('SELECT id FROM evenements WHERE id = ? FOR UPDATE');
                                $verrou_evenement->execute(array($reservation_transaction['id_evenement']));

                                $suppression = $bdd->prepare(
                                    'DELETE FROM reservations WHERE id = ? AND id_utilisateur = ?'
                                );
                                $suppression->execute(array($id_reservation, $id_utilisateur));

                                $participant_promu = promouvoirPremierParticipantFile(
                                    $bdd,
                                    (int) $reservation_transaction['id_evenement']
                                );

                                $bdd->commit();

                                echo '<p class="message-succes">Votre réservation a bien été annulée.</p>';

                                if ($participant_promu) {
                                    echo '<p class="message-succes">Une place s’est libérée, le premier participant de la file a été inscrit automatiquement.</p>';
                                }
                            }
                        }
                        catch (Exception $e) {
                            if ($bdd->inTransaction()) {
                                $bdd->rollBack();
                            }

                            echo '<p class="message-erreur">Une erreur est survenue pendant l’annulation. Veuillez réessayer.</p>';
                        }

                        echo '<p><a href="mes_billets.php" class="bouton">Retour à mes billets</a></p>';
                    }
                    else {
            ?>

                        <p>
                            Voulez-vous vraiment annuler votre réservation pour :
                            <strong><?php echo htmlspecialchars($reservation['titre']); ?></strong> ?
                        </p>

                        <form method="post" action="annuler_reservation.php?id=<?php echo $id_reservation; ?>">
                            <input type="hidden" name="confirmation" value="oui">

                            <input type="submit" value="Oui, annuler ma réservation" class="bouton bouton-danger">

                            <a href="mes_billets.php" class="bouton-secondaire">Retour</a>
                        </form>

            <?php
                    }
                }

                $requete->closeCursor();
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
