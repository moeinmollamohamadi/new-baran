<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
    <link rel="shortcut icon" href="{{ url(asset('favicon.ico')) }}">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ url('css/app.css') }}">

    @livewireStyles

    <!-- Scripts -->
    <x-laravel-blade-sortable::scripts/>
    <script src="{{ url('js/app.js') }}" defer></script>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        canvas {
            background: url('{{ url('img/logo24.png') }}') center no-repeat;
        }
        .bg-blue-c {
            background: #115ab4;
        }
        .text-blue-c {
            color: #115ab4;
        }
    </style>
    <style>
        .example::-webkit-scrollbar {
            display: none;
        }
        .example {
            overflow-y: scroll;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .box-shadow{
            box-shadow: 0 2px 2px 0 rgba(var(--cui-elevation-base-color, 60, 75, 100), .14), 0 3px 1px -2px rgba(var(--cui-elevation-base-color, 60, 75, 100), .12), 0 1px 5px 0 rgba(var(--cui-elevation-base-color, 60, 75, 100), .20);
        }
        div::-webkit-scrollbar {
            -webkit-appearance: none;
            width: 10px;
        }

        div::-webkit-scrollbar-track {
            background-color: var(--dina-box-bg-color);
            border: 1px solid var(--dina-box-bg-color);
        }

        div::-webkit-scrollbar-thumb {
            background-color: #a9a9a9;
            outline: 0;
            height: 100px;
            border-radius: 5px;
        }

        div::-webkit-scrollbar-thumb:hover {
            background-color: #a9a9a9;
            outline: 0
        }

    </style>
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

    @stack('head')
</head>

<body dir="rtl" style="background-color: #ebedef">
<div id="loader" class="loader loader-curtain is-active">

</div>

@yield('body')
@stack('modals')
@livewireScripts
@stack('scripts')
<script>
    window.onload = function () {
        document.getElementById('loader').classList.remove("is-active");
    }
</script>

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

</body>
</html>
