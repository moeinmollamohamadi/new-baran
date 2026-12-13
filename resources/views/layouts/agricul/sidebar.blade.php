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
            class="inset-y-0 bg-white w-auto  h-full flex flex-col flex-shrink-0 overflow-auto box-shadow"
    >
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
                        <p class="font-bold text-sm">
                            {{ auth()->user()->name }}
                        </p>

                        <span class="text-sm text-gray-500">
                        کارشناس
                        |
                        {{number_format( auth()->user()->budget )}}
                        (ریال)
                    </span>
                    </div>
                </li>

                <x-sidebar-item route="switch" name="تغییر پنل">
                    <x-icons.view class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nAgricul.profile" name="پروفایل">
                    <x-icons.user class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nAgricul.dashboard" name="داشبورد">
                    <x-icons.home class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="nAgricul.map-agricul" name="نقشه باغات">
                    <x-icons.map class="w-6 h-6"/>

                </x-sidebar-item>

                <x-sidebar-item route="nAgricul.finance" name="امور مالی">
                    <x-icons.money class="w-6 h-6"/>
                </x-sidebar-item>

                @permission('agricul-view-conversations')
                <x-sidebar-item route="nAgricul.conversations" name="گفت وگو">
                    <x-icons.conversation class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agricul-view-holes')
                <x-sidebar-item route="nAgricul.holes" name="ایستگاه ها">
                    <x-icons.hole class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agricul-view-drops')
                <x-sidebar-item route="nAgricul.drops" name="آفت ها">
                    <x-icons.drop class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agricul-view-requests')
                <x-sidebar-item route="nAgricul.requests" name="درخواست ها">
                    <x-icons.request class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('agricul-view-TextualContent')
                <x-sidebar-item route="nAgricul.textual-content" name="محتوامتنی">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path fill="currentColor" fill-opacity="0" stroke-dasharray="62" stroke-dashoffset="62" d="M20 6V5C20 4.45 19.55 4 19 4H5C4.45 4 4 4.45 4 5V19C4 19.55 4.45 20 5 20H19C19.55 20 20 19.55 20 19z"><animate fill="freeze" attributeName="stroke-dashoffset" dur="0.6s" values="62;124"/><animate fill="freeze" attributeName="fill-opacity" begin="1.3s" dur="0.15s" values="0;0.3"/></path><g stroke-dasharray="10" stroke-dashoffset="10"><path d="M8 8h8"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.7s" dur="0.2s" values="10;0"/></path><path d="M8 12h8"><animate fill="freeze" attributeName="stroke-dashoffset" begin="0.9s" dur="0.2s" values="10;0"/></path></g><path stroke-dasharray="7" stroke-dashoffset="7" d="M8 16h5"><animate fill="freeze" attributeName="stroke-dashoffset" begin="1.1s" dur="0.2s" values="7;0"/></path></g></svg>
                </x-sidebar-item>
                @endpermission

                {{--            @permission('agricul-view-owners')--}}
                {{--            <x-sidebar-item route="nAgricul.owners" name="کشاورزان">--}}
                {{--                <x-icons.farmer class="w-6 h-6"/>--}}
                {{--            </x-sidebar-item>--}}
                {{--            @endpermission--}}

                @permission('agricul-view-pieces')
                <x-sidebar-item route="nAgricul.pieces" name="باغ ها">
                    <x-icons.piece class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission
                @permission('agricul-view-advices')
                <x-sidebar-item route="nAgricul.advices" name="توصیه ها">
                    <x-icons.advice class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission
                @permission('agricul-view-online-learnings')
                <x-sidebar-item route="nAgricul.online-learnings" name="آموزش مجازی">
                    <x-icons.learn class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission
                @permission('agricul-view-public-forecasts')
                <x-sidebar-item route="nAgricul.public-forecasts" name="پیش بینی های عمومی">
                    <x-icons.public-forecast class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission
                @permission('agricul-view-technical-forecasts')
                <x-sidebar-item route="nAgricul.technical-forecasts" name="پیش بینی های تخصصی">
                    <x-icons.technical-forecast class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                <x-sidebar-item route="nAgricul.id-card" name="کارت شناسایی">
                    <x-icons.id-card class="w-6 h-6"/>
                </x-sidebar-item>

                <li class="h-12"></li>
            </ul>
        </nav>

        @include('layouts.global.sidebar-footer')

    </div>
</aside>
