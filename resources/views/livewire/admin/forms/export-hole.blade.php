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
            <x-slot name="title">دریافت خروجی
                ایستگاه

                {{$hole->Name}}

            </x-slot>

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
                    @if (session()->has('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 rounded p-3 text-center my-2">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session()->has('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 rounded p-3 text-center my-2">
                            {{ session('error') }}
                        </div>
                    @endif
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
                                        حذف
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
                                    <x-tailwind-modal.javascript-modal id="delete-temp-{{$q->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div style="border:3px solid #b70000;background: #b7000017" class="bg-red-50 rounded-xl p-1 w-full max-w-md mx-auto text-center space-y-5 relative">

                                            {{-- دکمه بستن --}}
                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-gray-400 hover:text-gray-700 transition"
                                                        @click="hideModal('delete-temp-{{$q->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="flex justify-center pt-1">
                                                <div class="w-14 h-14 rounded-full  bg-red-200 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M14 14.76V5a2 2 0 00-4 0v9.76a4 4 0 104 0z"/>
                                                    </svg>

                                                </div>
                                            </div>

                                            <div class="space-y-2">
                                                <h3 class="text-lg font-bold text-gray-800">
                                                    حذف دما
                                                </h3>

                                                <p class="text-sm py-4 leading-7 text-gray-600">
                                                    آیا از
                                                    حذف دمای
                                                    <span class="font-bold">
                                                        {{$q->temp}}

                                                    </span>
                                                    درتاریخ
                                                <span class="text-center font-bold" style="direction: ltr;display: inline-block">
                                                    {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
                                                </span>
                                                    برای
                                                      ایستگاه
                                                    <u class="font-bold">{{ $hole->Name }}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-5 pt-2">

                                                <button
                                                        type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 transition"
                                                        @click="hideModal('delete-temp-{{$q->id}}')">
                                                    انصراف
                                                </button>

                                                <button
                                                        type="button"
                                                        class="px-5 mr-2 py-2 rounded-lg text-sm text-white bg-red-600 hover:bg-red-700 transition"
                                                        @click="hideModal('delete-temp-{{$q->id}}')"
                                                        wire:click="DeleteTemp({{$q->id}})">
                                                   بله، حذف شود
                                                </button>

                                            </div>
                                        </div>

                                    </x-tailwind-modal.javascript-modal>

                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light p-3 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-center  text-sm text-gray-900 font-light p-3 whitespace-nowrap">
                                                <button @click="showModal('delete-temp-{{$q->id}}')" type="button" class="inline p-3 hover:bg-red-200 rounded text-red-500">
                                                    <x-icons.delete/>
                                                </button>
                                        </td>
                                        <td class="text-sm text-center text-gray-900 font-bold p-3 whitespace-nowrap">
                                           <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                <sup class="degree">°c</sup>
                                            </span>
                                            <span class="inline-block font-italic text-xs" style="direction: ltr">
                                                 {{$q->temp}}
                                            </span>


                                        </td>
                                        <td class="text-sm text-gray-900 font-light p-3 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$q->Date} {$q->Time}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light p-3 whitespace-nowrap">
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
                                        حذف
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
                                    <x-tailwind-modal.javascript-modal id="wind-speed-{{$q->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div style="border:3px solid #00b709;background: rgba(0,183,43,0.05)" class=" rounded-xl p-1 border border-dashed w-full max-w-md mx-auto text-center space-y-5 relative">

                                            {{-- دکمه بستن --}}
                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-red-400 hover:text-red-700 transition"
                                                        @click="hideModal('wind-speed-{{$q->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="flex justify-center pt-1">
                                                <div class="w-14 h-14 rounded-full  bg-green-200 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M3 8h12a3 3 0 100-6m-9 10h13a3 3 0 110 6m-16-2h5"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="space-y-2">
                                                <h3 class="text-lg font-bold text-green-800">
                                                    حذف سرعت باد
                                                </h3>

                                                <p class="text-sm leading-7 py-4 text-gray-600">
                                                    آیا از
                                                    حذف سرعت باد
                                                    <span class="font-bold">
                                                        {{$q->windspeed}}

                                                    </span>
                                                    درتاریخ
                                                    <span class="text-center font-bold" style="direction: ltr;display: inline-block">
                                                    {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
                                                </span>
                                                    برای
                                                    ایستگاه
                                                    <u class="font-bold">{{ $hole->Name }}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-5 pt-2">

                                                <button
                                                        type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 transition"
                                                        @click="hideModal('wind-speed-{{$q->id}}')">
                                                    انصراف
                                                </button>

                                                <button
                                                        type="button"
                                                        class="px-5 mr-2 py-2 rounded-lg text-sm text-white bg-green-600 hover:bg-green-700 transition"
                                                        @click="hideModal('wind-speed-{{$q->id}}')"
                                                        wire:click="WindSpeed({{$q->id}})">
                                                    بله، حذف شود
                                                </button>

                                            </div>
                                        </div>

                                    </x-tailwind-modal.javascript-modal>

                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light p-3 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-center  text-sm text-green-900 font-light p-3 whitespace-nowrap">
                                            <button @click="showModal('wind-speed-{{$q->id}}')" type="button" class="inline p-3 hover:bg-green-200 rounded text-green-500">
                                                <x-icons.delete/>
                                            </button>
                                        </td>

                                        <td class="text-sm text-center text-gray-900 font-bold p-3 whitespace-nowrap">
                                           <span class="inline-block font-italic text-xs" style="font-weight: normal;direction: ltr">
                                                km/h
                                            </span>

                                            {{$q->windspeed}}
                                        </td>
                                        <td class="text-sm text-gray-900 font-light p-3 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$q->Date} {$q->Time}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light p-3 whitespace-nowrap">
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
                                        حذف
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
                                    <x-tailwind-modal.javascript-modal id="rotobat-{{$q->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div style="border:3px solid #b70077;" class="bg-pink-50 rounded-xl p-1  w-full max-w-md mx-auto text-center space-y-5 relative">

                                            {{-- دکمه بستن --}}
                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-red-400 hover:text-gray-700 transition"
                                                        @click="hideModal('rotobat-{{$q->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="flex justify-center pt-1">
                                                <div class="w-14 h-14 rounded-full  bg-pink-200 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-pink-600"
                                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M12 22a7 7 0 007-7c0-4-7-13-7-13S5 11 5 15a7 7 0 007 7z"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="space-y-2">
                                                <h3 class="text-lg font-bold ">
                                                    حذف رطوبت هوا
                                                </h3>

                                                <p class="text-sm py-4 leading-7 text-gray-600">
                                                    آیا از
                                                    حذف رطوبت هوا
                                                    <span class="font-bold">
                                                        {{$q->rotobat}}

                                                    </span>
                                                    درتاریخ
                                                    <span class="text-center font-bold" style="direction: ltr;display: inline-block">
                                                    {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
                                                </span>
                                                    برای
                                                    ایستگاه
                                                    <u class="font-bold">{{ $hole->Name }}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-5 pt-2">

                                                <button
                                                        type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-300 hover:bg-gray-200 transition"
                                                        @click="hideModal('rotobat-{{$q->id}}')">
                                                    انصراف
                                                </button>

                                                <button
                                                        type="button"
                                                        style="background: #b70077;"
                                                        class="px-5 mr-2 py-2 rounded-lg text-sm text-white  hover:bg-pink-700 transition"
                                                        @click="hideModal('rotobat-{{$q->id}}')"
                                                        wire:click="Rotobat({{$q->id}})">
                                                    بله، حذف شود
                                                </button>

                                            </div>
                                        </div>

                                    </x-tailwind-modal.javascript-modal>


                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light p-3 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-center  text-sm text-pink-900 font-light p-3 whitespace-nowrap">
                                            <button @click="showModal('rotobat-{{$q->id}}')" type="button" class="inline p-3 hover:bg-pink-200 rounded text-pink-500">
                                                <x-icons.delete/>
                                            </button>
                                        </td>

                                        <td class="text-sm text-center text-gray-900 font-bold px-6 p-3 whitespace-nowrap">
                                            {{$q->rotobat}}%
                                        </td>
                                        <td class="text-sm text-gray-900 font-light p-3 whitespace-nowrap">

                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{"{$q->Date} {$q->Time}"}}
                                            </p>

                                        </td>
                                        <td class="text-sm text-gray-900 font-light p-3 whitespace-nowrap">
                                            <p class="text-center font-bold" style="direction: ltr;">
                                                {{verta("{$q->Date} {$q->Time}")->format('Y/m/d H:i')}}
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
                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        حذف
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
                                    <x-tailwind-modal.javascript-modal id="delete-pressure-{{$p->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div style="border:3px solid #7a00b7;background: rgba(116,0,183,0.05)" class="rounded-2xl p-3 shadow-xl w-full max-w-md mx-auto text-center space-y-5 relative">
                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-gray-400 hover:text-gray-700 transition"
                                                        @click="hideModal('delete-pressure-{{$p->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            {{-- آیکون فشار هوا --}}
                                            <div class="flex justify-center">
                                                <div class="w-16 h-16 rounded-full bg-purple-100 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-purple-600" width="1em" height="1em" viewBox="0 0 24 24" fill="currentColor" data-d-component="icon" ><path fill-rule="evenodd" d="M17.657 7.343a8 8 0 0 0-11.62 10.99 1 1 0 0 1-1.49 1.334C1.028 15.74 1.156 9.702 4.929 5.93c3.905-3.905 10.237-3.905 14.142 0 3.773 3.773 3.9 9.811.382 13.738a1 1 0 0 1-1.49-1.334 8 8 0 0 0-.306-10.99Z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M17.657 7.343a8 8 0 0 0-11.62 10.99 1 1 0 0 1-1.49 1.334C1.028 15.74 1.156 9.702 4.929 5.93c3.905-3.905 10.237-3.905 14.142 0 3.773 3.773 3.9 9.811.382 13.738a1 1 0 0 1-1.49-1.334 8 8 0 0 0-.306-10.99Z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M17.657 7.343a8 8 0 0 0-11.62 10.99 1 1 0 0 1-1.49 1.334C1.028 15.74 1.156 9.702 4.929 5.93c3.905-3.905 10.237-3.905 14.142 0 3.773 3.773 3.9 9.811.382 13.738a1 1 0 0 1-1.49-1.334 8 8 0 0 0-.306-10.99Z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M17.657 7.343a8 8 0 0 0-11.62 10.99 1 1 0 0 1-1.49 1.334C1.028 15.74 1.156 9.702 4.929 5.93c3.905-3.905 10.237-3.905 14.142 0 3.773 3.773 3.9 9.811.382 13.738a1 1 0 0 1-1.49-1.334 8 8 0 0 0-.306-10.99Z" clip-rule="evenodd"></path><path fill-rule="evenodd" d="M17.657 7.343a8 8 0 0 0-11.62 10.99 1 1 0 0 1-1.49 1.334C1.028 15.74 1.156 9.702 4.929 5.93c3.905-3.905 10.237-3.905 14.142 0 3.773 3.773 3.9 9.811.382 13.738a1 1 0 0 1-1.49-1.334 8 8 0 0 0-.306-10.99Z" clip-rule="evenodd"></path><path d="M10.362 14.853c1.203-1.718 3.765-3.675 5.2-4.698a.456.456 0 0 1 .713.5c-.471 1.697-1.434 4.775-2.636 6.492-.574.82-1.921 1.097-2.786.491-.864-.605-1.065-1.966-.491-2.785Z"></path><path d="M10.362 14.853c1.203-1.718 3.765-3.675 5.2-4.698a.456.456 0 0 1 .713.5c-.471 1.697-1.434 4.775-2.636 6.492-.574.82-1.921 1.097-2.786.491-.864-.605-1.065-1.966-.491-2.785Z"></path><path d="M10.362 14.853c1.203-1.718 3.765-3.675 5.2-4.698a.456.456 0 0 1 .713.5c-.471 1.697-1.434 4.775-2.636 6.492-.574.82-1.921 1.097-2.786.491-.864-.605-1.065-1.966-.491-2.785Z"></path><path d="M10.362 14.853c1.203-1.718 3.765-3.675 5.2-4.698a.456.456 0 0 1 .713.5c-.471 1.697-1.434 4.775-2.636 6.492-.574.82-1.921 1.097-2.786.491-.864-.605-1.065-1.966-.491-2.785Z"></path><path d="M10.362 14.853c1.203-1.718 3.765-3.675 5.2-4.698a.456.456 0 0 1 .713.5c-.471 1.697-1.434 4.775-2.636 6.492-.574.82-1.921 1.097-2.786.491-.864-.605-1.065-1.966-.491-2.785Z"></path></svg>
                                                </div>
                                            </div>

                                            <div class="space-y-3">
                                                <h3 class="text-lg font-bold text-purple-700">
                                                    حذف اطلاعات فشار هوا
                                                </h3>

                                                <p class="text-sm leading-8 py-4 text-gray-600">
                                                    آیا از حذف مقدار فشار هوا
                                                    <span class="font-bold text-purple-600" dir="ltr">
                                                        {{$p->value}} ps
                                                    </span>
                                                    در تاریخ
                                                    <span class="font-bold inline-block text-gray-800" dir="ltr">
                                                            {{verta("{$p->updated_at}")->format('Y/m/d H:i')}}
                                                        </span>
                                                    برای ایستگاه
                                                    <u class="font-bold">{{$hole->Name}}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-4 pt-2">
                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 transition"
                                                        @click="hideModal('delete-pressure-{{$p->id}}')">
                                                    انصراف
                                                </button>

                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-white bg-purple-600 hover:bg-purple-700 shadow-md transition"
                                                        @click="hideModal('delete-pressure-{{$p->id}}')"
                                                        wire:click="DeletePressure({{$p->id}})">
                                                            <span class="inline-flex items-center gap-2">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3M4 7h16"/>
                                                                </svg>
                                                                بله، حذف شود
                                                            </span>
                                                </button>
                                            </div>

                                        </div>
                                    </x-tailwind-modal.javascript-modal>
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-center text-sm p-3 whitespace-nowrap">
                                            <button @click="showModal('delete-pressure-{{$p->id}}')"
                                                    type="button"
                                                    class="inline-flex p-3 hover:bg-purple-200 rounded-xl text-purple-600 transition">
                                                <x-icons.delete/>
                                            </button>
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
                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        حذف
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
                                    <x-tailwind-modal.javascript-modal id="delete-light-{{$l->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div style="border:3px solid #f59e0b;background: rgb(245 158 11 / 12%)" class=" rounded-2xl p-3  shadow-xl w-full max-w-md mx-auto text-center space-y-5 relative">

                                            {{-- دکمه بستن --}}
                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-gray-400 hover:text-gray-700 transition"
                                                        @click="hideModal('delete-light-{{$l->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            {{-- آیکون شدت نور --}}
                                            <div class="flex justify-center ">
                                                <div class="w-16 h-16 rounded-full bg-yellow-200 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M12 3v2m0 14v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M3 12h2m14 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="space-y-3">
                                                <h3 class="text-lg font-bold text-yellow-500">
                                                    حذف اطلاعات شدت نور
                                                </h3>

                                                <p class="text-sm leading-8 py-4 text-gray-600">
                                                    آیا از حذف مقدار شدت نور
                                                    <span class="font-bold text-yellow-600" dir="ltr">
                                                        {{$l->value}} lux
                                                    </span>
                                                    در تاریخ
                                                    <span class="font-bold inline-block text-gray-800" dir="ltr">
                                                            {{verta("{$l->updated_at}")->format('Y/m/d H:i')}}
                                                        </span>
                                                    برای ایستگاه
                                                    <u class="font-bold">{{$hole->Name}}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-4 pt-2">
                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 transition"
                                                        @click="hideModal('delete-light-{{$l->id}}')">
                                                    انصراف
                                                </button>

                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-white bg-yellow-500 hover:bg-yellow-600 shadow-md transition"
                                                        @click="hideModal('delete-light-{{$l->id}}')"
                                                        wire:click="DeleteLight({{$l->id}})">
                                                    <span class="inline-flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3M4 7h16"/>
                                                        </svg>
                                                        بله، حذف شود
                                                    </span>
                                                </button>
                                            </div>

                                        </div>
                                    </x-tailwind-modal.javascript-modal>

                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>

                                        <td class="text-center text-sm p-3 whitespace-nowrap">
                                            <button @click="showModal('delete-light-{{$l->id}}')"
                                                    type="button"
                                                    class="inline-flex p-3 hover:bg-yellow-200 rounded-xl text-yellow-600 transition">
                                                <x-icons.delete/>
                                            </button>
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
                                    <th class="text-sm font-medium text-gray-900 px-6 py-4 text-center">
                                        حذف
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
                                    <x-tailwind-modal.javascript-modal id="delete-wind-direction-{{$w->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div style="border:3px solid #0cb700;background: rgba(40,183,0,0.05)" class="rounded-2xl p-3  shadow-xl w-full max-w-md mx-auto text-center space-y-5 relative">

                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-gray-400 hover:text-gray-700 transition"
                                                        @click="hideModal('delete-wind-direction-{{$w->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            {{-- آیکون جهت باد --}}
                                            <div class="flex justify-center ">
                                                <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M3 8h12a3 3 0 100-6m-9 10h13a3 3 0 110 6m-16-2h5"/>
                                                    </svg>
                                                </div>
                                            </div>

                                            <div class="space-y-3">
                                                <h3 class="text-lg font-bold text-green-700">
                                                    حذف اطلاعات جهت باد
                                                </h3>

                                                <p class="text-sm leading-8 py-4 text-gray-600">
                                                    آیا از حذف جهت باد
                                                    <span class="font-bold text-green-600">
                                                        {{$w->degreeToDirection($w->value)}}
                                                    </span>
                                                    در تاریخ
                                                    <span class="font-bold inline-block text-gray-800" dir="ltr">
                                                        {{verta("{$w->updated_at}")->format('Y/m/d H:i')}}
                                                    </span>
                                                    برای ایستگاه
                                                    <u class="font-bold">{{$hole->Name}}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-4 pt-2">
                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 transition"
                                                        @click="hideModal('delete-wind-direction-{{$w->id}}')">
                                                    انصراف
                                                </button>

                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-white bg-green-600 hover:bg-green-700 shadow-md transition"
                                                        @click="hideModal('delete-wind-direction-{{$w->id}}')"
                                                        wire:click="DeleteWindDirection({{$w->id}})">
                                                    <span class="inline-flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3M4 7h16"/>
                                                        </svg>
                                                        بله، حذف شود
                                                    </span>
                                                </button>
                                            </div>

                                        </div>
                                    </x-tailwind-modal.javascript-modal>
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-center text-sm p-3 whitespace-nowrap">
                                            <button @click="showModal('delete-wind-direction-{{$w->id}}')"
                                                    type="button"
                                                    class="inline-flex p-3 hover:bg-green-200 rounded-xl text-green-600 transition">
                                                <x-icons.delete/>
                                            </button>
                                        </td>
                                        <td class="text-sm text-center text-gray-900  px-6 py-4 whitespace-nowrap">

                                            <u class="text-green-800">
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
                                        حذف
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
                                    <x-tailwind-modal.javascript-modal id="delete-rain-{{$r->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">

                                        <div style="border:3px solid #2563eb;background: #2563eb0f" class="rounded-2xl p-3 border border-blue-200 shadow-xl w-full max-w-md mx-auto text-center space-y-5 relative">

                                            <div class="flex justify-start">
                                                <button
                                                        type="button"
                                                        class="absolute p-2 top-3 left-3 text-gray-400 hover:text-gray-700 transition"
                                                        @click="hideModal('delete-rain-{{$r->id}}')">
                                                    <svg class="w-5 h-5 hover:bg-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                              d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>

                                            {{-- آیکون بارش --}}
                                            <div class="flex justify-center">
                                                <div class="w-16 h-16 rounded-full bg-blue-100 flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-blue-600" xmlns="http://www.w3.org/2000/svg"  width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"  data-d-component="icon" ><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"></path><path d="M16 14v6"></path><path d="M8 14v6"></path><path d="M12 16v6"></path></svg>
                                                </div>
                                            </div>

                                            <div class="space-y-3">
                                                <h3 class="text-lg font-bold text-blue-700">
                                                    حذف اطلاعات بارش
                                                </h3>

                                                <p class="text-sm leading-8 py-4 text-gray-600">
                                                    آیا از حذف مقدار بارش
                                                    <span class="font-bold text-blue-600" dir="ltr">
                                                        {{$r->amount_rain}} mm
                                                    </span>
                                                    از تاریخ
                                                    <span class="font-bold inline-block text-gray-800" dir="ltr">
                                                            {{verta($r->start_rain)->format('Y/m/d H:i')}}
                                                        </span>
                                                    تا
                                                    <span class="font-bold inline-block text-gray-800" dir="ltr">
                                                        {{verta($r->end_rain)->format('Y/m/d H:i')}}
                                                    </span>
                                                    برای ایستگاه
                                                    <u class="font-bold">{{$hole->Name}}</u>
                                                    اطمینان دارید؟
                                                </p>
                                            </div>

                                            <div class="flex items-center justify-center gap-4 pt-2">
                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-gray-600 bg-gray-100 hover:bg-gray-200 transition"
                                                        @click="hideModal('delete-rain-{{$r->id}}')">
                                                    انصراف
                                                </button>

                                                <button type="button"
                                                        class="px-5 py-2 rounded-lg text-sm text-white bg-blue-600 hover:bg-blue-700 shadow-md transition"
                                                        @click="hideModal('delete-rain-{{$r->id}}')"
                                                        wire:click="DeleteRain({{$r->id}})">
                                                    <span class="inline-flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4h6v3M4 7h16"/>
                                                        </svg>
                                                        بله، حذف شود
                                                    </span>
                                                </button>
                                            </div>

                                        </div>
                                    </x-tailwind-modal.javascript-modal>
                                    <tr class="bg-white border-b">
                                        <td class="text-center text-sm text-gray-900 font-light px-6 py-4 whitespace-nowrap">
                                            {{$key+1}}
                                        </td>
                                        <td class="text-center text-sm p-3 whitespace-nowrap">
                                            <button @click="showModal('delete-rain-{{$r->id}}')"
                                                    type="button"
                                                    class="inline-flex p-3 hover:bg-blue-200 rounded-xl text-blue-600 transition">
                                                <x-icons.delete/>
                                            </button>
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
{{--<script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>--}}
{{--<script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>--}}
{{--<script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>--}}
{{--<link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">--}}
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
