<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscrits - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Liste des inscrits</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            }
            else if ($_SESSION['role'] != 'organisateur' && $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Vous n’avez pas les droits pour accéder à cette page.</p>';
            }
            else if (!isset($_GET['id'])) {
                echo '<p class="message-erreur">Aucun événement sélectionné.</p>';
            }
            else {
                $id_evenement = (int) $_GET['id'];
                $id_utilisateur = $_SESSION['id'];

                if ($_SESSION['role'] == 'administrateur') {
                    $requete_evenement = $bdd->prepare(
                        'SELECT * FROM evenements WHERE id = ?'
                    );
                    $requete_evenement->execute(array($id_evenement));
                } else {
                    $requete_evenement = $bdd->prepare(
                        'SELECT * FROM evenements WHERE id = ? AND id_organisateur = ?'
                    );
                    $requete_evenement->execute(array($id_evenement, $id_utilisateur));
                }

                $evenement = $requete_evenement->fetch();

                if (!$evenement) {
                    echo '<p class="message-erreur">Cet événement n’existe pas ou ne vous appartient pas.</p>';
                }
                else {
                    echo '<h3>' . htmlspecialchars($evenement['titre']) . '</h3>';
                    echo '<p><strong>Date :</strong> ' . htmlspecialchars($evenement['date_evenement']) . '</p>';
                    echo '<p><strong>Lieu :</strong> ' . htmlspecialchars($evenement['lieu']) . '</p>';

                    $requete_inscrits = $bdd->prepare(
                        'SELECT utilisateurs.nom, utilisateurs.prenom, utilisateurs.email, reservations.date_reservation
                         FROM reservations
                         INNER JOIN utilisateurs
                         ON reservations.id_utilisateur = utilisateurs.id
                         WHERE reservations.id_evenement = ?
                         ORDER BY reservations.date_reservation ASC'
                    );

                    $requete_inscrits->execute(array($id_evenement));

                    $a_des_inscrits = false;
            ?>

                    <table class="tableau">
                        <tr>
                            <th>Prénom</th>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Date de réservation</th>
                        </tr>

                        <?php
                        while ($inscrit = $requete_inscrits->fetch()) {
                            $a_des_inscrits = true;
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($inscrit['prenom']); ?></td>
                                <td><?php echo htmlspecialchars($inscrit['nom']); ?></td>
                                <td><?php echo htmlspecialchars($inscrit['email']); ?></td>
                                <td><?php echo htmlspecialchars($inscrit['date_reservation']); ?></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </table>

            <?php
                    if (!$a_des_inscrits) {
                        echo '<p>Aucun participant n’est encore inscrit à cet événement.</p>';
                    }

                    $requete_inscrits->closeCursor();
                }

                $requete_evenement->closeCursor();

                echo '<p><a href="mes_evenements.php" class="bouton">Retour à mes événements</a></p>';
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>