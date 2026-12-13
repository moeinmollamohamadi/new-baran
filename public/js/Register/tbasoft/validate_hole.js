function check_validate_hole() {

    var is_Valid = 1;

    var hname = $("#hname").val();
    var Dong = $("#Dong").val();
    var Rosta = $("#Rosta").val();
    var Motesadi_Lname = $("#Lname_motesadi").val();
    var Mobile_Motesadi = $("#mobile_motesadi").val();
    var ostan = $("#ostan_id").val();
    var city = $("#city_id").val();
    var shomare_sahrayi = $("#hole_shoamre_sahrati_input").val();

    if (
        hname.length == 0
        ||
        !isArabic($("#hname").val()) || $("#hname").val().length < 3
    ) {

        is_Valid = 0;

        $('#hname_fild').closest('.form-group').addClass('has-error');
        $("#hname_error_box").show();
        $("#hname_error").html("لطفا نام را با حروف فارسی وارد کنید.");
        $('#hname').focus();
    } else {
        $("#hname_error_box").hide();

    }


    if (
        $("#Rosta").val().length == 0
        ||
        !isArabic($("#Rosta").val()) || $("#Rosta").val().length < 3
    ) {

        is_Valid = 0;

        $('#Rosta_fild').closest('.form-group').addClass('has-error');
        $("#Rosta_error_box").show();
        $("#Rosta_error").html("لطفا نام را با حروف فارسی وارد کنید.");
        $('#Rosta').focus();
    } else {
        $("#Rosta_error_box").hide();

    }
    if (
        Motesadi_Lname.length == 0
        ||
        !isArabic($("#Lname_motesadi").val()) || $("#Lname_motesadi").val().length < 3
    ) {

        is_Valid = 0;

        $('#Lname_motesadi_fild').closest('.form-group').addClass('has-error');
        $('#Lname_motesadi').focus();
        $("#Lname_motesadi_error_box").show();
        $("#Lname_motesadi_error").html("لطفا نام خانوادگی را با حروف فارسی وارد کنید.");
    } else {
        $("#Lname_motesadi_error_box").hide();

    }

    if (
        Mobile_Motesadi.length == 0
        ||
        $('#mobile_motesadi').val().length != 11
        ||
        !Mobile_Check($('#mobile_motesadi').val())
    ) {
        is_Valid = 0;
        $("#mobile_motesadi_error_box").show();
        $("#mobile_motesadi_error").html("شماره موبایل باید به صورت صحیح وارد شود.");
        $("#mobile_motesadi").focus();
    } else {
        $("#mobile_motesadi_error_box").hide();

    }

    //////////Dong

    if (
        Dong.length == 0
        ||
        Dong < 0
        ||
        !($.isNumeric($('#Dong').val()))
    ) {
        is_Valid = 0;
        $('#Dong').closest('.form-group').addClass('has-error');
        $("#Dong_error_box").show();
        $("#Dong_error").html("مقدار حبه مورد تملک وارد نشده یا نادرست وارد شده است");
        $("#Dong").focus();
    } else {
        $("#Dong_error_box").hide();

    }

    if (
        ostan.length == 0
        ||
        ostan < 0
        ||
        !($.isNumeric($('#ostan_id').val()))
    ) {
        is_Valid = 0;
        $('#ostan_id').closest('.form-group').addClass('has-error');
        $("#ostan_error_box").show();
        $("#ostan_error").html("استان انتخاب نشده است");
        $("#ostan").focus();
    } else {
        $("#ostan_error_box").hide();

    }

    if (
        city.length == 0
        ||
        city < 0
        ||
        !($.isNumeric($('#city_id').val()))
    ) {
        is_Valid = 0;
        $('#city_id').closest('.form-group').addClass('has-error');
        $("#city_error_box").show();
        $("#city_error").html("شهر انتخاب نشده است");
        $("#city").focus();
    } else {
        $("#city_error_box").hide();
        $('#city_id').closest('.form-group').addClass('has-success');
        $('#city_id').closest('.form-group').removeClass('has-error');

    }

    if (
        shomare_sahrayi.length == 0
        ||
        shomare_sahrayi < 0
        ||
        !($.isNumeric(shomare_sahrayi))
    ) {
        is_Valid = 0;
        $('#hole_shoamre_sahrati_input').closest('.form-group').addClass('has-error');
        $("#hole_shoamre_sahrati_error_box").show();
        $("#hole_shoamre_sahrati_error").html("شماره صحرایی باید به طور صحیح وارد شود");
        $("#hole_shoamre_sahrati_input").focus();
    } else {
        $("#hole_shoamre_sahrati_error_box").hide();
        $('#hole_shoamre_sahrati_input').closest('.form-group').addClass('has-success');
        $('#hole_shoamre_sahrati_input').closest('.form-group').removeClass('has-error');

    }

    if (is_Valid == 1) return true;
    else return false;
}
