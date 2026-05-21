<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un événement - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Modifier un événement</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            }
            else if ($_SESSION['role'] != 'organisateur' && $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Vous n’avez pas les droits pour modifier un événement.</p>';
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
                    if (
                        isset($_POST['titre']) &&
                        isset($_POST['description']) &&
                        isset($_POST['date_evenement']) &&
                        isset($_POST['lieu']) &&
                        isset($_POST['categorie']) &&
                        isset($_POST['association']) &&
                        isset($_POST['capacite_max'])
                    ) {
                        $titre = $_POST['titre'];
                        $description = $_POST['description'];
                        $date_evenement = $_POST['date_evenement'];
                        $lieu = $_POST['lieu'];
                        $categorie = $_POST['categorie'];
                        $association = $_POST['association'];
                        $capacite_max = (int) $_POST['capacite_max'];

                        if (
                            $titre != '' &&
                            $description != '' &&
                            $date_evenement != '' &&
                            $lieu != '' &&
                            $categorie != '' &&
                            $association != '' &&
                            $capacite_max > 0
                        ) {
                            $nom_affiche = $evenement['affiche'];

                            if (isset($_FILES['affiche']) && $_FILES['affiche']['error'] == 0) {
                                $nom_affiche = time() . '_' . basename($_FILES['affiche']['name']);
                                move_uploaded_file($_FILES['affiche']['tmp_name'], 'uploads/' . $nom_affiche);
                            }

                            $modification = $bdd->prepare(
                                'UPDATE evenements
                                 SET titre = ?, description = ?, date_evenement = ?, lieu = ?, categorie = ?, association = ?, capacite_max = ?, affiche = ?
                                 WHERE id = ?'
                            );

                            $modification->execute(array(
                                $titre,
                                $description,
                                $date_evenement,
                                $lieu,
                                $categorie,
                                $association,
                                $capacite_max,
                                $nom_affiche,
                                $id_evenement
                            ));

                            echo '<p class="message-succes">L’événement a bien été modifié.</p>';

                            if ($_SESSION['role'] == 'administrateur') {
                                $requete = $bdd->prepare('SELECT * FROM evenements WHERE id = ?');
                                $requete->execute(array($id_evenement));
                            } else {
                                $requete = $bdd->prepare('SELECT * FROM evenements WHERE id = ? AND id_organisateur = ?');
                                $requete->execute(array($id_evenement, $id_utilisateur));
                            }

                            $evenement = $requete->fetch();
                        } else {
                            echo '<p class="message-erreur">Tous les champs doivent être remplis correctement.</p>';
                        }
                    }
            ?>

                    <form method="post" action="modifier_evenement.php?id=<?php echo $id_evenement; ?>" class="formulaire" enctype="multipart/form-data">
                        <p>
                            <label for="titre">Titre :</label>
                            <input type="text" name="titre" id="titre" value="<?php echo htmlspecialchars($evenement['titre']); ?>">
                        </p>

                        <p>
                            <label for="description">Description :</label>
                            <textarea name="description" id="description" rows="5"><?php echo htmlspecialchars($evenement['description']); ?></textarea>
                        </p>

                        <p>
                            <label for="date_evenement">Date :</label>
                            <input type="date" name="date_evenement" id="date_evenement" value="<?php echo htmlspecialchars($evenement['date_evenement']); ?>">
                        </p>

                        <p>
                            <label for="lieu">Lieu :</label>
                            <input type="text" name="lieu" id="lieu" value="<?php echo htmlspecialchars($evenement['lieu']); ?>">
                        </p>

                        <p>
                            <label for="categorie">Catégorie :</label>
                            <select name="categorie" id="categorie">
                                <option value="Soirée" <?php if ($evenement['categorie'] == 'Soirée') { echo 'selected'; } ?>>Soirée</option>
                                <option value="Sport" <?php if ($evenement['categorie'] == 'Sport') { echo 'selected'; } ?>>Sport</option>
                                <option value="Culture" <?php if ($evenement['categorie'] == 'Culture') { echo 'selected'; } ?>>Culture</option>
                            </select>
                        </p>

                        <p>
                            <label for="association">Association :</label>
                            <input type="text" name="association" id="association" value="<?php echo htmlspecialchars($evenement['association']); ?>">
                        </p>

                        <p>
                            <label for="capacite_max">Capacité maximale :</label>
                            <input type="number" name="capacite_max" id="capacite_max" min="1" value="<?php echo htmlspecialchars($evenement['capacite_max']); ?>">
                        </p>

                        <p>
                            <label for="affiche">Nouvelle affiche :</label>
                            <input type="file" name="affiche" id="affiche">
                        </p>

                        <?php
                        if (isset($evenement['affiche']) && $evenement['affiche'] != '') {
                        ?>
                            <p>Affiche actuelle :</p>
                            <img src="uploads/<?php echo htmlspecialchars($evenement['affiche']); ?>" alt="Affiche actuelle" class="affiche-evenement">
                        <?php
                        }
                        ?>

                        <p>
                            <input type="submit" value="Modifier l’événement" class="bouton">
                            <a href="mes_evenements.php" class="bouton-secondaire">Retour</a>
                        </p>
                    </form>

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
