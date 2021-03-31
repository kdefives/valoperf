const $ = require('jquery');

$( document ).ready(function() {

    $('.checkbox').click(function (){
        if($(".btn-submit").is(':disabled')){
            $(".btn-submit").removeAttr('disabled');
        } else {
            $(".btn-submit").attr('disabled', 'disabled');
        }
    });

});