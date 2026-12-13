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

            <livewire:agricul.navbar.show-notification></livewire:agricul.navbar.show-notification>

            <x-tailwind-navbar.avatar-btn>

                <div class="flex items-center p-2">
                    <a href="{{ route('nAgricul.profile') }}"
                       class="block w-full text-right px-2 py-1 transition rounded-md">
                        پروفایل
                    </a>
                </div>

            </x-tailwind-navbar.avatar-btn>
        </div>
    </div>
</header>
