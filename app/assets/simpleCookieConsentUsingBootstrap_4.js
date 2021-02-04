const $ = require('jquery');

$(document).ready(function() {

    // Close popup cookie_consent
    $('#cookie-consent-close-button').click(function (){
        $('#cookie-consent-popup').remove();
    });

    // Mangement of accept all cookies
    $('#cookie-consent-accept-all').click(function (){

        /*
        ** Simulate "yes" click for all cookies
        */
        // Get all inputs
        const allFormCheckInput = $('.form-check-input');

        //Loop on all inputs
        allFormCheckInput.each(function (index, input) {

            //For Yes to all inputs
            if(input.value === 'true'){
                input.checked = true;
            }else{
                input.checked = false;
            }
        });

        //Simulate submiting form
        $('#cookie_consent_save').trigger('click');

        // Close cookie_consent popup
        $('#cookie-consent-popup').remove();
    });
});