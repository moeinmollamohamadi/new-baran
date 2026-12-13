/////////if accept old insert
$("#Accept").click(function () {
    /////////update count accept
    var token = $('input[name=_token]').val();
    var hid = $("#hid").val();

    $.ajax({
        type: 'post',
        url: $("#addcounthole").attr('data-target'),
        data: {
            _token: token,
            hid: hid
        },
        dataType: 'json',
        success: function (data) {

            if (can_go_step2()) {
                $("#finded_hole").hide();
                $("#find_hole").hide();
                $("#hole_reg_box").hide();
                $("#selected1").text($("#Name_saved").text().split(':')[1]);
                ///focus after show in jquery Must oVer load show (by tbasoft)
                $("#fieldset_step2").show(function () {
                    $("#Fname").addClass("focus");
                    $("#Fname").focus();
                });

                $("#step1").prop("disabled", true);
                $("#finish_step1").show();

                $("#step2").attr('class', 'btn btn-primary btn-block');
                $("#step2").prop("disabled", false);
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


});

/////////////if click edit