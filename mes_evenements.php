<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes événements - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Mes événements</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            }
            else if ($_SESSION['role'] != 'organisateur' && $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Vous n’avez pas les droits pour accéder à cette page.</p>';
            }
            else {
                $id_organisateur = $_SESSION['id'];

                if ($_SESSION['role'] == 'administrateur') {
                    $requete = $bdd->query(
                        'SELECT evenements.*,
                        COUNT(reservations.id) AS nombre_inscrits
                        FROM evenements
                        LEFT JOIN reservations
                        ON evenements.id = reservations.id_evenement
                        GROUP BY evenements.id
                        ORDER BY evenements.date_evenement ASC'
                    );
                } else {
                    $requete = $bdd->prepare(
                        'SELECT evenements.*,
                        COUNT(reservations.id) AS nombre_inscrits
                        FROM evenements
                        LEFT JOIN reservations
                        ON evenements.id = reservations.id_evenement
                        WHERE evenements.id_organisateur = ?
                        GROUP BY evenements.id
                        ORDER BY evenements.date_evenement ASC'
                    );

                    $requete->execute(array($id_organisateur));
                }

                $a_des_evenements = false;

                while ($evenement = $requete->fetch()) {
                    $a_des_evenements = true;
            ?>

                    <article class="carte-evenement">
                        <h3><?php echo htmlspecialchars($evenement['titre']); ?></h3>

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
                            <strong>Inscrits :</strong>
                            <?php echo htmlspecialchars($evenement['nombre_inscrits']); ?>
                            /
                            <?php echo htmlspecialchars($evenement['capacite_max']); ?>
                        </p>

                        <a href="modifier_evenement.php?id=<?php echo $evenement['id']; ?>" class="bouton">
                            Modifier
                        </a>

                        <a href="inscrits_evenement.php?id=<?php echo $evenement['id']; ?>" class="bouton">
                            Voir les inscrits
                        </a>

                        <a href="supprimer_evenement.php?id=<?php echo $evenement['id']; ?>" class="bouton bouton-danger">
                            Supprimer
                        </a>
                    </article>

            <?php
                }

                if (!$a_des_evenements) {
                    echo '<p>Vous n’avez encore créé aucun événement.</p>';
                    echo '<p><a href="creer_evenement.php" class="bouton">Créer un événement</a></p>';
                }

                $requete->closeCursor();
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>