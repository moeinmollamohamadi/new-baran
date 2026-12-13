$(document).ready(function () {


    ///file uplaod --->change chose file

    ///////////////hname////////////////////////////////
    $("#hname").keyup(function () {
        if ($("#hname").val().length == 0) {
            $('#hname_fild').removeClass('has-success');
            $('#hname_fild').removeClass('has-error');
        }
        if ($("#hname").val().length > 0) {
            $('#hname_fild').closest('.form-group').removeClass('has-error');
            if (!isArabic($("#hname").val()) || $("#hname").val().length < 3) {
                $('#hname_fild').closest('.form-group').addClass('has-error');
                $("#hname_error_box").show();
                $("#hname_error").html("نام باید حداقل 3 حرف و فارسی باشد");

            } else {
                $("#hname_error_box").hide();
                $('#hname_fild').closest('.form-group').addClass('has-success');
                $("#has_error").val("1");
            }

        } else {
            $("#hname_error_box").hide();
            $('#hname_fild').closest('.form-group').removeClass('has-error');
        }
    });
    ///////////////end hname/////////////////////////


    ///////////////////////Dong////////////////////////////////
    $('#Dong').keyup(function () {
        if ($.isNumeric($('#Dong').val()) && $('#Dong').val().length > 0) {
            $("#Dong_error_box").hide();
            $('#Dong').closest('.form-group').removeClass('has-error');
            $('#Dong').closest('.form-group').addClass('has-success');
        } else {
            if ($('#Dong').val().length > 0) {
                $('#Dong').closest('.form-group').addClass('has-error');
                $("#Dong_error_box").show();
                $("#Dong_error").html("مقدار دانگ چاه به درستی وارد نشده است");
                $("#Dong").focus();
            } else {
                $("#Dong_error_box").hide();
                $('#Dong').closest('.form-group').removeClass('has-error');
                $('#Dong').closest('.form-group').removeClass('has-success');

            }
        }
    });


    ///////////////Rosta////////////////////////////////
    $("#Rosta").keyup(function () {
        if ($("#Rosta").val().length == 0) {
            $('#Rosta_fild').removeClass('has-success');
            $('#Rosta_fild').removeClass('has-error');
        }
        if ($("#Rosta").val().length > 0) {

            $('#Rosta_fild').closest('.form-group').removeClass('has-error');

            if (!isArabic($("#Rosta").val()) || $("#Rosta").val().length < 3) {
                $('#Rosta_fild').closest('.form-group').addClass('has-error');
                $("#Rosta_error_box").show();
                $("#Rosta_error").html("نام روستا به درستی وارد نشده است");
                $("#has_error").val("1");
            } else {
                $('#Rosta_fild').closest('.form-group').addClass('has-success');
                $("#Rosta_error_box").hide();
                $("#has_error").val("0");
            }

        } else {
            $("#Rosta_error_box").hide();
            $('#Rosta_fild').closest('.form-group').removeClass('has-error');
            $("#has_error").val("1");
        }
    });
    ///////////////END Rosta////////////////////////////////


    //////////////////////Lname_motesadi////////////////////////////////
    $("#Lname_motesadi").keyup(function () {
        if ($("#Lname_motesadi").val().length == 0) {
            $('#Lname_motesadi_fild').removeClass('has-success');
            $('#Lname_motesadi_fild').removeClass('has-error');
        }
        if ($("#Lname_motesadi").val().length > 0) {

            $('#Lname_motesadi_fild').closest('.form-group').removeClass('has-error');

            if (!isArabic($("#Lname_motesadi").val()) || $("#Lname_motesadi").val().length < 3) {
                $('#Lname_motesadi_fild').closest('.form-group').addClass('has-error');
                $("#Lname_motesadi_error_box").show();
                $("#Lname_motesadi_error").html("نام خانوادگی باید حداقل 3 حرف و فارسی باشد");
                $("#has_error").val("1");
            } else {
                $('#Lname_motesadi_fild').closest('.form-group').addClass('has-success');
                $("#Lname_motesadi_error_box").hide();
                $("#has_error").val("0");
            }

        } else {
            $("#Lname_motesadi_error_box").hide();
            $('#Lname_motesadi_fild').closest('.form-group').removeClass('has-error');
            $("#has_error").val("1");
        }
    });
    ///////////////END Lname_motesadi////////////////////////////////


    ///////////////////////////mobile_motesadi///////////////////////////
    $('#mobile_motesadi').focusout(function () {
        if ($(this).val().length < 11 && $(this).val().length != 0) {
            $('#mobile_motesadi_fild').closest('.form-group').addClass('has-error');
            $("#mobile_motesadi_error_box").show();
            $("#mobile_motesadi_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#mobile_motesadi").focus();
            $("#has_error").val("1");
        } else if (!Mobile_Check($(this).val()) && $(this).val().length != 0) {
            $('#mobile_motesadi_fild').closest('.form-group').addClass('has-error');
            $("#mobile_motesadi_error_box").show();
            $("#mobile_motesadi_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#mobile_motesadi").focus();
            $("#has_error").val("1");

        }
    });
    $('#mobile_motesadi').keyup(function () {
        if ($(this).val().length == 11 && Mobile_Check($(this).val())) {
            $("#mobile_motesadi_error_box").hide();
            $('#mobile_motesadi_fild').closest('.form-group').removeClass('has-error');
            $('#mobile_motesadi_fild').closest('.form-group').addClass('has-success');
            $("#Lname_motesadi").focus();
        } else if (!Mobile_Check($(this).val()) && $(this).val().length != 0) {
            $('#mobile_motesadi_fild').closest('.form-group').addClass('has-error');
            $("#mobile_motesadi_error_box").show();
            $("#mobile_motesadi_error").html("شماره تلفن همراه واد شده معتبر نیست.");
            $("#mobile_motesadi").focus();

        } else {
            $("#mobile_motesadi_error_box").hide();
            $('#mobile_motesadi_fild').closest('.form-group').removeClass('has-error');
            $('#mobile_motesadi_fild').closest('.form-group').removeClass('has-success');
            if ($(this).val().length != 0)
                $("#Mobile2").focus();
            $("#has_error").val("0");

        }
    });
    //////////////////////////end mobile_motesadi////////////////////////

});
