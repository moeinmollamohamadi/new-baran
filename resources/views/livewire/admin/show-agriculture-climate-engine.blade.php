<div>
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
                            <input type="radio"
                                   wire:model="holes_select_id"
                                   value="{{ $h->id }}"
                                   wire:loading.attr="disabled"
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
                <u>موتور تحلیل اقلیم کشاورزی:</u>
            </h2>
            <div class="my-2 p-3 border" style="background: white;box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);">
                <div class="grid grid-cols-4 gap-2">

                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="temp"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                            تحلیل دما
                        </label>
                    </div>
                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="wind"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                          تحلیل سرعت باد
                        </label>
                    </div>
                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="rain"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                         تحلیل بارندگی
                        </label>
                    </div>
                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="humidity"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                          تحلیل رطوبت هوا
                        </label>
                    </div>
                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="evap"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                            تحلیل تبخیر و تعرق
                        </label>
                    </div>
                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="soil"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                           تحلیل خاک
                        </label>
                    </div>

                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="solar"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                            تحلیل تابش خورشید
                        </label>
                    </div>
                    <div class="">
                        <label
                                style="border: 4px outset rgba(183,183,183,0.79);background: #dfdfdfab;"
                                class="text-teal-500 inline-flex w-full   justify-start items-center hover:bg-gray-200 px-2 py-2  cursor-pointer">
                            <input type="radio"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="analysis_type"
                                   value="pressure"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                            تحلیل فشار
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

                                            شرکت دانش بنیان کاوشگران آب
                                            <br>
                                            گزارش تحلیل اقلیمی ایستگاه
                                                                                استان{{ ' '.$state.' ' }}
                                                                                شهرستان {{ $name_township??'همه' }}


                                        </p>
                                        <p class="text-center text-white pb-2 text-xs">
                                            از

                                            {{verta($start_date)->format('Y/m/d')}}
                                            لغایت
                                            {{verta($end_date)->format('Y/m/d')}}
                                                                                ساعت
                                                                                {{verta()->format('H')}}
                                                                                الی
                                                                                {{verta()->format('H')+1}}


                                        </p>
                                        <p class="text-center text-white  text-xs">
                                            ساعت:
                                            {{verta()->format('H:i')}}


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
                                        @if($analysis_type == 'temp')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                میانگین ساعتی دما
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                میانگین روزانه دما
                                            </th>

                                            <<th style="border-left:2px solid #fff"
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                میانگین سالانه دما
                                            </th>
                                            <<th style="border-left:2px solid #fff"
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                حداقل دما روزانه
                                            </th>
                                            <<th style="border-left:2px solid #fff"
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                حداکثر دما روزانه
                                            </th>
{{--                                            <th style="border-left:2px solid #fff"--}}
{{--                                                    class="p-2 font-bold text-center text-xs text-white">--}}
{{--                                                مجموع ساعت بالا 40 درجه--}}
{{--                                            </th>--}}
{{--                                            <th style="border-left:2px solid #fff"--}}
{{--                                                    class="p-2 font-bold text-center text-xs text-white">--}}
{{--                                                مجموع ساعت زیر صفر--}}
{{--                                            </th>--}}
{{--                                            <th--}}
{{--                                                    class="p-2 font-bold text-center text-xs text-white">--}}
{{--                                               مجموع دما صفر تا هفت--}}

{{--                                            </th>--}}
                                        @endif

                                        @if($analysis_type == 'wind')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                             میانگین باد روزانه
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                               حداکثر باد روزانه
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                حداکثر باد ماهانه
                                            </th>
                                            <th
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                جهت باد غالب
                                            </th>

                                        @endif
                                        @if($analysis_type == 'rain')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                مجموع بارش روزانه
                                            </th>



                                            <th style="border-left:2px solid #fff"
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                مجموع بارش ماهانه
                                            </th>
                                            <th
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                مجموع بارش سالانه
                                            </th>
                                            <th style="border-left:2px solid #fff"
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                روز های بارانی
                                            </th>
                                            <th
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                شدت بارش
                                            </th>

                                        @endif

                                        @if($analysis_type == 'humidity')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                میانگین رطوبت
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                حداقل رطوبت
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                حداکثر رطوبت
                                            </th>

                                            <th
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                نقطه شبنم
                                            </th>
                                        @endif

                                        @if($analysis_type == 'evap')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                روزانهeto
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                               eto ماهانه
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                تبخیر تجمعی
                                            </th>
                                            <th
                                                    class="p-2 font-bold text-center text-xs text-white">
                                                نیازآبی
                                            </th>
                                        @endif
                                        @if($analysis_type == 'soil')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
رطوبت خاک
                                            </th>

{{--                                            <th style="border-left:2px solid #fff"--}}
{{--                                                class="p-2 font-bold text-center text-xs text-white">--}}
{{--                                                عمق رطوبت خاک--}}
{{--                                            </th>--}}
                                        @endif
                                        @if($analysis_type == 'solar')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                               تابش لحظه ای
                                            </th>
                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                ساعات آفتابی
                                            </th>
                                        @endif
                                        @if($analysis_type == 'pressure')

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                فشار لحظه ای
                                            </th>

                                            <th style="border-left:2px solid #fff"
                                                class="p-2 font-bold text-center text-xs text-white">
                                                احتمال طوفان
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






                                            /*
|--------------------------------------------------------------------------
| تحلیل دما
|--------------------------------------------------------------------------
*/

                                            $hourlyAvgTemp = null;
                                            $dailyAvgTemp  = null;
                                            $yearlyAvgTemp = null;
                                            $minTemp       = null;
                                            $maxTemp       = null;


                                            if ($analysis_type == 'temp')
                                            {
                                                // میانگین بازه انتخابی
                                                $hourlyAvgTemp = \App\Models\HoleTemp::where('hid',$hole->id)
                                                    ->whereDate('Date','>=',$start_date)
                                                    ->whereDate('Date','<=',$end_date)
                                                    ->avg('temp');

                                                // میانگین روزانه
                                                $dailyAvgTemp = \App\Models\HoleTemp::where('hid',$hole->id)
                                                    ->whereDate('Date','>=',$start_date)
                                                    ->whereDate('Date','<=',$end_date)
                                                    ->get()
                                                    ->groupBy('Date')
                                                    ->map(function ($item){
                                                        return $item->avg('temp');
                                                    })
                                                    ->avg();

                                                // میانگین سالانه
                                                $yearlyAvgTemp = \App\Models\HoleTemp::where('hid',$hole->id)
                                                    ->whereYear(
                                                        'Date',
                                                        \Carbon\Carbon::parse($start_date)->year
                                                    )
                                                    ->avg('temp');

                                                // حداقل دما
                                                $minTemp = \App\Models\HoleTemp::where('hid',$hole->id)
                                                    ->whereDate('Date','>=',$start_date)
                                                    ->whereDate('Date','<=',$end_date)
                                                    ->min('temp');

                                                // حداکثر دما
                                                $maxTemp = \App\Models\HoleTemp::where('hid',$hole->id)
                                                    ->whereDate('Date','>=',$start_date)
                                                    ->whereDate('Date','<=',$end_date)
                                                    ->max('temp');



                                            }


                                            /*
                                           |--------------------------------------------------------------------------
                                                         | تحلیل باد
                                           |--------------------------------------------------------------------------
                                           */
                                            $avgWind = null;
                                            $maxDailyWind = null;
                                            $maxMonthlyWind = null;
                                            $dominantDirection = null;

                                            if ($analysis_type == 'wind')
                                            {
                                                // میانگین باد (کل بازه)
                                                $avgWind = \App\Models\HoleWind::where('hid', $hole->id)
                                                    ->whereDate('Date', '>=', $start_date)
                                                    ->whereDate('Date', '<=', $end_date)
                                                    ->avg('windspeed');

                                                // حداکثر باد روزانه
                                                $maxDailyWind = \App\Models\HoleWind::where('hid', $hole->id)
                                                    ->whereDate('Date', '>=', $start_date)
                                                    ->whereDate('Date', '<=', $end_date)
                                                    ->max('windspeed');

                                                // حداکثر باد ماهانه
                                                $maxMonthlyWind = \App\Models\HoleWind::where('hid', $hole->id)
                                                    ->whereYear('Date', \Carbon\Carbon::parse($start_date)->year)
                                                    ->whereMonth('Date', \Carbon\Carbon::parse($start_date)->month)
                                                    ->max('windspeed');

                                                // جهت باد غالب (بر اساس آخرین جهت‌های ثبت شده)
                                                $dominantDirection = \App\Models\HoleWindDirection::where('hole_id', $hole->id)
                                                    ->whereBetween('created_at', [$start_date, $end_date])
                                                    ->get()
                                                    ->groupBy(function ($item) {
                                                        return $item->degreeToDirection($item->value);
                                                    })
                                                    ->map->count()
                                                    ->sortDesc()
                                                    ->keys()
                                                    ->first();
                                            }

                                            /*
 |--------------------------------------------------------------------------
 | تحلیل رطوبت
 |--------------------------------------------------------------------------
 */

                                            $avgHumidity = null;
                                            $minHumidity = null;
                                            $maxHumidity = null;
                                            $dewPoint = null;


                                            if($analysis_type == 'humidity')
                                            {

                                                /*
                                                |--------------------------------------------------------------------------
                                                | اطلاعات رطوبت بازه انتخابی
                                                |--------------------------------------------------------------------------
                                                */

                                                $humidityQuery = \App\Models\HoleRotobat::where('hid',$hole->id)
                                                    ->whereDate('Date','>=',$start_date)
                                                    ->whereDate('Date','<=',$end_date);



                                                // میانگین رطوبت
                                                $avgHumidity = (clone $humidityQuery)
                                                    ->avg('rotobat');



                                                // حداقل رطوبت
                                                $minHumidity = (clone $humidityQuery)
                                                    ->min('rotobat');



                                                // حداکثر رطوبت
                                                $maxHumidity = (clone $humidityQuery)
                                                    ->max('rotobat');





                                                // آخرین دما در بازه
                                                $lastTemp = \App\Models\HoleTemp::where('hid',$hole->id)
                                                    ->whereDate('Date','>=',$start_date)
                                                    ->whereDate('Date','<=',$end_date)
                                                    ->orderBy('id','desc')
                                                    ->first();



                                                // آخرین رطوبت در بازه
                                                $lastHumidity = \App\Models\HoleRotobat::where('hid',$hole->id)
                                                    ->whereDate('Date','>=',$start_date)
                                                    ->whereDate('Date','<=',$end_date)
                                                    ->orderBy('id','desc')
                                                    ->first();



                                                if($lastTemp && $lastHumidity)
                                                {

                                                    if($lastTemp->temp !== null && $lastHumidity->rotobat !== null)
                                                    {

                                                        $dewPoint = \App\CodeBase\Formulas\Formulas::dewPoint(
                                                            $lastTemp->temp,
                                                            $lastHumidity->rotobat / 100
                                                        );

                                                    }

                                                }

                                            }
                                            /*
                                            |--------------------------------------------------------------------------
                                            | تحلیل بارش
                                            |--------------------------------------------------------------------------
                                            */

                                            $totalDailyRain   = null;
                                            $totalHourlyRain  = null;
                                            $totalMonthlyRain = null;
                                            $totalYearlyRain  = null;
                                            $rainyDays        = null;
                                            $rainIntensity    = null;

                                            if($analysis_type == 'rain')
                                            {
                                                $rainQuery = \App\Models\HoleRain::where('hole_id', $hole->id)
                                                    ->whereDate('start_rain','>=',$start_date)
                                                    ->whereDate('end_rain','<=',$end_date);

                                                $rains = $rainQuery->get();

                                                // مجموع بارش بازه انتخابی
                                                $totalDailyRain = $rains->sum('amount_rain');



                                                // مجموع بارش ماه
                                                $totalMonthlyRain = \App\Models\HoleRain::where('hole_id',$hole->id)
                                                    ->whereYear('start_rain', \Carbon\Carbon::parse($start_date)->year)
                                                    ->whereMonth('start_rain', \Carbon\Carbon::parse($start_date)->month)
                                                    ->sum('amount_rain');

                                                // مجموع بارش سال
                                                $totalYearlyRain = \App\Models\HoleRain::where('hole_id',$hole->id)
                                                    ->whereYear('start_rain', \Carbon\Carbon::parse($start_date)->year)
                                                    ->sum('amount_rain');

                                                // تعداد روزهای بارانی
                                                $rainyDays = $rains
                                                    ->groupBy(function ($item){
                                                        return \Carbon\Carbon::parse($item->start_rain)->format('Y-m-d');
                                                    })
                                                    ->count();

                                                // بیشترین بارش ثبت شده
                                                $rainIntensity = $rains->max('amount_rain');
                                            }

                                            /*
                                            |--------------------------------------------------------------------------
                                            | تحلیل رطوبت خاک
                                            |--------------------------------------------------------------------------
                                            */

                                            $soilMoisture = null;

                                            if($analysis_type == 'soil')
                                            {
                                                if(isset($soil))
                                                {
                                                    $soilMoisture = $soil->GetLastSoilmOisture();
                                                }
                                            }

                                            /*
|--------------------------------------------------------------------------
| تحلیل فشار هوا
|--------------------------------------------------------------------------
*/

                                            $pressureValue = null;
                                            $stormStatus  = null;


                                            if($analysis_type == 'pressure')
                                            {

                                                // آخرین فشار ثبت شده
                                                $pressure = $hole->GetLastPressure();


                                                if($pressure)
                                                {

                                                    // فشار بر حسب پاسکال
                                                    $pressureValue = $pressure->value;


                                                    // وضعیت احتمال طوفان بر اساس پاسکال
                                                    if($pressureValue < 100000)
                                                    {
                                                        $stormStatus = 'زیاد';
                                                    }
                                                    elseif($pressureValue < 101000)
                                                    {
                                                        $stormStatus = 'متوسط';
                                                    }
                                                    else
                                                    {
                                                        $stormStatus = 'کم';
                                                    }

                                                }

                                            }
                                            /*
                                            |--------------------------------------------------------------------------
                                            | تحلیل تابش خورشید
                                            |--------------------------------------------------------------------------
                                            */

                                            $solarValue = null;
                                            $sunHours = null;

                                            if ($analysis_type == 'solar') {

                                                // آخرین مقدار تابش
                                                $solarValue = $hole->GetLastLightValue($end_date);

                                                // تعداد ساعات آفتابی در بازه انتخابی
                                                $sunHours = \App\Models\DataLight::where('hole_id', $hole->id)
                                                    ->whereDate('created_at', '>=', $start_date)
                                                    ->whereDate('created_at', '<=', $end_date)
                                                    ->where('value', '>', 0)
                                                    ->count();
                                            }



                                                ?>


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

                                            @if($analysis_type=='temp')

                                                <td
                                                        style="background:rgba(26,35,126,0.1);
        border:2px solid #1C1678"
                                                        class="p-1 text-center">

                                                    <p class="text-xs font-bold">


                                                        {{ $hourlyAvgTemp ? round($hourlyAvgTemp,2).' °C' : '--' }}

                                                    </p>

                                                </td>

                                                <td
                                                        style="background:rgba(26,35,126,0.1);
        border:2px solid #1C1678"
                                                        class="p-1 text-center">

                                                    <p class="text-xs font-bold">

                                                        {{ $dailyAvgTemp ? round($dailyAvgTemp,2).' °C' : '--' }}
                                                    </p>

                                                </td>

                                                <td
                                                        style="background:rgba(26,35,126,0.1);
        border:2px solid #1C1678"
                                                        class="p-1 text-center">

                                                    <p class="text-xs font-bold">

                                                        {{ $yearlyAvgTemp ? round($yearlyAvgTemp,2).' °C' : '--' }}

                                                    </p>

                                                </td>
                                                <td
                                                        style="background:rgba(26,35,126,0.1);
        border:2px solid #1C1678"
                                                        class="p-1 text-center">

                                                    <p class="text-xs font-bold">

                                                        {{ $maxTemp !== null ? round($maxTemp,2).' °C' : '--' }}

                                                    </p>

                                                </td>
                                                <td
                                                        style="background:rgba(26,35,126,0.1);
        border:2px solid #1C1678"
                                                        class="p-1 text-center">

                                                    <p class="text-xs font-bold">

                                                        {{ $minTemp !== null ? round($minTemp,2).' °C' : '--' }}

                                                    </p>

                                                </td>
{{--                                                <td--}}
{{--                                                        style="background:rgba(26,35,126,0.1);--}}
{{--        border:2px solid #1C1678"--}}
{{--                                                        class="p-1 text-center">--}}

{{--                                                    <p class="text-xs font-bold">--}}

{{--                                                        {{ $sum_high_temp[$hole->id] ?? '--' }}--}}

{{--                                                    </p>--}}

{{--                                                </td>--}}
{{--                                                <td--}}
{{--                                                        style="background:rgba(26,35,126,0.1);--}}
{{--        border:2px solid #1C1678"--}}
{{--                                                        class="p-1 text-center">--}}

{{--                                                    <p class="text-xs font-bold">--}}


{{--                                                        {{ $sum_high_temp[$hole->id] ?? '--' }}--}}
{{--                                                      </p>--}}

{{--                                                  </td>--}}
{{--                                                  <td--}}
{{--                                                          style="background:rgba(26,35,126,0.1);--}}
{{--          border:2px solid #1C1678"--}}
{{--                                                          class="p-1 text-center">--}}

{{--                                                      <p class="text-xs font-bold">--}}

{{--                                                          {{ $sum_zero_to_7[$hole->id] ?? '--' }}--}}
{{--                                                    </p>--}}

{{--                                                </td>--}}


                                            @endif
                                            @if($analysis_type == 'wind')

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold flex items-center justify-center gap-1" dir="ltr">
                                                        <span>{{ $avgWind !== null ? round($avgWind, 2) : '--' }}</span>
                                                        @if($avgWind !== null)
                                                            <span>m/s</span>
                                                        @endif
                                                    </p>
                                                </td>

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold flex items-center justify-center gap-1" dir="ltr">
                                                        <span>{{ $maxDailyWind !== null ? round($maxDailyWind, 2) : '--' }}</span>
                                                        @if($maxDailyWind !== null)
                                                            <span>m/s</span>
                                                        @endif
                                                    </p>
                                                </td>

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold flex items-center justify-center gap-1" dir="ltr">
                                                        <span>{{ $maxMonthlyWind !== null ? round($maxMonthlyWind, 2) : '--' }}</span>
                                                        @if($maxMonthlyWind !== null)
                                                            <span>m/s</span>
                                                        @endif
                                                    </p>
                                                </td>

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold">
                                                        {{ $dominantDirection ?? '--' }}
                                                    </p>
                                                </td>

                                            @endif

                                            @if($analysis_type == 'humidity')


                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">
                                                        {{ $avgHumidity !== null ? round($avgHumidity,2).' %' : '--' }}
                                                    </p>

                                                </td>


                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">
                                                        {{ $minHumidity !== null ? round($minHumidity,2).' %' : '--' }}
                                                    </p>

                                                </td>


                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">
                                                        {{ $maxHumidity !== null ? round($maxHumidity,2).' %' : '--' }}
                                                    </p>

                                                </td>


                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">
                                                        {{ $dewPoint !== null ? round($dewPoint,2).' °C' : '--' }}
                                                    </p>

                                                </td>
                                            @endif
                                            @if($analysis_type == 'rain')

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold">
                                                        {{ $totalDailyRain !== null ? round($totalDailyRain,2).' mm' : '--' }}
                                                    </p>
                                                </td>



                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold">
                                                        {{ $totalMonthlyRain !== null ? round($totalMonthlyRain,2).' mm' : '--' }}
                                                    </p>
                                                </td>

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold">
                                                        {{ $totalYearlyRain !== null ? round($totalYearlyRain,2).' mm' : '--' }}
                                                    </p>
                                                </td>

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold">
                                                        {{ $rainyDays ?? '--' }}
                                                    </p>
                                                </td>

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">
                                                    <p class="text-xs font-bold">
                                                        {{ $rainIntensity !== null ? round($rainIntensity,2).' mm' : '--' }}
                                                    </p>
                                                </td>

                                            @endif
                                            @if($analysis_type == 'soil')

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">
                                                        {{ $soilMoisture !== null
                                                            ? round($soilMoisture,2).' %'
                                                            : '--'
                                                        }}
                                                    </p>

                                                </td>

                                            @endif

                                            @if($analysis_type == 'pressure')


                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">

                                                        {{ $pressureValue !== null
                                                            ? round($pressureValue,2).' Pa'
                                                            : '--'
                                                        }}

                                                    </p>

                                                </td>



                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">

                                                        {{ $stormStatus ?? '--' }}

                                                    </p>

                                                </td>


                                            @endif

                                            @if($analysis_type == 'solar')

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">
                                                        {{ $solarValue !== null ? round((float) $solarValue, 2).' W/m²' : '--' }}
                                                    </p>

                                                </td>

                                                <td class="p-1 text-center"
                                                    style="background:rgba(26,35,126,0.1);border:2px solid #1C1678">

                                                    <p class="text-xs font-bold">
                                                        {{ $sunHours ?? '--' }}
                                                    </p>

                                                </td>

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
