@extends('layouts.tailwind-base')

@section('body')
    @push('head')
        <style>
            .bg-green-c {
                background: #20bb1b;
            }

            .bg-blue-c {
                background: #1b53bb;
            }

            .bg-yellow-c {
                background: #fbbf24;
            }

            .bg-blue-c-2 {
                background: #4d8bfd;
            }

            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }

            .eleven {
                display: inline-block;
                color: #383b3a;
                border-radius: 5px;
                box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;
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
            .bg-custom-green-300 {
                background: #20bb1b;
            }

            .text-custom-green-300 {
                color: #20bb1b;
            }

            .bg-custom-green-100 {
                background: rgb(178, 255, 176);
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

        </style>

    @endpush

    <div class="h-screen overflow-hidden flex items-center justify-center" style="background-color: #ebedef">
        <div class="flex h-screen w-screen overflow-y-hidden"
             x-data="{loading: true, isSidebarOpen: $persist(true), isSettingsPanelOpen: $persist(false), isSearchBoxOpen: $persist(false),}"
             x-init="$refs.loading.classList.add('hidden')">
            <!-- Loading screen -->
            @include('layouts.global.loading')

            <!-- Sidebar backdrop -->
            @include('layouts.global.sidebar-backdrop')

            <!-- Sidebar -->
            @include('layouts.owner.sidebar')

            <div class="min-h-full w-full overflow-y-auto">
                <!-- Navbar -->
                @include('layouts.owner.navbar')
                <!-- Main content -->
                <main class="min-h-full w-full px-4 py-2" style="background-color: #ebedef">
                    @yield('content')

                    @isset($slot)
                        {{ $slot }}
                    @endisset


                    <div class="h-6"></div>

                    <br><br><br>
                    <footer

                            class="fixed inset-x-0 bottom-0 lg:hidden  px-3 w-full bg-blur border border-t-2 border-white bg-custom-green-300"
                            style="z-index: 99;">
                        <div class="flex justify-between w-100">
                            <div class="w-100 text-center my-auto">
                                <a href="{{route('nOwner.maps')}}" class="text-5xl ">
                                    <div class="rounded-full h-8 w-8 flex bg-custom-green-100 items-center justify-center">
                                        <x-icons.map class="w-5 h-5 text-custom-green-300"></x-icons.map>
                                    </div>

                                </a>
                            </div>
                            <div class="w-100 text-center my-auto">
                                <div class="rounded-full h-10 w-10 flex bg-custom-green-100 items-center justify-center">
                                    <div class="flex items-center space-x-3">
                                        <!-- Toggle sidebar button -->
                                        <button @click="isSidebarOpen = !isSidebarOpen"
                                                class="p-2  rounded-md lg:hidden">

                                            <svg class="w-4 h-4 text-custom-green-300"
                                                 :class="{'transform transition-transform -rotate-180': !isSidebarOpen}"
                                                 xmlns="http://www.w3.org/2000/svg"
                                                 aria-hidden="true"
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
                                <a href="{{route('nOwner.dashboard')}}" class=" font-bold ">
                                    <div class="rounded-full h-14 w-14 flex bg-custom-green-100 items-center justify-center">
                                        <svg class="w-10 h-10 text-custom-green-300" xmlns="http://www.w3.org/2000/svg"
                                             aria-hidden="true" role="img"
                                             width="1em" height="1em" preserveAspectRatio="xMidYMid meet"
                                             viewBox="0 0 1024 1024">
                                            <path d="M946.5 505L534.6 93.4a31.93 31.93 0 0 0-45.2 0L77.5 505c-12 12-18.8 28.3-18.8 45.3c0 35.3 28.7 64 64 64h43.4V908c0 17.7 14.3 32 32 32H448V716h112v224h265.9c17.7 0 32-14.3 32-32V614.3h43.4c17 0 33.3-6.7 45.3-18.8c24.9-25 24.9-65.5-.1-90.5z"
                                                  fill="currentColor"/>
                                        </svg>
                                    </div>
                                </a>
                            </div>
                            <?php
                            $unread = 0;
                            $conversations = \App\Models\Conversation::query()
                                ->where("user_id", \Illuminate\Support\Facades\Auth::id())
                                ->orWhere("contact_id", \Illuminate\Support\Facades\Auth::id())
                                ->get();
                            foreach ($conversations as $conversation)
                                $unread += $conversation->unread();
                            ?>

                            <div class="w-100 text-center my-auto relative">
                                <a href="{{route('nOwner.conversations')}}">


                                    @if($unread)
                                        <div class="absolute left-0 px-1 bg-red-400 text-center text-white rounded-full animate-pulse"
                                             style="font-size: 0.7rem;">{{$unread}}</div>
                                    @endif
                                    <a href="{{route('nOwner.conversations')}}" class="text-5xl ">
                                        <div class="rounded-full h-10 w-10 flex bg-custom-green-100 items-center justify-center">
                                            <svg class="w-8 h-8 text-custom-green-300"
                                                 xmlns="http://www.w3.org/2000/svg"
                                                 aria-hidden="true"
                                                 role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet"
                                                 viewBox="0 0 16 16">
                                                <g fill="currentColor">
                                                    <path d="M8 1a5 5 0 0 0-5 5v1h1a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a6 6 0 1 1 12 0v6a2.5 2.5 0 0 1-2.5 2.5H9.366a1 1 0 0 1-.866.5h-1a1 1 0 1 1 0-2h1a1 1 0 0 1 .866.5H11.5A1.5 1.5 0 0 0 13 12h-1a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h1V6a5 5 0 0 0-5-5z"/>
                                                </g>
                                            </svg>
                                            {{--
                                                                                    <x-icons.user class="w-8 h-8 text-gray-400"/>
                                            --}}
                                        </div>
                                    </a>
                                </a>
                            </div>
                            @php($requests_count = \App\Models\ListRequest::query()
                                    ->where('hid', \Kavoshgaran\Session\SessionManager::getHoleId())
                                    ->where('owid', \Kavoshgaran\Session\SessionManager::getOwnerId())
                                    ->where('isSeen', 0)
                                    ->count())
                            <div class="w-100 text-center my-auto relative">
                                <a href="{{route('nOwner.requests')}}">
                                    @if($requests_count)
                                        <div class="absolute left-0 px-1 bg-red-400 text-center text-white rounded-full animate-pulse"
                                             style="font-size: 0.7rem;z-index: 9999;">{{$requests_count}}</div>
                                    @endif
                                    <a href="{{url(route('nOwner.requests'))}}" class="text-5xl ">
                                        <div class="rounded-full h-8 w-8 flex bg-custom-green-100 items-center justify-center">
                                            <x-icons.request class="w-5 h-5 text-custom-green-300"/>
                                        </div>
                                    </a>
                                </a>
                            </div>
                        </div>
                    </footer>

                </main>
            </div>

            {{--            @include('layouts.owner.setting')--}}
        </div>

@endsection
