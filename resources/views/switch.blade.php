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
        .hover-scale-110:hover{
            transform: scale(1.07);
        }

    </style>
</head>

<body class="xl:bg-blue-50" style="direction: rtl;">
<div class="mt-3">

    <div class="xl:my-16 my-5  xl:mx-auto bg-white  xl:w-1/3     p-3 xl:border  rounded-xl">
        <div class="w-100 flex justify-start">
            <x-logo class="h-8"/>
        </div>

        <h4 class="text-center text-2xl mt-2 mb-4 text-gray-600"><b>پنل کاربری خود را انتخاب کنید</b></h4>

        @if(auth()->user()->isAdmin())
            <div class="mx-auto w-full pb-4 px-2 ">
                <a href="{{ route('nAdmin.dashboard') }}">
                    <div class="w-full flex flex-col shadow-sm  transition duration-500 ease-in-out   transform  hover-scale-110  rounded-md ">
                        <div class="" style="overflow-y: auto">

                            <div class="flex items-center  bg-purple-200 px-3 rounded-md py-2 ">


                                <div class="p-2 rounded-full bg-purple-100  ">
                                    <x-icons.admin class="h-8 w-8 text-white"/>
                                </div>
                                <div class="flex w-100 justify-between ">
                                    <div class="mx-3">
                                        <h4 class="hover:font-bold hover:text-lg text-gray-600">

                                            پنل ادمین ها
                                        </h4>
                                    </div>
                                    <div class="my-auto">
                                        <svg class=" text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                             aria-hidden="true"
                                             focusable="false" width="1em" height="1em"
                                             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                             preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                            <g fill="none">
                                                <path d="M15 4l-8 8l8 8" stroke="currentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </g>
                                            <rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)"/>
                                        </svg>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                </a>
            </div>
        @endif

        @if(auth()->user()->isApiCompany())
            <div class="mx-auto w-full pb-4 px-2 ">
                <a href="{{ route('company.dashboard') }}">
                    <div class="w-full flex flex-col  shadow-sm rounded-md transition duration-500 ease-in-out   transform  hover-scale-110">
                        <div class="" style="overflow-y: auto">

                            <div class="flex items-center bg-pink-200 px-3 rounded-md py-2 ">


                                <div class="p-2 rounded-full bg-pink-100  ">
                                    <x-icons.api class="h-8 w-8 text-white"/>
                                </div>
                                <div class="flex w-100 justify-between ">
                                    <div class="mx-3">
                                        <h4 class=" text-gray-600">
                                            پنل  سازمانی
                                        </h4>
                                    </div>
                                    <div class="my-auto">
                                        <svg class=" text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                             aria-hidden="true"
                                             focusable="false" width="1em" height="1em"
                                             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                             preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                            <g fill="none">
                                                <path d="M15 4l-8 8l8 8" stroke="currentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </g>
                                            <rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)"/>
                                        </svg>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                </a>
            </div>
        @endif

        @if(auth()->user()->isAgent())
            <div class="mx-auto w-full pb-4 px-2 ">
                <a href="{{ route('nAgent.dashboard') }}">
                    <div class="w-full flex flex-col    shadow-sm rounded-md transition duration-500 ease-in-out   transform  hover-scale-110">
                        <div class="" style="overflow-y: auto">

                            <div class="flex items-center bg-blue-200 px-3 rounded-md py-2 ">


                                <div class="p-2 rounded-full bg-blue-100  ">
                                    <x-icons.worker class="h-8 w-8 text-white"/>
                                </div>
                                <div class="flex w-100 justify-between ">
                                    <div class="mx-3">
                                        <h4 class=" text-gray-600">
                                            پنل متصدی ها
                                        </h4>
                                    </div>
                                    <div class="my-auto">
                                        <svg class=" text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                             aria-hidden="true"
                                             focusable="false" width="1em" height="1em"
                                             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                             preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                            <g fill="none">
                                                <path d="M15 4l-8 8l8 8" stroke="currentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </g>
                                            <rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)"/>
                                        </svg>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                </a>
            </div>
        @endif

        @if(auth()->user()->isAgricul())
            <div class="mx-auto w-full pb-4 px-2 ">
                <a href="{{ route('nAgricul.dashboard') }}">
                    <div class="w-full flex flex-col    shadow-sm rounded-md transition duration-500 ease-in-out   transform  hover-scale-110">
                        <div class="" style="overflow-y: auto">

                            <div class="flex items-center bg-yellow-200 px-3 rounded-md py-2 ">


                                <div class="p-2 rounded-full bg-yellow-100  ">
                                    <x-icons.office-worker class="h-8 w-8 text-white"/>
                                </div>
                                <div class="flex w-100 justify-between ">
                                    <div class="mx-3">
                                        <h4 class=" text-gray-600">
                                            پنل کارشناسان
                                        </h4>
                                    </div>
                                    <div class="my-auto">
                                        <svg class=" text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                             aria-hidden="true"
                                             focusable="false" width="1em" height="1em"
                                             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                             preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                            <g fill="none">
                                                <path d="M15 4l-8 8l8 8" stroke="currentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </g>
                                            <rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)"/>
                                        </svg>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                </a>
            </div>
        @endif

        @if(auth()->user()->isOwner() || auth()->user()->isOwnerWorker())
            <div class="mx-auto w-full pb-4 px-2 ">
                <a href="{{ route('nOwner.select-piece') }}">
                    <div class="w-full flex flex-col    shadow-sm rounded-md transition duration-500 ease-in-out   transform  hover-scale-110">
                        <div class="" style="overflow-y: auto">

                            <div class="flex items-center bg-green-200 px-3 rounded-md py-2 ">


                                <div class="p-2 rounded-full bg-green-100  ">
                                    <x-icons.farmer class="h-8 w-8 text-white"/>
                                </div>
                                <div class="flex w-100 justify-between ">
                                    <div class="mx-3">
                                        <h4 class=" text-gray-600">
                                            پنل کشاورزان
                                        </h4>
                                    </div>
                                    <div class="my-auto">
                                        <svg class=" text-gray-400" xmlns="http://www.w3.org/2000/svg"
                                             aria-hidden="true"
                                             focusable="false" width="1em" height="1em"
                                             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                             preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                            <g fill="none">
                                                <path d="M15 4l-8 8l8 8" stroke="currentColor" stroke-width="2"
                                                      stroke-linecap="round" stroke-linejoin="round"/>
                                            </g>
                                            <rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)"/>
                                        </svg>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                </a>
            </div>
        @endif

        <form method="post" action="{{ route('logout') }}" class="text-center py-2">
            @csrf
            <button type="submit" class="text-red-600 p-2">خروج</button>
        </form>
    </div>

    <div class="justify-center text-center text-gray-500 mb-3 w-full  bottom-0 ">
        <span class="text-center font-bold text-gray-500 text-sm">
                    کاوشگران آب و پایشگران هوا رفسنجان
                    &copy; {{ verta()->year }}
        </span>
    </div>
</div>


</body>

</html>
