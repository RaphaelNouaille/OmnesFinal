<nav>
    <a href="index.php">Accueil</a>
    <a href="index.php">Événements</a>

    <?php
    if (isset($_SESSION['id'])) {
    echo '<a href="mes_billets.php">Mes billets</a>';

    if ($_SESSION['role'] == 'organisateur' || $_SESSION['role'] == 'administrateur') {
    echo '<a href="creer_evenement.php">Créer un événement</a>';
    echo '<a href="mes_evenements.php">Mes événements</a>';
}

    echo '<span class="utilisateur-connecte">Connecté : ' . htmlspecialchars($_SESSION['prenom']) . '</span>';
    echo '<a href="deconnexion.php">Déconnexion</a>';
} else {
    echo '<a href="connexion.php">Connexion</a>';
    echo '<a href="inscription.php">Inscription</a>';
}
    ?>
</nav>