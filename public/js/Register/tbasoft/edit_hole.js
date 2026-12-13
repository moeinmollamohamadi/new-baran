$("#Edit").click(function () {
    $("#accept_sah").hide();
    $("#panel_res_show_saved").hide();
    $("#panel_res").hide();
    $("#hole_reg_box").hide();


    $("#hname").val($("#Name_saved").text().split(':')[1]);
    $("#Dong").val($("#Dang_saved").text().split(':')[1]);
    $("#Rosta").val($("#Village_saved").text().split(':')[1]);
    $("#Lname_motesadi").val($("#Motesadi_saved").text().split(':')[1]);
    $("#mobile_motesadi").val($("#Mobile_saved").text().split(':')[1]);

    $("#hole_reg_box").show();
    $("#savehole").hide();
    $("#edithole").show();


});

///save edit

$("#edithole").click(function () {

    var token = $('input[name=_token]').val();
    var hname = $("#hname").val();
    var Dong = $("#Dong").val();
    var Rosta = $("#Rosta").val();
    var Motesadi_Lname = $("#Lname_motesadi").val();
    var Mobile_Motesadi = $("#mobile_motesadi").val();
    var ostan = $("#ostan_id").val();
    var city = $("#city_id").val();
    var hid = $("#hid").val();


    if (check_validate_hole() == true) {
        $("#edithole").prop('disabled', true);
        $("#edithole").text("لطفا صبر کنید ...");
        $.ajax({
            type: 'post',
            url: $("#holeedit").attr('data-target'),
            data: {
                _token: token,
                hname: hname,
                dong: Dong,
                Rosta: Rosta,
                Motesadi_Lname: Motesadi_Lname,
                Mobile_Motesadi: Mobile_Motesadi,
                ostan: ostan,
                city: city,
                hid: hid
            },
            dataType: 'json',
            success: function (data) {

                //data=$.parseJSON(data);

                if (data != 'عدم ورود صحیح اطلاعات') {


                    $("#hid").val(data);

                    if (can_go_step2()) {
                        $("#finded_hole").hide();
                        $("#find_hole").hide();
                        $("#hole_reg_box").hide();
                        $("#selected1").text($("#Name_saved").text().split(':')[1]);
                        ///focus after show in jquery Must oVer laod show (by tbasoft)
                        $("#fieldset_step2").show(function () {
                            $("#Fname").addClass("focus");
                            $("#Fname").focus();
                        });

                        $("#step1").prop("disabled", true);
                        $("#finish_step1").show();

                        $("#step2").attr('class', 'btn btn-primary btn-block');
                        $("#step2").prop("disabled", false);
                    }

                } else {

                    $("#error_insert").css("visibility", "visible");
                    $("#errorlist_insert").html("");
                    $("#errorlist_insert").append("<li>" + "اطلاعات نا معتبر" + "</li>");


                }


            },
            error: function (xhr, statustext, error) {
                $("#fieldset_step3_er").show();
                ///pak kardan error hay ghabli
                $("#error").css("visibility", "visible");
                $("#errorlist").html("");
                if (xhr.status == 404) {
                    $("#errorlist").append("<li>" + "صفحه پیدا نشد" + "</li>");
                } else if (xhr.status == 408) {
                    $("#errorlist").append("<li>" + "زمان منقظی شد مجددا تلاش کنید" + "</li>");
                } else if (xhr.status == 500) {
                    $("#errorlist").append("<li>" + "خطای داخلی سرور لطفا دقایقی دیگر امتحان کنید و در صورت خطای مجدد با مدیر سیستم تماس بگیرید" + "</li>");
                } else if (xhr.status == 422) {
                    var allerrors = xhr.responseJSON;
                    $.each(allerrors, function (index, value) {
                        $("#errorlist").append("<li>" + value + "</li>");
                    });

                }


            }


        });
    }

});