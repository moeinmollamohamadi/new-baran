<div>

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
        </div>

    </div>


    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif

    <div class="mt-4">
        @if (session()->has('error'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                {{ session('error') }}
            </div>
        @endif
        @if (session()->has('success'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                {{ session('success') }}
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
                            شکل
                            :
                            @if($device->type==1)

                                مستطیل
                            @elseif($device->type==2)

                                ذوزنقه
                            @else
                                --
                            @endif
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


                    </x-slot>

                    <x-slot name="buttons">
                        <a href="{{url(route('company.export-device-water-level',['water_level_id'=>$device->id]))}}"
                           class="eleven button text-sm py-2  px-4 ml-1 bg-blue-700 ">
                            <x-icons.export class="w-4 h-4 inline"></x-icons.export>
                            <span>
                                خروجی
                            </span>

                        </a>
                        <button
                                wire:click="refresh('{{ $device->id }}')"
                                wire:loading.attr="disabled"
                                style="background: linear-gradient(90deg, #1DB954, #1DB954);"
                                class="eleven button  text-sm py-2  px-4 ml-1 bg-green-c ">
                            <svg class="h-4 h-4 inline  " aria-hidden="true"
                                 wire:loading.remove
                                 wire:target="refresh('{{ $device->id }}')"
                                 focusable="false" data-prefix="far"
                                 data-icon="sync-alt"
                                 role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>
                            <svg class="h-4 h-4  inline animate animate-spin"
                                 wire:loading
                                 wire:target="refresh('{{ $device->id }}')"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>
                            <span class="inline">بروزرسانی</span>
                            <span class="inline" id="{{$device->id}}"></span>

                        </button>


                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

</div>
