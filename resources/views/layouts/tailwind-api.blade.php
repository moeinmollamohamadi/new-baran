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
            @include('layouts.api.sidebar')

            <div class="min-h-full w-full overflow-y-auto">
                <!-- Navbar -->
                @include('layouts.api.navbar')
                <!-- Main content -->
                <main class="min-h-full w-full px-4 py-2" style="background-color: #ebedef">
                    @yield('content')

                    @isset($slot)
                        {{ $slot }}
                    @endisset

                    <div class="h-6"></div>
                </main>
            </div>

            {{--            @include('layouts.api.setting')--}}
        </div>

@endsection
