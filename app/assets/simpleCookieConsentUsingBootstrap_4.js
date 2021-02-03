const $ = require('jquery');

$(document).ready(function() {

    // Close popup
    $('#cookie-consent-close-button').click(function (){
        $('#cookie-consent-popup').remove();
    });
});