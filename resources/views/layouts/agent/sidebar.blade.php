
<aside
        x-transition:enter="transition transform duration-300"
        x-transition:enter-start="-translate-x-full opacity-30  ease-in"
        x-transition:enter-end="translate-x-0 opacity-100 ease-out"
        x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0 opacity-100 ease-out"
        x-transition:leave-end="-translate-x-full opacity-0 ease-in"
        style="background-color: #ebedef;"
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
                    <div class="pr-2 text-center" :class="{ 'lg:hidden': !isSidebarOpen }">
                        <span class="text-sm font-bold">
                            {{ auth()->user()->name }}
                        </span>
                        <br>
                        <span class="text-sm text-gray-500">
                        متصدی
{{--
                        |
                        {{ auth()->user()->budget }}
                        (ریال)
--}}
                    </span>
                    </div>
                </li>

                <x-sidebar-item route="switch" name="تغییر پنل">
                    <x-icons.view class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nAgent.profile" name="پروفایل">
                    <x-icons.user class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nAgent.dashboard" name="داشبورد">
                    <x-icons.home class="w-6 h-6"/>
                </x-sidebar-item>

                {{--            <x-sidebar-item route="nAgent.old-dashboard" name="داشبورد قدیم">--}}
                {{--                <x-icons.home class="w-6 h-6"/>--}}
                {{--            </x-sidebar-item>--}}

                @permission('agent-view-holes')
                <x-sidebar-item route="nAgent.holes" name="چاه ها">
                    <x-icons.hole class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agent-management-hole')
                <x-sidebar-item route="nAgent.management-hole" name="مدیریت کنترل پمپ">
                    <x-icons.management-hole class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission


                @permission('agent-view-owners')
                <x-sidebar-item route="nAgent.owners" name="کشاورزان">
                    <x-icons.farmer class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission
                @can('agent-farmers-water-turn')
                    <x-sidebar-item route="nAgent.farmers-water-turn" name="مدارآبیاری کشاورزان">
                        <x-icons.water class="w-6 h-6"/>
                    </x-sidebar-item>
                @endcan
                @permission('agent-view-owners')
                <x-sidebar-item route="nAgent.chart-water-owners" name="نمودار آبیاری کشاورزان">
                    <x-icons.Irrigationchart class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission


                @permission('agent-view-pieces')
                <x-sidebar-item route="nAgent.pieces" name="قطعات">
                    <x-icons.piece class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agent-view-nafaghe')
                <x-sidebar-item route="nAgent.nafaghe" name="نفقه">
                    <x-icons.money class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission


                @permission('agent-view-advices')
                <x-sidebar-item route="nAgent.advices" name="توصیه ها">
                    <x-icons.advice class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission
                @permission('agent-view-online-learnings')
                <x-sidebar-item route="nAgent.online-learnings" name="آموزش مجازی">
                    <x-icons.learn class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission



                @permission('agent-view-devices')
                <x-sidebar-item route="nAgent.devices" name="دستگاه ها">
                    <x-icons.device class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agent-water-transactions')
                <x-sidebar-item route="nAgent.water-transactions" name="معاملات آب">
                    <x-icons.water-transactions class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agent-view-alarm-holes')
                <x-sidebar-item route="nAgent.alarm-holes" name="دزدگیر">
                    <x-icons.alarm class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission
                @permission('agent-view-device-alerts')
                <x-sidebar-item route="nAgent.device-alerts" name="هشدار های ورود">
                    <x-icons.alert class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission


                @permission('agent-pump-events')
                <x-sidebar-item route="nAgent.pump-events" name="گزارش های پمپ">
                    <x-icons.pump class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission


{{--                @permission('agent-electrical-events')--}}
{{--                <x-sidebar-item route="nAgent.electrical-events" name="گزارش های برق">--}}
{{--                    <x-icons.electrical class="w-6 h-6"/>--}}
{{--                </x-sidebar-item>--}}
{{--                @endpermission--}}

                @permission('agent-electrical-ticket')
                <x-sidebar-item route="nAgent.electrical-ticket" name="قبض برق">
                    <x-icons.electricalticket class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agent-view-conversations')
                <x-sidebar-item route="nAgent.conversations" name="گفت و گو">
                    <x-icons.user class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission


                <x-sidebar-item route="nAgent.id-card" name="کارت شناسایی">
                    <x-icons.id-card class="w-6 h-6"/>
                </x-sidebar-item>

                <li class="h-12"></li>
            </ul>
        </nav>

        @include('layouts.global.sidebar-footer')

    </div>
</aside>
