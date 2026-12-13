@extends('layouts.tailwind-base')
@push('head')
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
        .shadow-c {
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
        }

    </style>

@endpush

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
            @include('layouts.admin.sidebar')

            <div class="min-h-full w-full overflow-y-auto">
                <!-- Navbar -->
                @include('layouts.admin.navbar')
                <!-- Main content -->
                <main class="min-h-full w-full px-4 py-2" style="background-color: #ebedef">
                    @yield('content')

                    @isset($slot)
                        {{ $slot }}
                    @endisset

                    <div class="h-6"></div>
                </main>
            </div>

            {{--            @include('layouts.admin.setting')--}}
        </div>
@endsection
