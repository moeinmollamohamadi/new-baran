$(document).ready(function () {

    /////////////////disable goto step3////////////////
    $('#goto_step3').prop('disabled', true);
    $("#roule").change(function () {
        if (this.checked) {
            $('#goto_step3').prop('disabled', false);
        } else {
            $('#goto_step3').prop('disabled', true);
        }
    });
    /////////////end disable step 3 button/////////////


});

function can_go_step2() {
    var hid = $("#hid").val();
    if (hid != "" && hid > 0)
        return true;
    else return false;
}

function check_validate() {

    var is_Valid = 1;

    var Fname = $("#Fname").val();
    var Lname = $("#Lname").val();
    var CMELLI = $("#MelliCode").val();
    var File = $("#NafagheAdd").val();
    var Mobile1 = $("#Mobile1").val();

    /// todo Check
    // 3 New Var
    var Mobile2 = $("#Mobile2").val();
    var WorkerName = $("#WorkerName").val();

    var Priod = $("#priod").val();
    var Habbeh = $("#Habbeh").val();
    var Time_Next = $("#timepicker").val();
    var Date_Next = $("#observer").val();
    var Zarar = $("#zarar").val();

    if (
        Fname.length == 0
        ||
        !isArabic($("#Fname").val()) || $("#Fname").val().length < 3
    ) {

        is_Valid = 0;

        $('#Fname_fild').closest('.form-group').addClass('has-error');
        $("#name_error_box").show();
        $("#name_error").html("لطفا نام را با حروف فارسی وارد کنید.");
        $('#Fname').focus();
    } else {
        $("#name_error_box").hide();

    }
    if (
        Lname.length == 0
        ||
        !isArabic($("#Lname").val()) || $("#Lname").val().length < 3
    ) {

        is_Valid = 0;

        $('#Lname_fild').closest('.form-group').addClass('has-error');
        $('#Lname').focus();
        $("#Lname_error_box").show();
        $("#Lname_error").html("لطفا نام خانوادگی را با حروف فارسی وارد کنید.");
    } else {
        $("#Lname_error_box").hide();

    }

    if (
        (isValidIranianNationalCode($("#MelliCode").val()) == false && $("#MelliCode").val().length != 0)
    ) {
        is_Valid = 0;
        $("#Mellicode_error_box").show();
        $("#Mellicode_error").html("کد ملی را وارد شده صحیح نیست.");
        $("#MelliCode").focus();

    } else {
        $("#Mellicode_error_box").hide();

    }


    /// todo Check
    //2 New Validate
    if (Mobile2 || WorkerName) {
        if (
            WorkerName.length == 0
            ||
            !isArabic($("#WorkerName").val())
            ||
            $("#WorkerName").val().length < 3

        ) {

            is_Valid = 0;

            $("#WorkerName_error_box").show();
            $("#WorkerName_error").html("لطفا نام را با حروف فارسی وارد کنید.");
            $('#WorkerName').focus();

        } else {
            $("#WorkerName_error_box").hide();

        }

        if (
            Mobile2.length == 0
            ||
            $('#Mobile2').val().length != 11
            ||
            !Mobile_Check($('#Mobile2').val())
        ) {

            is_Valid = 0;
            $("#Mobile2_error_box").show();
            $("#Mobile2_error").html("شماره موبایل باید به صورت صحیح وارد شود.");
            $("#Mobile2").focus();
        } else {
            $("#Mobile2_error_box").hide();

        }
    }


    if (File.length == 0) {
        is_Valid = 0;
        $("#File_error_box").show();
        $("#File_error").html("عکس برگه نفقه را وارد کنید.");
        $("#File_error_box").focus();
        $("#file_n").focus();
    } else {
        $("#File_error_box").hide();

    }

    if (
        Mobile1.length == 0
        ||
        $('#Mobile1').val().length != 11
        ||
        !Mobile_Check($('#Mobile1').val())
    ) {
        is_Valid = 0;
        $("#Mobile1_error_box").show();
        $("#Mobile1_error").html("شماره موبایل باید به صورت صحیح وارد شود.");
        $("#Mobile1").focus();
    } else {
        $("#Mobile1_error_box").hide();

    }
    if (Zarar.length == 0
        ||
        Zarar > 10
        ||
        !($.isNumeric($('#zarar').val()))
    ) {
        is_Valid = 0;
        $("#zarar_error_box").show();
        $("#zarar_error").html("میزان ضرر بود را عددی کمتر از 10 ساعت است را وارد کنید مثلا 0.5 ساعت");
        $("#zarar").focus();
    } else {
        $("#zarar_error_box").hide();

    }
    /*
        if(Priod.length==0 || Habbeh.length==0 || Date_Next.length==0||Time_Next.length==0){
            is_Valid=0;
            $("#PLOT_error_box").show();
            $("#PLOT_error").html("هر چهار مورد بالا باید وارد شوند.");
            $("#PLOT").focus();
        }
        else {
            $("#PLOT_error_box").hide();

        }*/

    //////////habbeh

    if (
        Habbeh.length == 0
        ||
        Habbeh < 0
        /// todo Delete Shod
        //Hamishe Error Mide
        //!($.isNumeric($('#Habbeh').val()))

    ) {
        is_Valid = 0;
        $('#Habbeh').closest('.form-group').addClass('has-error');
        $("#Habbeh_error_box").show();
        $("#Habbeh_error").html("مقدار حبه مورد تملک وارد نشده یا نادرست وارد شده است");
        $("#Habbeh").focus();
    } else {
        $("#Habbeh_error_box").hide();

    }

    ////////////priod
    if (
        Priod.length == 0
        ||
        Priod < 0
        ||
        !($.isNumeric($('#priod').val()))
        ||
        $('#priod').val() > 365


    ) {
        is_Valid = 0;
        $('#priod').closest('.form-group').addClass('has-error');
        $("#priod_error_box").show();
        $("#priod_error").html("دوره آبیاری باید به روز و کمتر از 365 روز باشد");
        $("#priod").focus();
    } else {
        $("#priod_error_box").hide();

    }

///////////date ab badi
    if (
        !/1([3-9])([0-9])([0-9])\/((0[1-6])\/(0[1-9]|1[0-9]|2[0-9]|3[0-1])|(0[7-9]|1[0-2])\/(0[1-9]|1[0-9]|2[0-9]|30))$/.test($('#observer').val())
        ||
        Date_Next.length == 0
    ) {
        is_Valid = 0;
        $('#observer').closest('.form-group').addClass('has-error');
        $("#observer_error_box").show();
        $("#observer_error").html("تاریخ آبیاری بعدی نامعتبر است.");
        $("#observer").focus();
    } else {
        $("#observer_error_box").hide();

    }


    ///////////time ab badi
    if (
        !/(0[0-9]|1[0-9]|2[0-3]):([0-5][0-9])$/.test($('#timepicker').val())
        ||
        Time_Next.length == 0
    ) {
        is_Valid = 0;
        $('#timepicker').closest('.form-group').addClass('has-error');
        $("#timepicker_error_box").show();
        $("#timepicker_error").html("ساعت آبیاری بعدی نامعتبر است.");
        $("#timepicker").focus();
    } else {
        $("#timepicker_error_box").hide();

    }

    if (is_Valid == 1) return true;
    else return false;
}
