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
    <title>OmnesEvent - Accueil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Bienvenue sur OmnesEvent</h2>
            <p>
                OmnesEvent permet aux étudiants et au personnel de consulter les événements
                organisés par les associations, de réserver une place et de gérer leurs billets.
            </p>
        </section>

        <section class="recherche">
            <h2>Rechercher un événement</h2>

            <form method="get" action="index.php">
                <p>
                    <label for="categorie">Catégorie :</label>
                    <select name="categorie" id="categorie">
                        <option value="">Toutes</option>
                        <option value="Soirée">Soirée</option>
                        <option value="Sport">Sport</option>
                        <option value="Culture">Culture</option>
                    </select>
                </p>

                <p>
                    <label for="association">Association :</label>
                    <input type="text" name="association" id="association">
                </p>

                <p>
                    <label for="date_evenement">Date :</label>
                    <input type="date" name="date_evenement" id="date_evenement">
                </p>

                <p>
                    <input type="submit" value="Rechercher" class="bouton">
                    <a href="index.php" class="bouton-secondaire">Réinitialiser</a>
                </p>
            </form>
        </section>

        <section class="evenements">
            <h2>Événements à venir</h2>

            <?php
            $sql = 'SELECT evenements.*,
                    (SELECT COUNT(*) FROM reservations WHERE reservations.id_evenement = evenements.id) AS nombre_inscrits
                    FROM evenements
                    WHERE 1';
            $parametres = array();

            if (isset($_GET['categorie']) && $_GET['categorie'] != '') {
                $sql = $sql . ' AND categorie = ?';
                $parametres[] = $_GET['categorie'];
            }

            if (isset($_GET['association']) && $_GET['association'] != '') {
                $sql = $sql . ' AND association LIKE ?';
                $parametres[] = '%' . $_GET['association'] . '%';
            }

            if (isset($_GET['date_evenement']) && $_GET['date_evenement'] != '') {
                $sql = $sql . ' AND date_evenement = ?';
                $parametres[] = $_GET['date_evenement'];
            }

            $sql = $sql . ' ORDER BY date_evenement ASC';

            $reponse = $bdd->prepare($sql);
            $reponse->execute($parametres);

            while ($donnees = $reponse->fetch())
            {
            ?>

                <article class="carte-evenement">
                    <button class="bouton-accordeon">
                        <?php echo htmlspecialchars($donnees['titre']); ?>
                    </button>

                    <div class="details-evenement">

                        <?php
                        if (isset($donnees['affiche']) && $donnees['affiche'] != '') {
                        ?>
                            <img src="uploads/<?php echo htmlspecialchars($donnees['affiche']); ?>" alt="Affiche de l’événement" class="affiche-evenement">
                        <?php
                        }
                        ?>

                        <p>
                            <strong>Description :</strong>
                            <?php echo htmlspecialchars($donnees['description']); ?>
                        </p>

                        <p>
                            <strong>Date :</strong>
                            <?php echo htmlspecialchars($donnees['date_evenement']); ?>
                        </p>

                        <p>
                            <strong>Lieu :</strong>
                            <?php echo htmlspecialchars($donnees['lieu']); ?>
                        </p>

                        <p>
                            <strong>Catégorie :</strong>
                            <?php echo htmlspecialchars($donnees['categorie']); ?>
                        </p>

                        <p>
                            <strong>Association :</strong>
                            <?php echo htmlspecialchars($donnees['association']); ?>
                        </p>

                        <?php
                        $places_disponibles = (int) $donnees['capacite_max'] - (int) $donnees['nombre_inscrits'];
                        if ($places_disponibles < 0) {
                            $places_disponibles = 0;
                        }
                        ?>

                        <p>
                            <strong>Places disponibles :</strong>
                            <?php echo htmlspecialchars($places_disponibles); ?>
                            /
                            <?php echo htmlspecialchars($donnees['capacite_max']); ?>
                        </p>

                        <?php
                        if (isset($_SESSION['id'])) {
                            $statut_participant = statutParticipantEvenement($bdd, $donnees['id'], $_SESSION['id']);

                            if ($statut_participant == 'inscrit') {
                                echo '<p class="message-succes">Vous êtes inscrit à cet événement.</p>';
                            }
                            else if ($statut_participant == 'attente') {
                                echo '<p class="message-succes">Vous êtes dans la file d’attente.</p>';
                            }
                            else if ($places_disponibles <= 0) {
                                echo '<p class="message-erreur">Événement complet.</p>';
                                echo '<a href="reserver.php?id=' . (int) $donnees['id'] . '" class="bouton">Rejoindre la file d’attente</a>';
                            }
                            else {
                                echo '<a href="reserver.php?id=' . (int) $donnees['id'] . '" class="bouton">Réserver une place</a>';
                            }
                        }
                        else {
                            if ($places_disponibles <= 0) {
                                echo '<p class="message-erreur">Événement complet.</p>';
                            }

                            echo '<a href="connexion.php" class="bouton">Se connecter pour réserver</a>';
                        }
                        ?>

                        <a href="evenement.php?id=<?php echo $donnees['id']; ?>" class="bouton-secondaire">
                            Voir le détail
                        </a>
                    </div>
                </article>

            <?php
            }

            $reponse->closeCursor();
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
