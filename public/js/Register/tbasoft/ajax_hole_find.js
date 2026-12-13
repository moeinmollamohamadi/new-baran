$(document).ready(function () {


    ///////////////////////ajax hole find///////////////////////////
    ///bary namyaesh aks dar har darkhast ajax

    $(document).ajaxStart(function () {
        $("#wait").css("display", "block");
        ////bejay wait bara ghesmat badi kar dige ro tag dige iii
    });
    $(document).ajaxComplete(function () {
        $("#wait").css("display", "none");
    });
    //////end namayesh ax

    ////////////////////////-------Method Of Find Hole--------//////////////////


    ////////////////////////ajax shomare sahrayi/////////////////////////////////


    $("#search_sahrayi").click(function () {
        $("#accept_sah").hide();
        $("#hole_reg_box").hide();
        $("#error").hide();


        //
        var shomare_sahrayi = $("#hole_shoamre_sahrati_input").val();
        if (
            shomare_sahrayi.length == 0
            ||
            shomare_sahrayi <= 0
            ||
            !($.isNumeric(shomare_sahrayi))
        ) {
            $('#hole_shoamre_sahrati_input').closest('.form-group').addClass('has-error');
            $("#hole_shoamre_sahrati_error_box").show();
            $("#hole_shoamre_sahrati_error").html("شماره صحرایی باید به طور صحیح وارد شود");
            $("#hole_shoamre_sahrati_input").focus();
        } else {
            $("#hole_shoamre_sahrati_error_box").hide();
            $('#hole_shoamre_sahrati_input').closest('.form-group').addClass('has-success');
            $('#hole_shoamre_sahrati_input').closest('.form-group').removeClass('has-error');


            ///bary bar doom ke click konad bayad error hay ghabli pak shavand
            $("#error").css("visibility", "hidden");
            $("#errorlist").html("");
            /////
            var Method = "shomare";
            var Value = $("#hole_shoamre_sahrati_input").val();
            var Ostan = $("#ostan_id").val();
            var City = $("#city_id").val();
            var token = $('input[name=_token]').val();

            $.ajax({
                type: 'post',
                url: $("#url").attr('data-target'),
                data: {_token: token, Value: Value, Method: Method, Ostan: Ostan, City: City},
                dataType: 'json',
                success: function (data) {
                    $("#error").css("visibility", "hidden");
                    $("#errorlist").html("");
                    $("#res").html("");
                    if (data.length > 0 && data != "چاهی با این شماره صحرایی وجود ندارد" && data != "شماره صحرایی وارد شده معتبر نیست") {
                        if ($("#hole_shoamre_sahrati_input").val().length > 0) {
                            $.each(data, function (key, val) {

                                $("#accept_sah").hide();
                                window.scrollBy(0, 180);
                                $("#panel_res").show();
                                $("#panel_res_show_saved").hide();
                                $("#res").append('<button id="chah_res" type="button" data-dang=' + val.Dang + ' data-hid=' + val.id + ' class="btn btn-success" >'
                                    + String(val.Name) + "/" + " واقع در " +
                                    check_null_ECHO(val.District) +
                                    check_null_ECHO(val.RuralDistrict) +
                                    check_null_ECHO(val.Village) +
                                    '</button>');
                                $("#res").append('&nbsp;');
                            });
                        } else $("#panel_res").hide();
                    } else if (data.length > 0 && data == "چاهی با این شماره صحرایی وجود ندارد") {
                        $("#accept_sah").show();
                        location.href = "#accept_sah";
                        $('#hole_shoamre_sahrati_input').select();
                        $("#panel_res").hide();
                    } else if (data.length > 0 && data == "شماره صحرایی وارد شده معتبر نیست") {
                        $("#accept_sah").hide();
                        $("#panel_res").hide();
                        $("#error").css("visibility", "visible");
                        var allerrors = data;
                        //$("#errorlist").append("<li>" + "شماره صحرایی وارد شده معتبر نیست" + "</li>");
                        window.scrollBy(0, 180);
                        $("#errorlist").append("<li>" + allerrors + "</li>");
                        //majid
                    } else {
                        $("#panel_res").hide();
                        $("#error").css("visibility", "visible");
                        var allerrors = data;
                        window.scrollBy(0, 180);

                        $("#errorlist").append("<li>" + allerrors + "</li>");

                    }
                },
                error: function (xhr, statustext, error) {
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

    ////////////////////////end ajax shomare sahrayi/////////////////////////////

    ////////////////////////////////search_locate////////////////////////////////
    $("#search_locate").click(function () {


        ///bary bar doom ke click konad bayad error hay ghabli pak shavand
        $("#error").css("visibility", "hidden");
        $("#errorlist").html("");
        /////
        var Method = "locate";
        var Value = $("#hole_locate_name_input").val();
        var token = $('input[name=_token]').val();

        $.ajax({
            type: 'post',
            url: $("#url").attr('data-target'),
            data: {_token: token, Value: Value, Method: Method},
            dataType: 'json',
            success: function (data) {
                $("#error").css("visibility", "hidden");
                $("#errorlist").html("");
                $("#res").html("");
                if (data.length > 0 && data != "ایستگاهی برای این بخش و یا روستا ثبت نشده است") {
                    if ($("#hole_locate_name_input").val().length > 0) {
                        $.each(data, function (key, val) {
                            $("#panel_res").show();
                            window.scrollBy(0, 180);
                            $("#res").append('<button id="chah_res" type="button" data-hid=' + val.id + ' class="btn btn-success">'
                                + String(val.hname) + "/" + " واقع در " +
                                check_null_ECHO(val.Bakhsh) +
                                check_null_ECHO(val.dehestan) +
                                check_null_ECHO(val.rosta) +
                                '</button>');
                            $("#res").append('&nbsp;');
                        });
                    } else $("#panel_res").hide();
                } else {
                    $("#panel_res").hide();
                    $("#error").css("visibility", "visible");
                    var allerrors = data;
                    window.scrollBy(0, 180);

                    $("#errorlist").append("<li>" + allerrors + "</li>");

                }
            },
            error: function (xhr, statustext, error) {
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
    /////////////////////////////////END search_locate///////////////////////////

    ///////////////////////////hole_name_input///////////////////////////////////
    $("#hole_name_input").keyup(function () {


        ///bary bar doom ke click konad bayad error hay ghabli pak shavand
        $("#error").css("visibility", "hidden");
        $("#errorlist").html("");
        /////
        var Method = "name";
        var Value = $("#hole_name_input").val();
        var token = $('input[name=_token]').val();

        $.ajax({
            type: 'post',
            url: $("#url").attr('data-target'),
            data: {_token: token, Value: Value, Method: Method},
            dataType: 'json',
            success: function (data) {
                $("#error").css("visibility", "hidden");
                $("#errorlist").html("");

                $("#res").html("");
                if (data.length > 0 && data != "ایستگاهی یافت نشد") {
                    if ($("#hole_name_input").val().length > 0) {
                        $.each(data, function (key, val) {
                            $("#panel_res").show();
                            window.scrollBy(0, 180);
                            $("#res").append('<button id="chah_res" type="button" data-hid=' + val.id + ' class="btn btn-success">' + val.hname + '</button>');
                            $("#res").append('&nbsp;');
                        });
                    } else $("#panel_res").hide();
                } else {
                    $("#panel_res").hide();
                    $("#error").css("visibility", "visible");
                    var allerrors = data;
                    window.scrollBy(0, 180);

                    $("#errorlist").append("<li>" + allerrors + "</li>");

                }
            },
            error: function (xhr, statustext, error) {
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

    //////////////////////////END hole_name_input///////////////////////////////

});

function check_null_ECHO(input) {
    if (input != null) {
        return (" " + String(input))
    } else return " ";
}
