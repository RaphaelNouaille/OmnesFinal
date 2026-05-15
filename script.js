$(document).ready(function() {
    $(".details-evenement").hide();

    $(".bouton-accordeon").click(function() {
        $(this).next(".details-evenement").slideToggle();
    });
});