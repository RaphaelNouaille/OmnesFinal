<?php include("includes/connexionBDD.php"); ?>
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

        <section class="evenements">
    <h2>Événements à venir</h2>

    <?php $reponse = $bdd->query('SELECT * FROM evenements ORDER BY date_evenement ASC');
    while ($donnees = $reponse->fetch())
    {?>
        <article class="carte-evenement">
    <button class="bouton-accordeon">
        <?php echo htmlspecialchars($donnees['titre']); ?>
    </button>

    <div class="details-evenement">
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

        <p>
            <strong>Places disponibles :</strong>
            <?php echo htmlspecialchars($donnees['capacite_max']); ?>
        </p>

        <a href="evenement.php?id=<?php echo $donnees['id']; ?>" class="bouton">
            Voir la page complète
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