$(document).ready(function () {


    ////////////////////click for Select Hole///////////////////
    ///.click event not working in appaned object must use .on
    $('#res').on('click', "#chah_res", function () {
        var mythis = $(this);
        $('#find_hole').hide();
        $('#selected1').text(mythis.text());
        $('#selected2').text(mythis.text());
        $('#finded_hole').show();
        $('#selected_hole').show();
        $('#hid').val(mythis.data("hid"));
        $('#error').hide();
    });
////////////////////end click for Select Hole///////////////////


    ////////////////////////edit_selected///////////////////
    $("#edit_selected").click(function () {
        $("#finded_hole").hide();
        $('#hid_error_box').hide();
        $("#find_hole").show();
        $("#hole_name_input").focus();

    });
    ////////////////////////end edit_selected///////////////////
});