const $ = require('jquery');

$( document ).ready( function() {

    // Constant of number of days
    const C_ONEWEEK = 6;
    const C_ONEMONTH = 30;
    const C_THREEMONTH = 89;

    // All date constant
    const C_ALL = new Date(2020, 0o0, 0o1, 0, 0, 0, 0);
    // Today's date constant
    const C_TODAY = new Date();

    // Color code constant
    const C_WHITE = "#fff";
    const C_BLACK = "#000000";

    // Retrieve the chosen language
    var lang = document.getElementsByTagName("html")[0].getAttribute("lang");

    var jsDatepicker = $('.js-datepicker');
    // French version datepicker
    if(lang === "fr")
    {
        $.fn.datepicker.dates['fr'] = {
            days: ["Dimanche", "Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi", "Samedi"],
            daysShort: ["Dim.", "Lun.", "Mar.", "Mer.", "Jeu.", "Ven.", "Sam."],
            daysMin: ["Di", "Lu", "Ma", "Me", "Je", "Ve", "Sa"],
            months: ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin", "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"],
            monthsShort: ["janv.", "Févr.", "Mars", "Avril", "Mai", "Juin", "Juil.", "Août", "Sept.", "Oct.", "Nov.", "Déc."],
            today: "Aujourd'hui",
            monthsTitle: "Mois",
            clear: "Effacer"
        };

        jsDatepicker.datepicker({
            language: 'fr',
            todayHighlight: true,
            autoclose: true,
            format: "dd/mm/yyyy",
            orientation: "bottom",
            weekStart: 1
		});
    }
    // English version datepicker
    else
    {
        jsDatepicker.datepicker({
            todayHighlight: true,
            autoclose: true,
            format: "dd/mm/yyyy",
            orientation: "bottom"
        });
    }

    // Do JQuery selection one time in var for performance optimizations
    var jsDatepickerStartDate = $('#startDateId');
    var jsDatepickerEndDate = $('#endDateId');
    var oneWeekIdButton = $('#oneWeekId');
    var oneMonthIdButton = $('#oneMonthId');
    var threeMonthIdButton = $('#threeMonthId');
    var allIdButton = $('#allId');

    // Click on the "one week" button : start/end dates change
    $('#btn-oneWeekId').on('click', function ()
    {
        var newStartDate = new Date(C_TODAY);
        newStartDate.setDate(newStartDate.getDate() - C_ONEWEEK);
        jsDatepickerStartDate.datepicker("setDate", newStartDate);
        jsDatepickerEndDate.datepicker("setDate", C_TODAY);

        oneWeekIdButton.css("border-color", C_WHITE);
        oneMonthIdButton.css("border-color", C_BLACK);
        threeMonthIdButton.css("border-color", C_BLACK);
        allIdButton.css("border-color", C_BLACK);
    });

    // Click on the "one month" button : start/end dates change
    $('#btn-oneMonthId').on('click', function ()
    {
        var newStartDate = new Date(C_TODAY);
        newStartDate.setDate(newStartDate.getDate() - C_ONEMONTH);
        jsDatepickerStartDate.datepicker("setDate", newStartDate);
        jsDatepickerEndDate.datepicker("setDate", C_TODAY);

        oneMonthIdButton.css("border-color", C_WHITE);
        oneWeekIdButton.css("border-color", C_BLACK);
        threeMonthIdButton.css("border-color", C_BLACK);
        allIdButton.css("border-color", C_BLACK);
    });

    // Click on the "three months" button : start/end dates change
    $('#btn-threeMonthId').on('click', function ()
    {
        var newStartDate = new Date(C_TODAY);
        newStartDate.setDate(newStartDate.getDate() - C_THREEMONTH);
        jsDatepickerStartDate.datepicker("setDate", newStartDate);
        jsDatepickerEndDate.datepicker("setDate", C_TODAY);

        threeMonthIdButton.css("border-color", C_WHITE);
        oneMonthIdButton.css("border-color", C_BLACK);
        oneWeekIdButton.css("border-color", C_BLACK);
        allIdButton.css("border-color", C_BLACK);
    });

    // Click on the "all" button : start/end dates change
    $('#btn-allId').on('click', function ()
    {
        jsDatepickerStartDate.datepicker("setDate", C_ALL);
        jsDatepickerEndDate.datepicker("setDate", C_TODAY);

        allIdButton.css("border-color", C_WHITE);
        threeMonthIdButton.css("border-color", C_BLACK);
        oneMonthIdButton.css("border-color", C_BLACK);
        oneWeekIdButton.css("border-color", C_BLACK);
    });

    $('#startDateId, #endDateId').datepicker().on('changeDate', function () {
        allIdButton.css("border-color", C_BLACK);
        threeMonthIdButton.css("border-color", C_BLACK);
        oneMonthIdButton.css("border-color", C_BLACK);
        oneWeekIdButton.css("border-color", C_BLACK);
    });

    var start = jsDatepickerStartDate.datepicker("getDate");
    var end = jsDatepickerEndDate.datepicker("getDate");
    // Update css border color button (1week, 1month...) when the page refreshes
    initUpdatedBorderColor(start, end);

    // Update css border color for button 1week, 1month... when the page refreshed
    function initUpdatedBorderColor(startDate, endDate)
    {
        var diffDays = 0;
        var diffTimes = 0;

        oneWeekIdButton.css("border-color", C_BLACK);
        oneMonthIdButton.css("border-color", C_BLACK);
        threeMonthIdButton.css("border-color", C_BLACK);
        allIdButton.css("border-color", C_BLACK);

        if(endDate.getDate() === C_TODAY.getDate() && endDate.getMonth() === C_TODAY.getMonth() && endDate.getFullYear() === C_TODAY.getFullYear()) {
            if (startDate.getTimezoneOffset() === endDate.getTimezoneOffset()) {
                diffTimes = endDate.getTime() - startDate.getTime();
            } else {
                diffTimes = (endDate.getTime() - (60000 * startDate.getTimezoneOffset())) - startDate.getTime();
            }
            diffDays = diffTimes / (1000 * 3600 * 24);
        }

        if(diffDays === C_ONEWEEK) {
            oneWeekIdButton.css("border-color", C_WHITE);
        } else if(diffDays === C_ONEMONTH) {
            oneMonthIdButton.css("border-color", C_WHITE);
        } else if(diffDays === C_THREEMONTH) {
            threeMonthIdButton.css("border-color", C_WHITE);
        } else if(startDate <= C_ALL && endDate.getDate() >= C_TODAY.getDate() && endDate.getMonth() === C_TODAY.getMonth() && endDate.getFullYear() === C_TODAY.getFullYear()) {
            allIdButton.css("border-color", C_WHITE);
        }
    }
});


