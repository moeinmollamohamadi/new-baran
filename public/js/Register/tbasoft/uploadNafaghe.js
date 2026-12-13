$('#file_n').change(function (e) {

    $("#NafagheUploadform").submit();
    e.preventDefault();

});


$('#NafagheUploadform').submit(function (e) {

    var formData = new FormData(this);

    var url = $("#NafagheUploadform").attr('action');

    $.ajax({
        type: 'POST',
        url: url,
        data: formData,
        xhr: function () {
            var myXhr = $.ajaxSettings.xhr();
            if (myXhr.upload) {
                myXhr.upload.addEventListener('progress', progress, false);
            }
            return myXhr;
        },
        cache: false,
        contentType: false,
        processData: false,

        success: function (data) {

            data = $.parseJSON(data);

            if (data.res == 1) {
                $("#File_error_box").hide();
                var f = $("#file_n").val().split('\\').pop();
                $("#file_added").show();
                $("#file_added").text("فایل " + f + " اضافه شد");
                $("#file_n").val('');
                $("#NafagheAdd").val(data.imgadd);
            } else if (data.res == -1) {
                $("#file_added").hide();
                $("#File_error_box").show();
                $("#File_error_box").text("عکس نفقه بارگذاری نشد حجم آن بیش از حد مجاز است");
                $("#file_n").val('');
            }
            ///0 bad format
            else {
                $("#file_added").hide();
                $("#File_error_box").show();
                $("#File_error_box").text("عکس نفقه بارگذاری نشد فایل مجاز نیست");
                $("#file_n").val('');
            }

        },

        error: function (data) {
            $("#file_added").hide();
            $("#File_error_box").show();
            $("#File_error_box").text("عکس نفقه بارگذاری نشد ممکن است حجم آن بیش از حد مجاز است و یا فایل غیر مجاز است");
            $("#file_n").val('');
        }
    });

    e.preventDefault();

});


function progress(e) {
    $("#pr").show();


    if (e.lengthComputable) {
        var max = e.total;
        var current = e.loaded;

        var Percentage = (current * 100) / max;
        $('#prpc').css('width', Percentage + '%');
        $('#prpc').html(parseInt(Percentage) + '%');


        if (Percentage >= 100) {

        }
    }
}