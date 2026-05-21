<?php
include("../includes/connexionBDD.php");

header('Content-Type: application/json; charset=utf-8');

try {
    $requete = $bdd->query(
        'SELECT id, titre, date_evenement, lieu
         FROM evenements
         ORDER BY date_evenement ASC'
    );

    $evenements = array();

    while ($evenement = $requete->fetch()) {
        $evenements[] = array(
            'id' => (int) $evenement['id'],
            'title' => $evenement['titre'],
            'start' => $evenement['date_evenement'],
            'allDay' => true,
            'url' => 'evenement.php?id=' . (int) $evenement['id'],
            'extendedProps' => array(
                'lieu' => $evenement['lieu']
            )
        );
    }

    echo json_encode($evenements);
}
catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array('erreur' => 'Impossible de charger les événements.'));
}

?>
