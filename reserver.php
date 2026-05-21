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

                try {
                    $bdd->beginTransaction();

                    // Le verrou sur l'evenement serialise les reservations et protege la capacite maximale.
                    $requete = $bdd->prepare('SELECT * FROM evenements WHERE id = ? FOR UPDATE');
                    $requete->execute(array($id_evenement));
                    $evenement = $requete->fetch();

                    if (!$evenement) {
                        $bdd->rollBack();
                        echo '<p class="message-erreur">Cet événement n’existe pas.</p>';
                    }
                    else {
                        $requete_deja = $bdd->prepare(
                            'SELECT id FROM reservations WHERE id_utilisateur = ? AND id_evenement = ? LIMIT 1'
                        );
                        $requete_deja->execute(array($id_utilisateur, $id_evenement));

                        if ($requete_deja->fetch()) {
                            $bdd->commit();
                            echo '<p class="message-succes">Vous êtes inscrit à cet événement.</p>';
                        }
                        else {
                            $nombre_inscrits = compterReservationsEvenement($bdd, $id_evenement);

                            if ($nombre_inscrits >= (int) $evenement['capacite_max']) {
                                $resultat_file = rejoindreFileAttente($bdd, $id_evenement, $id_utilisateur);
                                $bdd->commit();

                                if ($resultat_file == 'deja_attente') {
                                    echo '<p class="message-succes">Vous êtes dans la file d’attente.</p>';
                                } else {
                                    echo '<p class="message-erreur">Événement complet.</p>';
                                    echo '<p class="message-succes">Vous êtes dans la file d’attente.</p>';
                                }
                            }
                            else {
                                $ajout = $bdd->prepare(
                                    'INSERT INTO reservations(id_utilisateur, id_evenement, date_reservation) VALUES(?, ?, NOW())'
                                );
                                $ajout->execute(array($id_utilisateur, $id_evenement));

                                $bdd->commit();

                                echo '<p class="message-succes">Vous êtes inscrit à cet événement.</p>';
                                echo '<p>Événement : <strong>' . htmlspecialchars($evenement['titre']) . '</strong></p>';
                            }
                        }
                    }
                }
                catch (Exception $e) {
                    if ($bdd->inTransaction()) {
                        $bdd->rollBack();
                    }

                    echo '<p class="message-erreur">Une erreur est survenue pendant la réservation. Veuillez réessayer.</p>';
                }

                echo '<p><a href="index.php" class="bouton">Retour aux événements</a></p>';
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
