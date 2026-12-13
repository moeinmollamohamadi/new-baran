//check_code_melli
function isValidIranianNationalCode(input) {

    if (!/^\d{10}$/.test(input))
        return false;

    var check = parseInt(input[9]);
    var sum = 0;
    var i;
    for (i = 0; i < 9; ++i) {
        sum += parseInt(input[i]) * (10 - i);
    }
    sum %= 11;

    return (sum < 2 && check == sum) || (sum >= 2 && check + sum == 11);
}

/////////////end check code melli/////////////////////

///////////////////phone code check/////////////////
function phonecode(input) {

    if (!/0[0-9][0-9]$/.test(input))
        return false;
    else return true;
}

///////////////////end phone code check/////////////////

/////////////////////////////////////Mobile_Check//////////////////////////////
function Mobile_Check(input) {

    if (!/09(0[0-9]|1[0-9]|3[0-9]|2[0-9])-?[0-9]{3}-?[0-9]{4}$/.test(input))
        return false;
    else return true;
}

/////////////////////////////////////END Mobile_Check//////////////////////////////

/////////////////////////////CHECK IS ARABIC//////////////////////////////
function isArabic(strInput) {
    var arregex = /^[\u0600-\u06FF\s]*$/; ///alow space
    if (arregex.test(strInput)) {
        return true;
    } else {
        return false;
    }
}

/////////////////////////////END CHECK IS ARABIC//////////////////////////////
function Postal_code_check(input) {
    if (input == '1111111111' ||
        input == '0000000000' ||
        input == '2222222222' ||
        input == '3333333333' ||
        input == '4444444444' ||
        input == '5555555555' ||
        input == '6666666666' ||
        input == '7777777777' ||
        input == '8888888888' ||
        input == '9999999999') {
        return false;
    }
    if (!/[1-9][0-9][0-9][0-9][0-9][0-9][0-9][0-9][0-9][0-9]$/.test(input))
        return false;
    else return true;
}