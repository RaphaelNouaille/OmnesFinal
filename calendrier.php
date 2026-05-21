<?php
session_start();
include("includes/connexionBDD.php");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier - OmnesEvent</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>
</head>

<body>
    <?php include("includes/header.php"); ?>

    <?php include("includes/menu.php"); ?>

    <main>
        <section class="presentation">
            <h2>Calendrier des événements</h2>
            <div id="calendrier-evenements"></div>
        </section>
    </main>

    <?php include("includes/footer.php"); ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const calendrierElement = document.getElementById('calendrier-evenements');

            const calendrier = new FullCalendar.Calendar(calendrierElement, {
                initialView: 'dayGridMonth',
                locale: 'fr',
                firstDay: 1,
                height: 'auto',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,listMonth'
                },
                buttonText: {
                    today: 'Aujourd’hui',
                    month: 'Mois',
                    list: 'Liste'
                },
                events: function(info, successCallback, failureCallback) {
                    fetch('api/events_calendar.php')
                        .then(function(response) {
                            if (!response.ok) {
                                throw new Error('Erreur de chargement');
                            }

                            return response.json();
                        })
                        .then(function(events) {
                            successCallback(events);
                        })
                        .catch(function(error) {
                            failureCallback(error);
                        });
                },
                eventClick: function(info) {
                    if (info.event.url) {
                        info.jsEvent.preventDefault();
                        window.location.href = info.event.url;
                    }
                },
                eventDidMount: function(info) {
                    const lieu = info.event.extendedProps.lieu;

                    if (lieu) {
                        info.el.setAttribute('title', info.event.title + ' - ' + lieu);
                    }
                }
            });

            calendrier.render();
        });
    </script>
</body>
</html>
