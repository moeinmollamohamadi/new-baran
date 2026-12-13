//////for load page intialaize////////////////////
$('#method_name').prop('checked', true);
$('#hole_name_aria').show();
$('body').css("height", 250);
window.scrollBy(0, 180);
$('#hole_name_input').focus();
/////////End Load///////////////////////////////


/////////click On One Method show hide box of others////////////////////

$("input[name=optradio]").click(function () {


    $("#error").css("visibility", "hidden");
    ;
    $("#errorlist").html("");
    $("#panel_res").hide();

    if ($('#method_name').is(':checked')) {
        $('#hole_name_aria').show();
        $('body').css("height", 250);
        window.scrollBy(0, 180);
        $('#hole_name_input').val("");
        $('#hole_name_input').focus();
    } else {
        $('#hole_name_aria').hide();
    }
    if ($('#method_locate').is(':checked')) {
        $('#hole_locate_name_aria').show();
        $('body').css("height", 250);
        window.scrollBy(0, 180);
        $('#hole_locate_name_input').focus();
    } else {
        $('#hole_locate_name_aria').hide();
    }
    if ($('#method_shoamre_sahrayi').is(':checked')) {
        $('#hole_shoamre_sahrati').show();
        $('body').css("height", 250);
        window.scrollBy(0, 180);
        $('#hole_shoamre_sahrati_input').focus();
    } else {
        $('#hole_shoamre_sahrati').hide();
    }
    if ($('#method_motesadi').is(':checked')) {
        $('#hole_motasadi_name').show();
        $('body').css("height", 250);
        window.scrollBy(0, 180);
        $('#hole_motasadi_name_input').focus();
    } else {
        $('#hole_motasadi_name').hide();
    }
});