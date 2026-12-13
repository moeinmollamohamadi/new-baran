$('select').select2({
    language: "fa",
    dir: "rtl"
});


city("34");
$("#city_id").val("8");
$("#select2-chosen-4").html("رفسنجان");
$("#ostan_id").change(function () {
    $("#select2-chosen-4").html("لطفا شهر خود را انتخاب کنيد");
});

