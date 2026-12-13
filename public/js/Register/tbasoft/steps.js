$(document).ready(function () {

    /////STEP 2
    $("#goto_step2").click(function () {
        if (can_go_step2()) {
            $("#finded_hole").hide();
            ///focus after show in jquery Must oVer laod show (by tbasoft)
            $("#fieldset_step2").show(function () {
                $("#Fname").addClass("focus");
                $("#Fname").focus();
            });

            $("#step1").prop("disabled", true);
            $("#finish_step1").show();

            $("#step2").attr('class', 'btn btn-primary btn-block');
            $("#step2").prop("disabled", false);
        } else {
            $("#hid_error_box").show();
            $("#hid_error").html("ایستگاه انتخاب نشده است.");

        }

    });

    /////STEP 3


    $("#edit_mobile").click(function () {
        $("#finded_hole").hide();
        $("#fieldset_step1").hide();
        $("#fieldset_step3").hide();
        $("#fieldset_step2").show();
        $("#Mobile1").focus();
        $("#Mobile1").select();

    });

});