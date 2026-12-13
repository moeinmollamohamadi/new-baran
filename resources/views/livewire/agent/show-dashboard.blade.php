

<div>


@push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
        <script src="{{url('leaflet/leaflet.js')}}"></script>
        <script src="{{url('leaflet/lottie-player.js')}}"></script>

        <script src="{{url('gauge/gauge.js')}}"></script>
        <script src="{{url('gauge/gauge.min.js')}}"></script>

        <script src="{{'leaflet/lottie-player.js'}}"></script>
        <script src="{{url('swiper/package/swiper-bundle.min.js')}}"></script>
        <link href="{{url('swiper/package/swiper-bundle.min.css')}}" rel="stylesheet"/>

        <script>
            function change() {
                var x = document.getElementById("light-text");
                if (x.innerHTML === "خاموش") {
                    x.innerHTML = "روشن";
                } else {
                    x.innerHTML = "خاموش";
                }
                var element = document.body;
                element.classList.toggle("lights-on");
            }
            function change1() {
                var x = document.getElementById("light-text1");
                if (x.innerHTML === "خاموش") {
                    x.innerHTML = "روشن";
                } else {
                    x.innerHTML = "خاموش";
                }
                var element = document.body;
                element.classList.toggle("lights-on");
            }
            function change2() {
                var x = document.getElementById("light-text2");
                if (x.innerHTML === "خاموش") {
                    x.innerHTML = "روشن";
                } else {
                    x.innerHTML = "خاموش";
                }
                var element = document.body;
                element.classList.toggle("lights-on");
            }

        </script>
        <script type="text/javascript">
            window.onload = function () {
                Livewire.on('refresh_sent2', () => {
                    var seconds = 30;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById('timer2').innerHTML = seconds--;
                    }, 1100);
                    setTimeout(function () {

                        window.location.href = window.location;
                    }, 30000);
                })
            }
        </script>

        <script>
            document.getElementById('controlPumpBtn').addEventListener('click', function (e) {
                e.preventDefault();

                const btn = this;
                const isActive = btn.style.backgroundColor === 'rgb(0, 130, 3)'; // سبز

                if (isActive) {
                    btn.style.backgroundColor = '#D50000'; // قرمز
                    btn.textContent = 'محافظ اتوماتیک (غیرفعال)';
                } else {
                    btn.style.backgroundColor = '#008203'; // سبز
                    btn.textContent = 'محافظ اتوماتیک (فعال)';
                }
            });
        </script>



    @endpush
        @push('head')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

            <style>
                .bg-blur{
                    background: rgb(210 210 210 / 25%);
                    box-shadow: 0 0 5px rgba(255, 255, 255, 0.6);
                    backdrop-filter: blur(5px);
                    -webkit-backdrop-filter: blur(5px);
                }

            </style>
            <style>

                @media (min-width: 1024px) {
                    .lg-absolute{
                        position: absolute;
                        bottom: 12%;
                    }
                }

                .shadow-c{
                    box-shadow: 0 0 10px rgba(0,0,0,0.4);
                }
                .bg-blue-c{
                    background: #007bff;
                }
                .bg-yellow-c-2{
                    background: #f38d23;
                    /*background: #ff5100;*/
                }
                .bg-green-c{
                    background: #20bb1b;
                }
                .bg-yellow-c{
                    background: #FFC300;
                }
                .border-green-c{
                    border-color: #20bb1b;
                }
                .eleven:hover {
                    box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
                }
                .eleven {
                    box-shadow: 0 0 3px rgba(255, 255, 255, 0.4);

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

                input:checked + .slider {
                    background-color: #20bb1b;
                }

                input:focus + .slider {
                    box-shadow: 0 0 1px #20bb1b;
                }

                input:checked + .slider:before {
                    -webkit-transform: translateX(16px);
                    -ms-transform: translateX(16px);
                    transform: translateX(55px);
                }

                .slider.round {
                    border-radius: 50px;
                }

                .slider.round:before {
                    border-radius: 50%;
                }

                .lights-on {
                    background-color: #20bb1b;
                    width: 100vw;
                    height: 100vh;
                }
                .text-xs-c {
                    font-size: 0.60rem;

                }
                .bg-pink-c{
                    background: #e4005a;
                    box-shadow: none;
                }
                .border-pink-c{
                    border-color: #e4005a;
                }
                .text-pink-c{
                    color: #e4005a;
                }
                .bg-purple-c{
                    background: #a200cd;
                    box-shadow: none;
                }
                .border-purple-c{
                    border-color: #a200cd;
                }
                .text-purple-c{
                    color: #a200cd;
                }
            </style>

        @endpush


        <x-select-box model="hid" class="mt-4">
            <x-slot name="options">
                @foreach($holes as $hol)
                    <option value="{{ $hol->id }}">
                        {{$hol->id}}
                        -
                        چاه
                        {{ $hol->Name }}
                    </option>
                @endforeach
            </x-slot>
        </x-select-box>

        @if(count(\auth()->user()->agent->getHoleIds()))


        <div class="mt-4">

                <div class="@if($date_control_pump)lg:grid   lg:grid-cols-2  gap-4  @endif  gap-4 mb-4 ">
                    @if($date_control_pump)
                            <?php
                            $status_control_pump=$control_pump->GetLastStatus();
                            $voltazh_control_pump=$control_pump->GetLastVoltazh();
                            $power_control_pump=$control_pump->GetLastPower();

                            ?>
                        @push('scripts')

                            <script type="text/javascript">
                                var opts = {

                                    colorStop: void 0,
                                    gradientType: 0,
                                    generateGradient: true,
                                    // customize pointer
                                    pointer: {
                                        length: 0.5,
                                        strokeWidth: 0.035,
                                        iconScale: 1.0
                                    },

                                    // static labels
                                    staticLabels: {
                                        font: "10px sans-serif",
                                        labels: [0, 50, 100, 150, 200, 250, 300],
                                        fractionDigits: 0
                                    },

                                    // static zones
                                    staticZones: [
                                        {strokeStyle: "#fff", min: 0, max: 50},
                                        {strokeStyle: "#fff", min: 50, max: 100},
                                        {strokeStyle: "#fff", min: 100, max: 150},
                                        {strokeStyle: "#fff", min: 150, max: 200},
                                        {strokeStyle: "#fff", min: 200, max: 250},
                                        {strokeStyle: "#fff", min: 250, max: 300},
                                    ],

                                    // render ticks
                                    renderTicks: {
                                        divisions: 7,
                                        divWidth: 1.1,
                                        divLength: 0.7,
                                        divColor: '#333333',
                                        subDivisions: 3,
                                        subLength: 0.5,
                                        subWidth: 0.6,
                                        subColor: '#666666'
                                    },

                                    // the span of the gauge arc
                                    angle: 0.1,


                                    // line thickness
                                    lineWidth: 0.24,

                                    // radius scale
                                    radiusScale: 0.7,

                                    // font size
                                    fontSize: 40,

                                    // if false, max value increases automatically if value > maxValue
                                    limitMax: false,

                                    // if true, the min value of the gauge will be fixed
                                    limitMin: false,

                                    // High resolution support
                                    highDpiSupport: true
                                };
                                var target = document.getElementById('v3'); // your canvas element
                                var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                                gauge.maxValue = 300; // set max gauge value
                                gauge.setMinValue(0);  // set min value
                                gauge.set({{$voltazh_control_pump?$voltazh_control_pump->v3:0}}); // set actual value
                            </script>
                            <script type="text/javascript">
                                var opts = {

                                    colorStop: void 0,
                                    gradientType: 0,
                                    generateGradient: true,
                                    // customize pointer
                                    pointer: {
                                        length: 0.5,
                                        strokeWidth: 0.035,
                                        iconScale: 1.0
                                    },

                                    // static labels
                                    staticLabels: {
                                        font: "10px sans-serif",
                                        labels: [0, 50, 100, 150, 200, 250, 300],
                                        fractionDigits: 0
                                    },

                                    // static zones
                                    staticZones: [
                                        {strokeStyle: "#fff", min: 0, max: 50},
                                        {strokeStyle: "#fff", min: 50, max: 100},
                                        {strokeStyle: "#fff", min: 100, max: 150},
                                        {strokeStyle: "#fff", min: 150, max: 200},
                                        {strokeStyle: "#fff", min: 200, max: 250},
                                        {strokeStyle: "#fff", min: 250, max: 300},
                                    ],

                                    // render ticks
                                    renderTicks: {
                                        divisions: 7,
                                        divWidth: 1.1,
                                        divLength: 0.7,
                                        divColor: '#333333',
                                        subDivisions: 3,
                                        subLength: 0.5,
                                        subWidth: 0.6,
                                        subColor: '#666666'
                                    },

                                    // the span of the gauge arc
                                    angle: 0.1,


                                    // line thickness
                                    lineWidth: 0.24,

                                    // radius scale
                                    radiusScale: 0.7,

                                    // font size
                                    fontSize: 40,

                                    // if false, max value increases automatically if value > maxValue
                                    limitMax: false,

                                    // if true, the min value of the gauge will be fixed
                                    limitMin: false,

                                    // High resolution support
                                    highDpiSupport: true
                                };
                                var target = document.getElementById('v1'); // your canvas element
                                var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                                gauge.maxValue = 300; // set max gauge value
                                gauge.setMinValue(0);  // set min value
                                gauge.set({{$voltazh_control_pump?$voltazh_control_pump->v1:0}}); // set actual value
                            </script>
                            <script type="text/javascript">
                                var opts = {

                                    colorStop: void 0,
                                    gradientType: 0,
                                    generateGradient: true,
                                    // customize pointer
                                    pointer: {
                                        length: 0.5,
                                        strokeWidth: 0.035,
                                        iconScale: 1.0
                                    },

                                    // static labels
                                    staticLabels: {
                                        font: "10px sans-serif",
                                        labels: [0, 50, 100, 150, 200, 250, 300],
                                        fractionDigits: 0
                                    },

                                    // static zones
                                    staticZones: [
                                        {strokeStyle: "#fff", min: 0, max: 50},
                                        {strokeStyle: "#fff", min: 50, max: 100},
                                        {strokeStyle: "#fff", min: 100, max: 150},
                                        {strokeStyle: "#fff", min: 150, max: 200},
                                        {strokeStyle: "#fff", min: 200, max: 250},
                                        {strokeStyle: "#fff", min: 250, max: 300},
                                    ],

                                    // render ticks
                                    renderTicks: {
                                        divisions: 7,
                                        divWidth: 1.1,
                                        divLength: 0.7,
                                        divColor: '#333333',
                                        subDivisions: 3,
                                        subLength: 0.5,
                                        subWidth: 0.6,
                                        subColor: '#666666'
                                    },

                                    // the span of the gauge arc
                                    angle: 0.1,


                                    // line thickness
                                    lineWidth: 0.24,

                                    // radius scale
                                    radiusScale: 0.7,

                                    // font size
                                    fontSize: 40,

                                    // if false, max value increases automatically if value > maxValue
                                    limitMax: false,

                                    // if true, the min value of the gauge will be fixed
                                    limitMin: false,

                                    // High resolution support
                                    highDpiSupport: true
                                };
                                var target = document.getElementById('v2'); // your canvas element
                                var gauge = new Gauge(target).setOptions(opts); // create sexy gauge!
                                gauge.maxValue = 300; // set max gauge value
                                gauge.setMinValue(0);  // set min value
                                gauge.set({{$voltazh_control_pump?$voltazh_control_pump->v2:0}}); // set actual value
                            </script>

                        @endpush

                        <div class="col-span-2 mt-3 gap-2" >
                        <div class="w-full h-full grid grid-cols-1 gap-2">
                            <div class="flex justify-between items-center m-2">

                                <!-- تاریخ بروزرسانی (راست) -->
                                <div class="text-right">
                                    <span class="text-gray-600">بروزرسانی:</span>
                                    <p class="font-bold text-purple-700 inline-block ml-2" style="direction: ltr;">
                                        {{ verta($date_control_pump->updated_at)->format(' Y/m/d H:i') }}
                                    </p>
                                </div>

                                <!-- دکمه بروزرسانی (چپ) -->
                                @if($date_control_pump)
                                    <div class="flex items-center">
                                        @if(isset($date_control_pump->updated_at) && verta($date_control_pump->updated_at)->diffMinutes() <= 5)
                                            <p class="text-xs text-blue-500">
                                                اطلاعات کنترل پمپ به‌تازگی بروزرسانی شده است.
                                                لطفاً {{ 5 - verta($date_control_pump->updated_at)->diffMinutes() }} دقیقه صبر کنید.
                                            </p>
                                        @else
                                            <button
                                                    wire:loading.attr="disabled"
                                                    wire:click="refresh_control_pump({{$date_control_pump->pump_id}})"
                                                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 px-4 rounded-full flex items-center"
                                                    style="background: linear-gradient(90deg, #1E40AF, #3B82F6);">

                                                <svg class="h-5 w-5 " wire:loading.remove xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
                                                    <path d="M370.5 133.5C349.5 112.5 322.4 100 293 100c-57.9 0-105 47.1-105 105h48l-80 80-80-80h48c0-84.7 69.3-153 154-153 41 0 78.6 15.9 107 41.9l-24.5 24.6zM142 378.5C162.5 399 189.6 411 219 411c57.9 0 105-47.1 105-105h-48l80-80 80 80h-48c0 84.7-69.3 153-154 153-41 0-78.6-15.9-107-41.9l24.5-24.6z"/>
                                                </svg>

                                                <svg class="h-5 w-5 animate-spin mr-2" wire:loading xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
                                                    <path d="M370.5 133.5C349.5 112.5 322.4 100 293 100c-57.9 0-105 47.1-105 105h48l-80 80-80-80h48c0-84.7 69.3-153 154-153 41 0 78.6 15.9 107 41.9l-24.5 24.6zM142 378.5C162.5 399 189.6 411 219 411c57.9 0 105-47.1 105-105h-48l80-80 80 80h-48c0 84.7-69.3 153-154 153-41 0-78.6-15.9-107-41.9l24.5-24.6z"/>
                                                </svg>

                                                <span>بروزرسانی</span>
                                            </button>
                                        @endif
                                    </div>
                                @endif

                            </div>

                            <div class="relative px-3 shadow-c flex flex-col md:flex-row h-auto md:h-16 justify-between items-center bg-white py-2 border border-dashed border-[#0D1282] space-y-3 md:space-y-0 md:space-x-4">
                                <div class="flex justify-center items-center">
                                    <div class="p-1 shadow-c rounded-full" style="background: #0D1282">
                                        <svg style="color: #ffffff;" class="h-10 w-10 " xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><path fill="currentColor" d="M212.898 79.91c-4.538 0-6.847 2.742-7.828 4.09c-.98 1.348-1.34 2.29-1.69 3.207c-.705 1.835-1.122 3.578-1.567 5.693c-.892 4.23-1.71 9.75-2.536 16.442c-1.65 13.384-3.268 31.297-4.71 50.232c-2.88 37.87-5.036 79.37-5.036 96.428c0 15.474-2.12 45.862-4.958 71.846c-.145 1.334-.31 2.47-.46 3.78c-.114-1.007-.243-1.867-.356-2.89c-2.838-25.672-4.957-56.006-4.957-72.736v-3.73l-.097-.094c-.243-18.42-2.25-46.27-4.973-70.89c-1.45-13.11-3.073-25.12-4.767-34.16c-.847-4.522-1.678-8.252-2.693-11.38c-.508-1.564-1-2.953-1.99-4.62c-.494-.832-1.094-1.772-2.34-2.872c-1.243-1.1-3.534-2.506-6.51-2.506c-3.054 0-5.366 1.47-6.6 2.592c-1.234 1.12-1.82 2.065-2.305 2.902c-.97 1.675-1.452 3.077-1.955 4.664c-1.005 3.175-1.834 6.98-2.68 11.59c-1.69 9.217-3.313 21.447-4.76 34.7c-2.898 26.51-5.067 56.746-5.067 73.802c0 15.474-2.1 36.51-4.89 53.23c-.177 1.064-.375 1.922-.558 2.95c-.13-.733-.274-1.322-.402-2.075c-2.784-16.39-4.885-37.375-4.887-54.107c0-18.202-2.186-39.73-5.138-57.117c-1.477-8.693-3.122-16.29-4.942-22.187c-.91-2.948-1.805-5.437-3.115-7.826c-.654-1.194-1.38-2.39-2.737-3.73c-1.36-1.34-3.826-3.162-7.432-3.162c-3.76 0-6.24 1.956-7.573 3.33c-1.334 1.374-2.033 2.583-2.672 3.8c-1.28 2.43-2.166 4.982-3.07 8.01c-1.803 6.056-3.443 13.862-4.916 22.692c-2.948 17.66-5.136 39.137-5.136 56.193c0 15.474-2.085 30.537-4.748 41.266c-.293 1.177-.605 2.073-.91 3.14c-.89-2.847-1.715-6.005-2.3-9.787c-1.76-11.345-2.236-25.753-2.687-39.983c-.452-14.23-.848-28.235-2.977-39.875c-1.065-5.82-2.498-11.1-5.22-15.83c-2.724-4.73-7.54-9.197-13.716-10.274l-.767-.133h-.78c-4.603 0-7.32 2.488-8.988 4.354c-1.668 1.865-2.75 3.763-3.785 5.886c-2.072 4.245-3.78 9.44-5.315 15.63c-3.072 12.374-5.277 28.546-5.277 45.602h18c0-15.473 2.084-30.536 4.748-41.266a91.463 91.463 0 0 1 1.94-6.7a50.519 50.519 0 0 1 1.455 5.97c1.72 9.397 2.24 22.992 2.69 37.205c.452 14.213.863 29.093 2.89 42.17c2.027 13.077 5.084 25.195 15.132 32.406l2.352 1.69h2.895c4.603 0 7.322-2.488 8.99-4.354c1.668-1.867 2.75-3.765 3.785-5.888c2.072-4.245 3.776-9.44 5.312-15.628c3.073-12.375 5.28-28.548 5.28-45.604c0-15.475 2.1-36.51 4.888-53.23c.178-1.064.376-1.92.56-2.948c.13.732.272 1.32.4 2.073c2.782 16.39 4.884 37.375 4.884 54.103c.002 18.205 2.19 39.733 5.143 57.12c1.475 8.695 3.118 16.293 4.938 22.19c.91 2.947 1.807 5.436 3.117 7.825c.655 1.194 1.38 2.392 2.74 3.73c1.357 1.34 3.824 3.162 7.43 3.162c3.763 0 6.24-1.956 7.575-3.33c1.333-1.374 2.03-2.583 2.67-3.8c1.278-2.43 2.165-4.982 3.068-8.01c1.805-6.056 3.446-13.862 4.92-22.692c2.946-17.66 5.134-39.137 5.134-56.193c0-15.474 2.12-45.862 4.96-71.846c.145-1.333.31-2.47.458-3.78c.116 1.01.245 1.87.358 2.892c2.838 25.672 4.96 56.006 4.96 72.734v3.73l.095.094c.243 18.422 2.25 46.272 4.972 70.893c1.45 13.11 3.074 25.12 4.768 34.16c.847 4.52 1.677 8.248 2.693 11.377c.508 1.564.998 2.953 1.988 4.62c.496.832 1.098 1.774 2.342 2.874c1.245 1.1 3.534 2.504 6.51 2.504c3.054 0 5.365-1.47 6.6-2.592c1.234-1.12 1.82-2.065 2.304-2.902c.97-1.675 1.453-3.077 1.955-4.664c1.006-3.175 1.835-6.982 2.68-11.59c1.69-9.217 3.314-21.447 4.762-34.7c2.896-26.51 5.064-56.746 5.064-73.802c0-15.475 2.132-57.52 4.988-95.063c.132-1.74.282-3.268.418-4.987c.11 1.415.236 2.662.345 4.092c2.857 37.238 4.988 79.227 4.988 95.955c0 18.205 2.158 59.76 5.04 97.334c1.44 18.787 3.058 36.476 4.71 49.678c.825 6.6 1.642 12.04 2.537 16.217c.447 2.087.867 3.81 1.58 5.637c.356.914.722 1.857 1.717 3.2c.994 1.342 3.32 4.023 7.783 4.023c4.538 0 6.845-2.742 7.826-4.09c.982-1.348 1.34-2.29 1.692-3.207c.704-1.835 1.123-3.578 1.57-5.693c.89-4.23 1.707-9.75 2.532-16.442c1.65-13.384 3.27-31.296 4.71-50.23c2.88-37.87 5.036-79.368 5.036-96.424c0-15.475 2.132-57.52 4.988-95.065c.132-1.735.28-3.26.416-4.973c.112 1.41.237 2.654.346 4.08c2.855 37.238 4.984 79.23 4.984 95.957v9h.315c.402 20.462 2.157 54.84 4.725 88.33c1.44 18.787 3.06 36.476 4.71 49.678c.827 6.6 1.646 12.038 2.54 16.215c.448 2.088.867 3.812 1.58 5.64c.357.914.723 1.857 1.717 3.2c.995 1.342 3.323 4.023 7.783 4.023c4.54 0 6.848-2.744 7.83-4.092c.98-1.348 1.338-2.29 1.69-3.207c.703-1.834 1.12-3.576 1.566-5.69c.892-4.23 1.71-9.75 2.535-16.442c1.65-13.384 3.266-31.296 4.707-50.23c2.88-37.868 5.04-79.37 5.04-96.424c0-15.475 2.118-45.864 4.958-71.848c.145-1.333.31-2.47.46-3.78c.114 1.01.243 1.87.356 2.892c2.838 25.67 4.96 56.004 4.96 72.734c0 18.204 2.17 48.495 5.067 74.715c1.45 13.11 3.074 25.12 4.768 34.16c.848 4.52 1.68 8.25 2.694 11.377c.508 1.564.997 2.953 1.987 4.62c.496.832 1.098 1.772 2.342 2.872c1.245 1.1 3.533 2.506 6.51 2.506c3.054 0 5.366-1.47 6.6-2.592c1.234-1.12 1.82-2.065 2.305-2.902c.97-1.675 1.452-3.077 1.955-4.664c1.005-3.175 1.836-6.982 2.68-11.59c1.69-9.217 3.315-21.447 4.763-34.7c2.897-26.51 5.066-56.746 5.066-73.802c0-15.475 2.1-36.51 4.89-53.23c.177-1.06.374-1.917.557-2.942c.13.73.273 1.317.4 2.066c2.783 16.39 4.885 37.376 4.885 54.106c.002 18.205 2.19 39.733 5.142 57.12c1.477 8.695 3.12 16.293 4.94 22.19c.91 2.946 1.807 5.434 3.117 7.823c.656 1.194 1.38 2.39 2.737 3.73c1.358 1.34 3.827 3.162 7.434 3.162c3.764 0 6.242-1.956 7.575-3.33c1.333-1.374 2.03-2.583 2.67-3.8c1.28-2.43 2.166-4.982 3.07-8.01c1.803-6.056 3.443-13.862 4.916-22.692c2.948-17.66 5.136-39.137 5.136-56.193c0-15.474 2.085-30.538 4.748-41.268c.238-.958.493-1.67.74-2.556c.17.612.35 1.06.514 1.71c2.642 10.36 4.735 25.384 4.735 42.114c0 18.204 2.195 34.416 5.29 46.56c1.548 6.07 3.27 11.088 5.397 15.198c1.063 2.055 2.187 3.903 3.908 5.695c1.72 1.792 4.48 4.018 8.772 4.018c4.603 0 7.322-2.488 8.99-4.354c1.668-1.867 2.75-3.763 3.785-5.886c2.072-4.245 3.777-9.443 5.313-15.63c3.072-12.375 5.28-28.548 5.28-45.604h-18c0 15.474-2.085 30.538-4.75 41.268c-.237.957-.493 1.666-.74 2.552c-.17-.61-.346-1.06-.51-1.707c-2.642-10.36-4.735-25.38-4.735-42.11c0-18.204-2.197-34.42-5.293-46.562c-1.548-6.07-3.27-11.09-5.397-15.2c-1.063-2.055-2.187-3.903-3.908-5.695c-1.72-1.792-4.48-4.018-8.772-4.018c-4.603 0-7.322 2.488-8.99 4.354c-1.667 1.867-2.75 3.765-3.785 5.888c-2.072 4.245-3.776 9.44-5.312 15.628c-3.073 12.375-5.28 28.55-5.28 45.606c0 15.474-2.1 36.51-4.888 53.23c-.177 1.062-.374 1.918-.557 2.944c-.13-.73-.272-1.317-.4-2.067c-2.783-16.392-4.886-37.378-4.888-54.11c0-18.203-2.186-39.73-5.14-57.117c-1.475-8.694-3.12-16.292-4.94-22.188c-.91-2.948-1.805-5.437-3.115-7.826c-.655-1.195-1.38-2.393-2.74-3.73c-1.357-1.34-3.826-3.163-7.432-3.163c-3.764 0-6.24 1.957-7.575 3.332c-1.333 1.373-2.03 2.582-2.67 3.797c-1.278 2.43-2.164 4.982-3.066 8.01c-1.804 6.056-3.445 13.862-4.918 22.692c-2.946 17.658-5.135 39.135-5.135 56.192c0 15.474-2.118 45.862-4.958 71.846c-.146 1.336-.31 2.475-.46 3.787c-.116-1.01-.245-1.872-.358-2.897c-2.838-25.67-4.958-56.005-4.96-72.736c0-18.203-2.17-48.494-5.067-74.713c-1.45-13.11-3.072-25.12-4.766-34.16c-.846-4.52-1.677-8.25-2.692-11.378c-.508-1.564-1-2.952-1.99-4.617c-.493-.833-1.094-1.775-2.338-2.875c-1.245-1.1-3.535-2.506-6.512-2.506c-3.054 0-5.365 1.47-6.6 2.592c-1.234 1.12-1.82 2.065-2.304 2.902c-.97 1.675-1.453 3.077-1.955 4.664c-1.007 3.175-1.836 6.98-2.68 11.59c-1.69 9.217-3.315 21.445-4.763 34.7c-2.897 26.507-5.066 56.745-5.066 73.802c0 15.473-2.13 57.516-4.986 95.058c-.132 1.735-.28 3.26-.416 4.975c-.11-1.41-.236-2.653-.345-4.078c-2.856-37.237-4.987-79.226-4.987-95.956v-9h-.314c-.403-20.46-2.157-54.842-4.725-88.332c-1.44-18.787-3.06-36.477-4.71-49.68c-.826-6.6-1.645-12.04-2.54-16.217c-.447-2.088-.865-3.812-1.578-5.64c-.357-.914-.725-1.857-1.72-3.2c-.994-1.34-3.32-4.02-7.777-4.023h-.006c-4.536 0-6.846 2.745-7.826 4.092c-.98 1.348-1.34 2.29-1.69 3.207c-.704 1.836-1.123 3.578-1.57 5.692c-.89 4.23-1.707 9.75-2.532 16.442c-1.65 13.384-3.27 31.296-4.71 50.23c-2.88 37.87-5.038 79.372-5.038 96.43c0 15.474-2.13 57.516-4.986 95.058c-.132 1.732-.282 3.254-.416 4.965c-.11-1.408-.235-2.648-.344-4.07c-2.855-37.237-4.986-79.226-4.986-95.957c0-18.202-2.158-59.757-5.04-97.332c-1.44-18.787-3.06-36.477-4.712-49.68c-.826-6.6-1.643-12.04-2.537-16.217c-.45-2.087-.868-3.81-1.582-5.637c-.356-.914-.724-1.857-1.718-3.2c-.995-1.342-3.32-4.023-7.782-4.023z"/></svg>

                                    </div>

                                    <div class="mx-2 lg:text-lg text-sm  ">

                                        <h4 class=" font-semibold pt-2">
                                            وضعیت آمپر موتور پمپ
                                            <span >

                                        چاه
                                        @if($hid)
                                                    {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                                @endif
                                    </span>
                                        </h4>
                                    </div>
                                </div>
                                <!-- سمت چپ در دسکتاپ، بالا در موبایل -->
                                <div class="flex items-center gap-2 md:gap-4">
                                    @if($date_control_pump)
                                        @if($power_control_pump)
                                            @php
                                                $isPowerOn = $power_control_pump->power;
                                            @endphp
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24"
                                                 class="{{ $isPowerOn ? 'text-green-600' : 'text-red-600' }}">
                                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                                      stroke-linejoin="round" stroke-width="1.5"
                                                      d="M17.953 5.25a9 9 0 1 1-11.906 0M12 3v9"/>
                                            </svg>

                                            @if($isPowerOn)
                                                <span class="font-bold text-green-600">برق وصل است</span>
                                            @else
                                                <span class="font-bold text-red-600">برق قطع است</span>
                                            @endif
                                        @else
                                            <span class="font-bold text-gray-600">--</span>
                                        @endif
                                    @else
                                        <span class="text-gray-600">--</span>
                                    @endif
                                </div>





                            </div>




{{--                            <div class=" relative px-3 shadow-c flex  h-16 justify-center items-center bg-white py-2  " style="border: 1px dashed #0D1282;">--}}
{{--                                <div class="absolute left-0 px-3">--}}


{{--                                    @if($date_control_pump)--}}
{{--                                        @if($power_control_pump)--}}
{{--                                            @php--}}
{{--                                                $isPowerOn = $power_control_pump->power;--}}
{{--                                            @endphp--}}

{{--                                            <div class="flex items-center gap-2">--}}

{{--                                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32"--}}
{{--                                                     viewBox="0 0 24 24"--}}
{{--                                                     class="{{ $isPowerOn ? 'text-green-600' : 'text-red-600' }}">--}}
{{--                                                    <path fill="none" stroke="currentColor" stroke-linecap="round"--}}
{{--                                                          stroke-linejoin="round" stroke-width="1.5"--}}
{{--                                                          d="M17.953 5.25a9 9 0 1 1-11.906 0M12 3v9"/>--}}
{{--                                                </svg>--}}

{{--                                                @if($isPowerOn)--}}
{{--                                                    <span class="font-bold text-green-600">برق وصل است</span>--}}
{{--                                                @else--}}
{{--                                                    <span class="font-bold text-red-600"> برق قطع است</span>--}}
{{--                                                @endif--}}
{{--                                            </div>--}}

{{--                                        @else--}}
{{--                                            <span class="font-bold text-gray-600">--</span>--}}
{{--                                        @endif--}}
{{--                                    @else--}}
{{--                                        <span class="text-gray-600">--</span>--}}
{{--                                    @endif--}}
{{--                                </div>--}}

{{--                                <div class="flex justify-center item-center">--}}
{{--                                <div class="absolute justify-end right-0 flex justify-center item-center pr-2--}}
{{--                                 ">--}}
{{--                                <div class="p-1 shadow-c rounded-full" style="background: #0D1282">--}}
{{--                                    <svg style="color: #ffffff;" class="h-10 w-10 " xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><path fill="currentColor" d="M212.898 79.91c-4.538 0-6.847 2.742-7.828 4.09c-.98 1.348-1.34 2.29-1.69 3.207c-.705 1.835-1.122 3.578-1.567 5.693c-.892 4.23-1.71 9.75-2.536 16.442c-1.65 13.384-3.268 31.297-4.71 50.232c-2.88 37.87-5.036 79.37-5.036 96.428c0 15.474-2.12 45.862-4.958 71.846c-.145 1.334-.31 2.47-.46 3.78c-.114-1.007-.243-1.867-.356-2.89c-2.838-25.672-4.957-56.006-4.957-72.736v-3.73l-.097-.094c-.243-18.42-2.25-46.27-4.973-70.89c-1.45-13.11-3.073-25.12-4.767-34.16c-.847-4.522-1.678-8.252-2.693-11.38c-.508-1.564-1-2.953-1.99-4.62c-.494-.832-1.094-1.772-2.34-2.872c-1.243-1.1-3.534-2.506-6.51-2.506c-3.054 0-5.366 1.47-6.6 2.592c-1.234 1.12-1.82 2.065-2.305 2.902c-.97 1.675-1.452 3.077-1.955 4.664c-1.005 3.175-1.834 6.98-2.68 11.59c-1.69 9.217-3.313 21.447-4.76 34.7c-2.898 26.51-5.067 56.746-5.067 73.802c0 15.474-2.1 36.51-4.89 53.23c-.177 1.064-.375 1.922-.558 2.95c-.13-.733-.274-1.322-.402-2.075c-2.784-16.39-4.885-37.375-4.887-54.107c0-18.202-2.186-39.73-5.138-57.117c-1.477-8.693-3.122-16.29-4.942-22.187c-.91-2.948-1.805-5.437-3.115-7.826c-.654-1.194-1.38-2.39-2.737-3.73c-1.36-1.34-3.826-3.162-7.432-3.162c-3.76 0-6.24 1.956-7.573 3.33c-1.334 1.374-2.033 2.583-2.672 3.8c-1.28 2.43-2.166 4.982-3.07 8.01c-1.803 6.056-3.443 13.862-4.916 22.692c-2.948 17.66-5.136 39.137-5.136 56.193c0 15.474-2.085 30.537-4.748 41.266c-.293 1.177-.605 2.073-.91 3.14c-.89-2.847-1.715-6.005-2.3-9.787c-1.76-11.345-2.236-25.753-2.687-39.983c-.452-14.23-.848-28.235-2.977-39.875c-1.065-5.82-2.498-11.1-5.22-15.83c-2.724-4.73-7.54-9.197-13.716-10.274l-.767-.133h-.78c-4.603 0-7.32 2.488-8.988 4.354c-1.668 1.865-2.75 3.763-3.785 5.886c-2.072 4.245-3.78 9.44-5.315 15.63c-3.072 12.374-5.277 28.546-5.277 45.602h18c0-15.473 2.084-30.536 4.748-41.266a91.463 91.463 0 0 1 1.94-6.7a50.519 50.519 0 0 1 1.455 5.97c1.72 9.397 2.24 22.992 2.69 37.205c.452 14.213.863 29.093 2.89 42.17c2.027 13.077 5.084 25.195 15.132 32.406l2.352 1.69h2.895c4.603 0 7.322-2.488 8.99-4.354c1.668-1.867 2.75-3.765 3.785-5.888c2.072-4.245 3.776-9.44 5.312-15.628c3.073-12.375 5.28-28.548 5.28-45.604c0-15.475 2.1-36.51 4.888-53.23c.178-1.064.376-1.92.56-2.948c.13.732.272 1.32.4 2.073c2.782 16.39 4.884 37.375 4.884 54.103c.002 18.205 2.19 39.733 5.143 57.12c1.475 8.695 3.118 16.293 4.938 22.19c.91 2.947 1.807 5.436 3.117 7.825c.655 1.194 1.38 2.392 2.74 3.73c1.357 1.34 3.824 3.162 7.43 3.162c3.763 0 6.24-1.956 7.575-3.33c1.333-1.374 2.03-2.583 2.67-3.8c1.278-2.43 2.165-4.982 3.068-8.01c1.805-6.056 3.446-13.862 4.92-22.692c2.946-17.66 5.134-39.137 5.134-56.193c0-15.474 2.12-45.862 4.96-71.846c.145-1.333.31-2.47.458-3.78c.116 1.01.245 1.87.358 2.892c2.838 25.672 4.96 56.006 4.96 72.734v3.73l.095.094c.243 18.422 2.25 46.272 4.972 70.893c1.45 13.11 3.074 25.12 4.768 34.16c.847 4.52 1.677 8.248 2.693 11.377c.508 1.564.998 2.953 1.988 4.62c.496.832 1.098 1.774 2.342 2.874c1.245 1.1 3.534 2.504 6.51 2.504c3.054 0 5.365-1.47 6.6-2.592c1.234-1.12 1.82-2.065 2.304-2.902c.97-1.675 1.453-3.077 1.955-4.664c1.006-3.175 1.835-6.982 2.68-11.59c1.69-9.217 3.314-21.447 4.762-34.7c2.896-26.51 5.064-56.746 5.064-73.802c0-15.475 2.132-57.52 4.988-95.063c.132-1.74.282-3.268.418-4.987c.11 1.415.236 2.662.345 4.092c2.857 37.238 4.988 79.227 4.988 95.955c0 18.205 2.158 59.76 5.04 97.334c1.44 18.787 3.058 36.476 4.71 49.678c.825 6.6 1.642 12.04 2.537 16.217c.447 2.087.867 3.81 1.58 5.637c.356.914.722 1.857 1.717 3.2c.994 1.342 3.32 4.023 7.783 4.023c4.538 0 6.845-2.742 7.826-4.09c.982-1.348 1.34-2.29 1.692-3.207c.704-1.835 1.123-3.578 1.57-5.693c.89-4.23 1.707-9.75 2.532-16.442c1.65-13.384 3.27-31.296 4.71-50.23c2.88-37.87 5.036-79.368 5.036-96.424c0-15.475 2.132-57.52 4.988-95.065c.132-1.735.28-3.26.416-4.973c.112 1.41.237 2.654.346 4.08c2.855 37.238 4.984 79.23 4.984 95.957v9h.315c.402 20.462 2.157 54.84 4.725 88.33c1.44 18.787 3.06 36.476 4.71 49.678c.827 6.6 1.646 12.038 2.54 16.215c.448 2.088.867 3.812 1.58 5.64c.357.914.723 1.857 1.717 3.2c.995 1.342 3.323 4.023 7.783 4.023c4.54 0 6.848-2.744 7.83-4.092c.98-1.348 1.338-2.29 1.69-3.207c.703-1.834 1.12-3.576 1.566-5.69c.892-4.23 1.71-9.75 2.535-16.442c1.65-13.384 3.266-31.296 4.707-50.23c2.88-37.868 5.04-79.37 5.04-96.424c0-15.475 2.118-45.864 4.958-71.848c.145-1.333.31-2.47.46-3.78c.114 1.01.243 1.87.356 2.892c2.838 25.67 4.96 56.004 4.96 72.734c0 18.204 2.17 48.495 5.067 74.715c1.45 13.11 3.074 25.12 4.768 34.16c.848 4.52 1.68 8.25 2.694 11.377c.508 1.564.997 2.953 1.987 4.62c.496.832 1.098 1.772 2.342 2.872c1.245 1.1 3.533 2.506 6.51 2.506c3.054 0 5.366-1.47 6.6-2.592c1.234-1.12 1.82-2.065 2.305-2.902c.97-1.675 1.452-3.077 1.955-4.664c1.005-3.175 1.836-6.982 2.68-11.59c1.69-9.217 3.315-21.447 4.763-34.7c2.897-26.51 5.066-56.746 5.066-73.802c0-15.475 2.1-36.51 4.89-53.23c.177-1.06.374-1.917.557-2.942c.13.73.273 1.317.4 2.066c2.783 16.39 4.885 37.376 4.885 54.106c.002 18.205 2.19 39.733 5.142 57.12c1.477 8.695 3.12 16.293 4.94 22.19c.91 2.946 1.807 5.434 3.117 7.823c.656 1.194 1.38 2.39 2.737 3.73c1.358 1.34 3.827 3.162 7.434 3.162c3.764 0 6.242-1.956 7.575-3.33c1.333-1.374 2.03-2.583 2.67-3.8c1.28-2.43 2.166-4.982 3.07-8.01c1.803-6.056 3.443-13.862 4.916-22.692c2.948-17.66 5.136-39.137 5.136-56.193c0-15.474 2.085-30.538 4.748-41.268c.238-.958.493-1.67.74-2.556c.17.612.35 1.06.514 1.71c2.642 10.36 4.735 25.384 4.735 42.114c0 18.204 2.195 34.416 5.29 46.56c1.548 6.07 3.27 11.088 5.397 15.198c1.063 2.055 2.187 3.903 3.908 5.695c1.72 1.792 4.48 4.018 8.772 4.018c4.603 0 7.322-2.488 8.99-4.354c1.668-1.867 2.75-3.763 3.785-5.886c2.072-4.245 3.777-9.443 5.313-15.63c3.072-12.375 5.28-28.548 5.28-45.604h-18c0 15.474-2.085 30.538-4.75 41.268c-.237.957-.493 1.666-.74 2.552c-.17-.61-.346-1.06-.51-1.707c-2.642-10.36-4.735-25.38-4.735-42.11c0-18.204-2.197-34.42-5.293-46.562c-1.548-6.07-3.27-11.09-5.397-15.2c-1.063-2.055-2.187-3.903-3.908-5.695c-1.72-1.792-4.48-4.018-8.772-4.018c-4.603 0-7.322 2.488-8.99 4.354c-1.667 1.867-2.75 3.765-3.785 5.888c-2.072 4.245-3.776 9.44-5.312 15.628c-3.073 12.375-5.28 28.55-5.28 45.606c0 15.474-2.1 36.51-4.888 53.23c-.177 1.062-.374 1.918-.557 2.944c-.13-.73-.272-1.317-.4-2.067c-2.783-16.392-4.886-37.378-4.888-54.11c0-18.203-2.186-39.73-5.14-57.117c-1.475-8.694-3.12-16.292-4.94-22.188c-.91-2.948-1.805-5.437-3.115-7.826c-.655-1.195-1.38-2.393-2.74-3.73c-1.357-1.34-3.826-3.163-7.432-3.163c-3.764 0-6.24 1.957-7.575 3.332c-1.333 1.373-2.03 2.582-2.67 3.797c-1.278 2.43-2.164 4.982-3.066 8.01c-1.804 6.056-3.445 13.862-4.918 22.692c-2.946 17.658-5.135 39.135-5.135 56.192c0 15.474-2.118 45.862-4.958 71.846c-.146 1.336-.31 2.475-.46 3.787c-.116-1.01-.245-1.872-.358-2.897c-2.838-25.67-4.958-56.005-4.96-72.736c0-18.203-2.17-48.494-5.067-74.713c-1.45-13.11-3.072-25.12-4.766-34.16c-.846-4.52-1.677-8.25-2.692-11.378c-.508-1.564-1-2.952-1.99-4.617c-.493-.833-1.094-1.775-2.338-2.875c-1.245-1.1-3.535-2.506-6.512-2.506c-3.054 0-5.365 1.47-6.6 2.592c-1.234 1.12-1.82 2.065-2.304 2.902c-.97 1.675-1.453 3.077-1.955 4.664c-1.007 3.175-1.836 6.98-2.68 11.59c-1.69 9.217-3.315 21.445-4.763 34.7c-2.897 26.507-5.066 56.745-5.066 73.802c0 15.473-2.13 57.516-4.986 95.058c-.132 1.735-.28 3.26-.416 4.975c-.11-1.41-.236-2.653-.345-4.078c-2.856-37.237-4.987-79.226-4.987-95.956v-9h-.314c-.403-20.46-2.157-54.842-4.725-88.332c-1.44-18.787-3.06-36.477-4.71-49.68c-.826-6.6-1.645-12.04-2.54-16.217c-.447-2.088-.865-3.812-1.578-5.64c-.357-.914-.725-1.857-1.72-3.2c-.994-1.34-3.32-4.02-7.777-4.023h-.006c-4.536 0-6.846 2.745-7.826 4.092c-.98 1.348-1.34 2.29-1.69 3.207c-.704 1.836-1.123 3.578-1.57 5.692c-.89 4.23-1.707 9.75-2.532 16.442c-1.65 13.384-3.27 31.296-4.71 50.23c-2.88 37.87-5.038 79.372-5.038 96.43c0 15.474-2.13 57.516-4.986 95.058c-.132 1.732-.282 3.254-.416 4.965c-.11-1.408-.235-2.648-.344-4.07c-2.855-37.237-4.986-79.226-4.986-95.957c0-18.202-2.158-59.757-5.04-97.332c-1.44-18.787-3.06-36.477-4.712-49.68c-.826-6.6-1.643-12.04-2.537-16.217c-.45-2.087-.868-3.81-1.582-5.637c-.356-.914-.724-1.857-1.718-3.2c-.995-1.342-3.32-4.023-7.782-4.023z"/></svg>--}}

{{--                                </div>--}}

{{--                                <div class="mx-2 lg:text-lg text-sm  ">--}}

{{--                                    <h4 class=" font-semibold pt-2">--}}
{{--                                        وضعیت آمپر موتور پمپ--}}
{{--                                        <span >--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                                {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                            @endif--}}
{{--                                    </span>--}}
{{--                                    </h4>--}}
{{--                                </div>--}}

{{--</div>--}}

{{--                            </div>--}}

                            <div class="grid md:grid-cols-3 w-full h-full gap-2">
                                <div class="shadow-c lg:h-full bg-white" style="border: 1px dashed #0D1282;">
                                    <div class="w-100 flex justify-center">
                                        <div class=" ">
                                            <canvas width="200" height="100" id="v1" style="background: none; width: 200px; height: 100px;"></canvas>
                                        </div>
                                    </div>
                                    <p class="text-center text-sm text-gray-500 ">v1
                                        :
                                        {{$voltazh_control_pump?$voltazh_control_pump->v1:0}}
                                    </p>
                                </div>

                                <div class="shadow-c lg:h-full bg-white" style="border: 1px dashed #0D1282;">
                                    <div class="w-full flex justify-center">
                                        <div class="">
                                            <canvas class=" rounded-lg" width="200" height="100" id="v2"
                                                    style="
                                                    background-image: none; width: 200px; height: 100px;"></canvas>
                                        </div>
                                    </div>
                                    <p class="text-center text-sm text-gray-500 ">v2
                                        :
                                        {{$voltazh_control_pump?$voltazh_control_pump->v2:0}}
                                    </p>
                                </div>

                                <div class="shadow-c lg:h-full  bg-white" style="border: 1px dashed #0D1282;">
                                    <div class="w-100 flex justify-center">
                                        <div class="">
                                            <canvas class=" rounded-lg" width="200" height="100" id="v3"
                                                    style="background-image: none; width: 200px; height: 100px;"></canvas>
                                        </div>
                                    </div>
                                    <p class="text-center text-sm text-gray-500">v3
                                        :
                                        {{$voltazh_control_pump?$voltazh_control_pump->v3:0}}
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>
                    @endif

{{--                    <div  class="@if(!$date_control_pump)lg:w-2/3 w-full mx-auto  @endif h-full mt-3 relative shadow-c px-3 bg-white" style="border: 2px solid #008203;min-height: 40vh">--}}
{{--                        <div class="pb-3 " style="overflow-y: auto">--}}
{{--                            <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                                <div class="p-1 shadow-c rounded-full" style="background: #008203;">--}}
{{--                                    <svg class="h-8 w-8 " style="color: #ffffff" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><path fill="currentColor" d="M28 17v5H4V6h10V4H4a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h8v4H8v2h16v-2h-4v-4h8a2 2 0 0 0 2-2v-5ZM18 28h-4v-4h4Z"/><path fill="currentColor" d="M30 10V8h-2.101a4.968 4.968 0 0 0-.732-1.753l1.49-1.49l-1.414-1.414l-1.49 1.49A4.968 4.968 0 0 0 24 4.101V2h-2v2.101a4.968 4.968 0 0 0-1.753.732l-1.49-1.49l-1.414 1.414l1.49 1.49A4.968 4.968 0 0 0 18.101 8H16v2h2.101a4.968 4.968 0 0 0 .732 1.753l-1.49 1.49l1.414 1.414l1.49-1.49a4.968 4.968 0 0 0 1.753.732V16h2v-2.101a4.968 4.968 0 0 0 1.753-.732l1.49 1.49l1.414-1.414l-1.49-1.49A4.968 4.968 0 0 0 27.899 10Zm-7 2a3 3 0 1 1 3-3a3.003 3.003 0 0 1-3 3Z"/></svg>--}}
{{--                                </div>--}}
{{--                                <div class="mr-2">--}}
{{--                                    <h4 class="text-md font-bold text-center ">--}}
{{--                                        مدیریت چاه--}}
{{--                                    </h4>--}}
{{--                                </div>--}}

{{--                            </div>--}}

{{--                            <div class="py-1 mt-5  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <div class="ml-auto text-xs" >--}}
{{--                                        روشنایی داخل اتاق چاه:--}}
{{--                                    </div>--}}
{{--                                    <div class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}

{{--                                        <form>--}}
{{--                                            <label class="switch">--}}
{{--                                                <input type="checkbox" onclick="change()">--}}
{{--                                                <span class="slider round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text">خاموش</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                            </label>--}}
{{--                                        </form>--}}

{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <hr>--}}
{{--                            <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <div class="ml-auto text-xs" >--}}
{{--                                        شیربرقی1:--}}
{{--                                    </div>--}}
{{--                                    <div class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}

{{--                                        <form>--}}
{{--                                            <label class="switch">--}}
{{--                                                <input type="checkbox" onclick="change1()">--}}
{{--                                                <span class="slider round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text1">خاموش</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                            </label>--}}
{{--                                        </form>--}}

{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <hr>--}}
{{--                            <div class="py-1  font-bold px-3 rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <div class="ml-auto text-xs" >--}}
{{--                                        شیربرقی2:--}}
{{--                                    </div>--}}
{{--                                    <div class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}

{{--                                        <form>--}}
{{--                                            <label class="switch">--}}
{{--                                                <input type="checkbox" onclick="change2()">--}}
{{--                                                <span class="slider round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text2">خاموش</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                            </label>--}}
{{--                                        </form>--}}

{{--                                    </div>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <hr>--}}
{{--                            <div class="pb-1 bottom-0 absolute mt-4 w-full ">--}}
{{--                                <a href="{{route('nAgent.management-hole')}}"  class="eleven text-xs button p-2 text-xs mx-1  mb-1" style="background: #008203;">--}}
{{--                                    مدیریت چاه--}}
{{--                                </a>--}}

{{--                            </div>--}}


{{--                        </div>--}}
{{--                    </div>--}}

                </div>
{{--                <div class="lg:grid grid-cols-3 gap-4 mb-4 ">--}}
{{--                    @if($owners->count())--}}
{{--                        <?php--}}
{{--                        $owner = $owners[0] ;--}}
{{--                        $badi = "" ;--}}
{{--                        $ghabli = str_replace('-' , '/' , explode(' ' , verta($owner->DateAbGhabli))) ;--}}
{{--                        $badi = str_replace('-' , '/' , explode(' ' , verta($owner->DateAbBadi))) ;--}}
{{--                        ?>--}}
{{--                    @endif--}}

{{--                    <div class="rounded-lg relative my-1 shadow-c px-3 bg-white  h-96" style="border-top: 15px solid #0abebc;min-height: 30vh">--}}
{{--                        <div class="flex items-center  rounded-md py-2 ">--}}
{{--                            <div  >--}}
{{--                                <svg class="h-8 w-8 " style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><path fill="currentColor" d="M254.9 19.34c-72 .4-143 33.5-189.17 95.86c-69.798 94.4-59.097 223.3 19.9 305l-37.2 50.4l151.17-22.7L177 296.7L133.8 355c-44.07-54.4-47.67-133.6-4.1-192.5c30.6-41.5 77.8-63.46 125.7-63.66c16.4-.1 32.8 2.26 48.7 7.36l-7-46.46c-23.9-4.9-47.9-5-71-1c-59.3 7.3-114 39.9-148.17 91.16C113.6 84.04 181.7 44.04 254 42.24c1.6-.1 3.3-.1 5-.1c14.8 0 29.7 1.6 44.6 4.9l48.6-7.3c-31.2-13.9-64.3-20.6-97.3-20.4zm212.9 22.1l-151.2 22.6l22.6 151.06l41.2-55.5c42.2 54.2 45.1 132 2.2 190c-40.3 54.4-108.9 75.3-170.2 57.6l6.5 43.6c28.7 5.5 58.2 4.4 86.2-3.1c37.4-6 73.3-22.1 103.1-47.7c-49.1 54.6-122.6 77.5-191.7 64.3l-55.8 8.3c99 43.7 218.4 14.8 285.5-75.9c69.1-93.4 59.4-220.7-17.5-302.46l39.1-52.8zM256 144s-78.3 99-63.9 152c7 25.7 37.3 47.8 63.9 47.8c26.7 0 56.9-22.1 63.9-47.8c14.4-53-63.9-152-63.9-152z"/></svg>--}}
{{--                            </div>--}}
{{--                            <div class="mr-2">--}}
{{--                                <h4 class="text-xl font-bold text-center ">--}}
{{--                                    نوبت آب قبلی--}}
{{--                                    <span >--}}
{{--                                        چاه--}}
{{--                                    @if($hid)--}}
{{--                                        {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                    @endif--}}
{{--                                </h4>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                        <hr>--}}
{{--                    <div class="flex flex-col justify-center item -center mt-3">--}}
{{--                        <div class="py-1  font-bold m-1 rounded text-gray-500">--}}
{{--                            <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold " >--}}
{{--                                        نام :--}}
{{--                                    </span>--}}
{{--                                <span class="mr-auto   font-bold	 px-3 py-1 ">--}}
{{--                                        @if($owners->count())--}}
{{--                                        {{$owner->Name}} {{$owner->Lname}}--}}
{{--                                    @else--}}
{{--                                        -----}}
{{--                                    @endif--}}
{{--                                    </span>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                        <hr>--}}
{{--                        <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                            <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold	" color="green">--}}
{{--                                            تاریخ:--}}
{{--                                    </span>--}}
{{--                                <span class="mr-auto  font-bold	 px-3 py-1 ">--}}
{{--                                      @if($owners->count())--}}
{{--                                        {{$badi[1]}}   {{$badi[0]}}--}}
{{--                                    @else--}}
{{--                                        -----}}
{{--                                    @endif--}}


{{--                                    </span>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                        <hr>--}}
{{--                        <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                            <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold	" >--}}
{{--                                            مدت:--}}
{{--                                    </span>--}}
{{--                                <span class="mr-auto font-bold	 px-3 py-1 ">--}}
{{--                                      @if(isset($owner))--}}


{{--                                        {{$owner->HourSum}}--}}

{{--                                        ساعت--}}
{{--                                    @else--}}
{{--                                        -----}}
{{--                                    @endif--}}


{{--                                    </span>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                    </div>--}}
{{--                        <hr>--}}
{{--                        @if($date_control_pump && $status_control_pump && !$status_control_pump->status)--}}
{{--                            <div class="text-red-600 text-lg font-bold mb-2 mt-3 text-center">--}}
{{--                                به دلیل خاموشی پمپ، آبیاری متوقف شده است--}}
{{--                            </div>--}}
{{--                        @endif--}}

{{--                        <div class="pb-8  mt-2 bottom-0 absolute w-full px-1">--}}
{{--                            <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="eleven mx-1 text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">--}}
{{--                                معاملات آب--}}
{{--                            </a>--}}
{{--                            <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="eleven text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">--}}
{{--                                نوبت های آبیاری کشاورزان--}}
{{--                            </a>--}}

{{--                        </div>--}}
{{--                    </div>--}}

{{--                        <div class="rounded-lg relative my-1 shadow-c px-3 bg-white  h-96" style="border-top: 15px solid #0abebc;min-height: 30vh">--}}
{{--                            <div class="flex items-center  rounded-md py-2 ">--}}
{{--                                <div  >--}}
{{--                                    <svg class="h-8 w-8 " style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><path fill="currentColor" d="M254.9 19.34c-72 .4-143 33.5-189.17 95.86c-69.798 94.4-59.097 223.3 19.9 305l-37.2 50.4l151.17-22.7L177 296.7L133.8 355c-44.07-54.4-47.67-133.6-4.1-192.5c30.6-41.5 77.8-63.46 125.7-63.66c16.4-.1 32.8 2.26 48.7 7.36l-7-46.46c-23.9-4.9-47.9-5-71-1c-59.3 7.3-114 39.9-148.17 91.16C113.6 84.04 181.7 44.04 254 42.24c1.6-.1 3.3-.1 5-.1c14.8 0 29.7 1.6 44.6 4.9l48.6-7.3c-31.2-13.9-64.3-20.6-97.3-20.4zm212.9 22.1l-151.2 22.6l22.6 151.06l41.2-55.5c42.2 54.2 45.1 132 2.2 190c-40.3 54.4-108.9 75.3-170.2 57.6l6.5 43.6c28.7 5.5 58.2 4.4 86.2-3.1c37.4-6 73.3-22.1 103.1-47.7c-49.1 54.6-122.6 77.5-191.7 64.3l-55.8 8.3c99 43.7 218.4 14.8 285.5-75.9c69.1-93.4 59.4-220.7-17.5-302.46l39.1-52.8zM256 144s-78.3 99-63.9 152c7 25.7 37.3 47.8 63.9 47.8c26.7 0 56.9-22.1 63.9-47.8c14.4-53-63.9-152-63.9-152z"/></svg>--}}
{{--                                </div>--}}
{{--                                <div class="mr-2">--}}
{{--                                    <h4 class="text-xl font-bold text-center ">--}}
{{--                                        نوبت آب فعلی--}}
{{--                                        <span >--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                    </h4>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <hr>--}}
{{--                            <div class="flex flex-col justify-center item -center mt-3">--}}
{{--                                <div class="py-1  font-bold m-1 rounded text-gray-500">--}}
{{--                                    <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold " >--}}
{{--                                        نام :--}}
{{--                                    </span>--}}
{{--                                        <span class="mr-auto   font-bold	 px-3 py-1 ">--}}
{{--                                        @if($owners->count())--}}
{{--                                                {{$owner->Name}} {{$owner->Lname}}--}}
{{--                                            @else--}}
{{--                                                -----}}
{{--                                            @endif--}}
{{--                                    </span>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                                <hr>--}}
{{--                                <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                                    <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold	" color="green">--}}
{{--                                            تاریخ:--}}
{{--                                    </span>--}}
{{--                                        <span class="mr-auto  font-bold	 px-3 py-1 ">--}}
{{--                                      @if($owners->count())--}}
{{--                                                {{$badi[1]}}   {{$badi[0]}}--}}
{{--                                            @else--}}
{{--                                                -----}}
{{--                                            @endif--}}


{{--                                    </span>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                                <hr>--}}
{{--                                <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                                    <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold	" >--}}
{{--                                            مدت:--}}
{{--                                    </span>--}}
{{--                                        <span class="mr-auto font-bold	 px-3 py-1 ">--}}
{{--                                      @if(isset($owner))--}}


{{--                                                {{$owner->HourSum}}--}}

{{--                                                ساعت--}}
{{--                                            @else--}}
{{--                                                -----}}
{{--                                            @endif--}}


{{--                                    </span>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <hr>--}}
{{--                            @if($date_control_pump && $status_control_pump && !$status_control_pump->status)--}}
{{--                                <div class="text-red-600 text-lg font-bold mb-2 mt-3 text-center">--}}
{{--                                    به دلیل خاموشی پمپ، آبیاری متوقف شده است--}}
{{--                                </div>--}}
{{--                            @endif--}}

{{--                            <div class="pb-8  mt-2 bottom-0 absolute w-full px-1">--}}
{{--                                <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="eleven mx-1 text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">--}}
{{--                                    معاملات آب--}}
{{--                                </a>--}}
{{--                                <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="eleven text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">--}}
{{--                                    نوبت های آبیاری کشاورزان--}}
{{--                                </a>--}}

{{--                            </div>--}}
{{--                        </div>--}}



{{--                        <div class="rounded-lg relative my-1 shadow-c px-3 bg-white  h-96" style="border-top: 15px solid #0abebc;min-height: 30vh">--}}
{{--                            <div class="flex items-center  rounded-md py-2 ">--}}
{{--                                <div  >--}}
{{--                                    <svg class="h-8 w-8 " style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 512 512"><path fill="currentColor" d="M254.9 19.34c-72 .4-143 33.5-189.17 95.86c-69.798 94.4-59.097 223.3 19.9 305l-37.2 50.4l151.17-22.7L177 296.7L133.8 355c-44.07-54.4-47.67-133.6-4.1-192.5c30.6-41.5 77.8-63.46 125.7-63.66c16.4-.1 32.8 2.26 48.7 7.36l-7-46.46c-23.9-4.9-47.9-5-71-1c-59.3 7.3-114 39.9-148.17 91.16C113.6 84.04 181.7 44.04 254 42.24c1.6-.1 3.3-.1 5-.1c14.8 0 29.7 1.6 44.6 4.9l48.6-7.3c-31.2-13.9-64.3-20.6-97.3-20.4zm212.9 22.1l-151.2 22.6l22.6 151.06l41.2-55.5c42.2 54.2 45.1 132 2.2 190c-40.3 54.4-108.9 75.3-170.2 57.6l6.5 43.6c28.7 5.5 58.2 4.4 86.2-3.1c37.4-6 73.3-22.1 103.1-47.7c-49.1 54.6-122.6 77.5-191.7 64.3l-55.8 8.3c99 43.7 218.4 14.8 285.5-75.9c69.1-93.4 59.4-220.7-17.5-302.46l39.1-52.8zM256 144s-78.3 99-63.9 152c7 25.7 37.3 47.8 63.9 47.8c26.7 0 56.9-22.1 63.9-47.8c14.4-53-63.9-152-63.9-152z"/></svg>--}}
{{--                                </div>--}}
{{--                                <div class="mr-2">--}}
{{--                                    <h4 class="text-xl font-bold text-center ">--}}
{{--                                       نوبت آب بعدی--}}
{{--                                        <span >--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                    </h4>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <hr>--}}
{{--                            <div class="flex flex-col justify-center item -center mt-3">--}}
{{--                                <div class="py-1  font-bold m-1 rounded text-gray-500">--}}
{{--                                    <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold " >--}}
{{--                                        نام :--}}
{{--                                    </span>--}}
{{--                                        <span class="mr-auto   font-bold	 px-3 py-1 ">--}}
{{--                                        @if($owners->count())--}}
{{--                                                {{$owner->Name}} {{$owner->Lname}}--}}
{{--                                            @else--}}
{{--                                                -----}}
{{--                                            @endif--}}
{{--                                    </span>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                                <hr>--}}
{{--                                <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                                    <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold	" color="green">--}}
{{--                                            تاریخ:--}}
{{--                                    </span>--}}
{{--                                        <span class="mr-auto  font-bold	 px-3 py-1 ">--}}
{{--                                      @if($owners->count())--}}
{{--                                                {{$badi[1]}}   {{$badi[0]}}--}}
{{--                                            @else--}}
{{--                                                -----}}
{{--                                            @endif--}}


{{--                                    </span>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                                <hr>--}}
{{--                                <div class="py-1 font-bold m-1 rounded text-gray-500">--}}
{{--                                    <div class="w-full text-lg  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto font-bold	" >--}}
{{--                                            مدت:--}}
{{--                                    </span>--}}
{{--                                        <span class="mr-auto font-bold	 px-3 py-1 ">--}}
{{--                                      @if(isset($owner))--}}


{{--                                                {{$owner->HourSum}}--}}

{{--                                                ساعت--}}
{{--                                            @else--}}
{{--                                                -----}}
{{--                                            @endif--}}


{{--                                    </span>--}}
{{--                                    </div>--}}

{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <hr>--}}

{{--                            @if($date_control_pump && $status_control_pump && !$status_control_pump->status)--}}
{{--                                <div class="text-red-600 text-lg font-bold mb-2 mt-3 text-center">--}}
{{--                                    به دلیل خاموشی پمپ، آبیاری متوقف شده است--}}
{{--                                </div>--}}
{{--                            @endif--}}


{{--                            <div class="pb-8  mt-2 bottom-0 absolute w-full px-1">--}}
{{--                                <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="eleven mx-1 text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">--}}
{{--                                    معاملات آب--}}
{{--                                </a>--}}
{{--                                <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="eleven text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">--}}
{{--                                    نوبت های آبیاری کشاورزان--}}
{{--                                </a>--}}

{{--                            </div>--}}
{{--                        </div>--}}






{{--                </div>--}}



            <!-- داخل صفحه view -->
            <div x-data="{ swiper: null }"
                 x-init="$nextTick(() => {
        swiper = new Swiper($refs.container, {
            slidesPerView: 1,
            spaceBetween: 12,
            rtl: true,

            navigation: {
                nextEl: '.custom-next',
                prevEl: '.custom-prev',
            },
            breakpoints: {
                768: {
                    slidesPerView: 2,

                },
                1024: {
                    slidesPerView: 3,

                }
            },
        });
     })"
                 class="relative">



            <!-- دکمه‌های ناوبری -->
                <div class="custom-prev absolute right-0 top-1/2 transform -translate-y-1/2 z-10  p-1 cursor-pointer">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>

                <div class="custom-next absolute left-0 top-1/2 transform -translate-y-1/2 z-10  p-1 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </div>

                <div class="swiper" x-ref="container">
                    <div class="swiper-wrapper ">
{{--                        @if($owners->count())--}}
{{--                                <?php--}}
{{--                                $owner = $owners[0];--}}
{{--                                $badi = str_replace('-', '/', explode(' ', verta($owner->DateAbBadi)));--}}
{{--                                $ghabli = str_replace('-', '/', explode(' ', verta($owner->DateAbGhabli)));--}}
{{--                                ?>--}}
{{--                        @endif--}}

                        <!-- نوبت قبلی -->
                        <div class="swiper-slide">
                            <div class="rounded-lg relative my-1 shadow-c px-3 bg-white h-96" style="border-top: 15px solid #0abebc;min-height: 180px">
                                <div class="flex items-center rounded-md py-2">

                                    <div>
                                        <svg class="h-8 w-8" style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="..."/></svg>
                                    </div>
                                    <div class="mr-2">
                                        <h4 class="text-xl font-bold text-center">
                                            نوبت آب قبلی
                                            <span>چاه
                                @if($hid)
                                                    {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                                @endif
                                </span>
                                        </h4>
                                    </div>
                                </div>
                                <hr>
                                <div class="flex flex-col justify-center items-center mt-3">
                                    <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                        <span class="ml-auto font-bold">نام :</span>
                                        <span class="mr-auto font-bold px-3 py-1">

{{--                                @if($previousOwner->count())--}}
                                            @if($previousOwner)
                                                {{$previousOwner->Name}} {{$previousOwner->Lname}}
                                            @else
                                                ---
                                            @endif
                            </span>
                                    </div>
                                    <hr>
                                    <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                        <span class="ml-auto font-bold">تاریخ:</span>
                                        <span class="mr-auto font-bold px-3 py-1">
{{--                                @if($previousOwner->count())--}}
                                            @if($previousOwner)
                                                {{verta($previousOwner->DateAbGhabli)->format('Y/m/d')}}
                                            @else
                                                ---
                                            @endif
                            </span>
                                    </div>
                                    <hr>
                                    <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                        <span class="ml-auto font-bold">مدت:</span>
                                        <span class="mr-auto font-bold px-3 py-1">
                                @if(isset($previousOwner))
                                                {{$previousOwner->HourSum}} ساعت
                                            @else
                                                ---
                                            @endif
                            </span>
                                    </div>
                                </div>
                                <hr>
                                @if($date_control_pump && $status_control_pump && !$status_control_pump->status)
                                    <div class="text-red-600 text-lg font-bold mb-2 mt-3 text-center">
                                        به دلیل خاموشی پمپ، آبیاری متوقف شده است
                                    </div>
                                @endif
                                <div class="pb-8 mt-2 bottom-0 absolute w-full px-1">
                                    <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="eleven mx-1 text-sm button p-2 text-xs mb-1" style="background: #0abebc;">
                                        معاملات آب
                                    </a>
                                    <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="eleven text-sm button p-2 text-xs mb-1" style="background: #0abebc;">
                                        نوبت های آبیاری کشاورزان
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- نوبت فعلی -->
                        <div class="swiper-slide">
                            <div class="rounded-lg relative my-1 shadow-c px-3 bg-white h-96" style="border-top: 15px solid #0abebc;min-height:180px">
                                <div class="flex items-center rounded-md py-2">
                                    <div>
                                        <svg class="h-8 w-8" style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="..."/></svg>
                                    </div>
                                    <div class="mr-2">
                                        <h4 class="text-xl font-bold text-center">
                                            نوبت آب فعلی
                                            <span>چاه
                                @if($hid)
                                                    {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                                @endif
                                </span>
                                        </h4>
                                    </div>
                                </div>
                                <hr>
                                <div class="flex flex-col justify-center items-center mt-3">
                                    <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                        <span class="ml-auto font-bold">نام :</span>
                                        <span class="mr-auto font-bold px-3 py-1">
                                @if($currentOwner)
                                                {{$currentOwner->Name}} {{$currentOwner->Lname}}
                                            @else
                                                ---
                                            @endif
                            </span>
                                    </div>
                                    <hr>
                                    <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                        <span class="ml-auto font-bold">تاریخ:</span>
                                        <span class="mr-auto font-bold px-3 py-1">
                                @if($currentOwner)
                                                {{verta($currentOwner->DateAbBadi)->format('Y/m/d')}}
                                            @else
                                                ---
                                            @endif
                            </span>
                                    </div>
                                    <hr>
                                    <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                        <span class="ml-auto font-bold">مدت:</span>
                                        <span class="mr-auto font-bold px-3 py-1">
                                @if(isset($currentOwner))
                                                {{$currentOwner->HourSum}} ساعت
                                            @else
                                                ---
                                            @endif
                            </span>
                                    </div>
                                </div>
                                <hr>
                                @if($date_control_pump && $status_control_pump && !$status_control_pump->status)
                                    <div class="text-red-600 text-lg font-bold mb-2 mt-3 text-center">
                                        به دلیل خاموشی پمپ، آبیاری متوقف شده است
                                    </div>
                                @endif
                                <div class="pb-8 mt-2 bottom-0 absolute w-full px-1">
                                    <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="eleven mx-1 text-sm button p-2 text-xs mb-1" style="background: #0abebc;">
                                        معاملات آب
                                    </a>
                                    <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="eleven text-sm button p-2 text-xs mb-1" style="background: #0abebc;">
                                        نوبت های آبیاری کشاورزان
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- نوبت بعدی -->
                        <div class="swiper-slide">
                                <div class="rounded-lg relative my-1 shadow-c px-3 bg-white h-96" style="border-top: 15px solid #0abebc;min-height:180px">
                                    <div class="flex items-center rounded-md py-2">
                                        <div>
                                            <svg class="h-8 w-8" style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path fill="currentColor" d="..."/></svg>
                                        </div>
                                        <div class="mr-2">
                                            <h4 class="text-xl font-bold text-center">
                                                نوبت آب بعدی
                                                <span>چاه
                                @if($hid)
                                                        {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                                    @endif
                                </span>
                                            </h4>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="flex flex-col justify-center items-center mt-3">
                                        <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                            <span class="ml-auto font-bold">نام :</span>
                                            <span class="mr-auto font-bold px-3 py-1">
                                @if($nextOwner)
                                                    {{$nextOwner->Name}} {{$nextOwner->Lname}}
                                                @else
                                                    ---
                                                @endif
                            </span>
                                        </div>
                                        <hr>
                                        <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                            <span class="ml-auto font-bold">تاریخ:</span>
                                            <span class="mr-auto font-bold px-3 py-1">
                                @if($nextOwner)
                                                    {{verta($nextOwner->DateAbBadi)->format('Y/m/d')}}
                                                @else
                                                    ---
                                                @endif
                            </span>
                                        </div>
                                        <hr>
                                        <div class="py-1 font-bold m-1 rounded text-gray-500 w-full text-lg flex items-center justify-right">
                                            <span class="ml-auto font-bold">مدت:</span>
                                            <span class="mr-auto font-bold px-3 py-1">
                                @if(isset($nextOwner))
                                                    {{$nextOwner->HourSum}} ساعت
                                                @else
                                                    ---
                                                @endif
                            </span>
                                        </div>
                                    </div>
                                    <hr>
                                    @if($date_control_pump && $status_control_pump && !$status_control_pump->status)
                                        <div class="text-red-600 text-lg font-bold mb-2 mt-3 text-center">
                                            به دلیل خاموشی پمپ، آبیاری متوقف شده است
                                        </div>
                                    @endif
                                    <div class="pb-8 mt-2 bottom-0 absolute w-full px-1">
                                        <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="eleven mx-1 text-sm button p-2 text-xs mb-1" style="background: #0abebc;">
                                            معاملات آب
                                        </a>
                                        <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="eleven text-sm button p-2 text-xs mb-1" style="background: #0abebc;">
                                            نوبت های آبیاری کشاورزان
                                        </a>
                                    </div>
                                </div>
                            </div>
                    </div>
                </div>
            </div>



            <div class="lg:grid grid-cols-2 gap-4 mb-4 ">
                    <div class="rounded-lg relative my-1 shadow-c px-3 bg-white  h-96" style="border-top: 15px solid #0abebc;min-height: 30vh">


                        <div class="flex items-center rounded-md py-2">

                            <div>
                                <svg class="h-8 w-8 " style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path d="M19 14.5s2 2.17 2 3.5a2 2 0 0 1-2 2a2 2 0 0 1-2-2c0-1.33 2-3.5 2-3.5M5 18V9a2 2 0 0 1-2-2a2 2 0 0 1 2-2V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1h8a2 2 0 0 1 2 2v4a1 1 0 0 1 1 1a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1a1 1 0 0 1 1-1V9h-6v9h1a2 2 0 0 1 2 2v2H2v-2a2 2 0 0 1 2-2h1z" fill="currentColor"/><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-xl font-bold text-center ">
                                    وضعیت پمپ
                                    <span >
                                        چاه
                                        @if($hid)
                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                        @endif
                                    </span>
                                </h4>
                            </div>

                        </div>
                        <hr>
{{--                        <div class="flex justify-between m-2">--}}

{{--                        <div class="">--}}
{{--                            بروزرسانی:--}}
{{--                            <p class="font-bold text-purple-700" style="direction: ltr;text-align: left; display: inline-block;">--}}


{{--                            </p>--}}
{{--                        </div>--}}

{{--                        @if($date_control_pump)--}}
{{--                            <div class="w-full flex justify-end mb-2">--}}
{{--                                <div>--}}
{{--                                    <div class="flex items-center text-white text-sm">--}}
{{--                                        @if(isset($date_control_pump->updated_at) && verta($date_control_pump->updated_at)->diffMinutes() <= 5)--}}
{{--                                            <p class="text-xs text-blue-500 text-right">--}}
{{--                                                اطلاعات کنترل پمپ به‌تازگی بروزرسانی شده است.--}}
{{--                                                برای بروزرسانی مجدد {{ 5 - verta($date_control_pump->updated_at)->diffMinutes() }} دقیقه صبر کنید.--}}
{{--                                            </p>--}}
{{--                                        @else--}}
{{--                                            <button wire:loading.attr="disabled"--}}
{{--                                                    wire:click="refresh_control_pump({{$date_control_pump->pump_id}})"--}}
{{--                                                    style="background: linear-gradient(90deg, #1E40AF, #3B82F6); border-radius: 20px;"--}}
{{--                                                    class="eleven button text-sm py-2 px-4 bg-blue-500!">--}}
{{--                                                <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove--}}
{{--                                                     focusable="false" data-prefix="far" data-icon="sync-alt"--}}
{{--                                                     role="img"--}}
{{--                                                     xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">--}}
{{--                                                    <path fill="currentColor"--}}
{{--                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                                </svg>--}}
{{--                                                <svg class="h-4 h-4  inline animate animate-spin" wire:loading--}}
{{--                                                     aria-hidden="true" focusable="false" data-prefix="far"--}}
{{--                                                     data-icon="sync-alt" role="img"--}}
{{--                                                     xmlns="http://www.w3.org/2000/svg"--}}
{{--                                                     viewBox="0 0 512 512">--}}
{{--                                                    <path fill="currentColor"--}}
{{--                                                          d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>--}}
{{--                                                </svg>--}}
{{--                                                <span class="inline">--}}
{{--                                                        بروزرسانی--}}
{{--                                                    </span>--}}
{{--                                                <span class="inline" id="timer2"></span>--}}
{{--                                            </button>--}}
{{--                                        @endif--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        @endif--}}
{{--                        </div>--}}


                        <hr>
                        <div class="flex flex-col item-center justify-center  mt-3">
                        <div class="py-1  font-bold m-1 rounded text-gray-500">
                            <div class="w-full text-lg  flex flex-column  items-center justify-right">
                                    <span class="ml-auto  font-bold" >
                                        وضعیت پمپ چاه:
                                    </span>
                                <span class="mr-auto font-bold	 px-3 py-1 ">
                                    @if($date_control_pump)
                                        @if($status_control_pump)
                                            @if($status_control_pump->status)
                                                <span class="font-bold text-green-600">
                                                    روشن
                                                    </span>
                                            @else
                                                <span class="font-bold text-red-600">
                                                    خاموش
                                                </span>
                                            @endif
                                        @else
                                            <span class="font-bold text-gray-600">
                                                --
                                            </span>
                                        @endif

                                    @else
                                        --

                                    @endif

                                    </span>
                            </div>

                        </div>
                        <hr>
                        <div class="py-1 font-bold m-1 rounded text-gray-500">
                            <div class="w-full  font-bold  text-lg flex flex-column  items-center justify-right">
                                    <span class="ml-auto" color="green">
                                            دفعات  خاموشی پمپ چاه:
                                    </span>
                                <span class="px-3 py-1  font-bold	mr-auto" >
                                        {{$count_pump_off}}
                                        بار در این ماه
                                    </span>
                            </div>

                        </div>
                        <hr>
                        <div class="py-1 font-bold m-1 rounded text-gray-500">
                            <div class="w-full text-lg font-bold  flex flex-column  items-center justify-right">
                                    <span class="ml-auto	 " color="green">
                                            دفعات  خاموشی پمپ چاه:
                                    </span>
                                <span class="px-3 py-1  font-bold	mr-auto" >
                                        {{$count_pump_off_day}}
                                        بار در امروز
                                    </span>
                            </div>

                        </div>
                        </div>
                        <hr>
                        <div class="pb-8 bottom-0 absolute mt-2 w-full ">
                            <a href="{{ route('nAgent.pump-events', ['hid'=>$hid]) }}"  class="eleven text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">
                                گزارش عملکرد پمپ
                            </a>
                            <a href="{{route('nAgent.management-hole',['hole_id'=>$hid])}}"  class="eleven text-sm button p-2 text-xs mx-1  mb-1" style="background: #008203;">
                                مدیریت کنترل پمپ
                            </a>
                            <a href="#"
                               id="controlPumpBtn"
                               class="eleven text-sm button p-2 text-xs mx-1 mb-1 rounded text-white"
                               style="background:
       @if($date_control_pump && $status_control_pump)
           {{ $status_control_pump->status ? '#008203' : '#D50000' }}
       @else
           #D50000
       @endif;">
                                محافظ اتوماتیک
                            </a>





                            {{--     @if($date_control_pump)

                                             <div class="inline-block">



                                                 <div class="flex items-center justify-center text-center text-white text-lg ">

                                                     @if(isset($date_control_pump->updated_at)&&verta($date_control_pump->updated_at)->diffMinutes()<=5)
                                                         <p class="text-xs text-blue-500  pb-1 text-center">
                                                             اطلاعات
                                                             کنترل پمپ
                                                             به تازگی بروزرسانی شده است.برای بروزرسانی مجدد
                                                             {{5-verta($date_control_pump->updated_at)->diffMinutes()}}
                                                             دقیقه و چندثانیه صبر کنید.
                                                         </p>
                                                     @else
                                                         <button wire:loading.attr="disabled"
                                                                 wire:click="refresh_control_pump({{$date_control_pump->pump_id}})"
                                                                 class="eleven  text-xs button p-2 text-xs  mb-1" style="background: #0a64be;">
                                                             <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove
                                                                  focusable="false" data-prefix="far" data-icon="sync-alt"
                                                                  role="img"
                                                                  xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                                                 <path fill="currentColor"
                                                                       d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                                             </svg>
                                                             <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                                                  aria-hidden="true" focusable="false" data-prefix="far"
                                                                  data-icon="sync-alt" role="img"
                                                                  xmlns="http://www.w3.org/2000/svg"
                                                                  viewBox="0 0 512 512">
                                                                 <path fill="currentColor"
                                                                       d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                                                             </svg>
                                                             <span class="inline">
                                                                 بروزرسانی کنترل پمپ
                                                             </span>
                                                             <span class="inline" id="timer2"></span>
                                                         </button>
                                                     @endif
                                                 </div>
                                             </div>


                                     @endif--}}

                        </div>

                    </div>
                    <div  class="rounded-lg h-96 my-1 relative w-full shadow-c px-3 bg-white" style="border-top: 15px solid #0abebc;min-height: 30vh">
                        <div class="flex items-center    rounded-md py-2 ">
                            <div  >
                                <svg class="h-8 w-8 " style="color: #0abebc" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 50 50"><path d="M24.718 49c-11.54 0-20.929-9.389-20.929-20.93c0-7.386 3.776-14.083 10.102-17.913a2.867 2.867 0 1 1 2.971 4.905c-4.595 2.782-7.338 7.646-7.338 13.008c0 8.379 6.816 15.195 15.195 15.195c8.379 0 15.194-6.816 15.194-15.195c0-5.45-2.944-10.515-7.687-13.215a2.867 2.867 0 1 1 2.837-4.982a20.985 20.985 0 0 1 10.585 18.198C45.647 39.611 36.26 49 24.718 49zM24.5 27.784c-1.583 0-3.5-1.284-3.5-2.867V4.274c0-1.583 1.917-2.867 3.5-2.867S28 2.691 28 4.274v20.643c0 1.583-1.917 2.867-3.5 2.867z" fill="currentColor"/><rect x="0" y="0" width="50" height="50" fill="rgba(0, 0, 0, 0)" /></svg>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-xl font-bold text-center ">
                                    وضعیت برق


                                    <span>
                                        چاه
                                        @if($hid)
                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                        @endif
                                        </span>

                                </h4>
                            </div>

                        </div>
                        <hr>
                        <div class=" flex flex-col item-center justify-item-center mt-3">
                        <div class="py-2  font-bold  m-1 rounded text-gray-500">
                            <div class="w-full text-lg  flex flex-column  items-center justify-right">
                                <span class="ml-auto  font-bold" >
                                    وضعیت برق چاه:
                                </span>
                                <span >
                                   @if($date_control_pump)
                                        @if($power_control_pump)
                                            @if($power_control_pump->power)
                                                <span class="font-bold text-green-600">
                                                روشن
                                                </span>
                                            @else
                                                <span class="font-bold text-red-600">
                                                    خاموش
                                                </span>
                                            @endif
                                        @else
                                            <span class="font-bold text-gray-600">
                                                --
                                            </span>


                                        @endif
                                    @else
                                       ---

                                    @endif


                                    </span>
                            </div>

                        </div>
                        <hr>
                        <div class="py-2 font-bold  m-1 rounded text-gray-500">
                            <div class="w-full text-lg  flex flex-column  items-center justify-right">
                                <span class=" font-bold ml-auto" >
                                        دفعات قطع برق:
                                </span>
                                <span >
                                       {{$count_ac_off}}
                                       بار در این ماه
                                    </span>

                            </div>

                        </div>
                        <hr>
                        <div class="py-1 font-bold m-1 rounded text-gray-500">
                            <div class="w-full text-lg font-bold  flex flex-column  items-center justify-right">
                                    <span class="ml-autogi" color="green">
                                            دفعات  قطع برق:
                                    </span>
                                <span class="px-3 py-1  font-bold	mr-auto" >
                                      {{$count_ac_off_day}}
                                        بار در امروز
                                    </span>
                            </div>

                        </div>
                        </div>
                        <hr>

                        <div class="pb-8 bottom-0 absolute mt-2  w-full">

                            <a  href="{{ route('nAgent.electrical-events', ['hid'=>$hid]) }}" class="eleven text-sm button p-2 text-xs  mb-1" style="background: #0abebc;">
                                گزارش عملکرد برق چاه
                            </a>
                        </div>

                    </div>
                </div>

            @if($hole->HasDevice())
                @permission('agent-view-advices')
            <div class="lg:grid grid-cols-3 gap-4 mb-4 ">

{{--                <div class="w-full h-full">--}}
{{--                    <img class="w-full h-full shadow-c" src="{{url('img/Farmer analyzing data on eco farming.jpg')}}">--}}
{{--                </div>--}}
                <div class="col-span-3">

                    <div  class=" h-full relative shadow-c px-3 bg-white" style="min-height: 40vh">
                        <div class="pb-3 " style="overflow-y: auto">
                            <div class="flex items-center  my-1 px-3 rounded-md py-2 ">
                                <div  >
                                    <svg class="h-8 w-8 " style="color: #FFC300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M4 20q-.825 0-1.413-.588T2 18V6q0-.825.588-1.413T4 4h16q.825 0 1.413.588T22 6v12q0 .825-.588 1.413T20 20H4Zm1-3h14v-2H5v2Zm0-4h14v-2H5v2Zm0-4h10V7H5v2Z"/></svg>
                                </div>
                                <div class="mr-2 my-1">
                                    <h4 class="text-xl font-bold text-center ">
                                        توصیه های هواشناسی
                                        <span >
                                        چاه
                                        @if($hid)
                                                {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                            @endif
                                    </span>

                                    </h4>
                                </div>

                            </div>

                            <div class="w-100 my-1 text-center ">
                                <div x-data="{swiper: null}"
                                     x-init="swiper = new Swiper($refs.container, {
                                             loop: true,
                                                 slidesPerView: 1,
                                                 spaceBetween: 0,

                                                 breakpoints: {
                                                   640: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   768: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   1024: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                   1400: {
                                                     slidesPerView: 1,
                                                     spaceBetween: 0,
                                                   },
                                                 },
                                               })"
                                     class="relative w-full mx-auto px-4">

                                    <div class="absolute inset-y-0 right-0 text-gray-600 z-10 flex items-center">
                                        <button @click="swiper.slideNext()"
                                                class="flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-right w-6 h-6">
                                                <path fill-rule="evenodd"
                                                      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                                      clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="swiper-container" x-ref="container">
                                        <div class="swiper-wrapper">


                                            <!-- Slides -->
                                            @if(count($advices) > 0 )

                                                @foreach( $advices as $key=>$advice)
                                                    <div class="swiper-slide p-4 ">
                                                        <div class="w-2/3 mx-auto">
                                                            <x-tailwind-list.item class="shadow-none border-none">

                                                                <x-slot name="status">
                                                                    <x-tailwind-status.status color="green">
                                                                    </x-tailwind-status.status>
                                                                </x-slot>

                                                                <x-slot name="title" class="font-italic">
                                                                    @php($string = ( mb_strlen($advice->text) > 80) ? mb_substr($advice->text,0,75).'...' :$advice->text )

                                                                    {{ $string }}
                                                                </x-slot>

                                                                <x-slot name="badges">
                                                                    <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                                                        تاریخ ثبت:
                                                                        <p style="direction: ltr;display: inline-block">
                                                                            {{verta($advice->created_at)->format('Y/m/d')}}
                                                                        </p>
                                                                    </x-tailwind-badge.badge>
                                                                    <x-tailwind-badge.badge class="m-1 p-1 " color="pink">
                                                                        {{ $advice->getAuthorName()}}
                                                                    </x-tailwind-badge.badge>

                                                                </x-slot>

                                                                <x-slot name="buttons">

                                                                    <?php
                                                                    $ownerAccepted=$advice->ownerAccepted();
                                                                    ?>


                                                                </x-slot>
                                                            </x-tailwind-list.item>

                                                        </div>

                                                    </div>
                                                @endforeach

                                            @elseif($hole->gif_text)
                                                <div class="swiper-slide p-4 ">
                                                    <div CLASS="py-5 w-4/5 font-italic mx-auto px-8 text-center text-sm">
                                                        {{$hole->gif_text}}
                                                    </div>
                                                </div>
                                            @else
                                                <div class="swiper-slide p-4 ">
                                                    <h3 CLASS="py-5 font-bold w-full text-red-600 text-center text-sm">برای این چاه هیچ توصیه ای ثبت نشده
                                                        است</h3>
                                                </div>
                                            @endif

                                        </div>

                                    </div>

                                    <div class="absolute inset-y-0 left-0 text-gray-600 z-10 flex items-center">
                                        <button @click="swiper.slidePrev()"
                                                class="flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">
                                            <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-left w-6 h-6">
                                                <path fill-rule="evenodd"
                                                      d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                                      clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <div class="mt-auto mb-3 mr-auto px-3 flex justify-end bottom-0 absolute ">
                                    <a  href="{{route('nAgent.advices',['hid'=>$hid])}}"  class="eleven text-xs button p-2 text-xs mx-1  bg-yellow-c mb-1"style="color: black !important;">
                                        مشاهده توصیه ها
                                    </a>

                                    <a href="{{route('nAgent.online-learnings')}}"  class="eleven   text-xs button p-2 text-xs  bg-yellow-c mb-1"style="color: black !important;">
                                        آموزش
                                    </a>
                                </div>


                            </div>


                        </div>
                    </div>

                </div>


            </div>
                @endpermission
            @endif
            <div class="grid lg:grid-cols-2  gap-4">
                <div  class="relative shadow-c px-3 bg-white border" >
                    <div class="pb-3 " style="overflow-y: auto">

                        <div class="flex items-center   px-3 rounded-md py-2 ">
                            <div  >
                                <svg class="h-8 w-8 " style="color: #BB2205;" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><g fill="currentColor"><path fill-rule="evenodd" d="M8.226 7.232a1 1 0 0 1 1.409.128l2.083 2.5a1 1 0 1 1-1.536 1.28l-2.084-2.5a1 1 0 0 1 .128-1.408Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M8.226 13.768a1 1 0 0 1-.128-1.408l2.084-2.5a1 1 0 1 1 1.536 1.28l-2.083 2.5a1 1 0 0 1-1.409.128Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M10.7 10.5a1 1 0 0 1-1 1H3.2a1 1 0 1 1 0-2h6.5a1 1 0 0 1 1 1Zm5.55 7a1 1 0 0 1-1 1h-9a1 1 0 1 1 0-2h9a1 1 0 0 1 1 1Zm0-14a1 1 0 0 1-1 1h-9a1 1 0 1 1 0-2h9a1 1 0 0 1 1 1Z" clip-rule="evenodd"/><path fill-rule="evenodd" d="M6.25 18.5a1 1 0 0 1-1-1v-4a1 1 0 1 1 2 0v4a1 1 0 0 1-1 1Zm0-10a1 1 0 0 1-1-1v-4a1 1 0 0 1 2 0v4a1 1 0 0 1-1 1Zm9.35 10a1 1 0 0 1-1-1v-14a1 1 0 1 1 2 0v14a1 1 0 0 1-1 1Z" clip-rule="evenodd"/><path d="M1.293 2.707a1 1 0 0 1 1.414-1.414l16 16a1 1 0 0 1-1.414 1.414l-16-16Z"/></g></svg>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-sm font-bold text-center ">
                                     ورود غیر مجاز

                                    <span >
                                        چاه
                                        @if($hid)
                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                        @endif
                                    </span>
                                </h4>
                            </div>

                        </div>


                        <div class="py-1  font-bold px-3 m-1 rounded text-gray-900">
                            <div class="w-full text-xs  flex items-center justify-center">
{{--                                <lottie-player--}}
{{--                                        class=""--}}
{{--                                        autoplay--}}
{{--                                        loop--}}
{{--                                        mode="normal"--}}
{{--                                        speed="1"--}}
{{--                                        src="{{url('json/enter.json')}}"--}}
{{--                                        style="width: 100px;"--}}
{{--                                >--}}
{{--                                </lottie-player>--}}

                                <span class="text-sm text-center" style="direction: ltr" >
                                    آخرین ورود غیرمجاز:
                                    {{$last_bad_enter? verta($last_bad_enter->datetime)->format('H:i Y/m/d ') : '--'}}


                                </span>
                            </div>

                        </div>

                    </div>
                    <div class="flex justify-end items-center w-full " style="direction: rtl;">
                        <div class="flex gap-2">
                            <a href="#" class="eleven text-xs button  p-1 lg:p-2 text-xs bg-green-c mb-1">
                                اتاق چاه
                            </a>
                            <a href="#" class="eleven text-xs button p-1 lg:p-2 text-xs bg-green-c mb-1">
                                درب چاه
                            </a>
                            <a href="#" class="eleven text-xs button p-1 lg:p-2 text-xs bg-green-c mb-1">
                                ترانس چاه
                            </a>
                            <a href="#" class="eleven text-xs button p-1 lg:p-2 text-xs bg-green-c mb-1">
                                انبار چاه
                            </a>
                        </div>

{{--                        <a href="{{route('nAgent.device-alerts',['hid'=>$hid])}}" class="eleven text-xs button p-2 text-xs mb-1" style="background: #BB2205">--}}
{{--                            سوابق ورود ماهانه--}}
{{--                        </a>--}}
                    </div>

                </div>
                <div  class="relative shadow-c px-3 bg-white border" >
                    <div class="pb-3 " style="overflow-y: auto">

                        <div class="flex items-center   px-3 rounded-md py-2 ">
                            <div>
                                <svg  class="h-8 w-8 " style="color: #BB2205;" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><g fill="none" fill-rule="evenodd"><path d="M24 0v24H0V0h24ZM12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035c-.01-.004-.019-.001-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427c-.002-.01-.009-.017-.017-.018Zm.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093c.012.004.023 0 .029-.008l.004-.014l-.034-.614c-.003-.012-.01-.02-.02-.022Zm-.715.002a.023.023 0 0 0-.027.006l-.006.014l-.034.614c0 .012.007.02.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01l-.184-.092Z"/><path fill="currentColor" d="M4 5a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v16a1 1 0 0 1-1.625.78l-1.875-1.5l-1.875 1.5a1 1 0 0 1-1.332-.073L12 20.414l-1.293 1.293a1 1 0 0 1-1.332.074L7.5 20.28l-1.875 1.5A1 1 0 0 1 4 21V5Zm3-1a1 1 0 0 0-1 1v13.92l.875-.7a1 1 0 0 1 1.25 0l1.8 1.44l1.368-1.367a1 1 0 0 1 1.414 0l1.367 1.367l1.801-1.44a1 1 0 0 1 1.25 0l.875.7V5a1 1 0 0 0-1-1H7Zm1 5a1 1 0 0 1 1-1h6a1 1 0 1 1 0 2H9a1 1 0 0 1-1-1Zm1 3a1 1 0 1 0 0 2h3a1 1 0 1 0 0-2H9Z"/></g></svg>
                            </div>
                            <div class="mr-2">
                                <h4 class="text-sm font-bold text-center ">
                                  هزینه
                                    <span >
                                        چاه
                                        @if($hid)
                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
                                        @endif
                                    </span>
                                </h4>
                            </div>

                        </div>

{{--                        <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                            <div class="w-full text-xs  flex flex-column  items-center justify-center">--}}

{{--                                <lottie-player--}}
{{--                                        class=""--}}
{{--                                        autoplay--}}
{{--                                        loop--}}
{{--                                        mode="normal"--}}
{{--                                        speed="1"--}}
{{--                                        src="{{url('json/ticket.json')}}"--}}
{{--                                        style="width: 100px;"--}}
{{--                                >--}}
{{--                                </lottie-player>--}}

{{--                            @if(isset($pricebargh))--}}



{{--                                    <span class=" text-sm text-center" >--}}
{{--                                      قیمت آخرین قبض برق چاه :--}}

{{--                                        {{ number_format($pricebargh) }} ریال--}}
{{--                                </span>--}}
{{--                                @else--}}
{{--                                    <span class=" text-sm text-center" >--}}
{{--                                      مشخص نشده--}}
{{--                                </span>--}}
{{--                                @endif--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                    </div>--}}
                        <div class="grid grid-cols-2 gap-3 px-3 pb-3">

                            <!-- قبض برق -->
                            <div class="border rounded-lg p-3">
                                <h5 class="font-bold text-center text-sm mb-2">قبض برق</h5>

                                @if(isset($pricebargh))
                                    <p class="text-center text-sm">
                                        {{ number_format($pricebargh) }} ریال
                                    </p>
                                @else
                                    <p class="text-center text-sm">مشخص نشده</p>
                                @endif
                                <div class="pt-3  pb-3 mt-auto flex justify-center items-center w-full px-3">


                                    <a style="background: #BB2205" href="{{url(route('nAgent.electrical-ticket'))}}" class="eleven mx-1 text-xs button p-2 text-xs  bg-yellow-c-2 mb-1">
                                        استعلام
                                    </a>
                                    <a href="{{$link_payment}}" class="eleven text-xs button p-2 bg-green-c text-xs  mb-1" >
                                        پرداخت
                                    </a>

                                </div>
                            </div>

                            <!-- هزینه جاری -->
                            <div class="border rounded-lg p-3">
                                <h5 class="font-bold text-center text-sm mb-2">هزینه جاری</h5>
                                <div class="pb-3 mt-auto flex justify-center items-center w-full px-3">
                                    <a style="background: #BB2205" href="{{url(route('nAgent.nafaghe'))}}" class="eleven mx-1 text-xs button p-2 text-xs  bg-yellow-c-2 mb-1">
                                    نفقه
                                </a>
                                </div>
                            </div>

                        </div>

                </div>

            </div>





            {{--            <div class="mb-4">--}}
{{--                <div class="w-full   shadow-c relative w-full border-2 border-purple-c rounded-lg bg-white">--}}
{{--                    <div class="">--}}
{{--                            <div class="flex items-center  px-3 rounded-md py-3  ">--}}
{{--                                <div class="p-1 rounded-full bg-purple-c  ">--}}
{{--                                    <x-icons.pump class="h-6 w-6 text-white"/>--}}

{{--                                </div>--}}
{{--                                <div class="mx-5">--}}
{{--                                    <h4 class="text-sm font-semibold ">--}}
{{--                                        وضعیت آمپر موتور پمپ--}}
{{--                                        <span class="text-purple-c">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                                {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                            @endif--}}
{{--                                    </span>--}}
{{--                                    </h4>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                        <div class="grid grid-cols-3 mb-6">--}}
{{--                            <div class="">--}}
{{--                                <div class="w-100 flex justify-center">--}}
{{--                                    <div class=" ">--}}
{{--                                        <canvas width="200" height="100" id="foo" style="background: none; width: 200px; height: 100px;"></canvas>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <p class="text-center text-sm text-gray-500 ">v1--}}
{{--                                    :--}}
{{--                                    {{$hole->PumpStatus?'روشن':'خاموش'}}--}}
{{--                                </p>--}}
{{--                            </div>--}}

{{--                            <div class="">--}}
{{--                                <div class="w-100 flex justify-center">--}}
{{--                                    <div class="">--}}
{{--                                        <canvas class=" rounded-lg" width="200" height="100" id="foo2"--}}
{{--                                                style="background-image: none; width: 200px; height: 100px;"></canvas>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <p class="text-center text-sm text-gray-500 ">v2--}}
{{--                                    :--}}
{{--                                    {{$hole->Status?'روشن':'خاموش'}}--}}
{{--                                </p>--}}
{{--                            </div>--}}

{{--                            <div class="">--}}
{{--                                <div class="w-100 flex justify-center">--}}
{{--                                    <div class="">--}}
{{--                                        <canvas class=" rounded-lg" width="200" height="100" id="foo3"--}}
{{--                                                style="background-image: none; width: 200px; height: 100px;"></canvas>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <p class="text-center text-sm text-gray-500">v3--}}
{{--                                    :--}}
{{--                                    {{$hole->Status?'روشن':'خاموش'}}--}}
{{--                                </p>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                    </div>--}}

{{--                </div>--}}

{{--            </div>--}}
        </div>


{{--        <div class="col-span-3 grid lg:grid-cols-3 my-5 gap-4">--}}
{{--            <div style="min-height: 40vh"  class="h-full relative w-full border-2 border-blue-600 rounded-lg shadow-c bg-white">--}}
{{--                <div class="pb-3 mb-4" style="overflow-y: auto">--}}
{{--                    @if($owners->count())--}}
{{--                        <?php--}}
{{--                        $owner = $owners[0] ;--}}
{{--                        $badi = "" ;--}}
{{--                        $ghabli = str_replace('-' , '/' , explode(' ' , verta($owner->DateAbGhabli))) ;--}}
{{--                        $badi = str_replace('-' , '/' , explode(' ' , verta($owner->DateAbBadi))) ;--}}
{{--                        ?>--}}
{{--                    @endif--}}

{{--                    <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                        <div class="p-1 flex justify-center items-center rounded-xl bg-blue-500 w-10 h-10" >--}}
{{--                            <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512"><path d="M265.12 60.12a12 12 0 0 0-18.23 0C215.23 97.15 112 225.17 112 320c0 88.37 55.64 144 144 144s144-55.63 144-144c0-94.83-103.23-222.85-134.88-259.88zM272 412a12 12 0 0 1-11.34-16a11.89 11.89 0 0 1 11.41-8A60.06 60.06 0 0 0 332 328.07a11.89 11.89 0 0 1 8-11.41A12 12 0 0 1 356 328a84.09 84.09 0 0 1-84 84z" fill="currentColor"/><rect x="0" y="0" width="512" height="512" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                        </div>--}}
{{--                        <div class="mr-2">--}}
{{--                            <h4 class="text-sm font-bold text-center ">--}}
{{--                                نوبت آب بعدی--}}
{{--                                <span class="text-blue-700">--}}
{{--                                        چاه--}}
{{--                                @if($hid)--}}
{{--                                    {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                @endif--}}
{{--                            </h4>--}}
{{--                        </div>--}}

{{--                    </div>--}}

{{--                    <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto text-xs" >--}}
{{--                                        نام :--}}
{{--                                    </span>--}}
{{--                            <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                        @if($owners->count())--}}
{{--                                    {{$owner->Name}} {{$owner->Lname}}--}}
{{--                                @else--}}
{{--                                    -----}}
{{--                                @endif--}}
{{--                                    </span>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto	text-xs" color="green">--}}
{{--                                            تاریخ:--}}
{{--                                    </span>--}}
{{--                            <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                      @if($owners->count())--}}
{{--                                    {{$badi[1]}}   {{$badi[0]}}--}}
{{--                                @else--}}
{{--                                    -----}}
{{--                                @endif--}}


{{--                                    </span>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto	text-xs" >--}}
{{--                                            مدت:--}}
{{--                                    </span>--}}
{{--                            <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                      @if(isset($owner))--}}


{{--                                    {{$owner->HourSum}}--}}

{{--                                    ساعت--}}
{{--                                @else--}}
{{--                                    -----}}
{{--                                @endif--}}


{{--                                    </span>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="pb-1 bottom-0 absolute mt-auto flex justify-end items-center w-full px-3">--}}
{{--                    <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="eleven mx-1 text-xs button p-2 text-xs  bg-blue-500 mb-1">--}}
{{--                        معاملات آب--}}
{{--                    </a>--}}
{{--                    <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="eleven text-xs button p-2 text-xs  bg-blue-500 mb-1">--}}
{{--                        نوبت های آبیاری کشاورزان--}}
{{--                    </a>--}}

{{--                </div>--}}
{{--            </div>--}}
{{--            <div style="min-height: 40vh" class="h-full relative w-full border-2 border-blue-600 rounded-lg shadow-c bg-white">--}}
{{--                <div class="pb-5 " style="overflow-y: auto">--}}

{{--                    <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                        <div class="p-1 flex justify-center items-center rounded-xl bg-blue-500 w-10 h-10" >--}}
{{--                            <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path d="M19 14.5s2 2.17 2 3.5a2 2 0 0 1-2 2a2 2 0 0 1-2-2c0-1.33 2-3.5 2-3.5M5 18V9a2 2 0 0 1-2-2a2 2 0 0 1 2-2V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1h8a2 2 0 0 1 2 2v4a1 1 0 0 1 1 1a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1a1 1 0 0 1 1-1V9h-6v9h1a2 2 0 0 1 2 2v2H2v-2a2 2 0 0 1 2-2h1z" fill="currentColor"/><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                        </div>--}}
{{--                        <div class="mr-2">--}}
{{--                            <h4 class="text-sm font-bold text-center ">--}}
{{--                                وضعیت پمپ--}}
{{--                                <span class="text-blue-600">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                        {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                    @endif--}}
{{--                                    </span>--}}
{{--                            </h4>--}}
{{--                        </div>--}}

{{--                    </div>--}}

{{--                    <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto text-xs" >--}}
{{--                                        وضعیت پمپ چاه:--}}
{{--                                    </span>--}}
{{--                            <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                        @if($hole->count())--}}
{{--                                    @if($hole->PumpStatus)--}}
{{--                                        روشن--}}
{{--                                    @else--}}
{{--                                        خاموش--}}
{{--                                    @endif--}}

{{--                                @else--}}
{{--                                    ----}}
{{--                                @endif--}}

{{--                                    </span>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <span class="ml-auto	text-xs" color="green">--}}
{{--                                            دفعات  خاموشی پمپ چاه:--}}
{{--                                    </span>--}}
{{--                            <span class="px-3 py-1 text-blue-500  font-bold	mr-auto" color="blue">--}}
{{--                                        {{$count_pump_off}}--}}
{{--                                        بار در این ماه--}}
{{--                                    </span>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="pb-1 bottom-0 absolute mt-auto flex justify-end items-center w-full px-3">--}}
{{--                    <a href="{{route('nAgent.management-hole')}}"  class="eleven text-xs button p-2 text-xs mx-1  bg-blue-500 mb-1">--}}
{{--                        مدیریت چاه--}}
{{--                    </a>--}}

{{--                    <a href="{{ route('nAgent.pump-events', ['hid'=>$hid]) }}"  class="eleven text-xs button p-2 text-xs  bg-blue-500 mb-1" >--}}
{{--                        گزارش عملکرد پمپ--}}
{{--                    </a>--}}

{{--                </div>--}}
{{--            </div>--}}
{{--            <div style="min-height: 40vh" class="h-full relative w-full border-2 border-blue-600 rounded-lg shadow-c bg-white">--}}
{{--                <div class="pb-3 " style="overflow-y: auto">--}}

{{--                    <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                        <div class="p-1 flex justify-center items-center rounded-xl bg-blue-500 w-10 h-10" >--}}
{{--                            <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 50 50"><path d="M24.718 49c-11.54 0-20.929-9.389-20.929-20.93c0-7.386 3.776-14.083 10.102-17.913a2.867 2.867 0 1 1 2.971 4.905c-4.595 2.782-7.338 7.646-7.338 13.008c0 8.379 6.816 15.195 15.195 15.195c8.379 0 15.194-6.816 15.194-15.195c0-5.45-2.944-10.515-7.687-13.215a2.867 2.867 0 1 1 2.837-4.982a20.985 20.985 0 0 1 10.585 18.198C45.647 39.611 36.26 49 24.718 49zM24.5 27.784c-1.583 0-3.5-1.284-3.5-2.867V4.274c0-1.583 1.917-2.867 3.5-2.867S28 2.691 28 4.274v20.643c0 1.583-1.917 2.867-3.5 2.867z" fill="currentColor"/><rect x="0" y="0" width="50" height="50" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                        </div>--}}
{{--                        <div class="mr-2">--}}
{{--                            <h4 class="text-sm font-bold text-center ">--}}
{{--                                وضعیت برق--}}


{{--                                <span class="text-blue-600">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                        {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                    @endif--}}
{{--                                        </span>--}}

{{--                            </h4>--}}
{{--                        </div>--}}

{{--                    </div>--}}

{{--                    <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                <span class="ml-auto text-xs" >--}}
{{--                                    وضعیت برق چاه:--}}
{{--                                </span>--}}
{{--                            <span class="px-3 py-1 text-blue-500  font-bold	mr-auto" color="blue">--}}
{{--                                        @if($hole->AcStatus)--}}
{{--                                    روشن--}}
{{--                                @else--}}
{{--                                    خاموش--}}
{{--                                @endif--}}


{{--                                    </span>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="py-1 font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                <span class="text-xs ml-auto" >--}}
{{--                                        دفعات قطع برق:--}}
{{--                                </span>--}}
{{--                            <span class="px-3 py-1 text-blue-500  font-bold	mr-auto" color="blue">--}}
{{--                                       {{$count_ac_off}}--}}
{{--                                       بار در این ماه--}}
{{--                                    </span>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="pb-3 bottom-0 absolute mt-auto flex justify-end items-center w-full px-3">--}}

{{--                    <a  href="{{ route('nAgent.electrical-events', ['hid'=>$hid]) }}" class="eleven text-xs button p-2 text-xs  bg-blue-500 mb-1">--}}
{{--                        گزارش عملکرد برق چاه--}}
{{--                    </a>--}}
{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}

{{--        <div class="lg:grid grid-cols-2 gap-4">--}}

{{--            <div class="grid lg:grid-cols-1 gap-4">--}}
{{--                <div  class="h-full relative w-full border-2 border-pink-c rounded-lg shadow-c bg-white">--}}
{{--                    <div class="pb-3 " style="overflow-y: auto">--}}

{{--                        <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                            <div class="p-1 flex justify-center items-center rounded-xl bg-pink-c w-10 h-10" >--}}
{{--                                <svg class="h-8 w-8 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512"><path d="M265.12 60.12a12 12 0 0 0-18.23 0C215.23 97.15 112 225.17 112 320c0 88.37 55.64 144 144 144s144-55.63 144-144c0-94.83-103.23-222.85-134.88-259.88zM272 412a12 12 0 0 1-11.34-16a11.89 11.89 0 0 1 11.41-8A60.06 60.06 0 0 0 332 328.07a11.89 11.89 0 0 1 8-11.41A12 12 0 0 1 356 328a84.09 84.09 0 0 1-84 84z" fill="currentColor"/><rect x="0" y="0" width="512" height="512" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                            </div>--}}
{{--                            <div class="mr-2">--}}
{{--                                <h4 class="text-sm font-bold text-center ">--}}
{{--                                    آخرین ورود غیر مجاز--}}

{{--                                        <span class="text-pink-c">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                                {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                            @endif--}}
{{--                                    </span>--}}
{{--                                </h4>--}}
{{--                            </div>--}}

{{--                        </div>--}}


{{--                        <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                            <div class="w-full text-xs   items-center justify-center">--}}
{{--                                <p class="text-sm text-center" style="direction: ltr" >--}}
{{--                                    {{$last_bad_enter? verta($last_bad_enter->datetime)->format('Y/m/d H:i') : '--'}}--}}


{{--                                </p>--}}
{{--                            </div>--}}

{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="pb-3 mt-auto flex justify-end items-center w-full px-3">--}}

{{--                        <a  href="{{route('nAgent.device-alerts',['hid'=>$hid])}}" class="eleven text-xs button p-2 text-xs  bg-pink-c mb-1">--}}
{{--                            سوابق ورود ماهانه--}}
{{--                        </a>--}}

{{--                    </div>--}}
{{--                </div>--}}
{{--                <div  class="h-full relative w-full border-2 border-pink-c rounded-lg shadow-c bg-white">--}}
{{--                    <div class="pb-3 " style="overflow-y: auto">--}}

{{--                        <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                            <div class="p-1 flex justify-center items-center rounded-xl bg-pink-c w-10 h-10" >--}}
{{--                                <svg  class="h-8 w-8 text-white"  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path d="M20 12a2 2 0 0 0 2 2v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-4a2 2 0 0 0 2-2a2 2 0 0 0-2-2V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 0-2 2m-3.5 4.25c0-1.5-3-2.25-4.5-2.25s-4.5.75-4.5 2.25V17h9v-.75m-4.5-4A2.25 2.25 0 0 0 14.25 10A2.25 2.25 0 0 0 12 7.75A2.25 2.25 0 0 0 9.75 10A2.25 2.25 0 0 0 12 12.25z" fill="currentColor"/><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                            </div>--}}
{{--                            <div class="mr-2">--}}
{{--                                <h4 class="text-sm font-bold text-center ">--}}
{{--                                    قبض برق--}}
{{--                                    <span class="text-pink-c">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                    </span>--}}
{{--                                </h4>--}}
{{--                            </div>--}}

{{--                        </div>--}}

{{--                        <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                            <div class="w-full text-xs  flex flex-column  items-center justify-center">--}}
{{--                                @if(isset($pricebargh))--}}
{{--                                    <span class=" text-sm text-center" >--}}
{{--                                      قیمت آخرین قبض برق چاه :--}}
{{--                                    {{$pricebargh}}--}}
{{--                                    تومان--}}
{{--                                </span>--}}
{{--                                @else--}}
{{--                                    <span class=" text-sm text-center" >--}}
{{--                                      مشخص نشده--}}
{{--                                </span>--}}
{{--                                @endif--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="pb-3 mt-auto flex justify-end items-center w-full px-3">--}}

{{--                        <a href="{{url(route('nAgent.electrical-ticket'))}}" class="eleven mx-1 text-xs button p-2 text-xs  bg-pink-c mb-1">--}}
{{--                            استعلام--}}
{{--                        </a>--}}
{{--                        <a href="{{$link_payment}}" class="eleven text-xs button p-2 text-xs  bg-green-700 mb-1">--}}
{{--                            پرداخت--}}
{{--                        </a>--}}

{{--                    </div>--}}
{{--                </div>--}}

{{--            </div>--}}
{{--            <div  class="w-full  shadow-c relative w-full border-2 border-green-c rounded-lg bg-white">--}}
{{--                <div class="pb-3 " style="overflow-y: auto">--}}
{{--                    <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                        <div  >--}}
{{--                            <x-icons.money class="h-8 w-8 text-white"/>--}}
{{--                        </div>--}}
{{--                        <div class="mr-2">--}}
{{--                            <h4 class="text-sm font-bold text-center ">--}}
{{--                                مدیریت چاه--}}
{{--                            </h4>--}}
{{--                        </div>--}}

{{--                    </div>--}}

{{--                    <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                    <div class="ml-auto text-xs" >--}}
{{--                                        روشنایی داخل اتاق چاه:--}}
{{--                                    </div>--}}
{{--                            <div class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}

{{--                                <form>--}}
{{--                                    <label class="switch">--}}
{{--                                        <input type="checkbox" onclick="change()">--}}
{{--                                        <span class="slider round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text">خاموش</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                    </label>--}}
{{--                                </form>--}}

{{--                            </div>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                            <div class="ml-auto text-xs" >--}}
{{--                               شیربرقی1:--}}
{{--                            </div>--}}
{{--                            <div class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}

{{--                                <form>--}}
{{--                                    <label class="switch">--}}
{{--                                        <input type="checkbox" onclick="change1()">--}}
{{--                                        <span class="slider round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text1">خاموش</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                    </label>--}}
{{--                                </form>--}}

{{--                            </div>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                    <div class="py-1  font-bold px-3 m-1 rounded text-gray-500">--}}
{{--                        <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                            <div class="ml-auto text-xs" >--}}
{{--                                شیربرقی2:--}}
{{--                            </div>--}}
{{--                            <div class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}

{{--                                <form>--}}
{{--                                    <label class="switch">--}}
{{--                                        <input type="checkbox" onclick="change2()">--}}
{{--                                        <span class="slider round">--}}
{{--                                            <div class="w-full h-full flex justify-center items-center">--}}
{{--                                                <h2 class="text-center text-xs-c text-white" id="light-text2">خاموش</h2>--}}
{{--                                            </div>--}}
{{--                                        </span>--}}
{{--                                    </label>--}}
{{--                                </form>--}}

{{--                            </div>--}}
{{--                        </div>--}}

{{--                    </div>--}}


{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}


{{--        <div class="lg:grid grid-cols-1 my-5 gap-4">--}}

{{--            <div  class="w-full  shadow-c relative w-full border-2 border-yellow-500 rounded-lg bg-white">--}}
{{--                <div class="pb-3 " style="overflow-y: auto">--}}
{{--                    <div class="flex items-center   px-3 rounded-md py-2 ">--}}
{{--                        <div class="p-1 flex justify-center items-center rounded-xl bg-yellow-500  w-12 h-12" >--}}
{{--                            <x-icons.money class="h-8 w-8 text-white"/>--}}
{{--                        </div>--}}
{{--                        <div class="mr-2">--}}
{{--                            <h4 class="text-sm font-bold text-center ">--}}
{{--                                توصیه های هواشناسی--}}
{{--                                <span class="text-yellow-500">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                        {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                    @endif--}}
{{--                                    </span>--}}

{{--                            </h4>--}}
{{--                        </div>--}}

{{--                    </div>--}}

{{--                    <div class="w-100 text-center ">--}}
{{--                        <div x-data="{swiper: null}"--}}
{{--                             x-init="swiper = new Swiper($refs.container, {--}}
{{--                                             loop: true,--}}
{{--                                                 slidesPerView: 1,--}}
{{--                                                 spaceBetween: 0,--}}

{{--                                                 breakpoints: {--}}
{{--                                                   640: {--}}
{{--                                                     slidesPerView: 1,--}}
{{--                                                     spaceBetween: 0,--}}
{{--                                                   },--}}
{{--                                                   768: {--}}
{{--                                                     slidesPerView: 1,--}}
{{--                                                     spaceBetween: 0,--}}
{{--                                                   },--}}
{{--                                                   1024: {--}}
{{--                                                     slidesPerView: 1,--}}
{{--                                                     spaceBetween: 0,--}}
{{--                                                   },--}}
{{--                                                   1400: {--}}
{{--
                             slidesPerView: 1,--}}
{{--
                             spaceBetween: 0,--}}
{{--
                           },--}}
{{--
                         },--}}
{{--
                       })"--}}
{{--
     class="relative w-full mx-auto px-4">--}}

{{--                            <div class="absolute inset-y-0 right-0 text-yellow-600 z-10 flex items-center">--}}
{{--                                <button @click="swiper.slideNext()"--}}
{{--                                        class="flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">--}}
{{--                                    <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-right w-6 h-6">--}}
{{--                                        <path fill-rule="evenodd"--}}
{{--                                              d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"--}}
{{--                                              clip-rule="evenodd"></path>--}}
{{--                                    </svg>--}}
{{--                                </button>--}}
{{--                            </div>--}}

{{--                            <div class="swiper-container" x-ref="container">--}}
{{--                                <div class="swiper-wrapper">--}}
{{--                                    <!-- Slides -->--}}
{{--                                    @if(count($advices) > 0 )--}}

{{--                                        @foreach( $advices as $key=>$advice)--}}
{{--                                            <div class="swiper-slide p-4 ">--}}
{{--                                                <div class="w-2/3 mx-auto">--}}
{{--                                                    <x-tailwind-list.item class="shadow-none border-none">--}}

{{--                                                        <x-slot name="status">--}}
{{--                                                            <x-tailwind-status.status color="green">--}}
{{--                                                            </x-tailwind-status.status>--}}
{{--                                                        </x-slot>--}}

{{--                                                        <x-slot name="title">--}}
{{--                                                            @php($string = ( mb_strlen($advice->text) > 80) ? mb_substr($advice->text,0,75).'...' :$advice->text )--}}

{{--                                                            {{ $string }}--}}
{{--                                                        </x-slot>--}}

{{--                                                        <x-slot name="badges">--}}
{{--                                                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">--}}
{{--                                                                تاریخ ثبت:--}}
{{--                                                                <p style="direction: ltr;display: inline-block">--}}
{{--                                                                    {{verta($advice->created_at)->format('Y/m/d')}}--}}
{{--                                                                </p>--}}
{{--                                                            </x-tailwind-badge.badge>--}}
{{--                                                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">--}}
{{--                                                                {{ $advice->getAuthorName()}}--}}
{{--                                                            </x-tailwind-badge.badge>--}}

{{--                                                        </x-slot>--}}

{{--                                                        <x-slot name="buttons">--}}

{{--                                                            <?php--}}
{{--                                                            $ownerAccepted=$advice->ownerAccepted();--}}
{{--                                                            ?>--}}


{{--                                                        </x-slot>--}}
{{--                                                    </x-tailwind-list.item>--}}

{{--                                                </div>--}}

{{--                                            </div>--}}
{{--                                        @endforeach--}}

{{--                                    @elseif($hole->gif_text)--}}
{{--                                        <div class="swiper-slide p-4 ">--}}
{{--                                            <div CLASS="py-5 w-4/5 font-bold mx-auto px-8 text-center text-sm">--}}
{{--                                                {{$hole->gif_text}}--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    @else--}}
{{--                                        <div class="swiper-slide p-4 ">--}}
{{--                                            <h3 CLASS="py-5 font-bold w-full text-red-600 text-center text-sm">برای این چاه هیچ توصیه ای ثبت نشده--}}
{{--                                                است</h3>--}}
{{--                                        </div>--}}
{{--                                    @endif--}}

{{--                                </div>--}}

{{--                            </div>--}}

{{--                            <div class="absolute inset-y-0 left-0 text-yellow-600 z-10 flex items-center">--}}
{{--                                <button @click="swiper.slidePrev()"--}}
{{--                                        class="flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">--}}
{{--                                    <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-left w-6 h-6">--}}
{{--                                        <path fill-rule="evenodd"--}}
{{--                                              d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"--}}
{{--                                              clip-rule="evenodd"></path>--}}
{{--                                    </svg>--}}
{{--                                </button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="mt-auto mr-auto px-3 flex justify-end">--}}
{{--                            <a href="{{route('nAgent.advices',['hid'=>$hid])}}"  class="eleven text-xs button p-2 text-xs mx-1  bg-yellow-500 mb-1">--}}
{{--                                مشاهده توصیه ها--}}
{{--                            </a>--}}

{{--                            <a href="{{route('nAgent.online-learnings')}}"  class="eleven text-xs button p-2 text-xs  bg-yellow-500 mb-1" >--}}
{{--                                آموزش--}}
{{--                            </a>--}}
{{--                        </div>--}}


{{--                    </div>--}}


{{--                </div>--}}
{{--            </div>--}}

{{--        </div>--}}



{{--    @if(count(\auth()->user()->agent->getHoleIds()))--}}
{{--        <x-select-box model="hid" class="mt-4">--}}
{{--            <x-slot name="options">--}}
{{--                @foreach($holes as $hol)--}}
{{--                    <option value="{{ $hol->id }}">--}}
{{--                        {{$hol->id}}--}}
{{--                        ---}}
{{--                        چاه--}}
{{--                        {{ $hol->Name }}--}}
{{--                    </option>--}}
{{--                @endforeach--}}
{{--            </x-slot>--}}
{{--        </x-select-box>--}}

{{--        <div class="mt-4">--}}
{{--            <div class="flex flex-wrap">--}}
{{--                <div class="flex-2 w-full pb-2 px-2 sm:w-1/2 xl:w-1/2  ">--}}
{{--                    <div class="bg-purple-100  shadow rounded-lg ">--}}
{{--                        <div class="flex items-center bg-purple-200 px-3 rounded-md py-6  ">--}}
{{--                            <div class="p-1 rounded-full bg-purple-500  ">--}}
{{--                                <x-icons.pump class="h-6 w-6 text-white"/>--}}

{{--                            </div>--}}
{{--                            <div class="mx-5">--}}
{{--                                <h4 class="text-sm font-semibold ">--}}
{{--                                    وضعیت آمپر موتور پمپ--}}
{{--                                    <span class="text-purple-500">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                    </span>--}}
{{--                                </h4>--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="my-auto h-auto w-auto py-4 p-4">--}}
{{--                            <div class="w-100 flex justify-center">--}}
{{--                                <div class="rounded-full h-12 w-12 flex --}}{{--bg-red-50--}}{{-- items-center justify-center">--}}
{{--                                    <canvas width="200" height="100" id="foo"--}}
{{--                                            style="background: none; width: 200px; height: 100px;"></canvas>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <br>--}}
{{--                            <p class="text-center text-sm text-gray-500 py-3">وضعیت--}}
{{--                                :--}}
{{--                                {{$hole->PumpStatus}}--}}
{{--                            </p>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="flex-2 w-full pb-2 px-2 sm:w-1/2 xl:w-1/2 ">--}}
{{--                    <div class="bg-purple-100  shadow rounded-lg ">--}}
{{--                        <div class="flex items-center bg-purple-200 px-3 rounded-md py-6  ">--}}
{{--                            <div class="p-1 rounded-full bg-purple-500  ">--}}
{{--                                <x-icons.electrical class="h-6 w-6 text-white"/>--}}
{{--                            </div>--}}
{{--                            <div class="mx-5">--}}
{{--                                <h4 class="text-sm font-semibold ">--}}
{{--                                    وضعیت ولتاژ برق--}}
{{--                                    <span class="text-purple-500">--}}
{{--                                            چاه--}}
{{--                                            @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                        </span>--}}
{{--                                </h4>--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                        <div class="my-auto h-auto w-auto p-4">--}}
{{--                            <div class="w-100 flex justify-center">--}}
{{--                                <div class="rounded-full h-12 w-12 flex --}}{{--bg-purple-50--}}{{-- items-center justify-center">--}}
{{--                                    <canvas class=" rounded-lg" width="200" height="100" id="foo2"--}}
{{--                                            style="background-image: none; width: 200px; height: 100px;"></canvas>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <br>--}}
{{--                            <p class="text-center text-sm text-gray-500 py-3">وضعیت--}}
{{--                                :--}}
{{--                                {{$hole->Status}}--}}
{{--                            </p>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                </div>--}}

{{--                <div class="flex-2 w-full pb-2 px-2 sm:w-1/2 xl:w-1/3 ">--}}
{{--                    <div class="h-full bg-blue-100	 w-full flex flex-col  pb-3 shadow rounded-md bg-white">--}}
{{--                        <div class="pb-3" style="overflow-y: auto">--}}
{{--                            <div class="flex items-center bg-blue-200 px-3 rounded-md py-6  ">--}}
{{--                                <div class="p-1 rounded-full bg-blue-700  ">--}}
{{--                                    <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512"><path d="M265.12 60.12a12 12 0 0 0-18.23 0C215.23 97.15 112 225.17 112 320c0 88.37 55.64 144 144 144s144-55.63 144-144c0-94.83-103.23-222.85-134.88-259.88zM272 412a12 12 0 0 1-11.34-16a11.89 11.89 0 0 1 11.41-8A60.06 60.06 0 0 0 332 328.07a11.89 11.89 0 0 1 8-11.41A12 12 0 0 1 356 328a84.09 84.09 0 0 1-84 84z" fill="currentColor"/><rect x="0" y="0" width="512" height="512" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                                </div>--}}
{{--                                @if($owners->count())--}}
{{--                                        <?php--}}
{{--                                            $owner = $owners[0] ;--}}
{{--                                            $badi = "" ;--}}
{{--                                            $ghabli = str_replace('-' , '/' , explode(' ' , verta($owner->DateAbGhabli))) ;--}}
{{--                                            $badi = str_replace('-' , '/' , explode(' ' , verta($owner->DateAbBadi))) ;--}}
{{--                                            ?>--}}
{{--                                @endif--}}

{{--                                <div class="mx-5">--}}
{{--                                    <h4 class="text-base font-semibold text-gray-900">--}}
{{--                                        نوبت آب بعدی--}}
{{--                                        <span class="text-blue-700">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                                {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}

{{--                                    </span>--}}
{{--                                    </h4>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <hr class="my-2">--}}
{{--                            <div class="py-1 px-3 m-1  border rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs  flex flex-column items-center justify-right">--}}
{{--                                    <span class="ml-auto text-xs" >--}}
{{--                                        نام :--}}
{{--                                    </span>--}}
{{--                                    <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                        @if($owners->count())--}}
{{--                                       {{$owner->Name}} {{$owner->Lname}}--}}
{{--                                        @else--}}
{{--                                        -----}}
{{--                                        @endif--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="py-1 px-3 m-1 rounded border text-gray-500">--}}
{{--                                <div class="w-full text-xs flex flex-wrap items-center justify-right">--}}
{{--                                    <span class="ml-auto	text-xs" color="green">--}}
{{--                                            تاریخ:--}}
{{--                                    </span>--}}
{{--                                    <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                      @if($owners->count())--}}
{{--                                            {{$badi[1]}}   {{$badi[0]}}--}}
{{--                                        @else--}}
{{--                                            -----}}
{{--                                        @endif--}}


{{--                                    </span>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <div class="py-1 px-3 m-1 rounded border text-gray-500">--}}
{{--                                <div class="w-full text-xs flex flex-wrap items-center justify-right">--}}
{{--                                    <span class="ml-auto	text-xs" >--}}
{{--                                            مدت:--}}
{{--                                    </span>--}}
{{--                                    <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                      @if(isset($owner))--}}


{{--                                            {{$owner->HourSum}}--}}

{{--                                            ساعت--}}
{{--                                        @else--}}
{{--                                            -----}}
{{--                                        @endif--}}


{{--                                    </span>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="mt-auto mr-auto px-3">--}}

{{--                            <a href="{{ route('nAgent.water-transactions', ['hid'=>$hid]) }}" class="text-blue-700 m-1 border-blue-700  border  text-xs	hover:bg-blue-700 hover:text-white py-2 px-4 rounded xl:inline block text-center my-2">--}}
{{--                                معاملات آب--}}
{{--                            </a>--}}
{{--                            <a href="{{ route('nAgent.farmers-water-turn', ['hid'=>$hid]) }}" class="text-blue-700 xl:inline block text-center my-2  border-blue-700  border  text-xs	hover:bg-blue-700 hover:text-white py-2 px-4 rounded">--}}
{{--                                نوبت های آبیاری کشاورزان--}}
{{--                            </a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="flex-2 w-full pb-2 px-2 sm:w-1/2 xl:w-1/3">--}}
{{--                    <div class="h-full bg-blue-100	  w-full flex flex-col  pb-3 shadow rounded-md bg-white">--}}
{{--                        <div class="pb-3" style="overflow-y: auto">--}}
{{--                            <div class="flex items-center bg-blue-200 px-3 rounded-md py-6 ">--}}
{{--                                <div class="p-1 rounded-full bg-blue-600  ">--}}
{{--                                    <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path d="M19 14.5s2 2.17 2 3.5a2 2 0 0 1-2 2a2 2 0 0 1-2-2c0-1.33 2-3.5 2-3.5M5 18V9a2 2 0 0 1-2-2a2 2 0 0 1 2-2V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1h8a2 2 0 0 1 2 2v4a1 1 0 0 1 1 1a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1a1 1 0 0 1 1-1V9h-6v9h1a2 2 0 0 1 2 2v2H2v-2a2 2 0 0 1 2-2h1z" fill="currentColor"/><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                                </div>--}}
{{--                                <div class="mx-5">--}}
{{--                                    <h4 class="text-base font-semibold text-gray-900">--}}
{{--                                        وضعیت پمپ--}}
{{--                                    <span class="text-blue-600">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                    </span>--}}
{{--                                    </h4>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <hr class="my-2">--}}
{{--                            <div class="py-1 px-3  my-1 w-full rounded  border text-gray-500">--}}
{{--                                <div class="w-full text-xs  flex flex-column items-center justify-right">--}}
{{--                                    <span class="ml-auto text-xs" >--}}
{{--                                        وضعیت پمپ چاه:--}}
{{--                                    </span>--}}
{{--                                    <span class="mr-auto text-blue-500  font-bold	 px-3 py-1 ">--}}
{{--                                        @if($hole->count())--}}
{{--                                            @if($hole->PumpStatus)--}}
{{--                                                روشن--}}
{{--                                            @else--}}
{{--                                                خاموش--}}
{{--                                            @endif--}}

{{--                                        @else--}}
{{--                                        ----}}
{{--                                        @endif--}}

{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="py-1 px-3 w-full  my-1 rounded border text-gray-500">--}}
{{--                                <div class="w-full text-xs flex flex-wrap items-center justify-right">--}}
{{--                                    <span class="ml-auto	text-xs" color="green">--}}
{{--                                            دفعات  خاموشی پمپ چاه:--}}
{{--                                    </span>--}}
{{--                                    <span class="px-3 py-1 text-blue-500  font-bold	mr-auto" color="blue">--}}
{{--                                        {{$count_pump_off}}--}}
{{--                                        بار در این ماه--}}
{{--                                    </span>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="mt-auto px-3 mr-auto ">--}}
{{----}}
{{--                            @if($hole->count())--}}
{{--                                <x-tailwind-modal.confirm-modal id="pump{{$hid}}" >--}}
{{--                                    <x-slot name="content">--}}
{{--                                        <h3 class="text-xl text-center font-bold">--}}
{{--                                            تغییر وضعیت پمپ  چاه--}}
{{--                                            <span class="text-green-600">{{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}</span>--}}
{{--                                        </h3>--}}
{{--                                        <br>--}}
{{--                                        <div class="text-lg text-center ">--}}
{{--                                            آیا نسبت به--}}
{{--                                            @if($hole->PumpStatus)--}}
{{--                                                <span class="text-red-600">--}}
{{--                                                خاموش کردن پمپ--}}
{{--                                         چاه--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        </span>--}}
{{--                                            @else--}}
{{--                                                <span class="text-green-600">--}}

{{--                                        روشن کردن پمپ--}}
{{--                                            چاه--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        </span>--}}
{{--                                            @endif--}}

{{--                                            مطمعن هستید؟؟--}}
{{--                                        </div>--}}


{{--                                        <br>--}}
{{--                                        <div>--}}
{{--                                            <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"--}}
{{--                                                    @click="hideModal('modal-modal-pump{{$hid}}')">--}}
{{--                                                انصراف--}}
{{--                                            </button>--}}
{{--                                            <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"--}}
{{--                                                    @click="hideModal('modal-modal-pump{{$hid}}')"--}}
{{--                                                    wire:click="togglePumpStatus('{{ $hid }}')">--}}
{{--                                                تایید--}}
{{--                                            </button>--}}
{{--                                        </div>--}}
{{--                                    </x-slot>--}}

{{--                                </x-tailwind-modal.confirm-modal>--}}
{{--                                    <a--}}
{{--                                        @click="showModal('modal-modal-pump{{$hid}}')"--}}
{{--                                         class="text-blue-700 xl:inline block text-center my-2 m-1 border-blue-700  border  text-xs	hover:bg-blue-700 hover:text-white py-2 px-4 rounded">--}}

{{--                                        @if($hole->PumpStatus)--}}

{{--                                            خاموش کردن پمپ--}}

{{--                                        @else--}}

{{--                                              روشن--}}
{{--                                            کردن پمپ--}}
{{--                                        @endif--}}
{{--                                    </a>--}}

{{--                            @else--}}
{{----}}
{{--                                <a href="{{route('nAgent.management-hole')}}" class="text-blue-700 xl:inline block text-center my-2 m-1 border-blue-700  border  text-xs	hover:bg-blue-700 hover:text-white py-2 px-4 rounded">--}}
{{--                                    مدیریت چاه--}}
{{--                                </a>--}}

{{--                            <a href="{{ route('nAgent.pump-events', ['hid'=>$hid]) }}" class="xl:inline block text-center my-2 text-blue-700 my-1 border-blue-700  border  text-xs	hover:bg-blue-700 hover:text-white py-2 px-4 rounded">--}}
{{--                               گزارش عملکرد پمپ--}}
{{--                            </a>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="flex-2 w-full pb-2 px-2 sm:w-1/2 xl:w-1/3">--}}
{{--                    <div class="h-full  w-full flex flex-col bg-blue-100	  pb-3 shadow rounded-md bg-white">--}}
{{--                        <div class=" pb-3" style="overflow-y: auto">--}}
{{--                            <div class="flex items-center bg-blue-200 px-3 rounded-md py-6  ">--}}
{{--                                <div class="p-1  rounded-full bg-blue-600 ">--}}
{{--                                    <svg class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 50 50"><path d="M24.718 49c-11.54 0-20.929-9.389-20.929-20.93c0-7.386 3.776-14.083 10.102-17.913a2.867 2.867 0 1 1 2.971 4.905c-4.595 2.782-7.338 7.646-7.338 13.008c0 8.379 6.816 15.195 15.195 15.195c8.379 0 15.194-6.816 15.194-15.195c0-5.45-2.944-10.515-7.687-13.215a2.867 2.867 0 1 1 2.837-4.982a20.985 20.985 0 0 1 10.585 18.198C45.647 39.611 36.26 49 24.718 49zM24.5 27.784c-1.583 0-3.5-1.284-3.5-2.867V4.274c0-1.583 1.917-2.867 3.5-2.867S28 2.691 28 4.274v20.643c0 1.583-1.917 2.867-3.5 2.867z" fill="currentColor"/><rect x="0" y="0" width="50" height="50" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                                </div>--}}
{{--                                <div class="mx-5">--}}
{{--                                    <h4 class="text-base font-semibold text-gray-900">وضعیت برق--}}


{{--                                        <span class="text-blue-600">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                        </span>--}}

        {{----}}
        {{--                    <p class="text-center p-6 my-3">--}}

{{--                                    </h4>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <hr class="my-2">--}}
{{--                            <div class="py-1 px-3  border m-1 rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs  flex flex-column  items-center justify-right">--}}
{{--                                <span class="ml-auto text-xs" >--}}
{{--                                    وضعیت برق چاه:--}}
{{--                                </span>--}}
{{--                                    <span class="px-3 py-1 text-blue-500  font-bold	mr-auto" color="blue">--}}
{{--                                        @if($hole->AcStatus)--}}
{{--                                            روشن--}}
{{--                                        @else--}}
{{--                                           خاموش--}}
{{--                                        @endif--}}


{{--                                    </span>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <div class="py-1 px-3 border m-1 rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs flex flex-column items-center justify-right">--}}
{{--                                <span class="text-xs ml-auto" >--}}
{{--                                        دفعات قطع برق:--}}
{{--                                </span>--}}
{{--                                    <span class="px-3 py-1 text-blue-500  font-bold	mr-auto" color="blue">--}}
{{--                                       {{$count_ac_off}}--}}
{{--                                       بار در این ماه--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                        </div>--}}
{{--                        <div class="mt-auto mr-auto px-3 ">--}}
{{--                            <a href="{{ route('nAgent.electrical-events', ['hid'=>$hid]) }}" class="text-blue-500 my-1 border-blue-700  border  text-xs	hover:bg-blue-700 hover:text-white py-2 px-4 rounded">--}}
{{--                                گزارش عملکرد برق چاه--}}
{{--                            </a>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                </div>--}}




{{--                <div class="flex-2 w-full pb-2 px-2 sm:w-1/2 xl:w-1/2">--}}
{{--                    <div class="h-full bg-pink-100 w-full flex flex-col    pb-3 shadow rounded-md bg-white">--}}
{{--                        <div class=" pb-3" style="overflow-y: auto">--}}
{{--                            <div class="flex items-center bg-pink-200 px-3 rounded-md py-6  ">--}}
{{--                                <div class="p-1 rounded-full bg-pink-300 ">--}}
{{--                                    <svg class="h-6 w-6 text-white"  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><g fill="none"><path d="M12 9v5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M12 17.5v.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M2.232 19.016L10.35 3.052c.713-1.403 2.59-1.403 3.302 0l8.117 15.964C22.45 20.36 21.544 22 20.116 22H3.883c-1.427 0-2.334-1.64-1.65-2.984z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></g><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                                </div>--}}
{{--                                <div class="mx-5">--}}
{{--                                    <h4 class="text-sm font-semibold ">آخرین ورود غیر مجاز--}}

{{--                                        <span class="text-pink-500">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                                {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                            @endif--}}
{{--                                    </span>--}}
{{--                                    </h4>--}}


{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <hr class="my-2">--}}
{{--                            <div class="py-1 px-3 m-1 rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs   text-center  items-center ">--}}
{{--                                <p class="text-sm text-center" style="direction: ltr" >--}}
{{--                                    {{verta($last_bad_enter->datetime)->format('Y/m/d H:i')}}--}}


{{--                                </p>--}}
{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <hr class="my-2">--}}
{{--                        </div>--}}
{{--                        <div class="mt-auto px-3 mr-auto">--}}
{{--                            <a href="{{route('nAgent.device-alerts',['hid'=>$hid])}}"  class="text-pink-500 my-1 border-pink-500  border  text-xs	  py-2 px-4 rounded">--}}
{{--                                سوابق ورود ماهانه--}}
{{--                            </a>--}}
{{----}}
{{--                            <button class="text-yellow-500 my-1 border-yellow-500  border  text-xs	hover:bg-yellow-500 hover:text-white py-2 px-4 rounded">--}}
{{--                                غیر فعال کردن--}}
{{--                            </button>--}}
{{----}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                </div>--}}
{{--                <div class="flex-2 w-full pb-2 px-2 sm:w-1/2 xl:w-1/2">--}}
{{--                    <div class="h-full bg-pink-100 w-full flex flex-col    pb-3 shadow rounded-md bg-white">--}}
{{--                        <div class=" pb-3" style="overflow-y: auto">--}}
{{--                            <div class="flex items-center bg-pink-200 px-3 rounded-md py-6  ">--}}
{{--                                <div class="p-1 rounded-full bg-pink-300 ">--}}
{{--                                    <svg  class="h-6 w-6 text-white"  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><path d="M20 12a2 2 0 0 0 2 2v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-4a2 2 0 0 0 2-2a2 2 0 0 0-2-2V6a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v4a2 2 0 0 0-2 2m-3.5 4.25c0-1.5-3-2.25-4.5-2.25s-4.5.75-4.5 2.25V17h9v-.75m-4.5-4A2.25 2.25 0 0 0 14.25 10A2.25 2.25 0 0 0 12 7.75A2.25 2.25 0 0 0 9.75 10A2.25 2.25 0 0 0 12 12.25z" fill="currentColor"/><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                                </div>--}}
{{--                                <div class="mx-5 ">--}}
{{--                                    <h4 class="text-sm font-semibold w-full text-gray-900">--}}
{{--                                        قبض برق--}}
{{--                                        <span class="text-pink-500">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                                {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                            @endif--}}
{{--                                    </span>--}}
{{--                                    </h4>--}}

{{--                                </div>--}}
{{--                            </div>--}}

{{--                            <hr class="my-2">--}}
{{--                            <div class="py-1 px-3 m-1 rounded text-gray-500">--}}
{{--                                <div class="w-full text-xs    text-center  items-center">--}}
{{--                                    @if(isset($pricebargh))--}}
{{--                                <span class=" text-sm text-center" >--}}
{{--                                      قیمت آخرین قبض برق چاه :--}}
{{--                                    {{$pricebargh}}--}}
{{--                                    تومان--}}
{{--                                </span>--}}
{{--                                    @else--}}
{{--                                <span class=" text-sm text-center" >--}}
{{--                                      مشخص نشده--}}
{{--                                </span>--}}
{{--                                    @endif--}}

{{--                                </div>--}}

{{--                            </div>--}}
{{--                            <hr class="my-2">--}}
{{--                        </div>--}}
{{--                        <div class="mt-auto px-3 mr-auto">--}}
{{--                            <a href="{{url(route('nAgent.electrical-ticket'))}}"  class="text-pink-500 my-1 border-pink-500  border  text-xs	hover:bg-pink-300  py-2 px-4 rounded">--}}
{{--                                استعلام--}}
{{--                            </a>--}}
{{--                            <a href="{{$link_payment}}"  class="text-pink-500 my-1 border-pink-500  border mr-1 text-xs	hover:bg-pink-300  py-2 px-4 rounded">--}}
{{--                                پرداخت--}}
{{--                            </a>--}}
{{--                            --}}{{----}}
{{--                                                        <button class="text-yellow-500 my-1 border-yellow-500  border  text-xs	hover:bg-yellow-500 hover:text-white py-2 px-4 rounded">--}}
{{--                                                            غیر فعال کردن--}}
{{--                                                        </button>--}}
{{--                            --}}
{{--                        </div>--}}

{{--                    </div>--}}

{{--                </div>--}}
{{--                <div class="flex-2 w-full pb-2 px-2 w-full">--}}
{{--                    <div class="shadow-sm  bg-yellow-100 rounded-lg  ">--}}
{{--                        <div class="flex items-center bg-yellow-200 px-3 rounded-md py-6  ">--}}
{{--                            <div class="p-1 rounded-full bg-yellow-500  ">--}}
{{--                                <svg  class="h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 32 32"><path d="M30 4.656l-1.28.375L5.812 12H2v8h3.813l1.968.594l-.03.093v.032c-.642 2.112.547 4.46 2.75 5.124c.01.003.022-.003.03 0c2.123.645 4.473-.53 5.126-2.75l.03-.094l13.033 3.97l1.28.374V4.656zm-2 2.688v17.312L6.28 18.03L6.157 18H4v-4h2.156l.125-.03L28 7.343zM9.687 21.187l4.094 1.22l-.03.093v.03c-.344 1.17-1.586 1.742-2.656 1.407c-1.17-.343-1.772-1.554-1.438-2.625v-.03l.03-.095z" fill="currentColor"/><rect x="0" y="0" width="32" height="32" fill="rgba(0, 0, 0, 0)" /></svg>--}}
{{--                            </div>--}}
{{--                            <div class="mx-5">--}}
{{--                                <h4 class="text-sm font-semibold ">--}}
{{--                                    توصیه های هواشناسی کشاورزی--}}
{{--                                    <span class="text-yellow-500">--}}
{{--                                        چاه--}}
{{--                                        @if($hid)--}}
{{--                                            {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}--}}
{{--                                        @endif--}}
{{--                                    </span>--}}
{{--                                </h4>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="w-100 text-center ">--}}
{{--                            <div x-data="{swiper: null}"--}}
{{--                                 x-init="swiper = new Swiper($refs.container, {--}}
{{--                                             loop: true,--}}
{{--                                                 slidesPerView: 1,--}}
{{--                                                 spaceBetween: 0,--}}

{{--                                                 breakpoints: {--}}
{{--                                                   640: {--}}
{{--                                                     slidesPerView: 1,--}}
{{--                                                     spaceBetween: 0,--}}
{{--                                                   },--}}
{{--                                                   768: {--}}
{{--                                                     slidesPerView: 1,--}}
{{--                                                     spaceBetween: 0,--}}
{{--                                                   },--}}
{{--                                                   1024: {--}}
{{--                                                     slidesPerView: 1,--}}
{{--                                                     spaceBetween: 0,--}}
{{--                                                   },--}}
{{--                                                   1400: {--}}
{{--                                                     slidesPerView: 1,--}}
{{--                                                     spaceBetween: 0,--}}
{{--                                                   },--}}
{{--                                                 },--}}
{{--                                               })"--}}
{{--                                 class="relative w-full mx-auto px-4">--}}

{{--                                <div class="absolute inset-y-0 right-0 text-yellow-600 z-10 flex items-center">--}}
{{--                                    <button @click="swiper.slideNext()"--}}
{{--                                            class="flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">--}}
{{--                                        <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-right w-6 h-6">--}}
{{--                                            <path fill-rule="evenodd"--}}
{{--                                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"--}}
{{--                                                  clip-rule="evenodd"></path>--}}
{{--                                        </svg>--}}
{{--                                    </button>--}}
{{--                                </div>--}}

{{--                                <div class="swiper-container" x-ref="container">--}}
{{--                                    <div class="swiper-wrapper">--}}
{{--                                        <!-- Slides -->--}}
{{--                                        @if(count($advices) > 0 )--}}

{{--                                            @foreach( $advices as $key=>$advice)--}}
{{--                                                <div class="swiper-slide p-4 ">--}}
{{--                                                    <div class="w-2/3 mx-auto">--}}
{{--                                                        <x-tailwind-list.item class="shadow-none bg-yellow-100 border-none">--}}

{{--                                                            <x-slot name="status">--}}
{{--                                                                <x-tailwind-status.status color="green">--}}
{{--                                                                </x-tailwind-status.status>--}}
{{--                                                            </x-slot>--}}

{{--                                                            <x-slot name="title">--}}
{{--                                                                @php($string = ( mb_strlen($advice->text) > 80) ? mb_substr($advice->text,0,75).'...' :$advice->text )--}}

{{--                                                                {{ $string }}--}}
{{--                                                            </x-slot>--}}

{{--                                                            <x-slot name="badges">--}}
{{--                                                                <x-tailwind-badge.badge class="m-1 p-1" color="purple">--}}
{{--                                                                    تاریخ ثبت:--}}
{{--                                                                    <p style="direction: ltr;display: inline-block">--}}
{{--                                                                        {{verta($advice->created_at)->format('Y/m/d')}}--}}
{{--                                                                    </p>--}}
{{--                                                                </x-tailwind-badge.badge>--}}
{{--                                                                <x-tailwind-badge.badge class="m-1 p-1" color="pink">--}}
{{--                                                                    {{ $advice->getAuthorName()}}--}}
{{--                                                                </x-tailwind-badge.badge>--}}

{{--                                                            </x-slot>--}}

{{--                                                            <x-slot name="buttons">--}}

{{--                                                                <?php--}}
{{--                                                                $ownerAccepted=$advice->ownerAccepted();--}}
{{--                                                                ?>--}}


{{--                                                            </x-slot>--}}
{{--                                                        </x-tailwind-list.item>--}}

{{--                                                    </div>--}}

{{--                                                </div>--}}
{{--                                            @endforeach--}}

{{--                                        @else--}}
{{--                                            <div class="swiper-slide p-4 ">--}}
{{--                                            <h3 CLASS="py-5 w-full text-red-900 text-center text-sm">برای این چاه هیچ توصیه ای ثبت نشده--}}
{{--                                                است</h3>--}}
{{--                                    </div>--}}
{{--                                        @endif--}}

{{--                                    </div>--}}

{{--                                </div>--}}

{{--                                <div class="absolute inset-y-0 left-0 text-yellow-600 z-10 flex items-center">--}}
{{--                                    <button @click="swiper.slidePrev()"--}}
{{--                                            class="flex justify-center items-center w-10 h-10 rounded-full  focus:outline-none">--}}
{{--                                        <svg viewBox="0 0 20 20" fill="currentColor" class="chevron-left w-6 h-6">--}}
{{--                                            <path fill-rule="evenodd"--}}
{{--                                                  d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"--}}
{{--                                                  clip-rule="evenodd"></path>--}}
{{--                                        </svg>--}}
{{--                                    </button>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                            <div class="mt-auto mr-auto px-3 flex justify-end">--}}
{{--                                <a href="{{route('nAgent.advices',['hid'=>$hid])}}" class="xl:inline block text-center my-2 text-yellow-500 my-1 border-yellow-500  border  text-xs	hover:bg-yellow-500 hover:text-white py-2 px-4 rounded">--}}
{{--                                    مشاهده توصیه ها--}}
{{--                                </a>--}}
{{--                                <a href="{{route('nAgent.online-learnings')}}" class="xl:inline block text-center my-2 text-yellow-500 my-1 border-yellow-500 mr-1  border  text-xs	hover:bg-yellow-500 hover:text-white py-2 px-4 rounded">--}}
{{--                                    آموزش--}}
{{--                                </a>--}}
{{--                            </div>--}}


{{--                        </div>--}}
{{--                        <div class="w-full text-xs flex mt-2  items-center justify-center">--}}
{{--                            <div class="">--}}
{{--                            </div>--}}
{{--                        </div>--}}

{{--                    </div>--}}
{{--                </div>--}}



{{--            </div>--}}
{{--        </div>--}}

        {{--                    </p>--}}
        {{----}}
        {{--                </div>--}}
        {{--            </div>--}}

        {{--        </div>--}}

    @else
        <h1 CLASS="py-5 text-red-600 text-center text-xl">شما هیچ چاهی ندارید...</h1>
    @endif


</div>
