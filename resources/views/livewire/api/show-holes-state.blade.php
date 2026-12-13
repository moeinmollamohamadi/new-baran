<div>

    @push('scripts')

        <script src="{{url('gauge/gauge.js')}}"></script>
        <script src="{{url('gauge/gauge.min.js')}}"></script>


        <script>

            function change() {
                var x = document.getElementById("light-text");
                if (x.innerHTML === "خاموش") {
                    x.innerHTML = "روشن";
                    x.style.background = "#20bb1b";
                    x.style.transform = "translateX(55px)";


                } else {
                    x.innerHTML = "خاموش";
                    x.style.background = "#ad0000";
                    x.style.transform = "translateX(-55px)";


                }
                var element = document.body;
                element.classList.toggle("lights-on");
            }
        </script>
    @endpush
        @push('head')

            <style>
                .shadow-c {
                    box-shadow: 0 0 10px rgba(0,0,0,0.4);
                }
                .text-green-c{
                    color: #ffffff;
                    font-size: 12px;

                }
                .text-green-c{
                    color: rgb(32, 187, 27);

                }
                .bg-green-c{
                    background: rgb(32, 187, 27);

                }
                .text-red-c{
                    color: #ff0000;

                }
                .text-yellow-c{
                    color: #ffea00;

                }
                .border-green-c{
                    border-color: #20bb1b;
                }
                .border-red-c{
                    border-color: #ff0000;
                }

                .bg-blue-c{
                    background: #007bff;
                }
                .border-yellow-c{
                    border-color: #eccc29;
                }
                .bg-red-c{
                    background: #ff0000;
                }
                .eleven:hover {
                    box-shadow: 0 0px 0px #535353, inset 0 0 10px #787878;
                }
                .eleven {
                    box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;
                    display: inline-block;
                    color: #383b3a;
                    border-radius: 5px;
                    transition: transform 2000ms;

                }
                .button {
                    font-weight: 500;
                    color: #ffffff;
                    cursor: pointer;
                    border: none;
                }
            </style>
            <style>

                .switch {
                    position: relative;
                    display: inline-block;
                    width: 80px;
                    height: 25px;
                }

                .switch input {
                    visibility: hidden;
                }

                .slider {
                    position: absolute;
                    cursor: pointer;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background-color: #ad0000;
                    -webkit-transition: 0.4s;
                    transition: 0.4s;
                    box-shadow: -5px -5px 8px rgba(255, 255, 255, 0.2),
                    5px 5px 8px rgba(0, 0, 0, 0.2);
                }

                .slider:before {
                    position: absolute;
                    content: "";
                    height: 20px;
                    width: 20px;
                    left: 2px;
                    bottom: 2px;
                    background-color: white;
                    -webkit-transition: 0.5s;
                    transition: 0.5s;
                }


                .slider2 {
                    position: absolute;
                    cursor: pointer;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background-color: #20bb1b;
                    -webkit-transition: 0.4s;
                    transition: 0.4s;
                    box-shadow: -5px -5px 8px rgba(255, 255, 255, 0.2),
                    5px 5px 8px rgba(0, 0, 0, 0.2);
                }

                .slider2:before {
                    position: absolute;
                    content: "";
                    height: 20px;
                    width: 20px;
                    right: 2px;
                    bottom: 2px;
                    background-color: white;
                    -webkit-transition: 0.5s;
                    transition: 0.5s;
                }

                .slider.round {
                    border-radius: 50px;
                }
                .slider2.round {
                    border-radius: 50px;
                }

                .slider.round:before {
                    border-radius: 50%;
                }
                .slider2.round:before {
                    border-radius: 50%;
                }

                /*input:checked + .slider {*/
                /*    background-color: #20bb1b;*/
                /*}*/
                /*input:checked + .slider2 {*/
                /*    background-color: #ad0000;*/
                /*}*/

                /*input:checked + .slider:before {*/
                /*    -webkit-transform: translateX(16px);*/
                /*    -ms-transform: translateX(16px);*/
                /*    transform: translateX(55px);*/
                /*}*/
                /*input:checked + .slider2:before {*/
                /*    -webkit-transform: translateX(16px);*/
                /*    -ms-transform: translateX(16px);*/
                /*    transform: translateX(-55px);*/
                /*}*/


                .lights-on {
                    background-color: #20bb1b;
                    width: 100vw;
                    height: 100vh;
                }
                .text-xs-c {
                    font-size: 0.60rem;

                }
            </style>

        @endpush


{{--        <x-api.breadcrumb title="پایش مانیتورینگ و کنترل پمپ‌ها "/>--}}
        <div class="shadow-lg border-2 border-blue-500 bg-white rounded-lg mt-2">
            <div class="flex items-center justify-between bg-blue-c p-2 text-white rounded-t-lg">

                <div class="flex flex-col text-center flex-1">
                    <h1 class="text-xl font-bold">پایش ومانیتورینگ و کنترل پمپ‌ها</h1>
                    <h3 class="text-lg font-semibold mt-2">پیش بینی خرابی پمپ با هوش مصنوعی</h3>
                </div>
                <!-- لوگو -->
                <img src="{{ url('img/logo_kav.png') }}" width="40" height="40" class="ml-4">
            </div>
        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 my-3">
            @foreach($control_pumps as $key => $control_pump)
                    <?php
                    $last_date_control_pump = $control_pump->GetLastStatus();
                    $hole = $control_pump->Hole();
                    $status_control_pump = $last_date_control_pump ? $last_date_control_pump->status : null;
                    $voltazh_control_pump = $control_pump->GetLastVoltazh();
                    ?>

                        <!-- باکس پمپ -->
                <div class="shadow-c rounded-lg p-4 w-full relative"
                     @if($last_date_control_pump)
                         @if($status_control_pump)
                             style="border: 4px solid #20bb1b; background-color: #eaf3e9;"
                     @else
                         style="border: 4px solid #ff0000; background-color: #fbd1d1;"
                     @endif
                     @else
                         style="border: 4px solid #eccc29; background-color: #ffffff;"
                        @endif
                >

                    <div class="pb-2 overflow-y-auto">
                        <!-- وضعیت پمپ -->
                        <div class="flex items-center px-2 py-2 rounded-md">
                            <div>
                                @if($last_date_control_pump)
                                    @if($status_control_pump)
                                        <svg class="w-10 h-10 block text-green-c" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="4">
                                            <path d="M24 44a19.937 19.937 0 0 0 14.142-5.858A19.937 19.937 0 0 0 44 24a19.938 19.938 0 0 0-5.858-14.142A19.937 19.937 0 0 0 24 4A19.938 19.938 0 0 0 9.858 9.858A19.938 19.938 0 0 0 4 24a19.937 19.937 0 0 0 5.858 14.142A19.938 19.938 0 0 0 24 44Z"/>
                                            <path stroke-linecap="round" d="m16 24l6 6 12-12"/>
                                        </svg>
                                    @else
                                        <svg class="w-10 h-10 block text-red-c" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="4">
                                            <path d="M24 44c11.046 0 20-8.954 20-20S35.046 4 24 4 4 12.954 4 24s8.954 20 20 20Z"/>
                                            <path stroke-linecap="round" d="M29.657 18.343L18.343 29.657m0-11.314l11.314 11.314"/>
                                        </svg>
                                    @endif
                                @else
                                    <svg class="w-10 h-10 block text-yellow-c" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="4">
                                        <path d="M24 44c11.046 0 20-8.954 20-20S35.046 4 24 4 4 12.954 4 24s8.954 20 20 20Z"/>
                                        <path stroke-linecap="round" d="M29.657 18.343L18.343 29.657m0-11.314l11.314 11.314"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="mr-2">
                                <h3 class="text-lg font-bold text-right">
                                    چاه: {{ $hole ? $hole->Name : 'بدون چاه' }}
                                </h3>
                                @if($control_pump->sim_number)
                                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center
                items-start gap-3 mt-3 text-xs text-gray-700"
                                         style="direction: rtl;">

                                        {{-- شماره سیم‌کارت: سمت راست --}}
                                        <div class="flex items-center gap-1">
                                            <span class="font-semibold">سیم‌کارت:</span>
                                            <span>{{ $control_pump->sim_number }}</span>
                                        </div>

                                        {{-- آخرین بروزرسانی: سمت چپ --}}
                                        <div class="flex items-center gap-1">
                                            <span class="font-semibold">آخرین بروزرسانی:</span>

                                            @if($last_date_control_pump)
                                                <span dir="ltr">
                    {{ verta($last_date_control_pump->updated_at)->format('Y/m/d H:i') }}
                </span>
                                            @else
                                                <span class="text-red-600">ثبت نشده</span>
                                            @endif
                                        </div>

                                    </div>
                                @endif
                            </div>

                        </div>

                        <!-- ولتاژها -->
{{--                        <div clas  <!-- آخرین ارتباط -->
                        <div class="text-xs text-center mt-2 text-gray-700">
                            آخرین ارتباط:
                            @if($last_date_control_pump)
                                در تاریخ
                                <span style="direction: ltr;">
                            {{ verta($last_date_control_pump->updated_at)->format('Y/m/d H:i') }}
                        </span>
                                <br>
                                وضعیت موتور:
                                <span class="font-bold {{ $status_control_pump ? 'text-green-600' : 'text-red-600' }}">
                            {{ $status_control_pump ? 'روشن' : 'خاموش' }}
                        </span>
                            @else
                                برقرار نشده
                            @endif
                        </div>s="w-full text-sm flex items-center justify-center" > --}}
{{--                            <div class="text-gray-900 text-sm font-bold px-2 py-1 "> {{$voltazh_control_pump?$voltazh_control_pump->v1:0}} </div> --}}
{{--                            <div class="text-sm" style="direction: ltr"> V1: </div>--}}
{{--                            <canvas width="180" height="100" id="v1-{{$control_pump->id}}" data-value="{{$voltazh_control_pump->v1 ?? 0}}" style="background: none; width: 180px; height: 100px;"></canvas> </div> --}}
{{--                        <div class="w-full text-sm flex items-center justify-center" > --}}
{{--                            <div class="text-gray-900 text-sm font-bold px-3 py-1 "> {{$voltazh_control_pump?$voltazh_control_pump->v2:0}} </div> --}}
{{--                            <div class="text-sm" style="direction: ltr"> V2: </div>--}}
{{--                            <canvas width="180" height="100" id="v2-{{$control_pump->id}}" data-value="{{$voltazh_control_pump->v2 ?? 0}}" style="background-image: none; width: 180px; height: 100px;"></canvas> </div>--}}
{{--                        <div class="w-full text-sm flex items-center justify-center" > <div class="text-gray-900 text-sm font-bold px-2 py-1 "> {{$voltazh_control_pump?$voltazh_control_pump->v3:0}} </div>  --}}
{{--                            <div class="text-sm" style="direction: ltr"> V3: </div> --}}
{{--                            <canvas width="180" height="100" id="v3-{{$control_pump->id}}" data-value="{{$voltazh_control_pump->v3 ?? 0}}" style="background-image: none; width: 180px; height: 100px;"></canvas> </div>--}}
                        {{-- فونت دیجیتالی --}}
                        <link rel="preconnect" href="https://fonts.googleapis.com">
                        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;600;700;800&display=swap" rel="stylesheet">

                        <style>
                            .voltage-digital {
                                font-family: 'Orbitron', sans-serif;
                                font-weight: 700;
                                letter-spacing: 1px;
                                font-variant-numeric: tabular-nums;
                            }

                            .voltage-label {
                                font-family: 'Orbitron', sans-serif;
                                font-weight: 600;
                            }
                        </style>


                        <div
                                class="w-full rounded-2xl border border-gray-200 shadow-lg p-3 sm:p-5 transition-all duration-300"
                                style="
        background-color:
        @if($last_date_control_pump)
            {{ $status_control_pump ? '#7dac78' : '#d47373' }}
        @else
            #ffffff
        @endif
    "
                        >

                            {{-- عنوان --}}
{{--                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100">--}}

{{--                                <div class="flex items-center gap-2">--}}
{{--                                    <div class="w-1.5 h-7 rounded-full bg-blue-500"></div>--}}

{{--                                    <span class="text-gray-800 font-bold text-sm sm:text-base">--}}
{{--                ولتاژ پمپ--}}
{{--            </span>--}}
{{--                                </div>--}}

{{--                                <span class="text-xs text-gray-800">--}}
{{--            Voltage--}}
{{--        </span>--}}

{{--                            </div>--}}{{-- عنوان / آخرین ارتباط --}}
                            <div class="flex items-center justify-center mb-4 pb-3 border-b border-gray-100">

                                <div class="flex items-center gap-2">

                                    <div class="w-1.5 h-7 rounded-full bg-blue-500"></div>

                                    <div class="text-sm mt-2 text-gray-900">

                                        {{-- آخرین ارتباط و تاریخ، فعلاً غیرفعال است --}}
                                        {{--
                                        آخرین ارتباط:

                                        @if($last_date_control_pump)
                                            در تاریخ
                                            <span style="direction: ltr;">
                                                {{ verta($last_date_control_pump->updated_at)->format('Y/m/d H:i') }}
                                            </span>
                                            <br>
                                        @else
                                            برقرار نشده
                                        @endif
                                        --}}

                                        {{-- وضعیت موتور همچنان نمایش داده می‌شود --}}
                                        <div class="text-center mt-1 text-lg">
                                            وضعیت موتور:
                                            <span class="font-bold {{ $status_control_pump ? 'text-green-700' : 'text-red-700' }}">
                    {{ $status_control_pump ? 'روشن' : 'خاموش' }}
                </span>
                                        </div>

                                    </div>

                                </div>

                            </div>
                            {{-- ================= V1 ================= --}}
                            <div class="flex items-center justify-center
                gap-2 sm:gap-5
                bg-gray-50 rounded-xl sm:rounded-2xl
                border border-gray-100
                p-2 mb-3 sm:mb-4">

                                {{-- مقدار V1 --}}
                                <div
                                        class="flex items-center justify-center
                   rounded-xl bg-white
                   border border-gray-200
                   shadow-sm"
                                        style="
                width: calc(50% - 4px);
                height: 100px;
                flex-shrink: 0;
            "
                                >
                                    <div class="flex items-center gap-1 sm:gap-2" dir="ltr">

                <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    V1:
                                        <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    {{ $voltazh_control_pump->v1 ?? 0 }}
                </span>

                                        <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    V
                </span>

                                    </div>
                                </div>


                                {{-- Canvas V1 --}}
                                <div
                                        class="flex items-center justify-center
                   rounded-xl bg-white
                   border border-gray-200
                   shadow-sm"
                                        style="
                width: calc(50% - 4px);
                height: 100px;
                flex-shrink: 0;
            "
                                >
                                    <canvas
                                            width="180"
                                            height="100"
                                            id="v1-{{ $control_pump->id }}"
                                            data-value="{{ $voltazh_control_pump->v1 ?? 0 }}"
                                            style="
                    width: 100%;
                    height: 100%;
                    background: none;
                    display: block;
                ">
                                    </canvas>
                                </div>

                            </div>



                            {{-- ================= V2 ================= --}}
                            <div class="flex items-center justify-center
                gap-2 sm:gap-5
                bg-gray-50 rounded-xl sm:rounded-2xl
                border border-gray-100
                p-2 mb-3 sm:mb-4">

                                {{-- مقدار V2 --}}
                                <div
                                        class="flex items-center justify-center
                   rounded-xl bg-white
                   border border-gray-200
                   shadow-sm"
                                        style="
                width: calc(50% - 4px);
                height: 100px;
                flex-shrink: 0;
            "
                                >
                                    <div class="flex items-center gap-1 sm:gap-2" dir="ltr">

                <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    V2:
                </span>

                                        <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    {{ $voltazh_control_pump->v2 ?? 0 }}
                </span>

                                        <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    V
                </span>

                                    </div>
                                </div>


                                {{-- Canvas V2 --}}
                                <div
                                        class="flex items-center justify-center
                   rounded-xl bg-white
                   border border-gray-200
                   shadow-sm"
                                        style="
                width: calc(50% - 4px);
                height: 100px;
                flex-shrink: 0;
            "
                                >
                                    <canvas
                                            width="180"
                                            height="100"
                                            id="v2-{{ $control_pump->id }}"
                                            data-value="{{ $voltazh_control_pump->v2 ?? 0 }}"
                                            style="
                    width: 100%;
                    height: 100%;
                    background: none;
                    display: block;
                ">
                                    </canvas>
                                </div>

                            </div>



                            {{-- ================= V3 ================= --}}
                            <div class="flex items-center justify-center
                gap-2 sm:gap-5
                bg-gray-50 rounded-xl sm:rounded-2xl
                border border-gray-100
                p-2">

                                {{-- مقدار V3 --}}
                                <div
                                        class="flex items-center justify-center
                   rounded-xl bg-white
                   border border-gray-200
                   shadow-sm"
                                        style="
                width: calc(50% - 4px);
                height: 100px;
                flex-shrink: 0;
            "
                                >
                                    <div class="flex items-center gap-1 sm:gap-2" dir="ltr">

                <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    V3:
                </span>

                                        <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    {{ $voltazh_control_pump->v3 ?? 0 }}
                </span>

                                        <span class="voltage-digital text-gray-900 text-lg sm:text-2xl">
                    V
                </span>

                                    </div>
                                </div>


                                {{-- Canvas V3 --}}
                                <div
                                        class="flex items-center justify-center
                   rounded-xl bg-white
                   border border-gray-200
                   shadow-sm"
                                        style="
                width: calc(50% - 4px);
                height: 100px;
                flex-shrink: 0;
            "
                                >
                                    <canvas
                                            width="180"
                                            height="100"
                                            id="v3-{{ $control_pump->id }}"
                                            data-value="{{ $voltazh_control_pump->v3 ?? 0 }}"
                                            style="
                    width: 100%;
                    height: 100%;
                    background: none;
                    display: block;
                ">
                                    </canvas>
                                </div>

                            </div>

                        </div>

{{--                        <x-tailwind-modal.confirm-modal id="pump{{$control_pump->id}}">--}}
{{--                            <x-slot name="content">--}}
{{--                                <h3 class="text-xl text-center font-bold">--}}
{{--                                    تغییر وضعیت پمپ چاه--}}
{{--                                    <span class="text-green-600">{{ $hole->hole->Name }}</span>--}}
{{--                                </h3>--}}
{{--                                <br>--}}
{{--                                <div class="text-lg text-center ">--}}
{{--                                    آیا تصمیم به--}}
{{--                                    @if($hole->hole->PumpStatus)--}}
{{--                                        <span class="text-red-600">--}}
{{--                                                خاموش کردن پمپ--}}
{{--                                         چاه--}}
{{--                                            {{ $hole->hole->Name }}--}}
{{--                                        </span>--}}
{{--                                    @else--}}
{{--                                        <span class="text-green-600">--}}

{{--                                        روشن کردن پمپ--}}
{{--                                            چاه--}}
{{--                                            {{ $hole->hole->Name }}--}}
{{--                                        </span>--}}
{{--                                    @endif--}}

{{--                                    دارید؟؟--}}
{{--                                </div>--}}


{{--                                <br>--}}
{{--                                <div>--}}
{{--                                    <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"--}}
{{--                                            @click="hideModal('modal-modal-pump{{$hole->hole->id}}')">--}}
{{--                                        انصراف--}}
{{--                                    </button>--}}
{{--                                    <button class="inline text-lg text-green-700 hover:bg-green-200 text-center rounded p-2"--}}
{{--                                            @click="showModal('modal-modal-pump2{{$hole->hole->id}}')">--}}
{{--                                        تایید--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </x-slot>--}}

{{--                        </x-tailwind-modal.confirm-modal>--}}

{{--                        <x-tailwind-modal.confirm-modal id="pump2{{$control_pump->id}}">--}}
{{--                            <x-slot name="content">--}}
{{--                                <h3 class="text-xl text-center font-bold">--}}
{{--                                    تغییر وضعیت پمپ چاه--}}
{{--                                    <span class="text-green-600">{{ $hole->hole->Name }}</span>--}}
{{--                                </h3>--}}
{{--                                <br>--}}
{{--                                <div class="text-lg text-center ">--}}
{{--                                    آیا نسبت به--}}
{{--                                    @if($hole->hole->PumpStatus)--}}
{{--                                        <span class="text-red-600">--}}
{{--                                                خاموش کردن پمپ--}}
{{--                                         چاه--}}
{{--                                            {{ $hole->hole->Name }}--}}
{{--                                        </span>--}}
{{--                                    @else--}}
{{--                                        <span class="text-green-600">--}}

{{--                                        روشن کردن پمپ--}}
{{--                                            چاه--}}
{{--                                            {{ $hole->hole->Name }}--}}
{{--                                        </span>--}}
{{--                                    @endif--}}

{{--                                    مطمعن هستید؟؟--}}
{{--                                </div>--}}


{{--                                <br>--}}
{{--                                <div>--}}
{{--                                    <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"--}}
{{--                                            @click="hideModal('modal-modal-pump2{{$hole->hole->id}}')">--}}
{{--                                        انصراف--}}
{{--                                    </button>--}}
{{--                                    <button class="inline text-lg text-green-700 hover:bg-green-200 text-center rounded p-2"--}}
{{--                                            @click="hideModal('modal-modal-pump{{$hole->hole->id}}')"--}}
{{--                                            onclick="change2()"--}}
{{--                                            wire:click="togglePumpStatus('{{ $hole->hole->id }}')">--}}
{{--                                        تایید--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </x-slot>--}}

{{--                        </x-tailwind-modal.confirm-modal>--}}


                        <div class="flex justify-center items-center w-full mt-2 " style="direction: rtl;">
                            <div class="flex gap-2 ">
                                <a href="#" class="eleven text-xs button p-1 lg:p-2 bg-gray-300 border border-gray-500  rounded-md mb-1"style="border: 1px solid #6b7280;color: #000 !important;">
                                    اتاق چاه
                                </a>
                                <a href="#" class="eleven text-xs button p-1 lg:p-2 bg-gray-300 border border-gray-500 rounded-md mb-1" style="border: 1px solid #6b7280;color: #000 !important;">
                                    درب چاه
                                </a>
                                <a href="#" class="eleven text-xs button p-1 lg:p-2 bg-gray-300 border border-gray-500 rounded-md mb-1" style="border: 1px solid #6b7280;color: #000 !important;">
                                    ترانس چاه
                                </a>
                                <a href="#" class="eleven text-xs button p-1 lg:p-2 bg-gray-300 border border-gray-500 rounded-md mb-1" style="border: 1px solid #6b7280;color: #000 !important;">
                                    انبار چاه
                                </a>
                            </div>
                        </div>
                            @permission('api-off-on-pump')

                        <div class="flex justify-center  items-center  gap-1 mx-2">
                            <x-tailwind-modal.confirm-modal id="on-pump{{$control_pump->id}}">
                                <x-slot name="content">
                                    <h3 class="text-xl text-center font-bold">
                                        روشن کردن پمپ چاه
                                        <span class="text-green-600">
                                       @if($control_pump->Hole())
                                                {{ $control_pump->Hole()->Name }}
                                            @else
                                                بدون چاه
                                            @endif

                                    </span>
                                    </h3>
                                    <br>
                                    <div class="text-lg text-center ">
                                        آیا نسبت به
                                        <span class="text-green-600">

                                        روشن کردن پمپ
                                            چاه
                                             @if($control_pump->Hole())
                                                {{ $control_pump->Hole()->Name }}
                                            @else
                                                بدون چاه
                                            @endif

                                        </span>


                                        مطمعن هستید؟؟
                                    </div>


                                    <br>
                                    <div>
                                        <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                @click="hideModal('modal-modal-on-pump{{$control_pump->id}}')">
                                            انصراف
                                        </button>
                                        <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                                @click="hideModal('modal-modal-on-pump{{$control_pump->id}}')"
                                                wire:click="turnonPumpStatus('{{ $control_pump->id }}')">
                                            تایید
                                        </button>
                                    </div>
                                </x-slot>

                            </x-tailwind-modal.confirm-modal>
                            <x-tailwind-modal.confirm-modal id="off-pump{{$control_pump->id}}">
                                <x-slot name="content">
                                    <h3 class="text-xl text-center font-bold">
                                        خاموش کردن پمپ چاه
                                        <span class="text-red-600">
                                       @if($hole)
                                                {{ $hole->Name }}
                                            @else
                                                بدون چاه
                                            @endif

                                    </span>
                                    </h3>
                                    <br>
                                    <div class="text-lg text-center ">
                                        آیا نسبت به
                                        <span class="text-red-600">

                                        خاموش کردن پمپ
                                            چاه
                                             @if($hole)
                                                {{ $hole->Name }}
                                            @else
                                                بدون چاه
                                            @endif

                                        </span>


                                        مطمعن هستید؟؟
                                    </div>


                                    <br>
                                    <div>
                                        <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                                @click="hideModal('modal-modal-off-pump{{$control_pump->id}}')">
                                            انصراف
                                        </button>
                                        <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                                @click="hideModal('modal-modal-off-pump{{$control_pump->id}}')"
                                                wire:click="turnoffPumpStatus('{{ $control_pump->id }}')">
                                            تایید
                                        </button>
                                    </div>
                                </x-slot>


                            </x-tailwind-modal.confirm-modal>
                            @if($last_date_control_pump)

                                @if($last_date_control_pump->status)

                                    {{-- پمپ روشن است --}}
                                    <a @click="showModal('modal-modal-off-pump{{$control_pump->id}}')"
                                       title="خاموش کردن کنترل پمپ"
                                       class="eleven text-xs button p-2 bg-green-c mb-1">

                                        <x-icons.pump class="w-4 h-4 inline"></x-icons.pump>

                                        <span class="inline" id="{{$control_pump->id}}">
               کنترل پمپ
            </span>

                                    </a>

                                @else

                                    {{-- پمپ خاموش است --}}
                                    <a @click="showModal('modal-modal-on-pump{{$control_pump->id}}')"
                                       title="روشن کردن کنترل پمپ"
                                       class="eleven text-xs button p-2 bg-red-c mb-1">

                                        <x-icons.pump class="w-4 h-4 inline"></x-icons.pump>

                                        <span class="inline" id="{{$control_pump->id}}">
                کنترل پمپ
            </span>

                                    </a>

                                @endif

                            @endif
                            <a href="#"
                               class="  inline-block p-2 text-sm bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition ml-2">
                                محافظ چاه
                            </a>

                            <a href="{{ url('/company/pump/events') }}?hid={{ $hole->id }}"
                               style="background-color: #0f766e; color: #ffffff;"
                               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-lg hover:opacity-90 transition duration-200 shadow-sm ml-2">

                                <span>گزارش پمپ</span>
                            </a>
                            <a href="{{ url('/company/electrical/events') }}?hid={{ $hole->id }}"
                               style="background-color: #d97706; color: #ffffff;"
                               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-lg hover:opacity-90 transition duration-200 shadow-sm ml-2">

                                <span>عملکرد برق</span>
                            </a>
     

                        @push('scripts')
                                <script type="text/javascript">
                                    window.onload = function () {
                                        Livewire.on('refresh_sent', (id) => {
                                            console.log(id)
                                            var seconds = 30;
                                            setInterval(function () {
                                                if (seconds >= 0)
                                                    document.getElementById(id).innerHTML = seconds--;
                                            }, 1100);
                                            setTimeout(function () {

                                                window.location.href = window.location;
                                            }, 30000);
                                        })
                                    }
                                </script>
                            @endpush

                            {{--                            @if($last_date_control_pump)--}}
{{--                                @if(!$last_date_control_pump->status)--}}
{{--                                <form>--}}
{{--                                    <label class="switch">--}}
{{--                                        <input type="checkbox" @click="showModal('modal-modal-pump{{$control_pump->id}}')">--}}
{{--                                        <span class="slider2 round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text">روشن</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                    </label>--}}
{{--                                </form>--}}

{{--                            @else--}}
{{--                                <form>--}}
{{--                                    <label class="switch">--}}
{{--                                        <input type="checkbox" @click="showModal('modal-modal-pump{{$control_pump->id}}')">--}}
{{--                                        <span class="slider round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text">خاموش</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                    </label>--}}
{{--                                </form>--}}
{{--                            @endif--}}
{{--                            @endif--}}

                        </div>
                        @endpermission
                    </div>
                </div>
            @endforeach

        </div>










        @push('scripts')
            <script>
                document.addEventListener("DOMContentLoaded", function () {

                    const opts = {
                        colorStop: void 0,
                        gradientType: 0,
                        generateGradient: true,
                        pointer: { length: 0.5, strokeWidth: 0.035, iconScale: 1.0 },
                        staticLabels: {
                            font: "10px sans-serif",
                            labels: [0, 50, 100, 150, 200, 250, 300],
                            fractionDigits: 0
                        },
                        staticZones: [
                            { strokeStyle: "#fff", min: 0, max: 50 },
                            { strokeStyle: "#fff", min: 50, max: 100 },
                            { strokeStyle: "#fff", min: 100, max: 150 },
                            { strokeStyle: "#fff", min: 150, max: 200 },
                            { strokeStyle: "#fff", min: 200, max: 250 },
                            { strokeStyle: "#fff", min: 250, max: 300 },
                        ],
                        renderTicks: {
                            divisions: 7, divWidth: 1.1, divLength: 0.7, divColor: '#333333',
                            subDivisions: 3, subLength: 0.5, subWidth: 0.6, subColor: '#666666'
                        },
                        angle: 0.1,
                        lineWidth: 0.24,
                        radiusScale: 0.7,
                        fontSize: 40,
                        limitMax: false,
                        limitMin: false,
                        highDpiSupport: true
                    };

                    // انتخاب همه canvas هایی که id شان با v شروع می کند (v1-, v2-, v3-)
                    document.querySelectorAll("canvas[id^='v']").forEach(function (canvas) {
                        var value = parseFloat(canvas.getAttribute("data-value")) || 0;
                        var gauge = new Gauge(canvas).setOptions(opts);
                        gauge.maxValue = 300;
                        gauge.setMinValue(0);
                        gauge.set(value);
                    });

                });
            </script>
        @endpush

</div>
</div>
