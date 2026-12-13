$('#fieldset_step2').hide();
$('#fieldset_step3').hide();
$("#method_shoamre_sahrayi").prop("checked", true)
$('#hole_shoamre_sahrati_input').select();

///for enter
$('#hole_shoamre_sahrati_input').keypress(function (event) {
    if (event.keyCode == 13) {
        $('#search_sahrayi').click();
    }
});


var url = $("#url_login").val();

$('#lgnpln').click(function () {
    window.location = url;
});
$('#regnew').click(function () {
    window.location = "/register"
});