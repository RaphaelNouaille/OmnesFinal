<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Événements admin - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Gestion des événements</h2>

            <?php
            if (!isset($_SESSION['id']) || $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Accès réservé aux administrateurs.</p>';
            } else {
                $requete = $bdd->query(
                    'SELECT evenements.*,
                    (SELECT COUNT(*) FROM reservations WHERE reservations.id_evenement = evenements.id) AS nombre_inscrits
                    FROM evenements
                    ORDER BY evenements.date_evenement ASC'
                );
            ?>
                <table class="tableau">
                    <tr>
                        <th>Titre</th>
                        <th>Date</th>
                        <th>Lieu</th>
                        <th>Association</th>
                        <th>Capacité</th>
                        <th>Inscrits</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                    while ($evenement = $requete->fetch()) {
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($evenement['titre']); ?></td>
                            <td><?php echo htmlspecialchars($evenement['date_evenement']); ?></td>
                            <td><?php echo htmlspecialchars($evenement['lieu']); ?></td>
                            <td><?php echo htmlspecialchars($evenement['association']); ?></td>
                            <td><?php echo htmlspecialchars($evenement['capacite_max']); ?></td>
                            <td><?php echo htmlspecialchars($evenement['nombre_inscrits']); ?></td>
                            <td>
                                <a href="modifier_evenement.php?id=<?php echo $evenement['id']; ?>" class="bouton">Modifier</a>
                                <a href="inscrits_evenement.php?id=<?php echo $evenement['id']; ?>" class="bouton">Inscrits</a>
                                <a href="supprimer_evenement.php?id=<?php echo $evenement['id']; ?>" class="bouton bouton-danger">Supprimer</a>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>

                <p><a href="admin.php" class="bouton-secondaire">Retour administration</a></p>
            <?php
                $requete->closeCursor();
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
