<aside
        x-transition:enter="transition transform duration-300"
        x-transition:enter-start="-translate-x-full opacity-30  ease-in"
        x-transition:enter-end="translate-x-0 opacity-100 ease-out"
        x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0 opacity-100 ease-out"
        x-transition:leave-end="-translate-x-full opacity-0 ease-in"
        style="background-color: #ebedef"
        class="fixed inset-y-0 z-10 border w-64 max-h-screen overflow-hidden transition-all transform lg:z-auto lg:static box-shadow"
        :class="{'translate-x-full lg:translate-x-0 lg:w-32': !isSidebarOpen, 'lg:w-1/4':isSidebarOpen}">
    <div
            class="inset-y-0   bg-white w-auto  h-full overflow-auto flex flex-col flex-shrink-0 box-shadow"
    >
        <!-- sidebar header -->
    @include('layouts.global.sidebar-header')

    <!-- Sidebar links -->
        <nav class="flex-1 overflow-y-auto">
            <ul class="overflow-y-auto">
                @include('layouts.global.sidebar-toggle')

                <li class="flex flex-wrap justify-center items-center px-2 py-1 mb-2">
                    <div class="" :class="{'inline': !isSidebarOpen, 'flex justify-center w-full': isSidebarOpen}">
                        <img src="{{ auth()->user()->photo_url??url('images/profile.png') }}" class="rounded-full"
                             :class="{'w-8 h-8 border border-gray-500': !isSidebarOpen, 'w-24 h-24 border-4 border-gray-500 mb-2': isSidebarOpen}"/>
                    </div>
                    <div class="pr-2 text-center" :class="{ 'lg:hidden': !isSidebarOpen }">
                        {{ auth()->user()->name }}
                        <br>
                        <span class="text-sm text-gray-500">
                        همکار
                    </span>
                    </div>
                </li>
                <x-sidebar-item route="switch" name="تغییر پنل">
                    <x-icons.view class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="company.profile" name="پروفایل">
                    <x-icons.user class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="company.dashboard" name="میز کار">
                    <x-icons.home class="w-6 h-6"/>
                </x-sidebar-item>

                <x-sidebar-item route="company.monitoring" name="مانیتورینگ ایستگاه ها">
                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" d="M4 21q-.425 0-.712-.288T3 20v-1q0-.425.288-.712T4 18t.713.288T5 19v1q0 .425-.288.713T4 21m4 0q-.425 0-.712-.288T7 20v-5.5q0-.425.288-.712T8 13.5t.713.288T9 14.5V20q0 .425-.288.713T8 21m4 0q-.425 0-.712-.288T11 20v-3.5q0-.425.288-.712T12 15.5t.713.288t.287.712V20q0 .425-.288.713T12 21m4 0q-.425 0-.712-.288T15 20v-5q0-.425.288-.712T16 14t.713.288T17 15v5q0 .425-.288.713T16 21m4 0q-.425 0-.712-.288T19 20v-9q0-.425.288-.712T20 10t.713.288T21 11v9q0 .425-.288.713T20 21m-6-9.025q-.4 0-.763-.15t-.662-.425L10 8.825l-5.3 5.3q-.3.3-.712.288t-.713-.313q-.275-.3-.262-.712T3.3 12.7l5.275-5.275q.3-.3.663-.437T10 6.85t.775.138t.65.437L14 10l5.3-5.3q.3-.3.713-.288t.712.313q.275.3.263.713t-.288.687L15.425 11.4q-.275.275-.65.425t-.775.15"/></svg>
                </x-sidebar-item>


                @permission('api-management-holes')
                <x-sidebar-item route="company.holes" name="ایستگاه ها">
                    <x-icons.hole class="w-6 h-6"/>
                </x-sidebar-item>
                @endpermission

                @permission('api-management-pump')
                <x-sidebar-item route="company.holes-status" name="وضعیت پمپ">
                    <svg  class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M14.275 9.296c0-1.242-1.02-2.25-2.275-2.25c-1.256 0-2.275 1.008-2.275 2.25c0 .936.58 1.737 1.403 2.077L5.934 24A12.061 12.061 0 0 1 12 22.349c2.085 0 4.17.55 6.066 1.65l-5.194-12.626a2.251 2.251 0 0 0 1.403-2.077zm1.187 12.01A13.44 13.44 0 0 0 12 20.849a13.44 13.44 0 0 0-3.463.457L12 13.389zM16.55 13.5a5.58 5.58 0 0 0-.723-7.535a5.732 5.732 0 0 0-7.654 0A5.58 5.58 0 0 0 7.45 13.5a6.167 6.167 0 0 1 .143-8.716c2.446-2.379 6.368-2.379 8.813 0a6.167 6.167 0 0 1 .144 8.716zm0 3c3.047-1.988 4.416-5.716 3.366-9.174C18.867 3.867 15.65 1.5 12 1.5c-3.65 0-6.869 2.367-7.917 5.826c-1.049 3.458.32 7.186 3.367 9.174c-3.481-2.029-5.16-6.111-4.096-9.968C4.417 2.675 7.96 0 12 0c4.042 0 7.583 2.675 8.646 6.532c1.063 3.857-.615 7.94-4.096 9.968z"/></svg>
                </x-sidebar-item>
                @endpermission

                @permission('api-view-device-water-level')
                <x-sidebar-item route="company.water-level" name="دستگاه سطح آب">

                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32">
                            <path fill="currentColor" d="M0 7c0 1.625 1.832 3 4 3c1.188 0 2.262-.418 3-1.059C7.738 9.582 8.813 10 10 10s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059c2.168 0 4-1.375 4-3h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1H6c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1zm0 8c0 1.625 1.832 3 4 3c1.188 0 2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059c2.168 0 4-1.375 4-3h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1H6c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1zm0 8c0 1.625 1.832 3 4 3c1.188 0 2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059s2.262-.418 3-1.059c.738.641 1.813 1.059 3 1.059c2.168 0 4-1.375 4-3h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.758 1-2 1c-1.223 0-2-.703-2-1h-2c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1H6c0 .305-.754 1-2 1c-1.223 0-2-.703-2-1z" />
                        </svg>

                </x-sidebar-item>
                @endpermission

                @permission('api-management-holes')
                <x-sidebar-item route="company.pieces-bime" name="استعلام بیمه">

                    <svg class="w-6 h-6"   xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"><g fill="currentColor"><path d="M24 23H10v-2h14zm-14-4h14v-2H10zm14 8H10v-2h14zm-14 4h14v-2H10zm18-3.56a2 2 0 0 1 2.392-1.962l2.216.444a2 2 0 0 0 .784 0l2.216-.444A2 2 0 0 1 38 27.44V32H28zM33 24a4 4 0 1 0 0-8a4 4 0 0 0 0 8"/><path fill-rule="evenodd" d="M7 10a3 3 0 0 0-3 3v22a3 3 0 0 0 3 3h34a3 3 0 0 0 3-3V13a3 3 0 0 0-3-3zm34 2H7a1 1 0 0 0-1 1v22a1 1 0 0 0 1 1h34a1 1 0 0 0 1-1V13a1 1 0 0 0-1-1" clip-rule="evenodd"/></g></svg>

                </x-sidebar-item>
                @endpermission

                <li class="h-12"></li>
            </ul>
        </nav>

        @include('layouts.global.sidebar-footer')

    </div>
</aside>
