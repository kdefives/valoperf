const $ = require('jquery');

$(document).ready(function() {
    $('#form_become_player_requester').submit(function (event) {
        // Disable form submit
        event.preventDefault();

        // Get inputs from from
        const formData = new FormData(this);
        const formUrl = this.action
        const formMethod = this.method

        // process the form
        $.ajax({
            type        : formMethod, // define the type of HTTP verb we want to use (POST for our form)
            url         : formUrl, // the url where we want to POST
            data        : formData, // our data object
            dataType    : 'json', // what type of data do we expect back from the server
            encode          : true,
            processData: false,
            contentType: false
        })
            // using the done promise callback
            .done(function(data) {

                if(data.error !== '') // Error detected
                {
                    const divMailConfirmationError = $('#mail_confirmation_error');
                    divMailConfirmationError.html(data.error);
                    divMailConfirmationError.removeClass('d-none');
                }else{ // Everything is OK
                    $('#become-player-requester-successfully').removeClass('d-none');
                    $('#button-become-player-requester').prop("disabled", true);
                    $('#staticBackdrop').modal('toggle');
                }
            });
    })
});