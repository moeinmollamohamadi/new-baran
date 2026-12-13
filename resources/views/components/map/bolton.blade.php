<style> .bolton > * {
        text-wrap: none !important;
    }

    .card {
        width: 100%
    }</style>
<div class='container mx-0 px-0 bolton'>
    <div class='row'>
        <div class='col-12'>
            <ul class='nav nav-tabs nav-justified md-tabs indigo' id='myTabJust' role='tablist'>
                <li class='nav-item'><a class='nav-link active' id='home-tab-just' data-toggle='tab' href='#home-just'
                                        role='tab' aria-controls='home-just' aria-selected='true'>مشخصات باغ</a></li>
                <li class='nav-item'><a class='nav-link' id='profile-tab-just' data-toggle='tab' href='#profile-just'
                                        role='tab' aria-controls='profile-just' aria-selected='false'>اطلاعات
                        هواشناسی</a></li>
                <li class='nav-item'><a class='nav-link' id='contact-tab-just' data-toggle='tab' href='#contact-just'
                                        role='tab' aria-controls='contact-just' aria-selected='false'>گذشته جوی</a></li>
            </ul>
            <div class='tab-content card pt-5' id='myTabContentJust'>
                <div class='tab-pane fade show active' id='home-just' role='tabpanel' aria-labelledby='home-tab-just'>
                    <div class='col-12 text-center py-4 text-white primary-color-dark '><h6> ایستگاه <span
                                    class='bold font-underline h4'> {{ $name }} </span></h6></div>
                    <div class='col-12 text-center py-4 text-white primary-color-dark '><h6> باغ <span
                                    class='bold font-underline h4'> {{ $piece['piece']->Name }} </span></h6></div>
                    <div class='col-12 text-center py-4 text-white primary-color-dark '><h6> سال
                            زراعی {{ verta()->year }} - {{ verta()->subYear()->year }} , هفته {{ farmersWeek() }} </h6>
                    </div>
                    <div class='col-12 text-center py-4 text-white primary-color-dark '><h6>
                            تاریخ {{ verta()->format('Y/m/d') }} , ساعت {{ verta()->formatTime() }} </h6></div>
                </div>
                <div class='tab-pane fade' id='profile-just' role='tabpanel' aria-labelledby='profile-tab-just'>
                    <table class='table table-bordered my-0 py-0'>
                        <thead class='success-color text-white'>
                        <tr class='text-center'>
                            <th scope='col'>دمای هوا</th>
                            <th scope='col'>حداکثر دما</th>
                            <th scope='col'>متوسط دما</th>
                        </tr>
                        </thead>
                        <tbody class=' text-white'>
                        <tr class='info-color text-center'>
                            <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleLastTemp($hid) ,2) }}</th>
                            <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleMinTemp($hid) ,2) }}</th>
                            <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleMaxTemp($hid) ,2) }}</th>
                        </tr>
                        </tbody>
                    </table>
                    <table class='table table-bordered my-0 py-0'>
                        <thead class='success-color text-white'>
                        <tr class='text-center'>
                            <th scope='col'>حداقل دما</th>
                            <th scope='col'>رطوبت نسبی
                            </th> {{--                        <th scope='col'>تبخیر و تعرق</th>--}}
                            <th scope='col'>سرعت باد
                            </th> {{--                        <th scope='col'>حداکثر سرعت باد</th>--}}
                            <th scope='col'>مجموع باران</th>
                        </tr>
                        </thead>
                        <tbody class=' text-white'>
                        <tr class='info-color text-center'>
                            <th scope='row'> {{ round(\App\Models\HoleTemp::getTodayHoleAvgTemp($hid) ,2) }}</th>
                            <th scope='row'> {{ round($hole['LastRotobat'] ,2) }}</th> {{--                        <th scope='row'>{{ $evaporation }}</th>--}}
                            <th scope='row'> {{ round($hole['LastWindSpeed'] ,2) }}</th> {{--                        <th scope='row'>{{ $maxWindSpeed }}</th>--}}
                            <th scope='row'> {{ round(0 ,2) }}</th>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class='tab-pane fade' id='contact-just' role='tabpanel' aria-labelledby='contact-tab-just'>
                    <table class='table table-bordered my-0 py-0'>
                        <thead class='success-color lighten-2'>
                        <tr class='text-center text-white'>
                            <th scope='col'>مجموع واحد های حرارتی (درجه / روز)</th>
                            <th scope='col'>هفتگی</th>
                            <th scope='col'>سال زراعی</th>
                            <th scope='col'>از جوانه زدن</th>
                        </tr>
                        </thead>
                        <tbody> {{--                    <tr class='text-center text-white warning-color'>--}} {{--                        <th scope='row'>بالاتر ار صفر درجه</th>--}} {{--                        <th scope='ow'></th>--}} {{--                        <th scope='ow'></th>--}} {{--                        <th scope='row'></th>--}} {{--                    </tr>--}}
                        <tr class='text-center text-white warning-color'>
                            <th scope='row'>بین 0-7 درجه</th>
                            <th scope='row'>{{ intval( \App\Repository\TempRepository::sumSefrTaHaftTempInHours($hid) / 60 ) }}</th>
                            <th scope='row'>{{ $sumZeroToSevenTemp }}</th>
                            <th scope='row'>{{ $sumZeroToSevenTempGerminate }}</th>
                        </tr>
                        <tr class='text-center text-white warning-color'>
                            <th scope='row'>بالاتر از 37 درجه</th>
                            <th scope='row'>{{ intval( \App\Repository\TempRepository::getSumTempHighInMinutes($hid, $today ,$lastWeek) / 60 ) }}</th>
                            <th scope='row'>{{ $sumHighTemp }}</th>
                            <th scope='row'>در حال پیاده سازی</th>
                        </tr> {{--                    <tr class='text-center text-white warning-color'>--}} {{--                        <th scope='row'>مجموع ساعات آفتابی</th>--}} {{--                        <th scope='ow'></th>--}} {{--                        <th scope='row'></th>--}} {{--                        <th scope='row'></th>--}} {{--                    </tr>--}}
                        <tr class='text-center text-white warning-color'>
                            <th scope='row'>زیر صفر</th>
                            <th scope='row'>{{ intval( \App\Repository\TempRepository::getSumTempZirSefrInMinutes($hid, $today ,$lastWeek) / 60 ) }}</th>
                            <th scope='row'>{{ intval( \App\Repository\TempRepository::sumZirSefrTempInHours($hid) / 60 ) }}</th>
                            <th scope='row'>در حال پیاده سازی</th>
                        </tr> {{--                    <tr class='text-center text-white warning-color'>--}} {{--                        <th scope='row'>پایین تر از 4 درجه</th>--}} {{--                        <th scope='row'></th>--}} {{--                        <th scope='row'></th>--}} {{--                        <th scope='row'></th>--}} {{--                    </tr>--}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
