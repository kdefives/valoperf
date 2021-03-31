import ClipboardJS from "clipboard";

const $ = require('jquery');

$( document ).ready(function() {

    // Activate clipboard button feature
    const clipboard = new ClipboardJS('.btn');

    // Display tooltip onClick
    clipboard.on('success', function() {
        $('#btn-clipboard-copy-link').tooltip('show');
    });
});