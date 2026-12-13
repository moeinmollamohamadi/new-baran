<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>سامانه هوشمند کاوشگران آب رفسنجان</title>


    <link rel="stylesheet" href="{{url('awesome/css/all.css')}}">
    <link href="{{asset('Home/css/bootstrap.css')}}" rel="stylesheet">
    <!-- Material Design Bootstrap -->
    <link href="{{url('Home/css/mdb.css')}}" rel="stylesheet">
    <!-- Your custom styles (optional) -->
    <link href="{{url('Home/css/style.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="{{url('css/loader/loader-curtain.css')}}">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @livewireStyles

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>


    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>

    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <![endif]-->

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
</head>

<body class="bg-blue-50">


<div class="h-screen w-full">


    @yield('content')


</div>

<!-- jQuery Version 1.11.0 -->
<script src="js/jquery/jquery-1.11.0.js"></script>

<!-- Bootstrap Core JavaScript -->
<script src="js/bootstrap/bootstrap.min.js"></script>

</body>

</html>
