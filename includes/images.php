<?php
function nom_fichier_affiche($nom)
{
    $nom = basename(trim((string) $nom));
    $nom = str_replace("\0", '', $nom);

    return $nom;
}

function nom_fichier_affiche_upload($nom)
{
    $nom = nom_fichier_affiche($nom);
    $nom = preg_replace('/[^A-Za-z0-9._-]/', '_', $nom);

    return $nom;
}

function chemin_affiche_evenement($nom)
{
    $nom = nom_fichier_affiche($nom);

    if ($nom == '') {
        return '';
    }

    $chemin_disque = __DIR__ . '/../uploads/' . $nom;

    if (!file_exists($chemin_disque)) {
        return '';
    }

    return 'uploads/' . rawurlencode($nom);
}

function enregistrer_affiche_evenement($fichier)
{
    if (!isset($fichier) || $fichier['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }

    if ($fichier['error'] != UPLOAD_ERR_OK) {
        return '';
    }

    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));
    $extensions_autorisees = array('jpg', 'jpeg', 'png', 'webp', 'gif');

    if (!in_array($extension, $extensions_autorisees)) {
        return '';
    }

    $dossier_uploads = __DIR__ . '/../uploads';

    if (!is_dir($dossier_uploads)) {
        mkdir($dossier_uploads, 0755, true);
    }

    $nom_original = pathinfo($fichier['name'], PATHINFO_FILENAME);
    $nom_original = nom_fichier_affiche_upload($nom_original);
    $nom_affiche = time() . '_' . mt_rand(1000, 9999) . '_' . $nom_original . '.' . $extension;
    $destination = $dossier_uploads . '/' . $nom_affiche;

    if (move_uploaded_file($fichier['tmp_name'], $destination)) {
        return $nom_affiche;
    }

    return '';
}
?>
