/*
 observer  WITH BDatePicker
 */
$("#observer").datepicker({
    changeMonth: true,
    changeYear: true,
    isRTL: true,
    dateFormat: "yy/mm/dd"
});

/*
 timepicker WITH PDatePicker
 */
$("#timepicker").persianDatepicker({
    altField: '#timepickerAltField',
    altFormat: "HH:mm",
    format: "HH:mm",
    onlyTimePicker: true

});

$("span").click(function () {
    $(".datepicker-plot-area").hide();
});