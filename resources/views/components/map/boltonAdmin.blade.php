<div class='container'>
    <div class='row'>
        <div class='col-12 text-center pb-3 pt-4  text-white primary-color-dark'><h5 class='text-center'>بولتن هفتگی
                مرکز تحقیقات آب و هواشناسی کشاورزی باران</h5></div>
        <div class='col-4 text-center py-4 text-white primary-color-dark '><h6> ایستگاه <span
                        class='bold font-underline h4'> {{ $holeName }} </span></h6></div>
        <div class='col-4 text-center py-4 text-white primary-color-dark '><h6> سال زراعی {{ $currentYear }}
                - {{ $prevYear }} , هفته {{ $weeks }} </h6></div>
        <div class='col-4 text-center py-4 text-white primary-color-dark '><h6> تاریخ {{ $currentDate }} ,
                ساعت {{ $currentTime }} </h6></div>
        <div class='col-12 mx-0 px-0'>
            <table class='table table-bordered my-0 py-0'>
                <thead class='success-color text-white'>
                <tr class='text-center'>
                    <th scope='col'>دمای هوا</th>
                    <th scope='col'>حداکثر دما</th>
                    <th scope='col'>متوسط دما</th>
                    <th scope='col'>حداقل دما</th>
                    <th scope='col'>رطوبت نسبی</th> {{--                        <th scope='col'>تبخیر و تعرق</th>--}}
                    <th scope='col'>سرعت باد</th> {{--                        <th scope='col'>حداکثر سرعت باد</th>--}}
                    <th scope='col'>مجموع باران</th>
                </tr>
                </thead>
                <tbody class=' text-white'>
                <tr class='info-color text-center'>
                    <th scope='row'> {{ round($lastTemp ,2) }}</th>
                    <th scope='row'> {{ round($minTemp ,2) }}</th>
                    <th scope='row'> {{ round($maxTemp ,2) }}</th>
                    <th scope='row'> {{ round($avgTemp ,2) }}</th>
                    <th scope='row'> {{ round($humanity ,2) }}</th> {{--                        <th scope='row'>{{ $evaporation }}</th>--}}
                    <th scope='row'> {{ round($windSpeed ,2) }}</th> {{--                        <th scope='row'>{{ $maxWindSpeed }}</th>--}}
                    <th scope='row'> {{ round($sumRain ,2) }}</th>
                </tr>
                </tbody>
            </table>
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
                    <th scope='row'>{{ $sumZeroToSevenTempWeek }}</th>
                    <th scope='row'>{{ $sumZeroToSevenTemp }}</th>
                    <th scope='row'>{{ $sumZeroToSevenTempGerminate }}</th>
                </tr>
                <tr class='text-center text-white warning-color'>
                    <th scope='row'>بالاتر از 37 درجه</th>
                    <th scope='row'>{{ $sumHighTempWeek }}</th>
                    <th scope='row'>{{ $sumHighTemp }}</th>
                    <th scope='row'>{{ $sumHighTempGerminate }}</th>
                </tr> {{--                    <tr class='text-center text-white warning-color'>--}} {{--                        <th scope='row'>مجموع ساعات آفتابی</th>--}} {{--                        <th scope='ow'></th>--}} {{--                        <th scope='row'></th>--}} {{--                        <th scope='row'></th>--}} {{--                    </tr>--}}
                <tr class='text-center text-white warning-color'>
                    <th scope='row'>زیر صفر</th>
                    <th scope='row'>{{ $sumLowTempWeek }}</th>
                    <th scope='row'>{{ $sumLowTemp }}</th>
                    <th scope='row'>{{ $sumLowTempGerminate }}</th>
                </tr> {{--                    <tr class='text-center text-white warning-color'>--}} {{--                        <th scope='row'>پایین تر از 4 درجه</th>--}} {{--                        <th scope='row'></th>--}} {{--                        <th scope='row'></th>--}} {{--                        <th scope='row'></th>--}} {{--                    </tr>--}}
                </tbody>
            </table>
        </div>
    </div>
</div>