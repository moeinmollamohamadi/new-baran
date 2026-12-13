/*$('#radio_button').click(function(){
    // if ($(this).is(':checked')) alert('is checked');
    alert('check-checky-check was changed');
});*/
//Input Sahih Int

var sum_habbaeh = 0;

$('#HabbehIntInput').change(function () {
    sum_habbaeh = parseInt($("#HabbehIntInput").val()) + parseFloat($("#HabbehFloatInput").val());
    $('#Habbeh').val(sum_habbaeh);

});

$('input[type=radio][name=FloatHabbe]').change(function () {
    sum_habbaeh = parseInt($("#HabbehIntInput").val()) + parseFloat($("#HabbehFloatInput").val());
    $('#Habbeh').val(sum_habbaeh);

});


$('input[type=radio][name=FloatHabbe]').change(function () {
    sum_habbaeh = parseInt($("#HabbehIntInput").val()) + parseFloat($("#HabbehFloatInput").val());
    $('#Habbeh').val(sum_habbaeh);

});

$('#RadioInputInt1').click(function () {
    $("#HabbehIntInput").val(0);
    sum_habbaeh = parseInt($("#HabbehIntInput").val()) + parseFloat($("#HabbehFloatInput").val());
    $('#Habbeh').val(sum_habbaeh);
    $("#HabbehIntInput").prop("disabled", true);
});

$('#RadioInputInt2').click(function () {
    $("#HabbehIntInput").prop("disabled", false);

});


//Input Ashar Float

$('#RadioInputFloat1').click(function () {
    $("#HabbehFloatInput").val(0);
});

$('#RadioInputFloat2').click(function () {
    $('#HabbehFloatInput').val(0.125);
});

$('#RadioInputFloat3').click(function () {
    $('#HabbehFloatInput').val(0.25);
});

$('#RadioInputFloat4').click(function () {
    $('#HabbehFloatInput').val(0.5);
});


/// todo Amir78