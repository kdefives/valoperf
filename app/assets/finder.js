const $ = require('jquery');

/**
 * This function validate email and email confirmation are same before sending form.
 */
$('#form_become_player_requester').submit(function( event ) {

    const mail = $('#become_player_requester_mail').val();
    const mail_confirmation = $('#become_player_requester_mailConfirmation').val();

    if(mail !== mail_confirmation){
        $('#mail_confirmation_alert').removeClass('d-none');
        return false;
    }

    //@TODO : Remplacer par une requete ajax qui va tester la validiter du mail
});