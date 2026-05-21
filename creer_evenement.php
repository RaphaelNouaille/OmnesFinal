<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un événement - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Créer un événement</h2>

            <?php
            if (!isset($_SESSION['id'])) {
                echo '<p class="message-erreur">Vous devez être connecté pour créer un événement.</p>';
                echo '<p><a href="connexion.php" class="bouton">Se connecter</a></p>';
            }
            else if ($_SESSION['role'] != 'organisateur' && $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Vous n’avez pas les droits pour créer un événement.</p>';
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
                        $nom_affiche = '';

                        if (isset($_FILES['affiche']) && $_FILES['affiche']['error'] == 0) {
                            $nom_affiche = time() . '_' . basename($_FILES['affiche']['name']);
                            move_uploaded_file($_FILES['affiche']['tmp_name'], 'uploads/' . $nom_affiche);
                        }
                        $requete = $bdd->prepare(
                        'INSERT INTO evenements(titre, description, date_evenement, lieu, categorie, association, capacite_max, id_organisateur, affiche)
                        VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?)'
                        );

                        $requete->execute(array(
                        $titre,
                        $description,
                        $date_evenement,
                        $lieu,
                        $categorie,
                        $association,
                        $capacite_max,
                        $_SESSION['id'],
                        $nom_affiche
                        ));

                        echo '<p class="message-succes">L’événement a bien été créé.</p>';
                    } else {
                        echo '<p class="message-erreur">Tous les champs doivent être remplis correctement.</p>';
                    }
                }
            ?>

               <form method="post" action="creer_evenement.php" class="formulaire" enctype="multipart/form-data">
                    <p>
                        <label for="titre">Titre :</label>
                        <input type="text" name="titre" id="titre">
                    </p>

                    <p>
                        <label for="description">Description :</label>
                        <textarea name="description" id="description" rows="5"></textarea>
                    </p>

                    <p>
                        <label for="date_evenement">Date :</label>
                        <input type="date" name="date_evenement" id="date_evenement">
                    </p>

                    <p>
                        <label for="lieu">Lieu :</label>
                        <input type="text" name="lieu" id="lieu">
                    </p>

                    <p>
                        <label for="categorie">Catégorie :</label>
                        <select name="categorie" id="categorie">
                            <option value="">Choisir une catégorie</option>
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
                        <label for="capacite_max">Capacité maximale :</label>
                        <input type="number" name="capacite_max" id="capacite_max" min="1">
                    </p>

                    <p>
                        <label for="affiche">Affiche de l’événement :</label>
                        <input type="file" name="affiche" id="affiche">
                    </p>

                    <p>
                        <input type="submit" value="Créer l’événement" class="bouton">
                    </p>
                </form>

            <?php
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
