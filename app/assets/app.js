/*
 * Welcome to your app's main JavaScript file!
 *
 * We recommend including the built version of this JavaScript file
 * (and its CSS file) in your base layout (base.html.twig).
 */

// any CSS you import will output into a single css file (app.css in this case)
import './styles/global.scss';

// start the Stimulus application
import './bootstrap';

// import CSS for https://fontawesome.com/ use for cookie consent popup
import './styles/all.css';

// import custom CSS at the end to override bootstrap css
import './styles/app.css';

// ABOVE AUTO GENERATED

const $ = require('jquery');
// this "modifies" the jquery module: adding behavior to it
// the bootstrap module doesn't export/return anything
require('bootstrap');

// Import to use datepicker
require('bootstrap-datepicker');

// css datepicker
require('bootstrap-datepicker/dist/css/bootstrap-datepicker3.css');

// or you can include specific pieces
// require('bootstrap/js/dist/tooltip');
// require('bootstrap/js/dist/popover');

$(document).ready(function() {
    $('[data-toggle="popover"]').popover();
    $('[data-toggle="tooltip"]').tooltip();
});
