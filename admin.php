<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Administration</h2>

            <?php
            if (!isset($_SESSION['id']) || $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Accès réservé aux administrateurs.</p>';
            } else {
            ?>
                <p>Choisissez une partie à gérer.</p>

                <p>
                    <a href="admin_utilisateurs.php" class="bouton">Gérer les utilisateurs</a>
                    <a href="admin_evenements.php" class="bouton">Gérer les événements</a>
                </p>
            <?php
            }
            ?>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>
</body>
</html>
