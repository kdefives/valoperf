const $ = require('jquery');

$(document).ready(function() {

    /**
     * Management of submitting form to become player requester
     */
    $('#form_become_player_requester').submit(function (event) {

        // Disable form submit
        event.preventDefault();

        // Get inputs from from
        const formData = new FormData(this);
        const formUrl = this.action
        const formMethod = this.method
        const becomePlayerRequesterSaveButton = $('#become_player_requester_save');
        const becomePlayerRequesterLoadingSpinner = $('#become_player_requester_loading');

        // Disable the submit button by loading spinner
        becomePlayerRequesterSaveButton.addClass('d-none');
        becomePlayerRequesterLoadingSpinner.removeClass('d-none');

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

                // Re-enable the submit button instead of loading spinner
                becomePlayerRequesterSaveButton.removeClass('d-none');
                becomePlayerRequesterLoadingSpinner.addClass('d-none');

                const divMailConfirmationError = $('#mail_confirmation_error');

                if(data.status === 'error') // Form return a status ERROR in json
                {
                    // Add error message in the div block and display it
                    divMailConfirmationError.html(data.message);
                    divMailConfirmationError.removeClass('d-none');

                }else{ // Everything is OK
                    // Add successful message in the div and display it
                    const divBecomePlayerSuccess = $('#become-player-requester-successfully');
                    divBecomePlayerSuccess.html(data.message);
                    divBecomePlayerSuccess.removeClass('d-none');

                    // Clear error message inside modal and hide
                    divMailConfirmationError.empty();
                    divMailConfirmationError.addClass('d-none');

                    // Close the modal
                    $('#staticBackdrop').modal('toggle');
                }
            });
    });

    /**
     * Management of submitting form to contact player
     */
    $('.form_contact_player_requester').submit(function (event) {

        // Disable form submit
        event.preventDefault();

        // Get inputs from from
        const formData = new FormData(this);
        const formUrl = this.action
        const formMethod = this.method
        const contactPlayerRequesterSaveButton = $(this).find('.button-contact-player-save');
        const contactPlayerRequesterLoadingSpinner = $(this).parent().find('.contact-player-spinner');

        // Delete the form to be submit only once
        $(this).remove();

        // Disable the submit button by loading spinner
        contactPlayerRequesterSaveButton.addClass('d-none');
        contactPlayerRequesterLoadingSpinner.removeClass('d-none');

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
            // using the done promise callback if everything is fine
            .done(function(data) {

                if(data.status === 'error') // Form return a status ERROR in json
                {
                    contactPlayerRequesterLoadingSpinner.html(data.message);
                    contactPlayerRequesterLoadingSpinner.addClass('bg-danger');
                    contactPlayerRequesterLoadingSpinner.addClass('text-white');
                    contactPlayerRequesterLoadingSpinner.removeClass('btn-primary');

                }else{ // Everything is OK
                    contactPlayerRequesterLoadingSpinner.html(data.message);
                    contactPlayerRequesterLoadingSpinner.addClass('bg-success');
                    contactPlayerRequesterLoadingSpinner.addClass('text-white');
                    contactPlayerRequesterLoadingSpinner.removeClass('btn-primary');
                }
            })
            // using fail callback in case of request error
            .fail(function () {

                contactPlayerRequesterLoadingSpinner.html('Error');
                contactPlayerRequesterLoadingSpinner.addClass('bg-danger');
                contactPlayerRequesterLoadingSpinner.addClass('text-white');
                contactPlayerRequesterLoadingSpinner.removeClass('btn-primary');
            });
    });
});