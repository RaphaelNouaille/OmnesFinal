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
    <title>Détail événement - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <?php
            if (!isset($_GET['id'])) {
                echo '<h2>Événement</h2>';
                echo '<p class="message-erreur">Aucun événement sélectionné.</p>';
            }
            else {
                $id_evenement = (int) $_GET['id'];

                $requete = $bdd->prepare(
                    'SELECT evenements.*,
                    (SELECT COUNT(*) FROM reservations WHERE reservations.id_evenement = evenements.id) AS nombre_inscrits
                    FROM evenements
                    WHERE id = ?'
                );
                $requete->execute(array($id_evenement));
                $evenement = $requete->fetch();

                if (!$evenement) {
                    echo '<h2>Événement</h2>';
                    echo '<p class="message-erreur">Cet événement n’existe pas.</p>';
                }
                else {
                    $places_disponibles = (int) $evenement['capacite_max'] - (int) $evenement['nombre_inscrits'];
                    if ($places_disponibles < 0) {
                        $places_disponibles = 0;
                    }
            ?>

                    <h2><?php echo htmlspecialchars($evenement['titre']); ?></h2>

                    <?php
                    if (isset($evenement['affiche']) && $evenement['affiche'] != '') {
                    ?>
                        <img src="uploads/<?php echo htmlspecialchars($evenement['affiche']); ?>" alt="Affiche de l’événement" class="affiche-evenement">
                    <?php
                    }
                    ?>

                    <p>
                        <strong>Description :</strong>
                        <?php echo htmlspecialchars($evenement['description']); ?>
                    </p>

                    <p>
                        <strong>Date :</strong>
                        <?php echo htmlspecialchars($evenement['date_evenement']); ?>
                    </p>

                    <p>
                        <strong>Lieu :</strong>
                        <?php echo htmlspecialchars($evenement['lieu']); ?>
                    </p>

                    <p>
                        <strong>Catégorie :</strong>
                        <?php echo htmlspecialchars($evenement['categorie']); ?>
                    </p>

                    <p>
                        <strong>Association :</strong>
                        <?php echo htmlspecialchars($evenement['association']); ?>
                    </p>

                    <p>
                        <strong>Places disponibles :</strong>
                        <?php echo htmlspecialchars($places_disponibles); ?>
                        /
                        <?php echo htmlspecialchars($evenement['capacite_max']); ?>
                    </p>

                    <?php
                    if (isset($_SESSION['id'])) {
                        $statut_participant = statutParticipantEvenement($bdd, $id_evenement, $_SESSION['id']);

                        if ($statut_participant == 'inscrit') {
                            echo '<p class="message-succes">Vous êtes inscrit à cet événement.</p>';
                        }
                        else if ($statut_participant == 'attente') {
                            echo '<p class="message-succes">Vous êtes dans la file d’attente.</p>';
                        }
                        else if ($places_disponibles <= 0) {
                            echo '<p class="message-erreur">Événement complet.</p>';
                            echo '<a href="reserver.php?id=' . (int) $id_evenement . '" class="bouton">Rejoindre la file d’attente</a>';
                        }
                        else {
                            echo '<a href="reserver.php?id=' . (int) $id_evenement . '" class="bouton">Réserver une place</a>';
                        }
                    }
                    else {
                        if ($places_disponibles <= 0) {
                            echo '<p class="message-erreur">Événement complet.</p>';
                        }

                        echo '<a href="connexion.php" class="bouton">Se connecter pour réserver</a>';
                    }
                    ?>

                    <p>
                        <a href="index.php" class="bouton-secondaire">Retour aux événements</a>
                    </p>

            <?php
                }

                $requete->closeCursor();
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
