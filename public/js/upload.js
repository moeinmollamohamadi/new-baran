$('#file').change(function (e) {

    $("#Uploadform").submit();
    e.preventDefault();

});


$('#Uploadform').submit(function (e) {

    var formData = new FormData(this);

    var url = $("#Uploadform").attr('action');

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
                var f = $("#file").val().split('\\').pop();
                $("#file_added").show();
                $("#file_added").text("فایل " + f + " اضافه شد");
                $("#fileadd").val(data.imgadd);
            } else if (data.res == -1) {
                $("#file_added").hide();
                $("#File_error_box").show();
                $("#File_error_box").text("فایل بارگذاری نشد حجم آن بیش از حد مجاز است");
                $("#file").val('');
            }
            ///0 bad format
            else {
                $("#file_added").hide();
                $("#File_error_box").show();
                $("#File_error_box").text("فایل بارگذاری نشد فایل مجاز نیست");
                $("#file").val('');
            }

        },

        error: function (data) {
            $("#file_added").hide();
            $("#File_error_box").show();
            $("#File_error_box").text("فایل بارگذاری نشد ممکن است حجم آن بیش از حد مجاز است و یا فایل غیر مجاز است");
            $("#file").val('');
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