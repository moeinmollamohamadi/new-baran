@extends('layouts.tailwind-base')

@section('body')
    <style>
        @font-face {
            font-family: "IRANSansDN";
            src: url({{url('Home/font/iransansdn.ttf')}}) format('truetype');
        }

        div, b, h1, h2, h3, h4, h5, h6, a, span, p {
            font-family: "IRANSansDN" !important;
        }

        .float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            left: 20px;
            background-color: #c70039;
            color: #fff;
            border-radius: 50px;
            text-align: center;
            box-shadow: 2px 2px 3px #999;
            z-index: 1000;
            animation: bot-to-top 2s ease-out;
        }

        .my-float {
            font-size: 24px;
            margin-top: 18px;
        }

        #menu-share i {
            animation: rotate-in 0.5s;
        }

        #menu-share:hover > i {
            animation: rotate-out 0.5s;
        }
    </style>

    <livewire:agriculregistration/>
@endsection
