<?php
session_start();
include("includes/connexionBDD.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] != 'administrateur') {
    header('Location: index.php');
    exit();
}

if (isset($_GET['id']) && isset($_GET['role'])) {
    $id_utilisateur = (int) $_GET['id'];
    $role = $_GET['role'];

    if ($id_utilisateur != $_SESSION['id'] && ($role == 'participant' || $role == 'organisateur' || $role == 'administrateur')) {
        $requete = $bdd->prepare('UPDATE utilisateurs SET role = ? WHERE id = ?');
        $requete->execute(array($role, $id_utilisateur));
    }
}

header('Location: admin_utilisateurs.php');
exit();
?>
