<div>

    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">

    @endpush


    @push('scripts')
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
    @endpush

    <div class="md:grid md:grid-cols-3 md:gap-6">


        <x-section-title>
            <x-slot name="title">دریافت خروجی ایستگاه</x-slot>

            <x-slot name="description">
                همکار محترم شما میتوانید خروجی داده های 60 روزگذشته رادریافت نمایید.
            </x-slot>

        </x-section-title>


        <div class="mt-5 md:mt-0 md:col-span-2 md:col-start-1">


            <div class="shadow overflow-hidden sm:rounded-md">
                <div class="px-4 py-5 bg-white sm:p-6">
                    <div class="grid grid-cols-6 gap-4">

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="start_date" value="تاریخ شروع"/>
                            <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full"
                                     value="{{ $start_date }}"/>
                            <x-input-error for="start_date" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="end_date" value="تاریخ پایان"/>
                            <x-input wire:ignore type="text" id="end_date" class="mt-1 block w-full"
                                     value="{{ $end_date }}"/>
                            <x-input-error for="end_date" class="mt-2"/>
                        </div>

                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="type" value="نوع خروجی"/>
                            <select id="type" class="form-input rounded-md shadow-sm mt-1 block w-full"
                                    wire:model="type">
                                <option value="">انتخاب کنید</option>
                                <option value="temp">دما</option>
                                <option value="maxmintemp">بیشینه، کمینه دما</option>
                                <option value="wind">سرعت باد</option>
                                <option value="Humidity">رطوبت هوا</option>
                                <option value="maxminhumidity">بیشینه، کمینه رطوبت هوا</option>

                                <option value="weather">تمام اطلاعات وضعیت جوی</option>

                                <option value="rain">بارش</option>
                                <option value="light">نور</option>
                                <option value="pressure">فشارهوا</option>
                                <option value="wind_direction">جهت باد</option>
                                <option value="greenwich">گرینویچ</option>

                            </select>
                            <x-input-error for="type" class="mt-2"/>
                        </div>


                    </div>
                </div>


                <div class="flex items-center justify-end px-4 py-3 bg-white text-right sm:px-6">
                    <x-action-message class="ml-3 p-2" on="saved">
                        تولید و ارسال شد.
                    </x-action-message>

                    <x-button wire:click="print()" class="p-2 mx-2" color="blue">
                        مشاهده خروجی
                    </x-button>

                    <x-button wire:click="store()" class="p-2" color="green">
                        دریافت
                    </x-button>

                </div>

                <div class="p-6 bg-white">
                    @if($type=='temp')
                        @if(isset($temps))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی دماها از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        دما
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($temps as $key => $q)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                           <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                <sup class="degree">°c</sup>
                                            </span>
                                            <span class="inline-block font-italic text-xs" style="direction: ltr">
                                                 {{$q->temp}}
                                            </span>


                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$q->Date} {$q->Time}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        @endif

                    @elseif($type=='maxmintemp')
                        @if(isset($maxmintemp))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی بیشینه و کمینه دماها از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        بیشینه دما
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        کمینه دما
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($maxmintemp as $key => $q)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                           <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                <sup class="degree">°c</sup>
                                            </span>
                                            <span class="inline-block font-italic text-xs" style="direction: ltr">
                                                 {{$q->temp_max}}
                                            </span>


                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                           <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                <sup class="degree">°c</sup>
                                            </span>
                                            <span class="inline-block font-italic text-xs" style="direction: ltr">
                                                 {{$q->temp_min}}
                                            </span>



                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$q->Date} {$q->Time}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        @endif

                    @elseif($type=='wind')
                        @if(isset($wind))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی سرعت باد از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        سرعت باد
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($wind as $key => $q)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                           <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                km/h
                                            </span>

                                            {{$q->windspeed}}
                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$q->Date} {$q->Time}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        @endif

                    @elseif($type=='Humidity')
                        @if(isset($Humidity))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی رطوبت هوا از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        رطوبت هوا
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($Humidity as $key => $q)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                            {{$q->rotobat}}%
                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$q->Date} {$q->Time}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        @endif


                    @elseif($type=='maxminhumidity')
                        @if(isset($maxminhumidity))

                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی بیشینه و کمینه رطوبت هوا از تاریخ

                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                {{ verta($start_date)->format('Y/m/d') }}
            </span>

                                تا

                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                {{ verta($end_date)->format('Y/m/d') }}
            </span>
                            </h3>

                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>

                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>

                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        بیشینه رطوبت هوا
                                    </th>

                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        کمینه رطوبت هوا
                                    </th>

                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>

                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (هجری شمسی)
                                    </th>

                                </tr>
                                </thead>

                                <tbody>

                                @foreach($maxminhumidity as $key => $q)

                                    <tr class="bg-white border-b">

                                        <td class="text-center text-sm text-gray-900 px-6 py-4">
                                            {{ $key + 1 }}
                                        </td>

                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4">
                                            {{ $q->humidity_max }}%
                                        </td>

                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4">
                                            {{ $q->humidity_min }}%
                                        </td>

                                        <td class="text-sm text-gray-900 px-6 py-4">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{ "{$q->Date} {$q->Time}" }}
                                            </p>
                                        </td>

                                        <td class="text-sm text-gray-900 px-6 py-4">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{ verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i') }}
                                            </p>
                                        </td>

                                    </tr>

                                @endforeach

                                </tbody>
                            </table>

                        @endif

                    @elseif($type=='pressure')
                        @if(isset($pressure))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی میزان فشار هوا از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        فشار هوا
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($pressure as $key => $p)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                            <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                ps
                                            </span>

                                            {{$p->value}}

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$p->updated_at}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$p->updated_at}")->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        @endif
                    @elseif($type=='light')
                        @if(isset($light))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی میزان شدت نور از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        شدت نور
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($light as $key => $l)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                             <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                lux
                                            </span>

                                            {{$l->value}}

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$l->updated_at}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$l->updated_at}")->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        @endif

                    @elseif($type=='wind_direction')
                        @if(isset($wind_direction))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی میزان جهت باد از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        جهت باد
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ (میلادی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($wind_direction as $key => $w)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900  px-6 py-4 whitespace-nowrap">

                                            <u class="text-green-600">
                                                {{$w->degreeToDirection($w->value)}}
                                            </u>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$w->updated_at}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$w->updated_at}")->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        @endif

                    @elseif($type=='rain')
                        @if(isset($rain))
                            <h3 class="text-md my-4 text-center font-bold">
                                نمایش خروجی میزان بارش هوا از تاریخ
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                        {{verta($start_date)->format('Y/m/d')}}
                                    </span>
                                تا
                                <span class="text-pink-600 inline-block" style="direction: ltr;">
                                    {{verta($end_date)->format('Y/m/d')}}
                                    </span>

                            </h3>
                            <table class="min-w-full">
                                <thead class="border-b">
                                <tr>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        #
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        مقدار بارش
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ شروع(هجری شمسی)
                                    </th>
                                    <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        تاریخ پایان(هجری شمسی)
                                    </th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($rain as $key => $r)
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold px-6 py-4 whitespace-nowrap">
                                            {{$r->amount_rain}}mm
                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta($r->start_rain)->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta($r->end_rain)->format('Y/m/d H:i')}}
                                            </p>

                                        </td>
                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                            <p class="py-3 font-bold text-lg">
                                مجموع بارش:
                                {{$rain->sum('amount_rain')}}mm
                            </p>

                        @endif



                    @endif


                </div>

            </div>

        </div>

    </div>

</div>


{{--<div>--}}

{{--    @push('head')--}}
{{--        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>--}}
{{--        <script src="https://unpkg.com/persian-date@latest/dist/persian-date.min.js"></script>--}}
{{--        <script src="https://unpkg.com/persian-datepicker@latest/dist/js/persian-datepicker.min.js"></script>--}}
{{--        <link rel="stylesheet" href="https://unpkg.com/persian-datepicker@latest/dist/css/persian-datepicker.min.css">--}}
{{--    @endpush--}}

{{--    @push('scripts')--}}
{{--        <script>--}}
{{--            $(document).ready(function() {--}}
{{--                $("#start_date").pDatepicker({--}}
{{--                    format: 'YYYY/MM/DD',--}}
{{--                    initialValueType: 'gregorian',--}}
{{--                    onSelect: function(unix){--}}
{{--                        livewire.emit('setStartDate', unix);--}}
{{--                    }--}}
{{--                });--}}
{{--                $("#end_date").pDatepicker({--}}
{{--                    format: 'YYYY/MM/DD',--}}
{{--                    initialValueType: 'gregorian',--}}
{{--                    onSelect: function(unix){--}}
{{--                        livewire.emit('setEndDate', unix);--}}
{{--                    }--}}
{{--                });--}}
{{--            });--}}
{{--        </script>--}}
{{--    @endpush--}}

{{--    <x-form-section submit="store">--}}
{{--        <x-slot name="title">--}}
{{--            دریافت خروجی ایستگاه--}}
{{--        </x-slot>--}}

{{--        <x-slot name="description">--}}
{{--           همکار محترم شما میتوانید خروجی داده های 60 روزگذشته رادریافت نمایید.--}}
{{--        </x-slot>--}}

{{--        <x-slot name="form">--}}

{{--            <div class="col-span-6 sm:col-span-4">--}}
{{--                <x-label for="start_date" value="تاریخ شروع"/>--}}
{{--                <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full" value="{{ $start_date }}"/>--}}
{{--                <x-input-error for="start_date" class="mt-2"/>--}}
{{--            </div>--}}

{{--            <div class="col-span-6 sm:col-span-4">--}}
{{--                <x-label for="end_date" value="تاریخ پایان"/>--}}
{{--                <x-input wire:ignore type="text" id="end_date" class="mt-1 block w-full" value="{{ $end_date }}" />--}}
{{--                <x-input-error for="end_date" class="mt-2"/>--}}
{{--            </div>--}}

{{--            <div class="col-span-6 sm:col-span-4">--}}
{{--                <x-label for="end_date" value="نوع خروجی"/>--}}
{{--                <div class="mb-1"></div>--}}
{{--                <label--}}
{{--                    class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">--}}
{{--                    <input type="radio"--}}
{{--                           wire:loading.attr="disable"--}}
{{--                           wire:model.lazy="type"--}}
{{--                           name="type"--}}
{{--                           value="weather"--}}
{{--                           checked--}}
{{--                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">--}}
{{--                    وضعیت جوی--}}
{{--                </label>--}}
{{--            </div>--}}
{{--        </x-slot>--}}

{{--        <x-slot name="actions">--}}

{{--            <x-action-message class="ml-3 p-2" on="saved">--}}
{{--                تولید و ارسال شد.--}}
{{--            </x-action-message>--}}

{{--            <x-button class="p-2">--}}
{{--                دریافت--}}
{{--            </x-button>--}}
{{--        </x-slot>--}}
{{--    </x-form-section>--}}
{{--</div>--}}
