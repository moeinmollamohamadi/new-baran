$("#reghole").click(function () {

    $("#accept_sah").hide();
    $("#panel_res_show_saved").hide();


    ///focus after show in jquery Must oVer laod show (by tbasoft)
    $("#hole_reg_box").show(function () {
        $("#hname").addClass("focus");
        $("#hname").focus();
    });

    /*  $("#step1").prop("disabled", true);
      $("#finish_step1").show();

      $("#step2").attr('class', 'btn btn-primary btn-block');
      $("#step2").prop("disabled", false);*/


});