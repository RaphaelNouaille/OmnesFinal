<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un événement - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Supprimer un événement</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            }
            else if ($_SESSION['role'] != 'organisateur' && $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Vous n’avez pas les droits pour supprimer un événement.</p>';
            }
            else if (!isset($_GET['id'])) {
                echo '<p class="message-erreur">Aucun événement sélectionné.</p>';
            }
            else {
                $id_evenement = (int) $_GET['id'];
                $id_utilisateur = $_SESSION['id'];

                if ($_SESSION['role'] == 'administrateur') {
                    $requete = $bdd->prepare('SELECT * FROM evenements WHERE id = ?');
                    $requete->execute(array($id_evenement));
                } else {
                    $requete = $bdd->prepare('SELECT * FROM evenements WHERE id = ? AND id_organisateur = ?');
                    $requete->execute(array($id_evenement, $id_utilisateur));
                }

                $evenement = $requete->fetch();

                if (!$evenement) {
                    echo '<p class="message-erreur">Cet événement n’existe pas ou ne vous appartient pas.</p>';
                }
                else {
                    if (isset($_POST['confirmation'])) {
                        $suppression_reservations = $bdd->prepare(
                            'DELETE FROM reservations WHERE id_evenement = ?'
                        );
                        $suppression_reservations->execute(array($id_evenement));

                        $suppression_evenement = $bdd->prepare(
                            'DELETE FROM evenements WHERE id = ?'
                        );
                        $suppression_evenement->execute(array($id_evenement));

                        echo '<p class="message-succes">L’événement a bien été supprimé.</p>';
                        echo '<p><a href="mes_evenements.php" class="bouton">Retour à mes événements</a></p>';
                    }
                    else {
            ?>

                        <p>
                            Voulez-vous vraiment supprimer l’événement :
                            <strong><?php echo htmlspecialchars($evenement['titre']); ?></strong> ?
                        </p>

                        <p class="message-erreur">
                            Attention : toutes les réservations liées à cet événement seront aussi supprimées.
                        </p>

                        <form method="post" action="supprimer_evenement.php?id=<?php echo $id_evenement; ?>">
                            <input type="hidden" name="confirmation" value="oui">

                            <input type="submit" value="Oui, supprimer" class="bouton bouton-danger">

                            <a href="mes_evenements.php" class="bouton-secondaire">Annuler</a>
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