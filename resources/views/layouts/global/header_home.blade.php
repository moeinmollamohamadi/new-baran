<div class="w-full bg-blue-900 text-gray-700  text-white " style="direction: rtl;">
    <div x-data="{ open: false }"
         class="flex bg-blue-900 flex-col max-w-screen-xl  md:items-center md:justify-center md:flex-row ">
        <div class=" flex flex-row items-center justify-between">
            <button @click="open = !open"
                    class="md:hidden text-white  rounded-lg focus:outline-none focus:shadow-outline">
                <svg fill="currentColor" viewBox="0 0 20 20" class="w-6 h-6">
                    <path x-show="!open" fill-rule="evenodd"
                          d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM9 15a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1z"
                          clip-rule="evenodd"></path>
                    <path x-show="open" fill-rule="evenodd"
                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                          clip-rule="evenodd"></path>
                </svg>
            </button>
            <a href="http://www.kavoshgaran.org/"
               class="text-lg font-semibold tracking-widest text-gray-900 uppercase rounded-lg dark-mode:text-white focus:outline-none focus:shadow-outline">
                <div class=" flex-shrink-0 flex items-center">
                    <img class="text-white block h-10 w-auto " src="{{url('img/logoinfo.png')}}" alt="کاوشگران آب">
                </div>
            </a>

        </div>
        <nav :class="{'flex': open, 'hidden': !open}"
             class="lg:relative absolute bg-blue-900 right-0 w-full lg:mt-2  origin-top-right flex-col flex-grow py-3 hidden md:flex md:justify-start text-center md:flex-row"
             style="direction: rtl;z-index: 99999;">
            {{--
                            <a class="pl-6 pr-12 py-2 mt-2 text-sm font-semibold bg-transparent rounded-lg dark-mode:bg-transparent dark-mode:hover:bg-gray-600 dark-mode:focus:bg-gray-600 dark-mode:focus:text-white dark-mode:hover:text-white dark-mode:text-gray-200 md:mt-0 md:ml-4 hover:text-white focus:text-white hover:bg-gray-200 focus:bg-gray-200 focus:outline-none focus:shadow-outline" href="http://kavoshgaran.org/cdn/latest.apk">وب اپلیکیشن</a>
            --}}
            <div class=" flex flex-row items-center justify-between">
                <button @click="open = !open"
                        class="md:hidden text-white rounded-lg focus:outline-none focus:shadow-outline">
                    <svg fill="currentColor" viewBox="0 0 20 20" class="w-6 h-6">
                        <path x-show="!open" fill-rule="evenodd"
                              d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM9 15a1 1 0 011-1h6a1 1 0 110 2h-6a1 1 0 01-1-1z"
                              clip-rule="evenodd"></path>
                        <path x-show="open" fill-rule="evenodd"
                              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>

            <a class="px-6 py-2  text-sm font-semibold bg-transparent rounded-lg  text-white  md:mt-0 md:ml-4  "
               href="http://shop.kavoshgaran.org/">خرید ایستگاه</a>
            <a class="px-6 py-2  text-sm font-semibold bg-transparent rounded-lg  text-white  md:mt-0 md:ml-4  "
               href="{{ route('register.agriculture') }}">ثبت نام کارشناس</a>
            <div @click.away="open = false" class="relative" x-data="{ open: false }" style="z-index: 999;">
                <button @click="open = !open"
                        class="justify-center flex flex-row items-center w-full px-4 py-2  text-sm font-semibold text-center bg-transparent rounded-lg dark-mode:bg-transparent dark-mode:focus:text-white  md:w-auto md:inline md:mt-0 md:ml-4 text-white ">
                    <span>آموزش</span>
                    <svg fill="currentColor" viewBox="0 0 20 20" :class="{'rotate-180': open, 'rotate-0': !open}"
                         class="inline w-4 h-4 mt-1 ml-1 transition-transform duration-200 transform md:-mt-1">
                        <path fill-rule="evenodd"
                              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                              clip-rule="evenodd"></path>
                    </svg>
                </button>
                <div x-show="open" x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 w-full mt-2 origin-top-right rounded-md shadow-lg md:w-48">
                    <div class="px-2 py-2  bg-blue-900  rounded-md shadow dark-mode:bg-blue-900">
                        <a class="text-white  block px-4 py-2 mt-2 text-sm font-semibold bg-transparent rounded-lg dark-mode:bg-transparent dark-mode:hover:bg-gray-600 dark-mode:focus:bg-gray-600 dark-mode:focus:text-white dark-mode:hover:text-white dark-mode:text-gray-200 md:mt-0  hover:text-white focus:text-white focus:outline-none focus:shadow-outline"
                           href="#">آموزش کارشناس</a>
                        <a class="text-white block px-4 py-2 mt-2 text-sm font-semibold bg-transparent rounded-lg dark-mode:bg-transparent dark-mode:hover:bg-gray-600 dark-mode:focus:bg-gray-600 dark-mode:focus:text-white dark-mode:hover:text-white dark-mode:text-gray-200 md:mt-0  hover:text-white focus:text-white focus:outline-none focus:shadow-outline"
                           href="#">آموزش هواکاو</a>
                        <a class="text-white block px-4 py-2 mt-2 text-sm font-semibold bg-transparent rounded-lg dark-mode:bg-transparent dark-mode:hover:bg-gray-600 dark-mode:focus:bg-gray-600 dark-mode:focus:text-white dark-mode:hover:text-white dark-mode:text-gray-200 md:mt-0 hover:text-white  focus:text-white focus:outline-none focus:shadow-outline"
                           href="#">آموزش متصدی</a>
                    </div>
                </div>
            </div>
            <a href="{{url(route('questions'))}}"
               class="px-6 py-2  text-sm font-semibold bg-transparent rounded-lg  text-white  md:mt-0 md:ml-4  ">سوالات
                متداول</a>

        </nav>
    </div>
</div>
