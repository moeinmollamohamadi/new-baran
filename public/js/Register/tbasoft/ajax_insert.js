$(document).ready(function () {


    $("#goto_step3").click(function () {
        var token = $('input[name=_token]').val();
        var Fname = $("#Fname").val();
        var Lname = $("#Lname").val();
        var CMELLI = $("#MelliCode").val();
        var File = $("#NafagheAdd").val();
        var Mobile1 = $("#Mobile1").val();
        var Mobile2 = $("#Mobile2").val();
        var WorkerName = $("#WorkerName").val();
        var Priod = $("#priod").val();
        var Time_Next = $("#timepicker").val();
        var Date_Next = $("#observer").val();
        var sex = $("#sel6").val();
        var hid = $("#hid").val();
        var zarar = $("#zarar").val();

        var Habbeh = parseInt($("#HabbehIntInput").val()) + parseFloat($("#HabbehFloatInput").val());
        var priod = $("#priod").val();
        var observer = $("#observer").val();
        var timepicker = $("#timepicker").val();
        var resid = Math.floor(Math.random() * 9000) + 1000;
        var masahat = $("#masahat").val();
        var type = $("#type_masahat").val();
        //var Phone= $("#Phone").val();
        //var CodePhone= $("#CodePhone").val();
        //var Mobile2= $("#Mobile2").val();
        //var ADD= $("#ADD").val();
        //var ZIP= $("#ZIP").val();
        //var shoghl=$("#shoghl").val();

        if (check_validate() == true) {
            $("#goto_step3").prop('disabled', true);
            $("#goto_step3").text("لطفا صبر کنید ...");
            $.ajax({
                type: 'post',
                url: $("#register").attr('data-target'),
                data: {
                    _token: token,
                    Fname: Fname,
                    Lname: Lname,
                    Mobile1: Mobile1,
                    Mobile2: Mobile2,
                    WorkerNFLname: WorkerName,
                    MelliCode: CMELLI,
                    sex: sex,
                    zarar: zarar,
                    hid: hid,
                    Habbeh: Habbeh,
                    priod: priod,
                    observer: observer,
                    timepicker: timepicker,
                    FileAdd: File,
                    resid: resid,
                    masahat: masahat,
                    type: type
                },
                dataType: 'json',
                success: function (data) {

                    //data=$.parseJSON(data);

                    $("#finded_hole").hide();
                    $("#fieldset_step2").hide();
                    $("#mob_sel").html($("#Mobile1").val());
                    $("#step1").prop("disabled", true);
                    $("#step2").prop("disabled", true);
                    $("#finish_step1").show();
                    $("#finish_step2").show();
                    $("#step3").attr('class', 'btn btn-primary btn-block');
                    $("#step3").prop("disabled", false);
                    $("#finish_step3").show();
                    var oid;
                    var Last4Mobile;

                    $.each(data, function (index, element) {
                        if (index == 'CodeMelli') {
                            $("#m_print").html(element);
                        }
                        if (index == 'name') $("#name_print").html(element);
                        if (index == 'lname') $("#lname_print").html(element);
                        if (index == 'hname') $("#hname_print").html(element);
                        if (index == 'dang') $("#dang_print").html(element);
                        if (index == 'Mobile1') {
                            Last4Mobile = element;
                        }
                        if (index == 'Mobile_Full') {
                            $("#link").val(element);
                        }
                        if (index == 'OwnerId') oid = element;
                        if (index == 'ShomarSahrayi') $("#ShomarSahrayi_Print").html('6037' + element + Last4Mobile + oid);
                        if (index == 'habbeh') $("#habbeh_print").html(element);
                        if (index == 'district') $("#rosta_print").html(element);
                        if (index == 'ozvbode') {
                            if (element == 1)
                                $("#ozvbode").show();
                        }
                        if (index == 'resid') {
                            $("#resid_print").html(element);
                            new QRCode(document.getElementById("qrcode"), {
                                text: element + ':' + oid,
                                width: 64,
                                height: 64
                            });
                            //  $('#qrcode')
                            //.qrcode({width: 64,height: 64,text: element});
                        }
                    });


                    $("#fieldset_step3").show();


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


});


