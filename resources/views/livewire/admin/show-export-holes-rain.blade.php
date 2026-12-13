<div >
    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"
                integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg=="
                crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script>
            $(document).ready(function () {
                $("#start_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setStartDate', unix);
                    }
                });
                $("#end_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setEndDate', unix);
                    }
                });
            });
        </script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.4.1/jspdf.debug.js"></script>
        <script src="https://unpkg.com/jspdf@latest/dist/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

        <script>
            function GetPdf() {
                var element = document.getElementById('contnet');
                var opt = {
                    margin: 0,
                    filename: 'exported_file.pdf',
                    image: {type: 'jpeg', quality: 1.0}, // تنظیم کیفیت تصاویر به 0.98 (مقدار پیش‌فرض 0.98 است)
                    html2canvas: {scale: 2, logging: true, dpi: 300, letterRendering: true, useCORS: true,},
                    jsPDF: {unit: 'in', format: 'letter', orientation: 'portrait'},
                };
                html2pdf().set(opt).from(element).save();
            }

        </script>

    @endpush


    <div class="grid lg:grid-cols-2 gap-4 mt-2">
        <div class="w-full ">
            <x-label for="state" value="استان"/>
            <select id="state" class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                    wire:model="state">
                <option value="0">همه</option>
                @foreach(\App\Models\State::all() as $s)
                    <option value="{{ $s->name }}">{{ $s->name }}</option>
                @endforeach
            </select>
            <x-input-error for="state" class="mt-2"/>
        </div>
        <div class="w-full ">
            <x-label for="township" value="شهرستان "/>
            <select wire:target="state" wire:loading.attr="disabled" id="township"
                    class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                    wire:model="township">
                <option value="0">همه</option>
                @if($townships)
                    @foreach($townships as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                @endif
            </select>
            <x-input-error for="township" class="mt-2"/>
        </div>

    </div>
    @if($state)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه های استان {{ $state }} شهرستان {{ $name_township??'همه' }}
        </div>
    @endif

    <div class="my-2 p-3 border"
         style="height: 14em;overflow: scroll;background: white;box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);">
        <div class="grid grid-cols-3 gap-2">
            @foreach($holes as $h)
                <div class="">
                    <label
                            class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                        <input type="checkbox"
                               wire:loading.attr="disable"
                               wire:click="HolesSelect({{$h->id}})"
                               class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                        چاه {{ $h->Name }}
                    </label>
                </div>
            @endforeach
        </div>

    </div>
    <h2 class="text-right font-bold text-lg py-2">
        <u>انتخاب تاریخ:</u>
    </h2>
    <div class="my-2 p-3 border" style="background: white;box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);">
        <div class="my-2  grid grid-cols-3 gap-4">
            <div class="">
                <x-label for="start_date" value="تاریخ شروع"/>
                <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full"
                         value="{{ $start_date }}"/>
                <x-input-error for="start_date" class="mt-2"/>
            </div>

            <div class="">
                <x-label for="end_date" value="تاریخ پایان"/>

                <x-input wire:ignore type="text" id="end_date" class="mt-1 block w-full"
                         value="{{ $end_date }}"/>
                <x-input-error for="end_date" class="mt-2"/>
            </div>

            <div>
                <x-label class="mb-1" for="end_date" value="نمایش تاریخ"/>
                <label class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="hour"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                    مخفی سازی ساعت

                </label>

            </div>

        </div>
    </div>

    <h2 class="text-right font-bold text-lg py-2">
        <u>پارامترهای قابل نمایش:</u>
    </h2>
    <div class="my-2 p-3 border" style="background: white;box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);">
        <div class="grid grid-cols-3 gap-2">

            <div class="">
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="temp_check"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                    دما
                </label>
            </div>
            <div class="">
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="wind_check"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                    سرعت باد
                </label>
            </div>
            <div class="">
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="dewpoint_check"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                    شبنم
                </label>
            </div>
            <div class="">
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="cloudcover_check"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                    ابرناکی
                </label>
            </div>
            <div class="">
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="sarma_check"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                    سرمازدگی
                </label>
            </div>
            <div class="">
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="humidity_check"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                    رطوبت
                </label>
            </div>

            <div>
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full justify-start items-center hover:bg-gray-200 px-2 py-2 cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="rain_check"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                    مجموع بارش
                </label>
            </div>

            <div>
                <label
                        style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                        class="text-teal-500 inline-flex w-full justify-start items-center hover:bg-gray-200 px-2 py-2 cursor-pointer">
                    <input type="checkbox"
                           wire:loading.attr="disable"
                           wire:model.lazy="niazSarmayiHour"
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                    مجموع نیاز سرمایی
                </label>
            </div>



        </div>

    </div>

    <div class="flex items-end justify-end">

        <x-button style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);" wire:click="store" color="green" type="button"
                  class="p-2 text-sm font-bold px-4">
            مشاهده خروجی
        </x-button>
    </div>

    <div class="mt-1">
        <button class="px-2 mx-1 text-sm shadow cursor-pointer hover:bg-yellow-700 py-1 font-bold bg-blue-700 text-white rounded border border-blue-600"
                onclick="GetPdf()">
            دریافت
            pdf

        </button>

    </div>

    <div class="mt-1">
        <x-tailwind-list.list>
            <div class="lg:grid gap-1 grid-cols-1 w-full">
                <div class="mx-2 " id="contnet">
                    <div class="my-1 p-3" style="border-radius: 10px; overflow-x: scroll;background: #1C1678">
                        <div class="flex justify-start items-center">
                            <div>
                                <img src="{{ url('img/logo2.png') }}" style="width: 15em;"/>
                            </div>

                            <div class="w-full">
                                <p class="text-center text-white font-bold text-xl">
                                    بِسْمِ اللهِ الرَّحْمنِ الرَّحِیم
                                </p>
                                <p class="text-center text-white py-2 text-xs">
                                    گزارش وضعیت جوی ایستگاه های استان{{ ' '.$state.' ' }}
                                    شهرستان {{ $name_township??'همه' }}


                                </p>
                                <p class="text-center text-white pb-2 text-xs">
                                    تاریخ

                                    {{verta($start_date)->format('Y/m/d')}}
                                    {{-- ساعت--}}
{{--                                    {{verta()->format('H')}}--}}
                            {{--        الی--}}
{{--                                    {{verta()->format('H')+1}}--}}


                                </p>
                                <p class="text-center text-white  text-xs">
                                    شرکت دانش بنیان کاوشگران آب
                                </p>

                            </div>


                        </div>
                    </div>

                    <div class="table-container" style="border-radius: 10px; overflow-x: scroll;">
                        <table style="overflow: scroll; border: 5px solid #1C1678; border-collapse: collapse;"
                               class="w-full divide-y divide-gray-200 bg-white rounded-lg">
                            <thead>
                            <tr style="background: #1C1678;">
                                <th style="border-left: 2px solid #fff;"
                                    class="p-2 font-bold text-center text-xs text-white">ایستگاه
                                </th>
                                <th style="border-left: 2px solid #fff;"
                                    class="p-2 font-bold text-center text-xs text-white">موقعیت
                                </th>
                                @if($temp_check)
                                    <th style="border-left: 2px solid #fff;"
                                        class="p-2 font-bold text-center text-xs text-white">دما
                                    </th>
                                @endif
                                @if($wind_check)
                                    <th style="border-left: 2px solid #fff;"
                                        class="p-2 font-bold text-center text-xs text-white">سرعت باد
                                    </th>
                                @endif
                                @if($dewpoint_check)
                                    <th style="border-left: 2px solid #fff;"
                                        class="p-2 font-bold text-center text-xs text-white">شبنم
                                    </th>
                                @endif
                                @if($cloudcover_check)

                                    <th style="border-left: 2px solid #fff;"
                                        class="p-2 font-bold text-center text-xs text-white">ابرناکی
                                    </th>
                                @endif
                                @if($sarma_check)

                                    <th style="border-left: 2px solid #fff;"
                                        class="p-2 font-bold text-center text-xs text-white">سرمازدگی
                                    </th>
                                @endif
                                @if($humidity_check)

                                    <th style="border-left: 2px solid #fff;" class="p-2 font-bold text-center text-xs text-white">رطوبت</th>
                                @endif

                                @if($rain_check) <!-- این بخش برای مجموع بارش اضافه شد -->
                                <th style="border-left: 2px solid #fff;" class="p-2 font-bold text-center text-xs text-white">
                                    مجموع بارش
                                </th>
                                @endif
                                @if($niazSarmayi_check)
                                    <th class="p-2 text-xs text-white text-center font-bold border-l-2 border-white">
                                        مجموع نیاز سرمایی (ساعت)
                                    </th>
                                @endif

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($holes_select as $i => $hole)

                                    <?php
                                    $temp = \App\Models\HoleTemp::where('hid', $hole->id)
                                        ->whereDate('Date', '>=', $start_date)
                                        ->whereDate('Date', '<=', $end_date)
                                        ->orderby('id', 'desc')
                                        ->first();

                                    $rotobat = \App\Models\HoleRotobat::where('hid', $hole->id)
                                        ->whereDate('Date', '>=', $start_date)
                                        ->whereDate('Date', '<=', $end_date)
                                        ->orderby('id', 'desc')

                                        ->first();

                                    $dew_point_val=null;
                                    if ($temp&&$rotobat)
                                    {
                                        if ($temp->temp&&$rotobat->rotobat)
                                            $dew_point_val = \App\CodeBase\Formulas\Formulas::dewPoint($temp->temp, $rotobat->rotobat / 100);
                                    }


                                    if($wind_check)
                                        $wind = \App\Models\HoleWind::where('hid', $hole->id)
                                            ->whereDate('Date', '>=', $start_date)
                                            ->whereDate('Date', '<=', $end_date)
                                            ->orderby('id', 'desc')
                                            ->first();

                                    $now=now()->toDateTimeImmutable();
                                    $current= $hole->ForecastCurrent_weatherApi($now);
                                    ?>

                                    @php
                                        $rain = \App\Models\HoleRain::where('hole_id', $hole->id)
                                            ->whereDate('start_rain', '>=', $start_date)
                                            ->whereDate('end_rain', '<=', $end_date)
                                            ->get();
                                    @endphp



                                    @if($sarma_check)

                                    @php
                                        $pieces=$hole->pieces()->get();
                                        $dewPoint = null;


    //                                    $sunsetTimeStamp = \Kavoshgaran\Sun\Sun::getSunsetTimeStamp($start_date, $hole->lat, $hole->lon);
    //                                    $dewPoint = \Kavoshgaran\DewPoint\DewPointCalculator::calculate($hole->id, $date_time );
    //                                    $dewPoint = \Kavoshgaran\DewPoint\DewPointCalculator::calculate($hole->id, $temp? \Carbon\Carbon::parse($temp?->Time ?? time())->getTimestamp() : time());


                                        $percentSarmazadegi = " خطا! ";
                                        $calc = \Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator::calculate($hole, (now()->hour < 6) ? now()->subDay()->toDateString() : now()->toDateString());

                                        try {
                                            if($calc->hasError()){
                                                $percentSarmazadegi = "منتظر داده هواشناسی";
                                            }
                                            else {
                                                $percentSarmazadegi = $calc->getValue()->getPossibility() . "%";
                                            }
                                        }
                                        catch (Exception $e){
                                            $percentSarmazadegi = " خطا ";
                                        }

                                    @endphp
                                @endif






                                    <tr style="border: 2px solid #fff; margin: 0px">
                                    <td style="background:#1C1678;border-top: 2px solid #fff; margin: 0px"
                                        class="font-bold p-1 text-center">
                                        <p class="text-white text-xs font-bold">{{ $hole->Name }}</p>
                                    </td>
                                    <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px;direction: ltr "
                                        class="font-bold p-1 text-center">
                                        <span class="text-xs block " style="direction: rtl">
                                            @if($hole->township)
                                                {{$hole->township->name }}

                                                -

                                                {{$hole->township->state }}
                                            @endif
                                        </span>
                                    </td>
                                    @if($temp_check)
                                        <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px;direction: ltr "
                                            class="p-1 text-left">
                                            <p class="text-xs font-bold">{{$temp? $temp->temp.'c' : '--'}}</p>
                                            @if(!$hour)
                                                <p class="text-xs font-bold">{{$temp? verta($temp->Date)->format('Y/m/d').' '.verta($temp->Time)->format('H:i')	: '--' }}</p>
                                            @endif
                                        </td>
                                    @endif
                                    @if($wind_check)

                                        <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px;direction: ltr "
                                            class="p-1 text-left">
                                            <p class="text-xs font-bold">{{$wind? $wind->windspeed.'km/h'	: '--' }}</p>
                                            @if(!$hour)
                                                <p class="text-xs font-bold">{{$wind? verta($wind->Date)->format('Y/m/d').' '.verta($wind->Time)->format('H:i')	: '--' }}</p>
                                            @endif
                                        </td>
                                    @endif
                                    @if($dewpoint_check)
                                        <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px;direction: ltr "
                                            class="p-1 text-left">

                                            <p class="text-sm font-bold">{{ $dew_point_val? round($dew_point_val,2)	: '--' }}</p>
                                            @if(!$hour)
                                                @if($rotobat)
                                                    <p class="text-xs font-bold">{{$rotobat? verta($rotobat->Date)->format('Y/m/d').' '.verta($rotobat->Time)->format('H:i')	: '--' }}</p>
                                                @elseif($temp)
                                                    <p class="text-xs font-bold">{{$temp? verta($temp->Date)->format('Y/m/d').' '.verta($temp->Time)->format('H:i')	: '--' }}</p>
                                                @endif
                                            @endif
                                        </td>
                                    @endif
                                    @if($cloudcover_check)
                                        <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px;direction: ltr "
                                            class="p-1 text-left">
                                            @if(isset($current['cloud_cover']))
                                                <p class="text-xs font-bold">{{$current['cloud_cover'].'%'}}</p>
                                            @else
                                                <p class="text-xs font-bold">--</p>
                                            @endif
                                            @if(!$hour)
                                                <p class="text-xs font-bold">{{isset($current['updated_at'])?verta($current['updated_at'])->format('Y/m/d H:i'):'--' }}</p>
                                            @endif
                                        </td>
                                    @endif
                                    @if($sarma_check)
                                        <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px;direction: ltr "
                                            class="p-1 text-center">
                                            <p class="text-xs font-bold">{{$percentSarmazadegi }}</p>
                                        </td>
                                    @endif
                                    @if($humidity_check)
                                        <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px;direction: ltr "
                                            class="p-1 text-left">
                                            <p class="text-xs font-bold">{{$rotobat? $rotobat->rotobat.'%'	: '--' }}</p>
                                            @if(!$hour)
                                                <p class="text-xs font-bold">{{$rotobat? verta($rotobat->Date)->format('Y/m/d').' '.verta($rotobat->Time)->format('H:i')	: '--' }}</p>
                                            @endif
                                        </td>
                                    @endif
                                    @if($rain_check)
                                        <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678;" class="p-1 text-center">
                                            {{ $rain->sum('amount_rain') }} mm
                                        </td>
                                    @endif

                                        @if($niazSarmayi_check)
                                            @if($sarma_check)
                                                <td style="background:rgba(26,35,126,0.1);border: 2px solid #1C1678; margin: 0px; text-align: center;" class="p-1 text-center">
                                                    {{ $total_sarma_by_hole[$hole->id] ?? '--' }}
                                                </td>
                                            @endif
                                        @endif



                                    </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>


                </div>

            </div>
        </x-tailwind-list.list>
    </div>

    {{--    <div class="mt-2">{{ $holes->links() }}</div>--}}

</div>
