<aside
        x-transition:enter="transition transform duration-300"
        x-transition:enter-start="-translate-x-full opacity-30  ease-in"
        x-transition:enter-end="translate-x-0 opacity-100 ease-out"
        x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0 opacity-100 ease-out"
        x-transition:leave-end="-translate-x-full opacity-0 ease-in"
        style="background-color: #ebedef;
        z-index: 9999;


            "
        class="fixed box-shadow inset-y-0 z-10 w-64 max-h-screen overflow-hidden transition-all transform lg:z-auto lg:static"
        :class="{'translate-x-full lg:translate-x-0 lg:w-32': !isSidebarOpen, 'lg:w-1/4':isSidebarOpen}"
>
    <div
            class="inset-y-0 bg-white w-auto box-shadow h-full flex flex-col flex-shrink-0 overflow-auto">

        <!-- sidebar header -->
        @include('layouts.global.sidebar-header')

        <!-- Sidebar links -->
        <nav class="flex-1 ">
            <ul class="">
                @include('layouts.global.sidebar-toggle')

                <li class="flex flex-wrap justify-center items-center px-2 py-1 my-2">
                    <div class="" :class="{'inline': !isSidebarOpen, 'flex justify-center w-full': isSidebarOpen}">
                        <img src="{{ auth()->user()->photo_url??url('images/profile.png') }}" class="rounded-full shadow-lg"
                             :class="{'w-8 h-8 border border-gray-500': !isSidebarOpen, 'w-24 h-24 border-2 border-gray-500 mb-2': isSidebarOpen}"/>
                    </div>
                    <div class="pr-2  text-xs text-center" :class="{ 'lg:hidden': !isSidebarOpen }">
                        <span class="font-bold text-sm">
                            {{ auth()->user()->name }}
                        </span>
                        <br>
                        <span class="text-sm text-gray-500">
                        کشاورز
                    </span>
                        <br>
                        <span class="text-xs text-gray-500">
                        کیف پول
                        :

                            @php($piece = \App\Models\Piece::query()->find(\Kavoshgaran\Session\SessionManager::getPieceId()))
                            {{number_format(round($piece->area/10000,2)*100000000)}}
{{--                        {{ auth()->user()->budget }}--}}
                        (تومان)
                    </span>
                    </div>
                </li>

                <x-sidebar-item route="switch" name="تغییر پنل">
                    <x-icons.view class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.profile" name="پروفایل">
                    <x-icons.user class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.dashboard" name="داشبورد">
                    <x-icons.home class="w-6 h-6"/>
                </x-sidebar-item>

                {{--
                                <x-sidebar-item route="nOwner.old-dashboard" name="داشبورد قدیم">
                                    <x-icons.home class="w-6 h-6"/>
                                </x-sidebar-item>
                --}}

                <x-sidebar-item route="nOwner.maps" name="نقشه">
                    <x-icons.map class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.nafaghe" name="نفقه">
                    <x-icons.money class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.notes" name="تقویم باغبانی">
                    <x-icons.note class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.report" name="گزارش ها">
                    <x-icons.report class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.chart-gdd" name="نمودار gdd">
                    <x-icons.report class="w-6 h-6"/>
                </x-sidebar-item>
                <hr>
                <li class="block pb-2 ">
                    <div class="text-gray-800 font-medium px-4 py-2  space-x-2">

                        <div class="relative"
                             x-data="{ openSort: {{(request()->routeIs('nOwner.alert-sarmazadegi')||request()->routeIs('nOwner.export')||request()->routeIs('nOwner.alert-cold-demand')? 'true' : 'false')}} }">
                            <button @click="openSort = !openSort">
                                <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"><path d="M2 12h4m11 0h5M3 20.01l.01-.011M6 16.01l.01-.011M9 20.01l.01-.011M12 16.01l.01-.011M15 20.01l.01-.011M18 16.01l.01-.011M21 20.01l.01-.011M9 13s.9-3.741 3-6"/><path d="m16.186 2.241l.374 3.89c.243 2.523-1.649 4.77-4.172 5.012c-2.475.238-4.718-1.571-4.956-4.047a4.503 4.503 0 0 1 4.05-4.914l4.147-.4a.51.51 0 0 1 .557.46"/></g></svg>
                                <span class="">رطوبت خاک</span>
                                <svg fill="currentColor" viewBox="0 0 20 20"
                                     :class="{'rotate-180': openSort, 'rotate-0': !openSort}"
                                     class="w-4 h-4  transition-transform duration-200 transform inline-block">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </button>
                            <div @click="openSort = true" x-show="openSort"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95">
                                <div class="w-full">


                                    <x-sidebar-item-under route="nOwner.export" name="گزارشات">
                                        <svg  class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 36 36"><path fill="currentColor" d="M17 22a1 1 0 0 1 1-1h8V6a2 2 0 0 0-2-2H10.87L4 10.86V30a2 2 0 0 0 2 2h18a2 2 0 0 0 2-2v-7h-8a1 1 0 0 1-1-1m-5-10H6v-.32L11.69 6H12Z" class="clr-i-solid clr-i-solid-path-1"/><path fill="currentColor" d="M29.32 16.35a1 1 0 0 0-1.41 1.41L31.16 21H26v2h5.19l-3.28 3.28a1 1 0 1 0 1.41 1.41L35 22Z" class="clr-i-solid clr-i-solid-path-2"/><path fill="none" d="M0 0h36v36H0z"/></svg>
                                    </x-sidebar-item-under>



                                    <x-sidebar-item-under route="nOwner.alert-cold-demand" name="هشدار رطوبت خاک">
                                        <svg  class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path stroke-dasharray="60" stroke-dashoffset="60" d="M12 3L21 20H3L12 3Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.5s" values="60;0"/></path><path stroke-dasharray="6" stroke-dashoffset="6" d="M12 10V14"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s" dur="0.2s" values="6;0"/></path></g><circle cx="12" cy="17" r="1" fill="currentColor" fill-opacity="0"><animate fill="freeze" attributeName="fill-opacity" begin="0.8s" dur="0.4s" values="0;1"/></circle></svg>
                                    </x-sidebar-item-under>



                                    <x-sidebar-item-under route="nOwner.alert-sarmazadegi" name="هشدار سرمازدگی">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"><path stroke-dasharray="60" stroke-dashoffset="60" d="M12 3C16.9706 3 21 7.02944 21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3Z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.5s" values="60;0"/></path><path stroke-dasharray="8" stroke-dashoffset="8" d="M12 7V13"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.6s" dur="0.2s" values="8;0"/><animate attributeName="stroke-width" begin="1s" dur="3s" keyTimes="0;0.1;0.2;0.3;1" repeatCount="indefinite" values="2;3;3;2;2"/></path></g><circle cx="12" cy="17" r="1" fill="currentColor" fill-opacity="0"><animate fill="freeze" attributeName="fill-opacity" begin="0.8s" dur="0.4s" values="0;1"/><animate attributeName="r" begin="1.3s" dur="3s" keyTimes="0;0.1;0.2;0.3;1" repeatCount="indefinite" values="1;2;2;1;1"/></circle></svg>
                                    </x-sidebar-item-under>



                                </div>
                            </div>
                        </div>

                    </div>
                </li>

                <x-sidebar-item route="nOwner.weather-piece" name="هواشناسی باغ ها">
                    <x-icons.weather icon="cloudy" class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.water-level" name="دستگاه سطح آب">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
                        <path fill="currentColor" d="M0 7c0 1.625 1.832 3 4 3c1.188 0 2.262-.418 3-1.059C7.738 9.582 8.813 10 10 10s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059c2.168 0 4-1.375 4-3h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1H6c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1zm0 8c0 1.625 1.832 3 4 3c1.188 0 2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059c2.168 0 4-1.375 4-3h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1H6c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1zm0 8c0 1.625 1.832 3 4 3c1.188 0 2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059c2.168 0 4-1.375 4-3h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1H6c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1z" />
                    </svg>
                </x-sidebar-item>
                <x-sidebar-item route="nOwner.tracker" name="دستگاه ردیاب">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><path fill="currentColor" d="M15 6a2 2 0 0 0-1.01 3.727L10.467 15H10v-1.501c0-.28-.22-.499-.5-.499s-.5.22-.5.499V15H5c-1.076 0-2.068.528-2.772 1.237C1.523 16.947 1 17.945 1 19.03v5.974A3.003 3.003 0 0 0 3.998 28h.354a3.5 3.5 0 0 0 6.336 0h9.56A5.5 5.5 0 0 0 29 21.347v-2.911q.001-.226-.025-.436h.536a.5.5 0 1 0 0-1h-.814a3.5 3.5 0 0 0-.832-1.141a3.7 3.7 0 0 0-.864-.592V8a2 2 0 0 0-2-2zm12 12.436v1.174A5.5 5.5 0 0 0 19.204 26h-6.192v-.473l-.002-.002v-.015a4.5 4.5 0 0 0-4.5-4.5H6.02a.5.5 0 0 0 0 1h2.49a3.5 3.5 0 0 1 3.5 3.456l-.006.007V26h-1.02a3.5 3.5 0 0 0-6.927 0h-.059C3.451 26 3 25.55 3 25.004V24h.507c.276 0 .493-.23.493-.5c0-.28-.217-.5-.493-.5H3v-1h.507c.276 0 .493-.23.493-.5c0-.28-.217-.5-.493-.5H3v-1h.507c.276 0 .493-.22.493-.5s-.217-.5-.493-.5H3q.002-.07.01-.14c.05-.402.27-.844.637-1.214C4.068 17.222 4.576 17 5 17h18.99A6.99 6.99 0 0 0 17 24a.5.5 0 0 0 1 0c0-3.315 2.677-6 5.99-6h2.943q.066.207.067.436m-.003 5.93L27 24.5a2.5 2.5 0 1 1-.003-.133M8.915 26q.084.236.085.5a1.5 1.5 0 1 1-.085-.5m3.288-10l4.68-7H17v7zM18 16V9h6v7z"/></svg>

                </x-sidebar-item>

{{--                <x-sidebar-item route="nOwner.show-chart-water-level" name="نمودار دستگاه سطح آب">--}}
{{--                    <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 14 14">--}}
{{--                        <path d="M0 0h14v14H0z" fill="none" />--}}
{{--                        <g fill="none" stroke="#4147d5" stroke-linecap="round" stroke-linejoin="round">--}}
{{--                            <path d="M.5.5v13h13" />--}}
{{--                            <path d="M3.5 6.5L6 9l4-6l3.5 2.5" />--}}
{{--                        </g>--}}
{{--                    </svg>--}}
{{--                </x-sidebar-item>--}}

                <x-sidebar-item route="nOwner.manage-gardening" name="مدیریت آبیاری">
                    <x-icons.water class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.water-management" name="مدیریت مصرف آب">
                    <x-icons.water class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.division_ab" name="تخصیص حق آبه">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg"
                         aria-hidden="true" role="img" width="1em" height="1em" preserveAspectRatio="xMidYMid meet"
                         viewBox="0 0 24 24">
                        <path d="M12 3.25S6 10 6 14c0 3.32 2.69 6 6 6a6 6 0 0 0 6-6c0-4-6-10.75-6-10.75m2.47 6.72l1.06 1.06l-6 6l-1.06-1.06M9.75 10A1.25 1.25 0 0 1 11 11.25a1.25 1.25 0 0 1-1.25 1.25a1.25 1.25 0 0 1-1.25-1.25A1.25 1.25 0 0 1 9.75 10m4.5 4.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 14.25 17A1.25 1.25 0 0 1 13 15.75a1.25 1.25 0 0 1 1.25-1.25z"
                              fill="currentColor"/>
                    </svg>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.water-transactions" name="معاملات آب">
                    <x-icons.water-transactions class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.calendar-water" name="تقویم آبیاری">
                    <x-icons.calendar class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.advices" name="توصیه ها">
                    <x-icons.advice class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.specialist-drop" name="پیش بینی تخصصی آفات">
                    <x-icons.drop class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.online-learnings" name="آموزش مجازی">
                    <x-icons.learn class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.requests" name="درخواست ها">
                    <x-icons.request class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.alert-device" name="تلفن گویا">
                    <x-icons.alert class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.config-device" name="تنظیمات تلفن گویا">
                    <x-icons.setting class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.logcall" name="گزارش تماس">
                    <x-icons.phone class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.logsms" name="گزارش پیامک">
                    <x-icons.sms class="w-6 h-6"/>
                </x-sidebar-item>
                <x-sidebar-item route="nOwner.electrical-events" name="گزارش عملکرد برق">
                    <x-icons.electrical class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.pump-events" name="گزارش عملکرد پمپ">
                    <x-icons.pump class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.conversations" name="گفت و گو">
                    <x-icons.user class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nOwner.id-card" name="کارت شناسایی">
                    <x-icons.id-card class="w-6 h-6"/>
                </x-sidebar-item>

                <br>
                <br>
                <br>
                <br>

                {{--            @permission('agricul-view-holes')--}}
                {{--                <x-sidebar-item route="nAgricul.holes" name="چاه ها">--}}
                {{--                    <x-icons.hole class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--            @endpermission--}}


                <li class="h-12"></li>
            </ul>
        </nav>

        @include('layouts.global.sidebar-footer')

    </div>
</aside>
