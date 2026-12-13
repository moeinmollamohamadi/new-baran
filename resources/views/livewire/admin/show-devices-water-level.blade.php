<div>
    <style>
        .button-25 {
            background-color: #36A9AE;
            background-image: linear-gradient(#37ADB2, #329CA0);
            border: 1px solid #2A8387;
            border-radius: 4px;
            box-shadow: rgba(0, 0, 0, 0.12) 0 1px 1px;
            color: #FFFFFF;
            cursor: pointer;
            display: block;
            font-size: 13px;
            line-height: 100%;
            margin: 0;
            outline: 0;
            padding: 10px 12px 10px;
            text-align: center;
            transition: box-shadow .05s ease-in-out,opacity .05s ease-in-out;
            user-select: none;
            -webkit-user-select: none;
            touch-action: manipulation;
        }
    </style>

    @extends('layouts.style-water-level')

    <div class="w-full text-right px-2 py-2">


        <div class="lg:flex justify-content-start gap-4">
            <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled"
                   class="w-full mb-1 pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 bg-white md:w-1/3 border-0 text-gray-600 font-medium"
                   placeholder="جست و جو ..">
            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                <option value="0">همه چاه ها</option>
                @foreach($holes as $hole)
                    <option value="{{ $hole->id }}">
                        {{$hole->id}}
                        -
                        چاه
                        {{ $hole->Name }}
                    </option>
                @endforeach

            </select>
            <div >
                <div class="lg:flex justify-between items-center">
                    <div class=" rounded-lg relative mr-2">
                        <a href="{{ route('nAdmin.add-device-water-level') }}"
                           class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
        <span class="md:ml-2">
                <x-icons.plus class="w-5 h-5"/>
        </span>
                            <span class="hidden md:block">
             ثبت دستگاه جدید سطح آب
        </span>
                        </a>
                    </div>
                    {{--            <div class=" rounded-lg relative mr-2">--}}
                    {{--                <a href="{{ route('nAdmin.support-soil-moisture') }}" class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">--}}
                    {{--                    <span class="md:ml-2">--}}
                    {{--                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32"><path fill="currentColor" d="M9 11a7 7 0 1 1 14 0a1 1 0 1 0 2 0a9 9 0 1 0-14.385 7.212a9 9 0 0 0 3.558 1.602a2 2 0 1 0 .216-2A7 7 0 0 1 9 11m1 0a6 6 0 1 1 7.913 5.689A3 3 0 0 0 16 16c-.727 0-1.393.259-1.913.689A6 6 0 0 1 10 11m6 11a3 3 0 0 0 2.83-4h5.67a3.5 3.5 0 0 1 3.5 3.5v.5c0 2.393-1.523 4.417-3.685 5.793C22.141 29.177 19.198 30 16 30s-6.14-.823-8.315-2.207C5.523 26.417 4 24.393 4 22v-.5A3.5 3.5 0 0 1 7.5 18h1.359a10 10 0 0 0 4.662 2.69c.54.791 1.45 1.31 2.479 1.31"/></svg>--}}
                    {{--                    </span>--}}
                    {{--                    <span class="hidden md:block">--}}
                    {{--                         پشتیبانی--}}
                    {{--                    </span>--}}
                    {{--                </a>--}}
                    {{--            </div>--}}

                </div>
            </div>
        </div>

    </div>
    <div class=" rounded-lg relative mr-2">
        <a href="{{ route('nAdmin.support-water-levels') }}" class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
                    <span class="md:ml-2">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32"><path fill="currentColor" d="M9 11a7 7 0 1 1 14 0a1 1 0 1 0 2 0a9 9 0 1 0-14.385 7.212a9 9 0 0 0 3.558 1.602a2 2 0 1 0 .216-2A7 7 0 0 1 9 11m1 0a6 6 0 1 1 7.913 5.689A3 3 0 0 0 16 16c-.727 0-1.393.259-1.913.689A6 6 0 0 1 10 11m6 11a3 3 0 0 0 2.83-4h5.67a3.5 3.5 0 0 1 3.5 3.5v.5c0 2.393-1.523 4.417-3.685 5.793C22.141 29.177 19.198 30 16 30s-6.14-.823-8.315-2.207C5.523 26.417 4 24.393 4 22v-.5A3.5 3.5 0 0 1 7.5 18h1.359a10 10 0 0 0 4.662 2.69c.54.791 1.45 1.31 2.479 1.31"/></svg>
                    </span>
            <span class="hidden md:block">
                         پشتیبانی
                    </span>
        </a>
    </div>


    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif

    <div class="mt-4">
        <div class="col-span-6 sm:col-span-6">
            @if (session()->has('errorWaterLevel'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('errorWaterLevel') }}
                </div>
            @endif
        </div>
        @if (session()->has('success'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                {{ session('success') }}
            </div>
        @endif

    @if (session()->has('error'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                {{ session('error') }}
            </div>
        @endif

        @push('scripts')
            <script>
                setTimeout(function () {

                    window.location.href = window.location;
                }, 75000);
            </script>
            <script type="text/javascript">

                Livewire.on('refresh', ($id) => {
                    var seconds = 30;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById($id).innerHTML = seconds--;
                    }, 1100);
                    setTimeout(function () {

                        window.location.href = window.location;
                    }, 30000);
                })

            </script>

        @endpush

        <x-tailwind-list.list>
            @foreach($devices as $device)
                @php($date=$device->LasteData())
                @php($astane=$device->CalculateMinMax())

                <x-tailwind-list.item>

                    <div class="flex flex-col">
                        <x-slot name="rslot">
                            <!-- تاریخ بروز رسانی و دکمه بروز رسانی -->
                            <div class="flex justify-between ">
                                <div class="">
                                    بروزرسانی:
                                    <p class="font-bold text-purple-700" style="direction: ltr;text-align: left; display: inline-block;">
                                        {{$date['update_at']}}
                                    </p>
                                </div>
                                <button
                                        wire:click="refresh('{{ $device->id }}')"
                                        wire:loading.attr="disabled"
                                        style="background: linear-gradient(90deg, #1E40AF, #3B82F6); border-radius: 20px;"
                                        class="eleven button text-sm py-2 px-4 bg-blue-500!">
                                    <svg class="h-4 h-4 inline" aria-hidden="true"
                                         wire:loading.remove
                                         wire:target="refresh('{{ $device->id }}')"
                                         focusable="false" data-prefix="far"
                                         data-icon="sync-alt"
                                         role="img"
                                         xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                              d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56 2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                    </svg>
                                    <svg class="h-4 h-4 inline animate animate-spin"
                                         wire:loading
                                         wire:target="refresh('{{ $device->id }}')"
                                         aria-hidden="true" focusable="false" data-prefix="far"
                                         data-icon="sync-alt" role="img"
                                         xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 512 512">
                                        <path fill="currentColor"
                                              d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56 2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                    </svg>
                                    <span class="inline">بروزرسانی</span>
                                    <span class="inline" id="{{$device->id}}"></span>
                                </button>
                            </div>

                            <!-- پایش استخر کشاورزی -->
                            <p class="font-bold text-lg  ml-3">
                                {{ $device->number??'' }} -
                                پایش استخر کشاورزی
                                {{ $device->name }}
                            </p>
                        </x-slot>
                    </div>

                @if(isset($date['volume'])&&$date['volume']!='--')
                        @php($darsad=($date['volume']*100)/$device->volume)
                            @else
                                @php($darsad=5)
                            @endif
                    <x-slot name="title">
                        <div class="grid justify-center items-center grid-cols-1 md:grid-cols-3 gap-4 mr-5 ml-5">
                            <div class="mx-auto md:col-span-1 flex justify-center  pr-8">

                                <div class="pool-container relative">
                                    <!-- Pool with border and water level -->
                                    <div class="@if($device->type==1) pool1 @elseif($device->type==2) pool2 @endif relative border-2 border-gray-500 w-40 h-60">
                                        <!-- Water level (50% height of pool) -->
                                        <div style="height: {{$darsad}}%;" class="water bg-blue-400"></div>
                                        <span style="font-size: 10px;bottom: {{$darsad}}%;" class="absolute text-white font-bold right-0 bg-blue-900 p-1  mr-3 rounded-md opacity-80">
                                            {{$date['height']??'--'}}m

                                        </span>
                                    </div>

                                    @if($device->type==1)

                                        <!-- Right double arrow for water level -->
                                        <div class="absolute flex items-center justify-center" style="left: -40px; bottom: 0; height: 100%;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-8" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M11.3 19.5v-15h2.4v15H17L12.5 24L8 19.5zM12.5 0L17 4.5H8z"/>
                                            </svg>
                                            <span class="absolute text-blue-800 font-bold bg-gray-800 px-2 py-1 ml-3 rounded-md opacity-80" style="left:-30px; bottom: 42%;font-size: 8px">{{$device->depth??'--'}}m</span>
                                        </div>

                                        <!-- Bottom double arrow for width -->
                                        <div class="absolute  w-full flex justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-full" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M19.235 13.234H4.765v3.494L0 11.964l4.765-4.765v3.494h14.47V7.199L24 11.964l-4.765 4.765z"/>
                                            </svg>
                                            <span style="font-size: 8px; bottom: 5px; height: 100%;" class="absolute text-blue-800 text-xs font-bold bg-gray-800 px-2 py-1 rounded-md opacity-80 ">{{$device->width??'--'}}m</span>
                                        </div>
                                    @elseif($device->type==2)
                                        <!-- Left double arrow for height -->
                                        <div class="absolute flex items-center justify-center" style="right:-30px; top: 0; height: 100%;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-8" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M11.3 19.5v-15h2.4v15H17L12.5 24L8 19.5zM12.5 0L17 4.5H8z"/>
                                            </svg>
                                            <span class="absolute text-blue-800 font-bold bg-gray-800 px-2 py-1 mr-3 rounded-md opacity-80" style="right:-30px; top: 42%;font-size: 8px">{{$device->small_width??'--'}}m</span>
                                        </div>

                                        <!-- Right double arrow for water level -->
                                        <div class="absolute flex items-center justify-center" style="left: -40px; bottom: 0; height: 100%;">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-full w-8" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M11.3 19.5v-15h2.4v15H17L12.5 24L8 19.5zM12.5 0L17 4.5H8z"/>
                                            </svg>
                                            <span class="absolute text-blue-800 font-bold bg-gray-800 px-2 py-1 ml-3 rounded-md opacity-80" style="left:-30px; bottom: 42%;font-size: 8px">{{$device->big_width??'--'}}m</span>
                                        </div>

                                        <!-- Bottom double arrow for width -->
                                        <div class="absolute  w-full flex justify-center">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-full" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M19.235 13.234H4.765v3.494L0 11.964l4.765-4.765v3.494h14.47V7.199L24 11.964l-4.765 4.765z"/>
                                            </svg>
                                            <span style="font-size: 8px; bottom: 2px; height: 100%;" class="absolute text-blue-800 text-xs font-bold bg-gray-800 px-2 py-1 rounded-md opacity-80 ">{{$device->big_length??'--'}}m</span>
                                        </div>
                                        <!-- Bottom double arrow for width -->

                                        <div class="absolute flex items-center justify-center" style="left: 70px; top: -25px; ">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-full" viewBox="0 0 24 24">
                                                <path fill="currentColor" d="M19.235 13.234H4.765v3.494L0 11.964l4.765-4.765v3.494h14.47V7.199L24 11.964l-4.765 4.765z"/>
                                            </svg>
                                            <span style="bottom: 42%;font-size: 8px" class="absolute  text-blue-800 text-xs font-bold bg-gray-800 px-2 py-1 rounded-md opacity-80 ">{{$device->small_length??'--'}}m</span>
                                        </div>
                                    @endif
                                </div>

                            </div>
                            <div class="mx-auto ml-36 md:col-span-pr-8 lg:pt-3 flex justify-center">
                                <ul class="text-sm font-weight-normal" style="font-weight: normal">
                                    <li class="pt-2 text-green-700 font-bold ">
                                        آستانه حداکثر :
                                        <span class="font-bold ">
                                            {{$astane['max']??'--'}}m
                                        </span>
                                    </li>
                                    <li class="pt-2 ">
                                        سطح آب:
                                        <span class="font-bold text-blue-700">
                                            {{$date['height']??'--'}}m

                                        </span>
                                    </li>

                                    <li class="pt-2 ">
                                        شوری آب:
                                        <span class="font-bold text-blue-700">
                                        {{$date['saltiness']}}
                                        </span>
                                    </li>
                                    <li class="pt-2">
                                        اکسیژن آب:
                                        <span class="font-bold text-blue-700">
                                        %{{$date['oxygen']}}
                                         </span>
                                    </li>
                                    <li class="pt-2">
                                        حجم آب استخر
                                        :
                                        <span class="font-bold text-blue-700">
                                            {{$date['volume']}}
                                            مترمکعب
                                        </span>


                                    </li>

                                    <li class="pt-2 text-yellow-600 font-bold ">
                                        آستانه حداقل :
                                        <span class="">
                                            {{$astane['min']*100??'--'}}cm
                                        </span>
                                    </li>


                                </ul>


                            </div>

                            <div class="relative flex items-center justify-center mt-8 ">


                                <?php
                                    if ($darsad>100)$darsad=100;
                                    $radius = 45;
                                    $circumference = 2 * M_PI * $radius; // محیط دایره
                                    $redPercent = max(5, 100 - $darsad); // حداقل ۵٪ برای نمایش بهتر
                                    $bluePercent = 100 - $redPercent;

                                    $redDash = 100 * $circumference;
                                    $blueDash = ($bluePercent / 100) * $circumference;
                                ?>

                                <svg class="w-40 h-40 transform -rotate-90" viewBox="0 0 100 100">
                                    <!-- دایره پس‌زمینه -->
                                    <circle cx="50" cy="50" r="45" stroke="#E0E0E0" stroke-width="10" fill="transparent"></circle>

                                    <!-- دایره قرمز (حداقل 5٪) -->
                                    <circle cx="50" cy="50" r="45" stroke="red" stroke-width="10" fill="transparent"
                                            stroke-dasharray="{{ $redDash }} {{ $circumference - $redDash }}" stroke-linecap="round"></circle>

                                    <!-- دایره آبی (80٪ یا مقدار $darsad) -->
                                    <circle cx="50" cy="50" r="45" stroke="#00AAFF" stroke-width="10" fill="transparent"
                                            stroke-dasharray="{{ $blueDash }} {{ $circumference - $blueDash }}"
                                            stroke-dashoffset="{{ $redDash }}" stroke-linecap="round"></circle>
                                </svg>

                                <span class="absolute text-center text-2xl font-bold text-blue-700">{{round($darsad,1)}}%</span>
                            </div>


                        </div>

                    </x-slot>
                    <x-slot name="status">



                    </x-slot>

                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            چاه
                            :
                            @if($device->Hole())
                                {{ $device->Hole()->Name }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            نوع
                            :
                            @if($device->type==1)

                                مستطیل
                            @elseif($device->type==2)

                                ذوزنقه
                            @else
                                --
                            @endif
                        </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                شماره سیمکارت
                                :
                                {{ $device->sim_number ?? '--' }}
                            </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            شماره
                            :

                            {{ $device->number??'---' }}


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            فاصله سنسورتالبه استخر
                            :

                            {{$device->distance}}سانتی متر


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            حجم استخر
                            :

                           {{$device->volume}}مترمکعب


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            تاریخ نصب
                            :

                            {{ $device->Installation_date?verta($device->Installation_date)->format('Y/m/d'):'---' }}


                        </x-tailwind-badge.badge>

                    </x-slot>


                    <x-slot name="buttons">

                        <x-tailwind-btn.link-btn
                                href="{{route('nAdmin.edit-device-water-level',['water_level_id'=>$device->id] )}}"
                                color="purple"
                                title="ویرایش"
                                class="p-1 mr-auto">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>
                        <x-tailwind-btn.link-btn
                                href="{{route('nAdmin.add-owner-device-water-level',['water_level_id'=>$device->id] )}}"
                                color="green"
                                title="انتصاب کشاورز"
                                class="p-1 mr-1">
                            <x-icons.add class="w-4 h-4"></x-icons.add>
                        </x-tailwind-btn.link-btn>
                        <x-tailwind-btn.link-btn
                                href="{{route('nAdmin.owners-device-water-level',['water_level_id'=>$device->id] )}}"
                                color="green"
                                title="لیست کشاورزان"
                                class="p-1 mr-1">
                            <x-icons.farmer class="w-4 h-4"></x-icons.farmer>
                        </x-tailwind-btn.link-btn>
                        <x-tailwind-btn.link-btn
                                href="{{route('nAdmin.export-device-water-level',['water_level_id'=>$device->id] )}}"
                                color="blue"
                                title="دریافت خروجی دستگاه سطح آب"
                                class="p-1 mr-1">
                            <x-icons.export class="w-4 h-4"></x-icons.export>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-btn.link-btn
                                href="{{route('nAdmin.add-api-device-water-level',['water_level_id'=>$device->id] )}}"
                                color="yellow"
                                title="انتصاب همکارا"
                                class="p-1 mr-1">
                            <x-icons.add class="w-4 h-4"></x-icons.add>
                        </x-tailwind-btn.link-btn>
                        <x-tailwind-btn.link-btn
                                href="{{route('nAdmin.apis-device-water-level',['water_level_id'=>$device->id] )}}"
                                color="yellow"
                                title="لیست همکاران"
                                class="p-1 mr-1">

                            <x-icons.api class="w-4 h-4"></x-icons.api>
                        </x-tailwind-btn.link-btn>

                    </x-slot>
                    <div class="w-full gap-2 text-sm lg:flex  mt-5 mb-5   items-center justify-center">

                            <?php
                            $command_date='ctc:'.now()->format('y-m-d-H-i');
                            $command_mobile='sim:'.$device->sim_number;
                            ?>

                        <button wire:click="SendCommandsWaterLevel('{{$device->id}}','+ST5',1)" wire:target="SendCommandsWaterLevel('{{ $device->id }}','+ST5',1)" style="background-color: initial;background-image: linear-gradient(-180deg, #008d7c, #88fadf);" class="button-25 inline-block action-btn">
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendCommandsWaterLevel('{{ $device->id }}','+ST5',1)"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            بروزرسانی
                            <span class="inline" id="timerconnand1{{$device->id}}"></span>

                        </button>
                        <button wire:click="SendCommandsWaterLevel('{{$device->id}}','+ST2',2)" wire:target="SendUrlWaterLevel('{{ $device->id }}','+ST2',2)" style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #eccc29 0, #e76600 100%);;" class="button-25 inline-block action-btn">
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                  wire:target="SendCommandsWaterLevel('{{ $device->id }}','+ST2',2)"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            ریست
                            <span class="inline" id="timerconnand2{{$device->id}}"></span>

                        </button>

                        <button wire:click="SendCommandsWaterLevel('{{$device->id}}','{{$command_date}}',3)" wire:target="SendUrlWaterLevel('{{ $device->id }}','{{$command_date}}',3)"  style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #5a68ff 0, #5490ff 100%);;" class="button-25 inline-block action-btn">
                            تنظیم تاریخ
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendCommandsWaterLevel('{{$device->id}}','{{$command_date}}',3)"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            <span class="inline" id="timerconnand3{{$device->id}}"></span>

                        </button>
                        <button wire:click="SendUrlWaterLevel('{{ $device->id }}','{{$command_mobile}}',4)" wire:target="SendUrlWaterLevel('{{ $device->id }}','{{$command_mobile}}',4)"  style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #33d095 0, #007549 100%);;" class="button-25 inline-block action-btn">
                            تنظیم موبایل (url)
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendUrlWaterLevel('{{ $device->id }}','{{$command_mobile}}',4)"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            <span class="inline" id="timerconnand4{{$device->id}}"></span>

                        </button>
                        <button wire:click="SendSmsConfigWaterLevel('{{ $device->id }}',5)" wire:target="SendSmsConfigWaterLevel('{{ $device->id }}',5)" style="background-color: initial; background-image: radial-gradient(100% 100% at 100% 0, #3377d0 0, #004075 100%);;" class="button-25 inline-block action-btn">
                            تنظیم موبایل (پیامکی)
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendSmsConfigWaterLevel('{{ $device->id }}',5)"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            <span class="inline" id="timerconnand5{{$device->id}}"></span>

                        </button>
                        @push('scripts')
                            <script type="text/javascript">

                                Livewire.on('timerconnand1{{$device->id}}', () => {
                                    var seconds = 60;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand1{{$device->id}}').innerHTML = seconds--;
                                    }, 800);
                                })
                                Livewire.on('timerconnand2{{$device->id}}', () => {
                                    var seconds = 60;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand2{{$device->id}}').innerHTML = seconds--;
                                    }, 800);
                                })
                                Livewire.on('timerconnand3{{$device->id}}', () => {
                                    var seconds = 60;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand3{{$device->id}}').innerHTML = seconds--;
                                    }, 800);
                                })
                                Livewire.on('timerconnand4{{$device->id}}', () => {
                                    var seconds = 300;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand4{{$device->id}}').innerHTML = seconds--;
                                    }, 1100);
                                })
                                Livewire.on('timerconnand5{{$device->id}}', () => {
                                    var seconds = 300;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand5{{$device->id}}').innerHTML = seconds--;
                                    }, 1100);
                                })

                            </script>
                        @endpush

                    </div>








                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>







    </div>

{{--    <div class="mt-2">{{ $devices->links() }}</div>--}}

</div>
