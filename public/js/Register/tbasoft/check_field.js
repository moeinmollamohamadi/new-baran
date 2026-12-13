$(document).ready(function () {


    ///file uplaod --->change chose file

    ///////////////Fname////////////////////////////////
    $("#Fname").keyup(function () {
        if ($("#Fname").val().length == 0) {
            $('#Fname_fild').removeClass('has-success');
            $('#Fname_fild').removeClass('has-error');
        }
        if ($("#Fname").val().length > 0) {
            $('#Fname_fild').closest('.form-group').removeClass('has-error');
            if (!isArabic($("#Fname").val()) || $("#Fname").val().length < 3) {
                $('#Fname_fild').closest('.form-group').addClass('has-error');
                $("#name_error_box").show();
                $("#name_error").html("نام باید حداقل 3 حرف و فارسی باشد");

                $("#has_error").val("0");

            } else {
                $("#name_error_box").hide();
                $('#Fname_fild').closest('.form-group').addClass('has-success');
                $("#has_error").val("1");
            }

        } else {
            $("#name_error_box").hide();
            $('#Fname_fild').closest('.form-group').removeClass('has-error');
            $("#has_error").val("0");
        }
    });
    ///////////////end Fname/////////////////////////


    ///////////////Lname////////////////////////////////
    $("#Lname").keyup(function () {
        if ($("#Lname").val().length == 0) {
            $('#Lname_fild').removeClass('has-success');
            $('#Lname_fild').removeClass('has-error');
        }
        if ($("#Lname").val().length > 0) {

            $('#Lname_fild').closest('.form-group').removeClass('has-error');

            if (!isArabic($("#Lname").val()) || $("#Lname").val().length < 3) {
                $('#Lname_fild').closest('.form-group').addClass('has-error');
                $("#Lname_error_box").show();
                $("#Lname_error").html("نام خانوادگی باید حداقل 3 حرف و فارسی باشد");
                $("#has_error").val("1");
            } else {
                $('#Lname_fild').closest('.form-group').addClass('has-success');
                $("#Lname_error_box").hide();
                $("#has_error").val("0");
            }

        } else {
            $("#Lname_error_box").hide();
            $('#Lname_fild').closest('.form-group').removeClass('has-error');
            $("#has_error").val("1");
        }
    });
    ///////////////END Fname////////////////////////////////

    //////////////////////////MelliCode//////////////////////////////////
    $('#MelliCode').focusout(function () {
        if ($("#MelliCode").val().length < 10 && $("#MelliCode").val().length != 0) {
            $('#Mellicode_fild').closest('.form-group').addClass('has-error');
            $("#Mellicode_error_box").show();
            $("#Mellicode_error").html("کد ملی باید 10 رقم باشد.");
            $("#MelliCode").focus();
            $("#has_error").val("1");

        }
        if (isValidIranianNationalCode($("#MelliCode").val()) == false && $("#MelliCode").val().length != 0) {
            $('#Mellicode_fild').closest('.form-group').addClass('has-error');
            $("#Mellicode_error_box").show();
            $("#Mellicode_error").html("کد ملی وارد شده معتبر نیست.");
            $("#MelliCode").focus();
            $("#has_error").val("1");
        }

    });
    $('#MelliCode').keyup(function () {
        if ($("#MelliCode").val().length == 0) {
            $("#Mellicode_error_box").hide();
            $('#Mellicode_fild').closest('.form-group').removeClass('has-error');
            $('#Mellicode_fild').closest('.form-group').removeClass('has-success');
        }
        if ($("#MelliCode").val().length == 10) {
            if (isValidIranianNationalCode($("#MelliCode").val()) == false) {
                $('#Mellicode_fild').closest('.form-group').addClass('has-error');
                $("#Mellicode_error_box").show();
                $("#Mellicode_error").html("کد ملی وارد شده معتبر نیست.");
                $("#has_error").val("1");
            } else {
                $("#Mellicode_error_box").hide();
                $('#Mellicode_fild').closest('.form-group').removeClass('has-error');
                $('#Mellicode_fild').closest('.form-group').addClass('has-success');
                $("#Mobile1").focus();
                $("#has_error").val("0");
            }
        } else {
            $("#Mellicode_error_box").hide();
            $('#Mellicode_fild').closest('.form-group').removeClass('has-error');
            $('#Mellicode_fild').closest('.form-group').removeClass('has-success');
        }
    });


    /////////////////////////END MelliCode//////////////////////////////


    ////////////////////////////////Phone//////////////////////////////////
    $('#Phone').focusout(function () {
        if ($(this).val().length < 8 && $(this).val().length != 0) {
            $('#Phone_fild').closest('.form-group').addClass('has-error');
            $("#Phone_error_box").show();
            $("#Phone_error").html("شماره تلفن وارد شده صحیح نمی باشد");
            $("#Phone").focus();
            $("#has_error").val("1");
        }
    });
    $('#Phone').keyup(function () {
        if ($('#Phone').val().length == 8) {
            $("#Phone_error_box").hide();
            $('#Phone_fild').closest('.form-group').removeClass('has-error');
            $('#Phone_fild').closest('.form-group').addClass('has-success');
            $('#CodePhone').focus();
            $("#has_error").val("0");
        } else {
            $("#Phone_error_box").hide();
            $('#Phone_fild').closest('.form-group').removeClass('has-error');
            $('#Phone_fild').closest('.form-group').removeClass('has-success');
        }
    });

/////////////////////////END Phone//////////////////////////////

    //////////////////////CodePhone//////////////////////////////

    $('#CodePhone').focusout(function () {
        if ($(this).val().length < 3 && $(this).val().length != 0) {
            $('#Code_fild').closest('.form-group').addClass('has-error');
            $("#Code_error_box").show();
            $("#Code_error").html("کد تلفن صحیح نمی باشد.");
            $("#CodePhone").focus();
            $("#has_error").val("1");
        } else if (!phonecode($(this).val()) && $(this).val().length != 0) {
            $('#Code_fild').closest('.form-group').addClass('has-error');
            $("#Code_error_box").show();
            $("#Code_error").html("کد تلفن صحیح نمی باشد.");
            $("#CodePhone").focus();
            $("#has_error").val("1");
        }
    });
    $('#CodePhone').keyup(function () {
        if ($(this).val().length == 3 && phonecode($(this).val())) {
            $("#Code_error_box").hide();
            $('#Code_fild').closest('.form-group').removeClass('has-error');
            $('#Code_fild').closest('.form-group').addClass('has-success');
            $("#Mobile1").focus();
            $("#has_error").val("0");
        } else if (!phonecode($(this).val()) && $(this).val().length != 0) {
            $('#Code_fild').closest('.form-group').addClass('has-error');
            $("#Code_error_box").show();
            $("#Code_error").html("کد تلفن صحیح نمی باشد.");
            $("#CodePhone").focus();
            $("#has_error").val("1");
        } else {
            $("#Code_error_box").hide();
            $('#Code_fild').closest('.form-group').removeClass('has-error');
            $('#Code_fild').closest('.form-group').removeClass('has-success');
            if ($(this).val().length != 0)
                $("#Mobile1").focus();
            $("#has_error").val("0");

        }
    });

    //////////////////////end CodePhone//////////////////////////////

    ///////////////////////////Mobile1///////////////////////////
    $('#Mobile1').focusout(function () {
        if ($(this).val().length < 11 && $(this).val().length != 0) {
            $('#Mobile1_fild').closest('.form-group').addClass('has-error');
            $("#Mobile1_error_box").show();
            $("#Mobile1_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#Mobile1").focus();
            $("#has_error").val("1");
        } else if (!Mobile_Check($(this).val()) && $(this).val().length != 0) {
            $('#Mobile1_fild').closest('.form-group').addClass('has-error');
            $("#Mobile1_error_box").show();
            $("#Mobile1_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#Mobile1").focus();
            $("#has_error").val("1");

        }
    });
    $('#Mobile1').keyup(function () {
        if ($(this).val().length == 11 && Mobile_Check($(this).val())) {
            $("#Mobile1_error_box").hide();
            $('#Mobile1_fild').closest('.form-group').removeClass('has-error');
            $('#Mobile1_fild').closest('.form-group').addClass('has-success');
            $("#Habbeh").focus();
            $("#has_error").val("0");
        } else if (!Mobile_Check($(this).val()) && $(this).val().length != 0) {
            $('#Mobile1_fild').closest('.form-group').addClass('has-error');
            $("#Mobile1_error_box").show();
            $("#Mobile1_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#Mobile1").focus();
            $("#has_error").val("1");
        } else {
            $("#Mobile1_error_box").hide();
            $('#Mobile1_fild').closest('.form-group').removeClass('has-error');
            $('#Mobile1_fild').closest('.form-group').removeClass('has-success');
            if ($(this).val().length != 0)
                $("#Mobile2").focus();
            $("#has_error").val("0");

        }
    });
    //////////////////////////end mobile1////////////////////////


    ///////////////////////////Mobile2///////////////////////////

    $('#Mobile2').focusout(function () {
        if ($(this).val().length < 11 && $(this).val().length != 0) {
            $('#Mobile2_fild').closest('.form-group').addClass('has-error');
            $("#Mobile2_error_box").show();
            $("#Mobile2_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#Mobile2").focus();
        } else if (!Mobile_Check($(this).val()) && $(this).val().length != 0) {
            $('#Mobile2_fild').closest('.form-group').addClass('has-error');
            $("#Mobile2_error_box").show();
            $("#Mobile2_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#Mobile2").focus();

        }
    });
    $('#Mobile2').keyup(function () {
        if ($(this).val().length == 11 && Mobile_Check($(this).val())) {
            $("#Mobile2_error_box").hide();
            $('#Mobile2_fild').closest('.form-group').removeClass('has-error');
            $('#Mobile2_fild').closest('.form-group').addClass('has-success');
            $("#ADD").focus();
        } else if (!Mobile_Check($(this).val()) && $(this).val().length != 0) {
            $('#Mobile2_fild').closest('.form-group').addClass('has-error');
            $("#Mobile2_error_box").show();
            $("#Mobile2_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#Mobile2").focus();
        } else {
            $("#Mobile2_error_box").hide();
            $('#Mobile2_fild').closest('.form-group').removeClass('has-error');
            $('#Mobile2_fild').closest('.form-group').removeClass('has-success');
            if ($(this).val().length != 0)
                $("#ADD").focus();

        }
    });

    //////////////////////////end mobile2////////////////////////


    //////////////////////CodePosti//////////////////////////////

    $('#ZIP').focusout(function () {
        if ($(this).val().length < 10 && $(this).val().length != 0) {
            $('#ZIP').closest('.form-group').addClass('has-error');
            $("#ZIP_error_box").show();
            $("#ZIP_error").html("کد پستی صحیح نمی باشد.");
            $("#ZIP").focus();
        } else if (!Postal_code_check($(this).val()) && $(this).val().length != 0) {
            $('#ZIP').closest('.form-group').addClass('has-error');
            $("#ZIP_error_box").show();
            $("#ZIP_error").html("کد پستی صحیح نمی باشد.");
            $("#ZIP").focus();

        }
    });
    $('#ZIP').keyup(function () {
        if ($(this).val().length == 10 && Postal_code_check($(this).val())) {
            $("#ZIP_error_box").hide();
            $('#ZIP').closest('.form-group').removeClass('has-error');
            $('#ZIP').closest('.form-group').addClass('has-success');
            $("#Habbeh").focus();
        } else if (Postal_code_check($(this).val()) && $(this).val().length != 0) {
            $('#ZIP').closest('.form-group').addClass('has-error');
            $("#ZIP_error_box").show();
            $("#ZIP_error").html("کد پستی صحیح نمی باشد.");
            $("#ZIP").focus();
        } else {
            $("#ZIP_error_box").hide();
            $('#ZIP').closest('.form-group').removeClass('has-error');
            $('#ZIP').closest('.form-group').removeClass('has-success');
            if ($(this).val().length != 0)
                $("#Habbeh").focus();

        }
    });

    //////////////////////end CodePosti//////////////////////////////


    ///////////////////////habbeh////////////////////////////////
    $('#Habbeh').keyup(function () {
        if ($.isNumeric($('#Habbeh').val()) && $('#Habbeh').val().length > 0) {
            $("#Habbeh_error_box").hide();
            $('#Habbeh').closest('.form-group').removeClass('has-error');
            $('#Habbeh').closest('.form-group').addClass('has-success');
        } else {
            if ($('#Habbeh').val().length > 0) {
                $('#Habbeh').closest('.form-group').addClass('has-error');
                $("#Habbeh_error_box").show();
                $("#Habbeh_error").html("مقدار حبه مورد تملک وارد نشده یا نادرست وارد شده است");
                $("#Habbeh").focus();
            } else {
                $("#Habbeh_error_box").hide();
                $('#Habbeh').closest('.form-group').removeClass('has-error');
                $('#Habbeh').closest('.form-group').removeClass('has-success');

            }
        }
    });

    ///////////////////////priod////////////////////////////////
    $('#priod').keyup(function () {
        if ($.isNumeric($('#priod').val()) && $('#priod').val().length > 0 && $('#priod').val() <= 365 && $('#priod').val() > 0) {
            if (chekcPeriod($('#priod').val(), $('#chah_res').data('dang'))) {
                $("#priod_error_box").hide();
                $('#priod').closest('.form-group').removeClass('has-error');
                $('#priod').closest('.form-group').addClass('has-success');
            } else {
                $('#priod').closest('.form-group').addClass('has-error');
                $("#priod_error_box").show();
                $("#priod_error").html("دوره آبیاری باید ضریبی از دنگ باشد");
                $("#priod").focus();
            }
            //console.log($('#priod').val(),$('#Habbeh').val());
            /*$("#priod_error_box").hide();
            $('#priod').closest('.form-group').removeClass('has-error');
            $('#priod').closest('.form-group').addClass('has-success');*/
        } else {
            if ($('#priod').val().length > 0) {
                $('#priod').closest('.form-group').addClass('has-error');
                $("#priod_error_box").show();
                $("#priod_error").html("دوره آبیاری باید به روز و کمتر از 365 روز باشد");
                $("#priod").focus();
            } else {
                $("#priod_error_box").hide();
                $('#priod').closest('.form-group').removeClass('has-error');
                $('#priod').closest('.form-group').removeClass('has-success');

            }
        }
    });

    chekcPeriod = function (period, dong) {
        var result = period % dong;
        if (result === 0)
            return true;
        else
            return false;
    };
    ///1([3-9])([0-9])([0-9])\/(0[1-9]|1[0-2])\/(0[1-9]|1[0-9]|2[0-9]|3[0-1])$  07/31 mojaz ast!!

    ///1([3-9])([0-9])([0-9])\/((0[1-6])\/(0[1-9]|1[0-9]|2[0-9]|3[0-1])|(0[7-9]|1[0-2])\/(0[1-9]|1[0-9]|2[0-9]|30))$
    ///////////////////////DATE AB BADI////////////////////////////////
    $('#observer').change(function () {
        if (/1([3-9])([0-9])([0-9])\/((0[1-6])\/(0[1-9]|1[0-9]|2[0-9]|3[0-1])|(0[7-9]|1[0-2])\/(0[1-9]|1[0-9]|2[0-9]|30))$/.test($('#observer').val())) {
            $("#observer_error_box").hide();
            $('#observer').closest('.form-group').removeClass('has-error');
            $('#observer').closest('.form-group').addClass('has-success');
        } else {
            if ($('#observer').val().length > 0) {

                $('#observer').closest('.form-group').addClass('has-error');
                $("#observer_error_box").show();
                $("#observer_error").html("تاریخ آبیاری بعدی نامعتبر است.");
                $("#observer").focus();
            } else {
                $("#observer_error_box").hide();
                $('#observer').closest('.form-group').removeClass('has-error');
                $('#observer').closest('.form-group').removeClass('has-success');

            }
        }
    });


////////////////////////////////time picker

///////////////////////DATE AB BADI////////////////////////////////
    $('#timepicker').change(function () {
        if (/(0[0-9]|1[0-9]|2[0-3]):([0-5][0-9])$/.test($('#timepicker').val())) {
            $("#timepicker_error_box").hide();
            $('#timepicker').closest('.form-group').removeClass('has-error');
            $('#timepicker').closest('.form-group').addClass('has-success');
        } else {
            if ($('#timepicker').val().length > 0) {

                $('#timepicker').closest('.form-group').addClass('has-error');
                $("#timepicker_error_box").show();
                $("#timepicker_error").html("ساعت آبیاری بعدی نامعتبر است.");
                $("#timepicker").focus();
            } else {
                $("#timepicker_error_box").hide();
                $('#timepicker').closest('.form-group').removeClass('has-error');
                $('#timepicker').closest('.form-group').removeClass('has-success');

            }
        }
    });


/////////////zarar
    $('#zarar').keyup(function () {
        if ($.isNumeric($('#zarar').val()) && $('#zarar').val().length > 0) {
            $("#zarar_error_box").hide();
            $('#zarar').closest('.form-group').removeClass('has-error');
            $('#zarar').closest('.form-group').addClass('has-success');
        } else {
            if ($('#zarar').val().length > 0) {

                $('#zarar').closest('.form-group').addClass('has-error');
                $("#zarar_error_box").show();
                $("#zarar_error").html("میزان ضرر بود را عددی کمتر از 10 ساعت است را وارد کنید مثلا 0.5 ساعت");
                $("#zarar").focus();
            } else {
                $("#zarar_error_box").hide();
                $('#zarar').closest('.form-group').removeClass('has-error');
                $('#zarar').closest('.form-group').removeClass('has-success');

            }
        }
    });

});
