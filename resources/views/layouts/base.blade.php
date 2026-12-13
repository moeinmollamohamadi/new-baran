<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="text-gray-900 antialiased leading-tight">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @hasSection('title')

        <title>@yield('title') - {{ config('app.name') }}</title>
    @else
        <title>{{ config('app.name') }}</title>
    @endif
    <link rel="stylesheet" href="{{url('css/loader-curtain.css')}}">


    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @livewireStyles

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>

        function onPageLoading(callback) {

            let p = document.onreadystatechange;

            document.onreadystatechange = function () {

                if (typeof (p) == 'function') p();

                if (document.readyState != 'complete' && callback && typeof (callback) != 'undefined') {
                    callback();
                }
            };
        }

        function onPageLoaded(callback) {

            let p = document.onreadystatechange;

            document.onreadystatechange = function () {

                if (typeof (p) == 'function') p();

                if (document.readyState == 'complete' && callback && typeof (callback) != 'undefined') {
                    callback();
                }
            };
        }

        onPageLoading(() => {
            document.getElementById('loading-modal').classList.remove('hidden')
        });
        onPageLoaded(() => {
            document.getElementById('loading-modal').classList.add('hidden')
        });

        function showModal(targetID) {

            let target = document.getElementById(targetID);

            if (target) target.classList.remove('hidden');
        }

        function hideModal(targetID) {

            let target = document.getElementById(targetID);

            if (target) target.classList.add('hidden');
        }

        function toggleModal(targetID) {

            let target = document.getElementById(targetID);

            if (target.classList.contains('hidden'))
                target.classList.remove('hidden');
            else
                target.classList.add('hidden');
        }

        function toggleFullscreen() {

            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                document.documentElement.requestFullscreen();
            }
        }
    </script>
    <script>
        window.onload = function () {
            document.getElementById('loader').classList.remove("is-active");
        }
    </script>

    <script src="https://code.iconify.design/1/1.0.7/iconify.min.js"></script>

    @yield('head')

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
        .text-red-c{
            color: #ff0000;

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

</head>

<body class="min-h-screen" style="background-color: #ebedef" dir="rtl">
<!-- Loader -->
<div id="loader" class="loader loader-curtain is-active">

</div>

@yield('body')


<div
        id="loading-modal"
        class="z-50 h-screen w-full fixed left-0 top-0 flex justify-center items-center bg-black bg-opacity-75">
    <div
            class="bg-white p-4 rounded shadow-lg"
            style="overflow-y: auto; max-height: 75vh;">
        <img src="{{ asset('images/logo/light.jpg') }}" style="height: 150px;">
        <p class="text-center p-2">
            درحال بارگیری ...
        </p>
    </div>
</div>

@livewireScripts

@yield('scripts')
</body>
</html>
