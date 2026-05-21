<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Utilisateurs - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Gestion des utilisateurs</h2>

            <?php
            if (!isset($_SESSION['id']) || $_SESSION['role'] != 'administrateur') {
                echo '<p class="message-erreur">Accès réservé aux administrateurs.</p>';
            } else {
                $requete = $bdd->query('SELECT * FROM utilisateurs ORDER BY id ASC');
            ?>
                <table class="tableau">
                    <tr>
                        <th>Id</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>

                    <?php
                    while ($utilisateur = $requete->fetch()) {
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($utilisateur['id']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['nom']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['prenom']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['email']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['role']); ?></td>
                            <td><?php echo htmlspecialchars($utilisateur['statut']); ?></td>
                            <td>
                                <a href="changer_role.php?id=<?php echo $utilisateur['id']; ?>&role=participant" class="bouton">Participant</a>
                                <a href="changer_role.php?id=<?php echo $utilisateur['id']; ?>&role=organisateur" class="bouton">Organisateur</a>
                                <a href="changer_role.php?id=<?php echo $utilisateur['id']; ?>&role=administrateur" class="bouton">Administrateur</a>

                                <?php
                                if ($utilisateur['id'] != $_SESSION['id']) {
                                ?>
                                    <a href="supprimer_utilisateur.php?id=<?php echo $utilisateur['id']; ?>" class="bouton bouton-danger">Supprimer</a>
                                <?php
                                }
                                ?>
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
