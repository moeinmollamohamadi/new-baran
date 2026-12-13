function city(ostan_id) {
    var Indx = ostan_id;
    with (document.getElementById('city_id')) {
        options.length = 0;
        if (Indx == 0) {
            options[0] = new Option("لطفا استان خود را انتخاب کنید", "");
        }
        if (Indx == 26) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آسارا", "5");
            options[2] = new Option("اشتهارد", "7");
            options[3] = new Option("چهار باغ", "9");
            options[4] = new Option("صفادشت", "11");
            options[5] = new Option("طالقان", "3");
            options[6] = new Option("کرج", "1");
            options[6].className = "new_ostan"
            options[7] = new Option("کوهسار", "6");
            options[8] = new Option("نظر آباد", "8");
            options[9] = new Option("هشتگرد", "4");
        }
        if (Indx == 41) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آذر شهر", "12");
            options[2] = new Option("اسکو", "14");
            options[3] = new Option("اهر", "13");
            options[4] = new Option("بستان آباد", "17");
            options[5] = new Option("بناب", "15");
            options[6] = new Option("بندر شرفخانه", "16");
            options[7] = new Option("تبریز", "18");
            options[7].className = "new_ostan"
            options[8] = new Option("تسوج", "19");
            options[9] = new Option("جلفا", "20");
            options[10] = new Option("سراب", "21");
            options[11] = new Option("شبستر", "22");
            options[12] = new Option("صوفیان", "24");
            options[13] = new Option("عجبشیر", "23");
            options[14] = new Option("قره آغاج", "1");
            options[15] = new Option("کلیبر", "2");
            options[16] = new Option("کندوان", "3");
            options[17] = new Option("مراغه", "7");
            options[18] = new Option("مرند", "6");
            options[19] = new Option("ملکان", "4");
            options[20] = new Option("میانه", "5");
            options[21] = new Option("ورزقان", "11");
            options[22] = new Option("هادیشهر", "8");
            options[23] = new Option("هریس", "9");
            options[24] = new Option("هشترود", "10");
            options[25] = new Option("ممقان", "25");
        }
        if (Indx == 44) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("ارومیه", "7");
            options[1].className = "new_ostan"
            options[2] = new Option("اشنویه", "8");
            options[3] = new Option("بازرگان", "19");
            options[4] = new Option("بوکان", "9");
            options[5] = new Option("پیرانشهر", "6");
            options[6] = new Option("تکاب", "10");
            options[7] = new Option("چالدران", "5");
            options[8] = new Option("خوی", "11");
            options[9] = new Option("سر دشت", "14");
            options[10] = new Option("سلماس", "12");
            options[11] = new Option("سیه چشمه", "13");
            options[12] = new Option("شاهین دژ", "15");
            options[13] = new Option("ماکو", "3");
            options[14] = new Option("مهاباد", "1");
            options[15] = new Option("میاندوآب", "2");
            options[16] = new Option("نقده", "4");
        }
        if (Indx == 45) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("اردبیل", "9");
            options[1].className = "new_ostan"
            options[2] = new Option("بیله سوار", "10");
            options[3] = new Option("پارس آباد", "8");
            options[4] = new Option("خلخال", "11");
            options[5] = new Option("سرعین", "12");
            options[6] = new Option("گیوی(کوثر)", "2");
            options[7] = new Option("گرمی", "7");
            options[8] = new Option("مشگین شهر", "3");
            options[9] = new Option("نمین", "5");
            options[10] = new Option("نیر", "6");
        }
        if (Indx == 31) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آران و بیدگل", "11");
            options[2] = new Option("اردستان", "12");
            options[3] = new Option("اصفهان", "13");
            options[3].className = "new_ostan"
            options[4] = new Option("باغ بهادران", "14");
            options[5] = new Option("تیران", "15");
            options[6] = new Option("چادگان", "29");
            options[7] = new Option("خمینی شهر", "16");
            options[8] = new Option("خوانسار", "17");
            options[9] = new Option("دولت آباد", "18");
            options[10] = new Option("دهاقان", "23");
            options[11] = new Option("زرین شهر", "19");
            options[12] = new Option("زیبا شهر", "26");
            options[13] = new Option("سمیرم", "20");
            options[14] = new Option("سپاهان شهر", "30");
            options[15] = new Option("شاهین شهر", "22");
            options[16] = new Option("شهرضا", "21");
            options[17] = new Option("فریدن", "3");
            options[18] = new Option("فریدون شهر", "4");
            options[19] = new Option("فلاورجان", "1");
            options[20] = new Option("فولاد شهر", "2");
            options[21] = new Option("قهدریجان", "24");
            options[22] = new Option("کاشان", "5");
            options[23] = new Option("گلدشت", "28");
            options[24] = new Option("گلپایگان", "10");
            options[25] = new Option("مبارکه", "6");
            options[26] = new Option("ملک شهر", "25");
            options[27] = new Option("نایین", "7");
            options[28] = new Option("نجف آباد", "8");
            options[29] = new Option("نطنز", "9");
            options[30] = new Option("هرند", "27");
        }
        if (Indx == 84) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آبدانان", "2");
            options[2] = new Option("ایلام", "3");
            options[2].className = "new_ostan"
            options[3] = new Option("ایوان", "4");
            options[4] = new Option("دره شهر", "6");
            options[5] = new Option("دهلران", "5");
            options[6] = new Option("سرابله", "7");
            options[7] = new Option("مهران", "1");
        }
        if (Indx == 77) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("اهرم", "3");
            options[2] = new Option("برازجان", "5");
            options[3] = new Option("آبپخش", "16");
            options[4] = new Option("بوشهر", "4");
            options[4].className = "new_ostan"
            options[5] = new Option("تنگستان", "6");
            options[6] = new Option("جم", "15");
            options[7] = new Option("خارک", "8");
            options[8] = new Option("خورموج", "7");
            options[9] = new Option("دشتستان", "12");
            options[10] = new Option("دشتی", "11");
            options[11] = new Option("دلوار", "17");
            options[12] = new Option("دیر", "10");
            options[13] = new Option("دیلم", "9");
            options[14] = new Option("عسلویه", "14");
            options[15] = new Option("کنگان", "1");
            options[16] = new Option("گناوه", "2");
        }
        if (Indx == 21) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("اسلامشهر", "17");
            options[2] = new Option("اندیشه", "38");
            options[3] = new Option("بومهن", "19");
            options[4] = new Option("پاکدشت", "15");
            options[5] = new Option("تجریش", "21");
            options[6] = new Option("تهران", "20");
            options[6].className = "new_ostan"
            options[7] = new Option("چهاردانگه", "10");
            options[8] = new Option("دماوند", "22");
            options[9] = new Option("رباط کریم", "25");
            options[10] = new Option("رودهن", "23");
            options[11] = new Option("ری", "24");
            options[12] = new Option("شریف آباد", "27");
            options[13] = new Option("شهریار", "26");
            options[14] = new Option("فشم", "2");
            options[15] = new Option("فیروزکوه", "1");
            options[16] = new Option("قدس", "3");
            options[17] = new Option("قرچک", "4");
            options[18] = new Option("کن", "5");
            options[19] = new Option("کهریزک", "6");
            options[20] = new Option("گلستان", "14");
            options[21] = new Option("لواسان", "8");
            options[22] = new Option("ملارد", "9");
            options[23] = new Option("ورامین", "13");
        }
        if (Indx == 38) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("اردل", "4");
            options[2] = new Option("بروجن", "5");
            options[3] = new Option("چلگرد", "3");
            options[4] = new Option("سامان", "6");
            options[5] = new Option("شهرکرد", "7");
            options[5].className = "new_ostan"
            options[6] = new Option("فارسان", "1");
            options[7] = new Option("فرخ شهر", "9");
            options[8] = new Option("لردگان", "2");
            options[9] = new Option("هفشجان", "8");
        }
        if (Indx == 56) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("بشرویه", "6");
            options[2] = new Option("بیرجند", "2");
            options[2].className = "new_ostan"
            options[3] = new Option("خضری", "8");
            options[4] = new Option("سرایان", "5");
            options[5] = new Option("سربیشه", "3");
            options[6] = new Option("فردوس", "7");
            options[7] = new Option("قائن", "4");
            options[8] = new Option("نهبندان", "1");
        }
        if (Indx == 51) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("بردسکن", "12");
            options[2] = new Option("بجستان", "23");
            options[3] = new Option("تایباد", "13");
            options[4] = new Option("تربت جام", "14");
            options[5] = new Option("تربت حیدریه", "15");
            options[6] = new Option("جغتای", "2");
            options[7] = new Option("جوین", "5");
            options[8] = new Option("چناران", "9");
            options[9] = new Option("خواف", "16");
            options[10] = new Option("خلیل آباد", "22");
            options[11] = new Option("درگز", "17");
            options[12] = new Option("رشتخوار", "4");
            options[13] = new Option("سبزوار", "18");
            options[14] = new Option("سرخس", "19");
            options[15] = new Option("طوس", "20");
            options[16] = new Option("طرقبه", "21");
            options[17] = new Option("فریمان", "1");
            options[18] = new Option("قوچان", "3");
            options[19] = new Option("کاشمر", "7");
            options[20] = new Option("کلات", "6");
            options[21] = new Option("گناباد", "11");
            options[22] = new Option("مشهد", "8");
            options[22].className = "new_ostan"
            options[23] = new Option("نیشابور", "10");
        }
        if (Indx == 58) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آشخانه", "1");
            options[2] = new Option("اسفراین", "2");
            options[3] = new Option("بجنورد", "3");
            options[3].className = "new_ostan"
            options[4] = new Option("جاجرم", "4");
            options[5] = new Option("شیروان", "5");
            options[6] = new Option("فاروج", "6");
        }
        if (Indx == 61) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آبادان", "5");
            options[2] = new Option("امیدیه", "6");
            options[3] = new Option("اندیمشک", "7");
            options[4] = new Option("اهواز", "8");
            options[4].className = "new_ostan"
            options[5] = new Option("ایذه", "9");
            options[6] = new Option("گتوند", "10");
            options[7] = new Option("باغ ملک", "14");
            options[8] = new Option("بندرامام خمینی", "12");
            options[9] = new Option("بندر ماهشهر", "11");
            options[10] = new Option("بهبهان", "13");
            options[11] = new Option("خرمشهر", "15");
            options[12] = new Option("دزفول", "16");
            options[13] = new Option("رامهرمز", "17");
            options[14] = new Option("رامشیر", "22");
            options[15] = new Option("سوسنگرد", "18");
            options[16] = new Option("شادگان", "21");
            options[17] = new Option("شوشتر", "20");
            options[18] = new Option("شوش", "19");
            options[19] = new Option("لالی", "1");
            options[20] = new Option("مسجد سلیمان", "2");
            options[21] = new Option("هندیجان", "3");
            options[22] = new Option("هویزه", "4");
        }
        if (Indx == 24) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آب بر", "4");
            options[2] = new Option("ابهر", "6");
            options[3] = new Option("ایجرود", "5");
            options[4] = new Option("خرمدره", "8");
            options[5] = new Option("زرین آباد", "10");
            options[6] = new Option("زنجان", "9");
            options[6].className = "new_ostan"
            options[7] = new Option("قیدار", "1");
            options[8] = new Option("ماهنشان", "3");
        }
        if (Indx == 23) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("ایوانکی", "2");
            options[2] = new Option("بسطام", "3");
            options[3] = new Option("دامغان", "4");
            options[4] = new Option("سمنان", "5");
            options[5] = new Option("سرخه", "7");
            options[6] = new Option("شاهرود", "6");
            options[7] = new Option("شهمیرزاد", "9");
            options[8] = new Option("گرمسار", "1");
            options[9] = new Option("مهدیشهر", "8");
        }
        if (Indx == 54) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("ایرانشهر", "4");
            options[2] = new Option("چابهار", "3");
            options[3] = new Option("خاش", "5");
            options[4] = new Option("راسک", "6");
            options[5] = new Option("زابل", "8");
            options[6] = new Option("زاهدان", "7");
            options[6].className = "new_ostan"
            options[7] = new Option("سراوان", "9");
            options[8] = new Option("سرباز", "10");
            options[9] = new Option("فنوج", "12");
            options[10] = new Option("کنارک", "11");
            options[11] = new Option("میرجاوه", "1");
            options[12] = new Option("نیکشهر", "2");
        }
        if (Indx == 71) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آباده", "13");
            options[2] = new Option("اردکان", "15");
            options[3] = new Option("ارسنجان", "16");
            options[4] = new Option("استهبان", "17");
            options[5] = new Option("اقلید", "14");
            options[6] = new Option("ایزد خواست", "27");
            options[7] = new Option("بوانات", "35");
            options[8] = new Option("پاسارگاد", "41");
            options[9] = new Option("جهرم", "18");
            options[10] = new Option("حاجی آباد", "19");
            options[11] = new Option("خرم بید", "37");
            options[12] = new Option("خنج", "36");
            options[13] = new Option("خشت", "20");
            options[14] = new Option("داراب", "21");
            options[15] = new Option("شیراز", "24");
            options[15].className = "new_ostan"
            options[16] = new Option("فراشبند", "2");
            options[17] = new Option("فسا", "3");
            options[18] = new Option("فیروز آباد", "1");
            options[19] = new Option("قایمیه", "38");
            options[20] = new Option("قیرو کارزین", "4");
            options[21] = new Option("کازرون", "5");
            options[22] = new Option("گراش", "40");
            options[23] = new Option("لار", "7");
            options[24] = new Option("لامرد", "6");
            options[25] = new Option("مرودشت", "10");
            options[26] = new Option("مصیری(رستم)", "42");
            options[27] = new Option("مهر", "39");
            options[28] = new Option("نورآباد", "11");
            options[29] = new Option("نی ریز", "12");
        }
        if (Indx == 28) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آبیک", "2");
            options[2] = new Option("شهرک البرز", "5");
            options[3] = new Option("بوئین زهرا", "3");
            options[4] = new Option("تاکستان", "4");
            options[5] = new Option("قزوین", "1");
            options[6] = new Option("محمود آباد نمونه", "6");
        }
        if (Indx == 25) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("قم", "1");
        }
        if (Indx == 87) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("بانه", "5");
            options[2] = new Option("بیجار", "4");
            options[3] = new Option("دیواندره", "6");
            options[4] = new Option("دهگلان", "9");
            options[5] = new Option("سقز", "7");
            options[6] = new Option("سنندج", "8");
            options[7] = new Option("قروه", "1");
            options[8] = new Option("کامیاران", "2");
            options[9] = new Option("مریوان", "3");
        }
        if (Indx == 34) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("شهر بابک", "5");
            options[2] = new Option("بافت", "4");
            options[3] = new Option("بردسیر", "6");
            options[4] = new Option("بم", "3");
            options[5] = new Option("جیرفت", "7");
            options[6] = new Option("سرچشمه", "12");
            options[7] = new Option("راور", "9");
            options[8] = new Option("رفسنجان", "8");
            options[9] = new Option("زرند", "10");
            options[10] = new Option("سیرجان", "11");
            options[11] = new Option("کرمان", "2");
            options[12] = new Option("کهنوج", "1");
        }
        if (Indx == 83) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("اسلام آباد غرب", "7");
            options[2] = new Option("پاوه", "6");
            options[3] = new Option("ثلاث باباجانی", "12");
            options[4] = new Option("جوانرود", "8");
            options[5] = new Option("خسروی", "13");
            options[6] = new Option("سر پل ذهاب", "10");
            options[7] = new Option("سنقر", "9");
            options[8] = new Option("صحنه", "11");
            options[9] = new Option("قصر شیرین", "1");
            options[10] = new Option("کرمانشاه", "3");
            options[11] = new Option("کنگاور", "2");
            options[12] = new Option("گیلان غرب", "5");
            options[13] = new Option("هرسین", "4");
        }
        if (Indx == 74) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("دنا", "3");
            options[2] = new Option("دوگنبدان", "5");
            options[3] = new Option("دهدشت", "4");
            options[4] = new Option("سی سخت", "6");
            options[5] = new Option("گچساران", "2");
            options[6] = new Option("لیکک", "7");
            options[7] = new Option("یاسوج", "1");
            options[7].className = "new_ostan"
        }
        if (Indx == 17) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آزاد شهر", "7");
            options[2] = new Option("آق قلا", "6");
            options[3] = new Option("بندر گز", "8");
            options[4] = new Option("ترکمن", "9");
            options[5] = new Option("جلین", "12");
            options[6] = new Option("رامیان", "10");
            options[7] = new Option("علی آباد کتول", "11");
            options[8] = new Option("کردکوی", "2");
            options[9] = new Option("کلاله", "1");
            options[10] = new Option("گالیکش", "13");
            options[11] = new Option("گرگان", "5");
            options[11].className = "new_ostan"
            options[12] = new Option("گنبد کاووس", "4");
            options[13] = new Option("مراوه تپه", "14");
            options[14] = new Option("مینو دشت", "3");
        }
        if (Indx == 13) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آستارا", "9");
            options[2] = new Option("آستانه اشرفیه", "8");
            options[3] = new Option("املش", "10");
            options[4] = new Option("بندرانزلی", "11");
            options[5] = new Option("تالش", "12");
            options[6] = new Option("خمام", "22");
            options[7] = new Option("رودبار", "14");
            options[8] = new Option("رود سر", "13");
            options[9] = new Option("رستم آباد", "23");
            options[10] = new Option("رشت", "15");
            options[10].className = "new_ostan"
            options[11] = new Option("رضوان شهر", "16");
            options[12] = new Option("سیاهکل", "17");
            options[13] = new Option("شفت", "18");
            options[14] = new Option("صومعه سرا", "19");
            options[15] = new Option("فومن", "1");
            options[16] = new Option("کلاچای", "2");
            options[17] = new Option("لاهیجان", "20");
            options[18] = new Option("لنگرود", "3");
            options[19] = new Option("لوشان", "21");
            options[20] = new Option("ماسال", "6");
            options[21] = new Option("ماسوله", "5");
            options[22] = new Option("منجیل", "4");
        }
        if (Indx == 66) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("ازنا", "7");
            options[2] = new Option("الشتر", "6");
            options[3] = new Option("الیگودرز", "5");
            options[4] = new Option("بروجرد", "8");
            options[5] = new Option("پلدختر", "4");
            options[6] = new Option("خرم آباد", "9");
            options[7] = new Option("دورود", "10");
            options[8] = new Option("سراب دوره", "11");
            options[9] = new Option("سپید دشت", "2");
            options[10] = new Option("شول آباد", "12");
            options[11] = new Option("کوهدشت", "1");
            options[12] = new Option("نور آباد", "3");
        }
        if (Indx == 15) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آمل", "9");
            options[2] = new Option("بلده", "10");
            options[3] = new Option("بهشهر", "11");
            options[4] = new Option("بابل", "12");
            options[5] = new Option("بابلسر", "13");
            options[6] = new Option("پل سفید", "8");
            options[7] = new Option("تنکابن", "14");
            options[8] = new Option("جویبار", "15");
            options[9] = new Option("چالوس", "7");
            options[10] = new Option("رامسر", "16");
            options[11] = new Option("ساری", "18");
            options[11].className = "new_ostan"
            options[12] = new Option("سلمانشهر", "19");
            options[13] = new Option("سواد کوه", "17");
            options[14] = new Option("فریدون کنار", "1");
            options[15] = new Option("کلاردشت", "22");
            options[16] = new Option("قائم شهر", "2");
            options[17] = new Option("گلوگاه", "20");
            options[18] = new Option("محمود آباد", "3");
            options[19] = new Option("مرزن آباد", "21");
            options[20] = new Option("نکا", "4");
            options[21] = new Option("نور", "5");
            options[22] = new Option("نوشهر", "6");
        }
        if (Indx == 86) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("آشتیان", "2");
            options[2] = new Option("اراک", "3");
            options[2].className = "new_ostan"
            options[3] = new Option("تفرش", "4");
            options[4] = new Option("خمین", "5");
            options[5] = new Option("خنداب", "12");
            options[6] = new Option("دلیجان", "6");
            options[7] = new Option("زرندیه", "11");
            options[8] = new Option("ساوه", "7");
            options[9] = new Option("شازند", "10");
            options[10] = new Option("کمیجان", "9");
            options[11] = new Option("محلات", "1");
        }
        if (Indx == 76) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("ابوموسی", "5");
            options[2] = new Option("انگهران", "4");
            options[3] = new Option("بندر جاسک", "7");
            options[4] = new Option("بندر خمیر", "14");
            options[5] = new Option("بندرعباس", "8");
            options[5].className = "new_ostan"
            options[6] = new Option("بندر لنگه", "6");
            options[7] = new Option("بستک", "9");
            options[8] = new Option("پارسیان", "13");
            options[9] = new Option("تنب بزرگ", "10");
            options[10] = new Option("حاجی آباد", "11");
            options[11] = new Option("دهبارز", "12");
            options[12] = new Option("قشم", "1");
            options[13] = new Option("کیش", "2");
            options[14] = new Option("میناب", "3");
        }
        if (Indx == 81) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("اسدآباد", "5");
            options[2] = new Option("بهار", "6");
            options[3] = new Option("تویسرکان", "7");
            options[4] = new Option("رزن", "8");
            options[5] = new Option("کبودر اهنگ", "1");
            options[6] = new Option("ملایر", "2");
            options[7] = new Option("نهاوند", "3");
            options[8] = new Option("همدان", "4");
            options[8].className = "new_ostan"
        }
        if (Indx == 35) {
            options[0] = new Option("لطفا شهر خود را انتخاب کنید", "");
            options[1] = new Option("ابرکوه", "5");
            options[2] = new Option("اردکان", "6");
            options[3] = new Option("اشکذر", "7");
            options[4] = new Option("بافق", "8");
            options[5] = new Option("تفت", "9");
            options[6] = new Option("طبس", "10");
            options[7] = new Option("مهریز", "1");
            options[8] = new Option("میبد", "2");
            options[9] = new Option("هرات", "3");
            options[10] = new Option("یزد", "4");
            options[10].className = "new_ostan"
        }
        document.getElementById('city_id').options[0].selected = true;
    }
}