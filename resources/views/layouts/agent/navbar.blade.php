<header class="relative">
    <div class="flex items-center justify-between ">
    <!-- Navbar left -->
        @include('layouts.global.navbar-left')

        @include('layouts.global.navbar-search-box')

        <!-- Navbar right -->
        <div class="relative flex items-center space-x-3">

            @include('layouts.global.navbar-search-btn')

            <div class="items-center hidden space-x-3 md:flex">

                {{--                <x-tailwind-navbar.services-btn>--}}
                {{--                    <div class="p-4 text-center font-medium border-b">سامانه ها</div>--}}
                {{--                    <ul class="flex flex-col p-2 space-y-2">--}}

                {{--                        <li>--}}
                {{--                            <a href="http://geo2.kavoshgaran.org/~geo/"--}}
                {{--                               target="_blank"--}}
                {{--                               class="flex items-start p-2 space-2 rounded-md hover:bg-gray-100">--}}
                {{--                                          <span class="block rounded-full bg-gray-50 p-2 ml-2">--}}
                {{--                                            <x-icons.geo class="w-8 h-8"></x-icons.geo>--}}
                {{--                                          </span>--}}
                {{--                                <span class="flex flex-col">--}}
                {{--                                        <span class="text-lg">سامانه ژئوفیزیک</span>--}}
                {{--                                        <span--}}
                {{--                                            class="text-sm text-gray-400">تحلیل و ثبت آزمایش های زمین شناسی</span></span>--}}
                {{--                            </a>--}}
                {{--                        </li>--}}

                {{--                        <li>--}}
                {{--                            <a href="https://havakav.ir/"--}}
                {{--                               target="_blank"--}}
                {{--                               class="flex items-start p-2 space-2 rounded-md hover:bg-gray-100">--}}
                {{--                                          <span class="block rounded-full bg-gray-50 p-2 ml-2">--}}
                {{--                                            <x-icons.havakav class="w-8 h-8"></x-icons.havakav>--}}
                {{--                                          </span>--}}
                {{--                                <span class="flex flex-col">--}}
                {{--                                        <span class="text-lg">سامانه هواکاو</span>--}}
                {{--                                        <span class="text-sm text-gray-400">وضعیت جوی لحظه ای ایستگاه ها</span></span>--}}
                {{--                            </a>--}}
                {{--                        </li>--}}
                {{--                    </ul>--}}
                {{--                </x-tailwind-navbar.services-btn>--}}

                {{--                <x-tailwind-navbar.option-btn>--}}
                {{--                    <div class="p-4 font-medium border-b">--}}
                {{--                        <span class="text-gray-800">Options</span>--}}
                {{--                    </div>--}}
                {{--                    <ul class="flex flex-col p-2 my-2 space-y-1">--}}
                {{--                        <li>--}}
                {{--                            <a href="#"--}}
                {{--                               class="block px-2 py-1 transition rounded-md hover:bg-gray-100">Link</a>--}}
                {{--                        </li>--}}
                {{--                        <li>--}}
                {{--                            <a href="#"--}}
                {{--                               class="block px-2 py-1 transition rounded-md hover:bg-gray-100">Another--}}
                {{--                                Link</a>--}}
                {{--                        </li>--}}
                {{--                    </ul>--}}
                {{--                    <div--}}
                {{--                        class="flex items-center justify-center p-4 text-blue-700 underline border-t">--}}
                {{--                        <a href="#">See All</a>--}}
                {{--                    </div>--}}
                {{--                </x-tailwind-navbar.option-btn>--}}
            </div>

            <livewire:agent.navbar.show-notification></livewire:agent.navbar.show-notification>

            <div class="relative" x-data="{ isOpen: false }">
                <button @click="isOpen = !isOpen"
                        class="p-1 bg-white border rounded-full focus:outline-none focus:ring">
                    <img
                            class="object-cover w-10 h-10 rounded-full"
                            src="{{ auth()->user()->photo_url??url('images/profile.png') }}"
                    />
                </button>
                <!-- green dot -->
                <div class="absolute left-0 p-1 bg-green-400 rounded-full bottom-3 animate-ping"></div>
                <div class="absolute left-0 p-1 bg-green-400 border border-white rounded-full bottom-3"></div>

                <!-- Dropdown card -->
                <div
                        @click.away="isOpen = false"
                        x-show.transition.opacity="isOpen"
                        class="absolute mt-2 z-40 left-0 bg-white border rounded-md shadow-md min-w-max"
                >
                    <div class="flex flex-col p-2 px-4 text-center space-y-1 font-medium border-b">
                        <span class="text-gray-800">{{ auth()->user()->name }}</span>
                        <span class="text-xs text-gray-400">{{ auth()->user()->mobile }}</span>
                    </div>

                    <div class="flex items-center p-2">
                        <a href="{{ route('nAgent.profile') }}"
                           class="block w-full text-right px-2 py-1 transition rounded-md">
                            پروفایل
                        </a>
                    </div>

                    <div class="flex items-center p-2 text-blue-700 border-t">
                        <a href="{{ url('logout') }}"
                           class="block w-full text-right text-red-500 px-2 py-1 transition rounded-md hover:bg-red-100">خروج</a>
                    </div>
                </div>
            </div>


        </div>
    </div>
</header>
