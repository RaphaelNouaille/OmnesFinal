<?php

function compterReservationsEvenement($bdd, $id_evenement)
{
    $requete = $bdd->prepare('SELECT COUNT(*) AS total FROM reservations WHERE id_evenement = ?');
    $requete->execute(array($id_evenement));
    $resultat = $requete->fetch();

    return (int) $resultat['total'];
}

function statutParticipantEvenement($bdd, $id_evenement, $id_utilisateur)
{
    $requete_reservation = $bdd->prepare(
        'SELECT id FROM reservations WHERE id_evenement = ? AND id_utilisateur = ? LIMIT 1'
    );
    $requete_reservation->execute(array($id_evenement, $id_utilisateur));

    if ($requete_reservation->fetch()) {
        return 'inscrit';
    }

    $requete_attente = $bdd->prepare(
        'SELECT status FROM waiting_list WHERE event_id = ? AND user_id = ? LIMIT 1'
    );
    $requete_attente->execute(array($id_evenement, $id_utilisateur));
    $attente = $requete_attente->fetch();

    if ($attente && $attente['status'] == 'waiting') {
        return 'attente';
    }

    return 'aucun';
}

function promouvoirPremierParticipantFile($bdd, $id_evenement)
{
    while (true) {
        $requete_evenement = $bdd->prepare(
            'SELECT capacite_max FROM evenements WHERE id = ? FOR UPDATE'
        );
        $requete_evenement->execute(array($id_evenement));
        $evenement = $requete_evenement->fetch();

        if (!$evenement) {
            return null;
        }

        if (compterReservationsEvenement($bdd, $id_evenement) >= (int) $evenement['capacite_max']) {
            return null;
        }

        // FOR UPDATE conserve l'ordre d'arrivee et evite deux promotions simultanees.
        $requete_file = $bdd->prepare(
            'SELECT id, user_id
             FROM waiting_list
             WHERE event_id = ? AND status = "waiting"
             ORDER BY created_at ASC, id ASC
             LIMIT 1
             FOR UPDATE'
        );
        $requete_file->execute(array($id_evenement));
        $attente = $requete_file->fetch();

        if (!$attente) {
            return null;
        }

        $requete_deja = $bdd->prepare(
            'SELECT id FROM reservations WHERE id_evenement = ? AND id_utilisateur = ? LIMIT 1'
        );
        $requete_deja->execute(array($id_evenement, $attente['user_id']));

        if ($requete_deja->fetch()) {
            $maj = $bdd->prepare(
                'UPDATE waiting_list SET status = "promoted", promoted_at = NOW() WHERE id = ?'
            );
            $maj->execute(array($attente['id']));
            continue;
        }

        $ajout = $bdd->prepare(
            'INSERT INTO reservations(id_utilisateur, id_evenement, date_reservation) VALUES(?, ?, NOW())'
        );
        $ajout->execute(array($attente['user_id'], $id_evenement));

        $maj = $bdd->prepare(
            'UPDATE waiting_list SET status = "promoted", promoted_at = NOW() WHERE id = ?'
        );
        $maj->execute(array($attente['id']));

        return $attente;
    }
}

function rejoindreFileAttente($bdd, $id_evenement, $id_utilisateur)
{
    $requete_attente = $bdd->prepare(
        'SELECT id, status FROM waiting_list WHERE event_id = ? AND user_id = ? FOR UPDATE'
    );
    $requete_attente->execute(array($id_evenement, $id_utilisateur));
    $attente = $requete_attente->fetch();

    if ($attente && $attente['status'] == 'waiting') {
        return 'deja_attente';
    }

    if ($attente) {
        $maj = $bdd->prepare(
            'UPDATE waiting_list
             SET status = "waiting", created_at = NOW(), promoted_at = NULL
             WHERE id = ?'
        );
        $maj->execute(array($attente['id']));

        return 'attente';
    }

    $ajout = $bdd->prepare(
        'INSERT INTO waiting_list(event_id, user_id, created_at, status) VALUES(?, ?, NOW(), "waiting")'
    );
    $ajout->execute(array($id_evenement, $id_utilisateur));

    return 'attente';
}

?>
