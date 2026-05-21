<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un utilisateur - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Supprimer un utilisateur</h2>

            <?php
            if (!isset($_SESSION['id']) || $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Accès réservé aux administrateurs.</p>';
            }
            else if (!isset($_GET['id'])) {
                echo '<p class="message-erreur">Aucun utilisateur sélectionné.</p>';
            }
            else {
                $id_utilisateur = (int) $_GET['id'];

                if ($id_utilisateur == $_SESSION['id']) {
                    echo '<p class="message-erreur">Vous ne pouvez pas supprimer votre propre compte administrateur.</p>';
                    echo '<p><a href="admin_utilisateurs.php" class="bouton">Retour</a></p>';
                } else {
                    $requete = $bdd->prepare('SELECT * FROM utilisateurs WHERE id = ?');
                    $requete->execute(array($id_utilisateur));
                    $utilisateur = $requete->fetch();

                    if (!$utilisateur) {
                        echo '<p class="message-erreur">Cet utilisateur n’existe pas.</p>';
                    }
                    else if (isset($_POST['confirmation'])) {
                        $suppression_reservations = $bdd->prepare('DELETE FROM reservations WHERE id_utilisateur = ?');
                        $suppression_reservations->execute(array($id_utilisateur));

                        $evenements = $bdd->prepare('UPDATE evenements SET id_organisateur = NULL WHERE id_organisateur = ?');
                        $evenements->execute(array($id_utilisateur));

                        $suppression_utilisateur = $bdd->prepare('DELETE FROM utilisateurs WHERE id = ?');
                        $suppression_utilisateur->execute(array($id_utilisateur));

                        echo '<p class="message-succes">L’utilisateur a bien été supprimé.</p>';
                        echo '<p><a href="admin_utilisateurs.php" class="bouton">Retour aux utilisateurs</a></p>';
                    } else {
            ?>
                        <p>
                            Voulez-vous vraiment supprimer :
                            <strong><?php echo htmlspecialchars($utilisateur['prenom'] . ' ' . $utilisateur['nom']); ?></strong> ?
                        </p>

                        <form method="post" action="supprimer_utilisateur.php?id=<?php echo $id_utilisateur; ?>">
                            <input type="hidden" name="confirmation" value="oui">
                            <input type="submit" value="Oui, supprimer" class="bouton bouton-danger">
                            <a href="admin_utilisateurs.php" class="bouton-secondaire">Annuler</a>
                        </form>
            <?php
                    }

                    $requete->closeCursor();
                }
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
