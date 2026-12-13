@extends('layouts.tailwind-base')

@section('body')
    <div class="h-screen overflow-hidden flex items-center justify-center" style="background-color: #ebedef">
        <div class="flex h-screen w-screen overflow-y-hidden"
             x-data="{loading: true, isSidebarOpen: $persist(true), isSettingsPanelOpen: $persist(false), isSearchBoxOpen: $persist(false),}"
             x-init="$refs.loading.classList.add('hidden')">
            <!-- Loading screen -->
        @include('layouts.global.loading')

        <!-- Sidebar backdrop -->
        @include('layouts.global.sidebar-backdrop')

        <!-- Sidebar -->
            @include('layouts.agricul.sidebar')

            <div class="min-h-full w-full overflow-y-auto">
                <!-- Navbar -->
            @include('layouts.agricul.navbar')
            <!-- Main content -->
                <main class="min-h-full w-full px-4 py-2" style="background-color: #ebedef">
                    @yield('content')

                    @isset($slot)
                        {{ $slot }}
                    @endisset

                    <div class="h-6"></div>

                    <br><br><br>
                    <footer

                        class="fixed inset-x-0 bottom-0 lg:hidden  px-3 w-full  border border-t-2 border-white bg-yellow-200" style="z-index: 99;">
                        <div class="flex justify-between w-100">
                            <div class="w-100 text-center my-auto">
                                <a href="{{route('nAgricul.map-agricul')}}" class="text-5xl " >
                                    <div class="rounded-full h-8 w-8 flex bg-yellow-100 items-center justify-center">
                                        <x-icons.map class="w-5 h-5 text-yellow-300"></x-icons.map>
                                    </div>

                                </a>
                            </div>
                            <div class="w-100 text-center my-auto">
                                <div class="rounded-full h-10 w-10 flex bg-yellow-100 items-center justify-center">
                                    <div class="flex items-center space-x-3">
                                        <!-- Toggle sidebar button -->
                                        <button @click="isSidebarOpen = !isSidebarOpen"
                                                class="p-2  rounded-md lg:hidden">

                                            <svg class="w-4 h-4 text-yellow-300"
                                                 :class="{'transform transition-transform -rotate-180': !isSidebarOpen}"
                                                 xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                                                 focusable="false" width="1em" height="1em"
                                                 style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                                 preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512">
                                                <path fill="currentColor" d="M80 96h352v32H80z"/>
                                                <path fill="currentColor" d="M80 240h352v32H80z"/>
                                                <path fill="currentColor" d="M80 384h352v32H80z"/>
                                            </svg>
                                        </button>
                                    </div>

                                </div>
                            </div>

                            <div class="w-100 text-center my-auto">
                                <a  href="{{route('nAgricul.dashboard')}}" class=" font-bold ">
                                    <div class="rounded-full h-14 w-14 flex bg-yellow-100 items-center justify-center">
                                        <svg class="w-10 h-10 text-yellow-300" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 1024 1024"><path d="M946.5 505L534.6 93.4a31.93 31.93 0 0 0-45.2 0L77.5 505c-12 12-18.8 28.3-18.8 45.3c0 35.3 28.7 64 64 64h43.4V908c0 17.7 14.3 32 32 32H448V716h112v224h265.9c17.7 0 32-14.3 32-32V614.3h43.4c17 0 33.3-6.7 45.3-18.8c24.9-25 24.9-65.5-.1-90.5z" fill="currentColor"/></svg>
                                    </div>
                                </a>
                            </div>

                            <div class="w-100 text-center my-auto">
                                <a href="{{route('nAgricul.conversations')}}" class="text-5xl " >
                                    <div class="rounded-full h-10 w-10 flex bg-yellow-100 items-center justify-center">
                                        <svg class="w-8 h-8 text-yellow-300" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 16 16"><g fill="currentColor"><path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5z"/></g></svg>
                                        {{--
                                                                                <x-icons.user class="w-8 h-8 text-gray-400"/>
                                        --}}
                                    </div>
                                </a>
                            </div>
                            <div class="w-100 text-center my-auto">
                                <a href="{{route('nAgricul.requests')}}" class="text-5xl " >
                                    <div class="rounded-full h-8 w-8 flex bg-yellow-100 items-center justify-center">
                                        <x-icons.request class="w-5 h-5 text-yellow-300"/>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </footer>

                </main>
            </div>

            {{--            @include('layouts.agricul.setting')--}}
        </div>



        @push('head')
{{--
            <style>
                body#add-newbookings  {
                    overflow: hidden;
                    overflow-y: scroll
                }

                .float{
                    position:fixed;
                    width:50px;
                    height:50px;
                    bottom:40px;
                    left:40px;
                    border-radius:50px;
                    text-align:center;
                    box-shadow: 2px 2px 3px #999;
                    z-index:1000;
                    animation: bot-to-top 2s ease-out;
                }

                .myUl{
                    position:fixed;
                    left:40px;
                    padding-bottom:20px;
                    bottom:70px;
                    z-index:100;
                }

                .myUl .myLi{
                    list-style:none;
                    margin-bottom:8px;
                }

                .myUl .myLi .myA{
                    border-radius:50px;
                    text-align:center;
                    box-shadow: 2px 2px 3px #999;
                    width:50px;
                    height:50px;
                    display:block;
                }

                .myUl:hover{
                    visibility:visible!important;
                    opacity:1!important;
                }


                .my-float{
                    font-size:24px;
                    margin-top:11px;
                }

                a#menu-share + ul{
                    visibility: hidden;
                }

                a#menu-share:hover + ul{
                    visibility: visible;
                    animation: scale-in 0.5s;
                }

                a#menu-share i{
                    animation: rotate-in 0.5s;
                }

                a#menu-share:hover > i{
                    animation: rotate-out 0.5s;
                }

                @keyframes bot-to-top {
                    0%   {bottom:-40px}
                    50%  {bottom:40px}
                }

                @keyframes scale-in {
                    from {transform: scale(0);opacity: 0;}
                    to {transform: scale(1);opacity: 1;}
                }

                @keyframes rotate-in {
                    from {transform: rotate(0deg);}
                    to {transform: rotate(360deg);}
                }

                @keyframes rotate-out {
                    from {transform: rotate(360deg);}
                    to {transform: rotate(0deg);}
                }



            </style>
--}}
    @endpush

    <!--button back-->
{{--
        <a href="{{url()->previous()}}" class="float bg-blue-200 border-blue-600 text-blue-600 border" id="menu-share">
            <div class="flex justify-center">
                <svg class="my-float" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24"><g fill="none"><path fill-rule="evenodd" clip-rule="evenodd" d="M10 2a1 1 0 0 0-1.79-.614l-7 9a1 1 0 0 0 0 1.228l7 9A1 1 0 0 0 10 20v-3.99c5.379.112 7.963 1.133 9.261 2.243c1.234 1.055 1.46 2.296 1.695 3.596l.061.335a1 1 0 0 0 1.981-.122c.171-2.748-.086-6.73-2.027-10.061C19.087 8.768 15.694 6.282 10 6.022V2z" fill="currentColor"/></g><rect x="0" y="0" width="24" height="24" fill="rgba(0, 0, 0, 0)" /></svg>
            </div>
        </a>
        <ul class="myUl">


            <li class="myLi">
                <a class="myA bg-blue-200 border-blue-600 text-blue-600 border " href="{{route("nAgricul.conversations")}} ">
                    <div class="flex justify-center">
                        <x-icons.conversation class="my-float text-blue-600"/>
                    </div>
                </a>
            </li>


            <li class="myLi">
                <a class="myA bg-blue-200 border-blue-600 text-blue-600 border" href="{{route("nAgricul.requests")}}">
                    <div class="flex justify-center">
                        <x-icons.request class="my-float"/>
                    </div>
                </a>
            </li>


--}}
{{--
            <li class="myLi ">
                <a class="myA bg-blue-200 border-blue-600 text-blue-600 border" href="{{url()->previous()}}">
                    <div class="flex justify-center">
                        <svg class="my-float" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true" focusable="false" width="1em" height="1em" style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);" preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512"><path d="M30.71 229.47l188.87-113a30.54 30.54 0 0 1 31.09-.39a33.74 33.74 0 0 1 16.76 29.47v79.05l180.72-108.16a30.54 30.54 0 0 1 31.09-.39A33.74 33.74 0 0 1 496 145.52v221A33.73 33.73 0 0 1 479.24 396a30.54 30.54 0 0 1-31.09-.39L267.43 287.4v79.08A33.73 33.73 0 0 1 250.67 396a30.54 30.54 0 0 1-31.09-.39l-188.87-113a31.27 31.27 0 0 1 0-53z" fill="currentColor"/><rect x="0" y="0" width="512" height="512" fill="rgba(0, 0, 0, 0)" /></svg>
                    </div>
                </a>
            </li>
--}}{{--

        </ul>
--}}

@endsection
