<aside
        x-transition:enter="transition transform duration-300"
        x-transition:enter-start="-translate-x-full opacity-30  ease-in"
        x-transition:enter-end="translate-x-0 opacity-100 ease-out"
        x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0 opacity-100 ease-out"
        x-transition:leave-end="-translate-x-full opacity-0 ease-in"
        style="background-color: #ebedef;"


        class="fixed  box-shadow inset-y-0 z-10 w-64 max-h-screen overflow-hidden transition-all transform lg:z-auto lg:static"
        :class="{'translate-x-full lg:translate-x-0 lg:w-1/4': !isSidebarOpen, 'lg:w-1/4':isSidebarOpen}"
>
    <div
            class="inset-y-0  bg-white w-auto  h-full flex flex-col flex-shrink-0 overflow-auto box-shadow"
    >
        <!-- sidebar header -->
        @include('layouts.global.sidebar-header')

        <!-- Sidebar links -->
        <nav class="flex-1">
            <ul class="p-4 lg:p-2 ">

                <div class="lg:hidden block">
                    @include('layouts.global.sidebar-toggle')
                </div>


                <li class="flex flex-wrap justify-center items-center px-2 py-1 my-2">
                    <div class="flex justify-center w-full">
                        <img src="{{ auth()->user()->photo_url??url('images/profile.png') }}"
                             class="rounded-full w-24 h-24 border-2 border-gray-500 mb-2"/>
                    </div>
                    <div class="pr-2 text-center">
                        {{ auth()->user()->name }}
                        <br>
                        <span class="text-sm text-gray-500">
                        مدیر
                        |
                        {{number_format(auth()->user()->budget )}}
                        (ریال)
                    </span>
                    </div>
                </li>

                <hr>


                <li class="block pb-2 hover:bg-gray-100  @if(request()->routeIs('switch'))  bg-gray-100 @endif">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <a href="{{url(route('switch'))}}">
                            <x-icons.view class="w-6 h-6 inline"/>
                            <span>تغییر پنل</span>
                        </a>

                    </div>
                </li>
                <hr>

                <li class="block pb-2 hover:bg-gray-100 @if(request()->routeIs('nAdmin.profile'))  bg-gray-100 @endif">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <a href="{{url(route('nAdmin.profile'))}}">
                            <x-icons.user class="w-6 h-6 inline"/>
                            <span>پروفایل</span>
                        </a>

                    </div>
                </li>
                <hr>


                <li class="block pb-2 hover:bg-gray-100 @if(request()->routeIs('nAdmin.dashboard'))  bg-gray-100 @endif">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <a href="{{url(route('nAdmin.dashboard'))}}">
                            <x-icons.home class="w-6 h-6 inline"/>
                            <span class="">داشبورد</span>
                        </a>

                    </div>
                </li>
                <hr>


                <li class="block pb-2 ">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <div class="relative"
                             x-data="{ openSort: {{(request()->routeIs('nAdmin.members-havakav')||request()->routeIs('nAdmin.notes-owner')||request()->routeIs('nAdmin.notes-agent')||request()->routeIs('nAdmin.notes-agriculture')||request()->routeIs('nAdmin.edit-note-agriculture')||request()->routeIs('nAdmin.edit-note-owner')||request()->routeIs('nAdmin.edit-note-agent')||request()->routeIs('nAdmin.add-note-agent')||request()->routeIs('nAdmin.add-note-agriculture')||request()->routeIs('nAdmin.add-note-owner')||request()->routeIs('nAdmin.show-water-management-agent')||request()->routeIs('nAdmin.add-agent')||request()->routeIs('nAdmin.edit-agent')||request()->routeIs('nAdmin.show-cart-agent')||request()->routeIs('nAdmin.edit-request')||request()->routeIs('nAdmin.show-cart-agricul')||request()->routeIs('nAdmin.show-cart-agent')||request()->routeIs('nAdmin.show-cart-owner')||request()->routeIs('nAdmin.questions')||request()->routeIs('nAdmin.edit-question')||request()->routeIs('nAdmin.add-question')||request()->routeIs('nAdmin.add-agricul')||request()->routeIs('nAdmin.edit-agriculture-holes')||request()->routeIs('nAdmin.edit-agricul')||request()->routeIs('nAdmin.show-water-management-agent')||request()->routeIs('nAdmin.apis')||request()->routeIs('nAdmin.conversations')||request()->routeIs('nAdmin.add-conversation')||request()->routeIs('nAdmin.edit-conversation')||request()->routeIs('nAdmin.general-inform')||request()->routeIs('nAdmin.finance')||request()->routeIs('nAdmin.agents')||request()->routeIs('nAdmin.agricultures')||request()->routeIs('nAdmin.owners')||request()->routeIs('nAdmin.requests'))? 'true' : 'false'}} }">
                            <button @click="openSort = !openSort">
                                <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                          d="M21 8a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-1.062A8.001 8.001 0 0 1 12 23v-2a6 6 0 0 0 6-6V9A6 6 0 1 0 6 9v7H3a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h1.062a8.001 8.001 0 0 1 15.876 0H21zM7.76 15.785l1.06-1.696A5.972 5.972 0 0 0 12 15a5.972 5.972 0 0 0 3.18-.911l1.06 1.696A7.963 7.963 0 0 1 12 17a7.963 7.963 0 0 1-4.24-1.215z"/>
                                </svg>
                                <span>مدیریت مشتریان</span>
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

                                    @permission('admin-view-requests')
                                    <x-sidebar-item-under route="nAdmin.requests" name="درخواست ها">
                                        <x-icons.request class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-owners')
                                    <x-sidebar-item-under route="nAdmin.owners" name="کشاورزان">
                                        <x-icons.farmer class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-agricultures')
                                    <x-sidebar-item-under route="nAdmin.agricultures" name="کارشناسان">
                                        <x-icons.office-worker class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission
                                    @permission('admin-view-agents')
                                    <x-sidebar-item-under route="nAdmin.agents" name="متصدیان">
                                        <x-icons.worker class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-finance')
                                    <x-sidebar-item-under route="nAdmin.finance" name="امور مالی">
                                        <x-icons.money class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-members-havakav')
                                    <x-sidebar-item-under route="nAdmin.members-havakav" name="اطلاع رسانی اعضای هواکاو">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 20 20"><g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path d="M0 7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm18 0H2v11h16z"/><path d="M5.75 9.5a.75.75 0 0 1 .75-.75h7a.75.75 0 0 1 0 1.5h-7a.75.75 0 0 1-.75-.75m-1 3a.75.75 0 0 1 .75-.75h9a.75.75 0 0 1 0 1.5h-9a.75.75 0 0 1-.75-.75m1 3a.75.75 0 0 1 .75-.75h7a.75.75 0 0 1 0 1.5h-7a.75.75 0 0 1-.75-.75m5.664-12.672a2 2 0 0 0-2.828 0l-3.879 3.88a1 1 0 1 1-1.414-1.415l3.879-3.879a4 4 0 0 1 5.656 0l3.88 3.879a1 1 0 0 1-1.415 1.414z"/></g></svg>
                                    </x-sidebar-item-under>
                                    @endpermission


                                    @permission('admin-general-inform')
                                    <x-sidebar-item-under route="nAdmin.general-inform" name="اطلاع رسانی جامع">
                                        <x-icons.inform class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-conversations')
                                    <x-sidebar-item-under route="nAdmin.conversations" name="گفت و گو">
                                        <x-icons.conversation class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-apis')
                                    <x-sidebar-item-under route="nAdmin.apis" name="APIs">
                                        <x-icons.api class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-question')
                                    <x-sidebar-item-under route="nAdmin.questions" name="سوالات متداول">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="24"
                                             height="24" viewBox="0 0 24 24">
                                            <path fill="currentColor"
                                                  d="M13 3C9.23 3 6.19 5.95 6 9.66l-1.92 2.53c-.24.31 0 .81.42.81H6v3c0 1.11.89 2 2 2h1v3h7v-4.69c2.37-1.12 4-3.51 4-6.31c0-3.86-3.12-7-7-7m1 11h-2v-2h2v2m1.75-5.19c-.29.4-.66.69-1.11.93c-.25.16-.42.33-.51.52c-.09.18-.13.43-.13.74h-2c0-.5.11-.92.31-1.18c.19-.27.54-.57 1.05-.91c.26-.16.47-.36.61-.59c.16-.23.23-.5.23-.82c0-.3-.08-.56-.26-.75c-.18-.18-.44-.28-.75-.28a1 1 0 0 0-.66.23c-.18.16-.27.39-.28.69h-1.93l-.01-.03c-.01-.79.25-1.36.77-1.77c.54-.39 1.24-.59 2.11-.59c.93 0 1.66.23 2.19.68c.54.45.81 1.06.81 1.82c0 .5-.15.91-.44 1.31Z"/>
                                        </svg>
                                    </x-sidebar-item-under>
                                    @endpermission


                                </div>
                            </div>
                        </div>

                    </div>
                </li>
                <hr>

                <li class="block pb-2 ">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <div class="relative"
                             x-data="{ openSort: {{(request()->routeIs('nAdmin.add-user-gps')||request()->routeIs('nAdmin.support-gps')||request()->routeIs('nAdmin.devices-gps')||request()->routeIs('nAdmin.add-device-gps')||request()->routeIs('nAdmin.edit-device-gps')||request()->routeIs('nAdmin.export-device-water-level')||request()->routeIs('nAdmin.apis-device-water-level')||request()->routeIs('nAdmin.add-api-device-water-level')||request()->routeIs('nAdmin.owners-device-water-level')||request()->routeIs('nAdmin.add-owner-device-water-level')||request()->routeIs('nAdmin.edit-device-water-level')||request()->routeIs('nAdmin.add-device-water-level')||request()->routeIs('nAdmin.support-soil-moisture')||request()->routeIs('nAdmin.add-control-pump')||request()->routeIs('nAdmin.edit-control-pump')||request()->routeIs('nAdmin.devices-watering-systems')||request()->routeIs('nAdmin.devices-gps')||request()->routeIs('nAdmin.devices-water-level')||request()->routeIs('nAdmin.add-device-water-level')||request()->routeIs('nAdmin.edit-device-water-level')||request()->routeIs('nAdmin.devices-control-pump')||request()->routeIs('nAdmin.edit-soil-moisture')||request()->routeIs('nAdmin.add-soil-moisture')||request()->routeIs('nAdmin.devices-soil-moisture')||request()->routeIs('nAdmin.devices'))? 'true' : 'false'}} }">
                            <button @click="openSort = !openSort">
                                <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" width="2048" height="2048" viewBox="0 0 2048 2048"><path fill="currentColor" d="M960 1796q48 0 98-3q25 66 62 123q-40 4-80 6t-80 2q-134 0-262-22q-37-6-84-17t-96-29t-96-41t-84-55t-59-69t-23-87V452q0-45 19-80t51-66q34-34 81-60t103-45t115-33t119-21t114-11t102-4q72 0 159 8t175 27t167 54t133 85q31 29 50 66t20 80v572h-128V642q-60 37-131 62t-147 40t-152 21t-146 7q-69 0-145-6t-153-22t-147-40t-131-62v962q0 20 14 37t29 28q47 37 114 61t142 39t147 21t130 6m0-1536q-51 0-106 3t-112 12t-110 22t-101 33q-15 6-40 18t-49 29t-41 35t-17 40q0 8 3 15t8 14q22 32 63 57t92 43t108 30t113 19t104 11t85 3q35 0 84-3t105-10t112-20t109-30t91-42t64-58q5-7 8-14t3-15q0-21-17-40t-41-35t-49-28t-40-19q-47-19-101-32t-110-22t-111-12t-107-4m954 1279q6 30 6 61t-6 61l124 51l-49 119l-124-52q-35 51-86 86l52 124l-119 49l-51-124q-30 6-61 6t-61-6l-51 124l-119-49l52-124q-51-35-86-86l-124 52l-49-119l124-51q-6-30-6-61t6-61l-124-51l49-119l124 52q35-51 86-86l-52-124l119-49l51 124q30-6 61-6t61 6l51-124l119 49l-52 124q51 35 86 86l124-52l49 119zm-314 253q40 0 75-15t61-41t41-61t15-75q0-40-15-75t-41-61t-61-41t-75-15q-40 0-75 15t-61 41t-41 61t-15 75q0 40 15 75t41 61t61 41t75 15"/></svg>
{{--                                <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"--}}
{{--                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">--}}
{{--                                    <path fill="currentColor"--}}
{{--                                          d="M21 8a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-1.062A8.001 8.001 0 0 1 12 23v-2a6 6 0 0 0 6-6V9A6 6 0 1 0 6 9v7H3a2 2 0 0 1-2-2v-4a2 2 0 0 1 2-2h1.062a8.001 8.001 0 0 1 15.876 0H21zM7.76 15.785l1.06-1.696A5.972 5.972 0 0 0 12 15a5.972 5.972 0 0 0 3.18-.911l1.06 1.696A7.963 7.963 0 0 1 12 17a7.963 7.963 0 0 1-4.24-1.215z"/>--}}
{{--                                </svg>--}}
                                <span>مدیریت دستگاه</span>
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

                                    @permission('admin-view-devices')
                                    <x-sidebar-item-under route="nAdmin.devices" name="دیتالاگر">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M20 6.147a4.973 4.973 0 0 0-.65-.107a7.492 7.492 0 0 0-14-2A5.904 5.904 0 0 0 4 4.365A5.98 5.98 0 0 0 4 15.65v-2.204a3.976 3.976 0 0 1 0-6.901a3.93 3.93 0 0 1 1.56-.515l1.07-.11l.5-.95a5.487 5.487 0 0 1 10.26 1.46l.3 1.5l1.53.11a2.913 2.913 0 0 1 .78.171a2.963 2.963 0 0 1 0 5.604v2.084a4.972 4.972 0 0 0 0-9.752"/><path fill="currentColor" d="M12 11c-3.818 0-6 .758-6 2.167v8.666C6 23.242 9.087 24 12 24s6-.758 6-2.167v-8.666C18 11.758 15.818 11 12 11m0 1c2.711 0 4.91.81 4.91 1.708s-2.2 1.625-4.91 1.625s-4.91-.727-4.91-1.625S9.29 12 12 12m-4.91 7.924v-1.143a12.026 12.026 0 0 0 4.91.886a12.026 12.026 0 0 0 4.91-.886v1.179a12.588 12.588 0 0 1-4.91.79a12.776 12.776 0 0 1-4.91-.826"/></svg>
{{--                                        <x-icons.device class="w-5 h-5 inline"/>--}}
                                    </x-sidebar-item-under>
                                    @endpermission


                                    @permission('admin-view-devices-soil-moisture')
                                    <x-sidebar-item-under route="nAdmin.devices-soil-moisture" name="رطوبت خاک">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32"><path fill="currentColor" d="M24.5 28a5.385 5.385 0 0 1-5.5-5.249a5.384 5.384 0 0 1 .874-2.83l3.616-5.383a1.217 1.217 0 0 1 2.02 0l3.55 5.277a5.492 5.492 0 0 1 .94 2.936A5.385 5.385 0 0 1 24.5 28m0-11.38l-2.936 4.367A3.359 3.359 0 0 0 21 22.751a3.51 3.51 0 0 0 7 0a3.436 3.436 0 0 0-.63-1.867Z"/><circle cx="5" cy="13" r="1" fill="currentColor"/><circle cx="11" cy="19" r="1" fill="currentColor"/><circle cx="15" cy="25" r="1" fill="currentColor"/><circle cx="17" cy="15" r="1" fill="currentColor"/><circle cx="13" cy="11" r="1" fill="currentColor"/><circle cx="27" cy="11" r="1" fill="currentColor"/><circle cx="9" cy="27" r="1" fill="currentColor"/><circle cx="3" cy="21" r="1" fill="currentColor"/><path fill="currentColor" d="M2 6h28v2H2z"/></svg>
                                    </x-sidebar-item-under>
                                    @endpermission


                                    <x-sidebar-item-under route="nAdmin.devices-control-pump" name="کنترل پمپ">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M12 15q.825 0 1.413-.587T14 13q0-.575-.238-1.137t-.912-1.613l-.425-.625Q12.275 9.4 12 9.4t-.425.225l-.425.625q-.675 1.05-.913 1.613T10 13q0 .825.588 1.413T12 15m0 3.25q-2.6 0-4.425-1.825T5.75 12q0-2.6 1.825-4.425T12 5.75q2.6 0 4.425 1.825T18.25 12q0 2.6-1.825 4.425T12 18.25M21 11h-1.325q-.25-1.95-1.4-3.55T15.325 5H21q0-.425.288-.713T22 4q.425 0 .713.288T23 5v6q0 .425-.288.713T22 12q-.4 0-.562-.363T21 11M1 19v-6q0-.425.288-.712T2 12q.425 0 .713.288T3 13h1.325q.25 1.95 1.4 3.55T8.675 19H3q0 .425-.288.713T2 20q-.425 0-.712-.288T1 19"/></svg>
                                    </x-sidebar-item-under>

                                    @permission('admin-view-devices-gps')
                                    <x-sidebar-item-under route="nAdmin.devices-gps" name="ردیاب">
                                        <svg  class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4s4-1.79 4-4s-1.79-4-4-4m8.94 3A8.994 8.994 0 0 0 13 3.06V2c0-.55-.45-1-1-1s-1 .45-1 1v1.06A8.994 8.994 0 0 0 3.06 11H2c-.55 0-1 .45-1 1s.45 1 1 1h1.06A8.994 8.994 0 0 0 11 20.94V22c0 .55.45 1 1 1s1-.45 1-1v-1.06A8.994 8.994 0 0 0 20.94 13H22c.55 0 1-.45 1-1s-.45-1-1-1zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7s7 3.13 7 7s-3.13 7-7 7"/></svg>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-devices-water-level')
                                    <x-sidebar-item-under route="nAdmin.devices-water-level" name="سطح آب">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" d="M3.692 5V4h2.712v1zm2.318 5.229l-.714-.689L7.21 7.627l.713.688zM12 8.019q-1.69 0-2.864-1.174T7.962 3.981h8.076q0 1.69-1.174 2.864T12 8.02m-.5 4.173V9.481h1v2.711zm6.529-1.944l-1.927-1.933l.688-.688l1.952 1.908zM17.596 5V4h2.712v1zM2.5 20.23v-1.038q.777-.096 1.21-.51q.434-.413 1.64-.413q1.263 0 1.784.5q.52.5 1.535.5q1.027 0 1.547-.5t1.784-.5q1.252 0 1.784.5q.531.5 1.547.5q1.027 0 1.541-.5q.515-.5 1.778-.5q1.206 0 1.64.414q.433.413 1.21.51v1.038q-.906-.116-1.438-.539q-.531-.423-1.412-.423q-.996 0-1.526.5t-1.793.5q-1.252 0-1.784-.5T12 19.27q-1.027 0-1.547.5t-1.784.5q-1.263 0-1.787-.5t-1.532-.5q-.912 0-1.403.423t-1.447.539m0-3.77v-1.038q.777-.096 1.21-.51q.434-.413 1.64-.413q1.252 0 1.778.5t1.541.5q1.027 0 1.547-.5T12 14.5q1.252 0 1.78.5q.53.5 1.54.5q1.026 0 1.546-.5t1.784-.5q1.194 0 1.64.413q.445.414 1.21.51v1.039q-.917-.116-1.443-.539q-.526-.423-1.407-.423q-.996 0-1.526.5t-1.793.5q-1.252 0-1.784-.5T12 15.5q-1.027 0-1.541.5q-.515.5-1.778.5q-1.264 0-1.8-.5q-.535-.5-1.531-.5q-.9 0-1.403.423t-1.447.539"/></svg>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    <x-sidebar-item-under route="nAdmin.devices-watering-systems" name="آبیاری هوشمند">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48"><g fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"><path d="M8 12V6H6v36h2V22h3v2h14v-3.333h3a2 2 0 0 1 2 2V23h-2v8h14v-8h-2v-1c0-5.523-4.477-10-10-10h-5v-2h-6V8h7a1 1 0 1 0 0-2H10a1 1 0 1 0 0 2h7v2h-6v2zm30 10a8 8 0 0 0-8-8h-5v4.667h3a4 4 0 0 1 4 4V23h6zm2 3H30v4h10zM23 12H13v10h10zm-12 8H8v-6h3z"/><path d="M35.5 42c1.933 0 3.5-1.628 3.5-3.636C39 35.182 35.5 32 35.5 32S32 35.182 32 38.364C32 40.372 33.567 42 35.5 42m0-2c.757 0 1.5-.66 1.5-1.636c0-.932-.552-2.087-1.363-3.193a11.689 11.689 0 0 0-.137-.183c-.046.06-.092.121-.137.183c-.81 1.105-1.363 2.26-1.363 3.193c0 .976.743 1.636 1.5 1.636"/></g></svg>
                                    </x-sidebar-item-under>

                                </div>
                            </div>
                        </div>

                    </div>
                </li>
                <hr>

                <li class="block pb-2 ">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <div class="relative"
                             x-data="{ openSort: {{(request()->routeIs('nAdmin.add-data-api-hole')||request()->routeIs('nAdmin.tasks-schedule-system')||request()->routeIs('nAdmin.holes-status-support')||request()->routeIs('nAdmin.edit-notification-setting')||request()->routeIs('nAdmin.notification-settings')||request()->routeIs('nAdmin.add-agent')||request()->routeIs('nAdmin.add-owner')||request()->routeIs('nAdmin.show-owner')||request()->routeIs('nAdmin.add-piece')||request()->routeIs('nAdmin.show-piece')||request()->routeIs('nAdmin.add-piece')||request()->routeIs('nAdmin.edit-test')||request()->routeIs('nAdmin.add-test')||request()->routeIs('nAdmin.water-test')||request()->routeIs('nAdmin.geo')||request()->routeIs('nAdmin.o-calls')||request()->routeIs('nAdmin.i-sms')||request()->routeIs('nAdmin.o-sms')||request()->routeIs('nAdmin.products')||request()->routeIs('nAdmin.holes')||request()->routeIs('nAdmin.monitoring')||request()->routeIs('nAdmin.pieces')||request()->routeIs('nAdmin.alerts'))? 'true' : 'false'}} }">
                            <button @click="openSort = !openSort">
                                <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em"
                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                          d="m12 13l6 9H6l6-9zm-1.06-2.44a1.5 1.5 0 1 1 2.12-2.12a1.5 1.5 0 0 1-2.12 2.12zM5.281 2.783l1.415 1.415a7.5 7.5 0 0 0 0 10.606l-1.415 1.415a9.5 9.5 0 0 1 0-13.436zm13.436 0a9.5 9.5 0 0 1 0 13.436l-1.415-1.415a7.5 7.5 0 0 0 0-10.606l1.415-1.415zM8.11 5.611l1.414 1.414a3.5 3.5 0 0 0 0 4.95L8.11 13.389a5.5 5.5 0 0 1 0-7.778zm7.778 0a5.5 5.5 0 0 1 0 7.778l-1.414-1.414a3.5 3.5 0 0 0 0-4.95l1.414-1.414z"/>
                                </svg>

                                <span>مدیریت ایستگاه</span>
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
                                <div class="w-full my-1">
{{--                                    <x-sidebar-item-under route="nAdmin.geo" name="ژئو فیزیک">--}}
{{--                                        <x-icons.home class="w-5 h-5 inline"/>--}}
{{--                                    </x-sidebar-item-under>--}}

                                    @permission('admin-view-holes')
                                    <x-sidebar-item-under route="nAdmin.holes" name="چاه ها">
                                        <x-icons.hole class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-holes-status')
                                    <x-sidebar-item-under route="nAdmin.holes-status-support" name="پشتیبانی ایستگاه ها">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M18.98 9.253a7.524 7.524 0 0 0-4.233-4.234a3 3 0 0 0-.534.868a6.519 6.519 0 0 1 3.9 3.9a3 3 0 0 0 .868-.534m-6.752-3.75a6.5 6.5 0 1 0 6.268 6.268c.343-.106.67-.25.976-.424a7.5 7.5 0 1 1-6.82-6.819a4.975 4.975 0 0 0-.424.976" clip-rule="evenodd"/><circle cx="17" cy="7" r="3" fill="currentColor"/></svg>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-monitoring')
                                    <x-sidebar-item-under route="nAdmin.monitoring" name="مانیتورینگ">
                                        <x-icons.monitor class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission
{{--                                    @permission('admin-view-payesh')--}}
                                    <x-sidebar-item-under route="nAdmin.payesh" name="پایش">
                                        <x-icons.monitor class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
{{--                                    @endpermission--}}


                                    @permission('admin-view-pieces')
                                    <x-sidebar-item-under route="nAdmin.pieces" name="قطعات">
                                        <x-icons.piece class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission
                                    @permission('admin-view-tasks-schedule-system')
                                    <x-sidebar-item-under route="nAdmin.tasks-schedule-system" name="عملیات باغبانی">
                                        <x-icons.gardening-shears class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

{{--                                    @permission('admin-view-devices')--}}
{{--                                    <x-sidebar-item-under route="nAdmin.devices" name="دستگاه ها">--}}
{{--                                        <x-icons.device class="w-5 h-5 inline"/>--}}
{{--                                    </x-sidebar-item-under>--}}
{{--                                    @endpermission--}}

                                    @permission('admin-view-alerts')
                                    <x-sidebar-item-under route="nAdmin.alerts" name="هشدار ها">
                                        <x-icons.alert class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-notification-settings')
                                    <x-sidebar-item-under route="nAdmin.notification-settings" name="تنظیمات اعلان ها">
                                        <x-icons.alert class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission


                                    @permission('admin-view-products')
                                    <x-sidebar-item-under route="nAdmin.products" name="محصولات">
                                        <x-icons.product class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-i-sms')
                                    <x-sidebar-item-under route="nAdmin.i-sms" name="پیامک های دریافتی">
                                        <x-icons.sms class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-o-sms')
                                    <x-sidebar-item-under route="nAdmin.o-sms" name="پیامک های ارسالی">
                                        <x-icons.sms class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-o-calls')
                                    <x-sidebar-item-under route="nAdmin.o-calls" name="تماس های خروجی">
                                        <x-icons.call class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission


                                </div>
                            </div>
                        </div>

                    </div>
                </li>
                <hr>

                <li class="block pb-2 ">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <div class="relative"
                             x-data="{ openSort: {{(request()->routeIs('nAdmin.edit-pest-product')||request()->routeIs('nAdmin.add-pest-product')||request()->routeIs('nAdmin.show-pest')||request()->routeIs('nAdmin.add-pest')||request()->routeIs('nAdmin.pests')||request()->routeIs('nAdmin.weather-graphics')||request()->routeIs('nAdmin.img-content')||request()->routeIs('nAdmin.Textual-content')||request()->routeIs('nAdmin.advices')||request()->routeIs('nAdmin.forecasts.technical')||request()->routeIs('nAdmin.online-learnings')||request()->routeIs('nAdmin.forecasts.public'))? 'true' : 'false'}} }">
                            <button c @click="openSort = !openSort">
                                <x-icons.office-worker class="w-6 h-6 inline"/>
                                <span>مدیریت کارشناس</span>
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
                                <div class="w-full my-1">

                                    @permission('admin-view-advices')
                                    <x-sidebar-item-under route="nAdmin.advices" name="توصیه ها">
                                        <x-icons.advice class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-online-learnings')
                                    <x-sidebar-item-under route="nAdmin.online-learnings" name="یادگیری آنلاین">
                                        <x-icons.learn class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-technical-forecasts')
                                    <x-sidebar-item-under route="nAdmin.forecasts.public" name="پیش بینی های عمومی">
                                        <x-icons.public-forecast class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-public-forecasts')
                                    <x-sidebar-item-under route="nAdmin.forecasts.technical" name="پیش بینی های تخصصی">
                                        <x-icons.technical-forecast class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-pests')
                                    <x-sidebar-item-under route="nAdmin.pests" name="آفات">
                                        <x-icons.product class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-TextualContent')
                                    <x-sidebar-item-under route="nAdmin.Textual-content" name="محتوای متنی">
                                        <x-icons.text-bold class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-ImgContent')
                                    <x-sidebar-item-under route="nAdmin.img-content" name="محتوای تصویری">
                                        <x-icons.img class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-weather-graphics')
                                    <x-sidebar-item-under route="nAdmin.weather-graphics"
                                                          name="نمایش گرافیکی وضعیت جوی">
                                        <svg class="w-5 h-5 inline" xmlns="http://www.w3.org/2000/svg" width="100"
                                             height="100" viewBox="0 0 100 100">
                                            <path fill="currentColor"
                                                  d="M2.5 12.5A2.5 2.5 0 0 0 0 15v70a2.5 2.5 0 0 0 2.5 2.5h95A2.5 2.5 0 0 0 100 85V15a2.5 2.5 0 0 0-2.5-2.5h-95zm2.5 5h72.066c-3.48 1.554-6.828 3.507-10.025 5.742c-9.537 6.667-17.823 15.814-24.639 24.356l-.015.02l-.016.019C32.274 61.179 20.148 68.395 5 71.057V17.5zm81.447 0H95v13.598c-12.444-1.557-21.873.893-28.824 4.302l-.008.004l-.01.004c-13.24 6.71-17.638 16.772-21.726 26.25c-3.34 7.743-6.488 15.087-14.248 20.842H5v-8.451c16.007-2.72 29.157-10.397 39.746-24.58c6.726-8.43 14.866-17.373 24.014-23.768c5.567-3.892 11.476-6.834 17.687-8.201zm-62.324 2.586a2 2 0 0 0-1.969 2.027v5.067a10.28 10.28 0 0 0-3.71 1.533l-3.58-3.58a2 2 0 0 0-1.436-.606a2 2 0 0 0-1.395 3.434l3.578 3.578a10.28 10.28 0 0 0-1.539 3.715H9.014a2 2 0 1 0 0 4h5.066a10.28 10.28 0 0 0 1.535 3.709l-3.582 3.582a2 2 0 1 0 2.83 2.828l3.578-3.578a10.28 10.28 0 0 0 3.713 1.539v5.059a2 2 0 1 0 4 0v-5.067a10.28 10.28 0 0 0 3.711-1.533l3.58 3.58a2 2 0 1 0 2.828-2.828l-3.578-3.578a10.28 10.28 0 0 0 1.54-3.713h5.058a2 2 0 1 0 0-4h-5.064a10.28 10.28 0 0 0-1.538-3.711l3.582-3.582a2 2 0 0 0-1.453-3.434a2 2 0 0 0-1.375.606l-3.578 3.578a10.28 10.28 0 0 0-3.713-1.54v-5.058a2 2 0 0 0-2.031-2.027zm63.02 13.416l5.138 8.191L95 38.236V82.5H34.85a36.017 36.017 0 0 0 1.671-1.646l10.985-.463l-3.94-9.684c1.346-2.602 2.496-5.25 3.621-7.86c3.384-7.843 6.603-15.35 14.645-21.275l10.012 4.518l.812-10.147c.433-.15.874-.295 1.323-.435l7.216 6.992l4.055-8.947c.62-.03 1.25-.045 1.893-.051zM69.518 52.873c-3.5 0-6.585 2.26-7.6 5.563a6.276 6.276 0 0 0-1.516-.196c-3.42 0-6.193 2.736-6.193 6.11c0 3.215 2.518 5.844 5.715 6.086a8.465 8.465 0 0 1-.067-1.018c0-4.744 3.94-8.61 8.694-8.61a2.5 2.5 0 0 1 .015 0c.027 0 .052.01.079.01c1.48-2.63 4.003-4.52 6.953-5.138a7.967 7.967 0 0 0-6.08-2.807zm8.148 5.068c-3.499 0-6.585 2.26-7.6 5.563a6.276 6.276 0 0 0-1.515-.195c-3.42 0-6.193 2.735-6.194 6.109c0 3.374 2.773 6.11 6.194 6.11h15.633c2.858 0 5.174-2.285 5.173-5.104c-.002-2.279-1.537-4.28-3.76-4.903c-.139-4.223-3.647-7.577-7.931-7.58z"/>
                                        </svg>
                                    </x-sidebar-item-under>
                                    @endpermission

                                </div>
                            </div>
                        </div>

                    </div>
                </li>
                <hr>

                <li class="block mb-2 ">
                    <div

                            class="text-gray-800 font-medium  p-2  space-x-2">

                        <div class="relative"
                             x-data="{ openSort: {{(request()->routeIs('nAdmin.permission-members')||request()->routeIs('nAdmin.add-group')||request()->routeIs('nAdmin.group-members')||request()->routeIs('nAdmin.edit-user')||request()->routeIs('nAdmin.add-admin')||request()->routeIs('nAdmin.edit-admin')||request()->routeIs('nAdmin.admins')||request()->routeIs('nAdmin.users')||request()->routeIs('nAdmin.groups')||request()->routeIs('nAdmin.permissions'))? 'true' : 'false'}} }">
                            <button @click="openSort = !openSort">
                                <svg class="w-6 h-6 inline" xmlns="http://www.w3.org/2000/svg" width="1.25em"
                                     height="1em" preserveAspectRatio="xMidYMid meet" viewBox="0 0 640 512">
                                    <path fill="currentColor"
                                          d="M512 160c44.18 0 80-35.82 80-80S556.2 0 512 0c-44.18 0-80 35.82-80 80s35.8 80 80 80zm-384 0c44.18 0 80-35.82 80-80S172.2 0 128 0C83.82 0 48 35.82 48 80s35.82 80 80 80zm191.9 160c57.41 0 103.1-46.56 103.1-104s-46.54-104-103.1-104c-57.41 0-103.1 46.56-103.1 104c-.9 57.4 45.7 104 103.1 104zm48.1 80c0-16.69 3.398-32.46 8.619-47.36c-2.319-.14-4.419-.64-6.719-.64h-99.8C191.6 352 128 411.7 128 485.3c0 14.8 12.7 26.7 28.4 26.7h266.1c-33-26.4-54.5-66.5-54.5-112zM183.9 216c0-5.449.982-10.63 1.609-15.91C174.6 194.1 162.6 192 149.9 192H88.08C39.44 192 0 233.8 0 285.3C0 295.6 7.887 304 17.62 304h199.5c-20.42-23.8-33.22-54.3-33.22-88zm368-24h-61.84c-12.8 0-24.88 3.037-35.86 8.24c.6 5.26 1.6 10.36 1.6 15.76c0 21.47-5.625 41.38-14.65 59.34C462.2 263.4 486.1 256 512 256c42.48 0 80.27 18.74 106.6 48h3.756C632.1 304 640 295.6 640 285.3c0-51.5-39.4-93.3-88.1-93.3zm66.2 174.7c-5.025-16.01-13.59-30.62-24.75-42.71a5.368 5.368 0 0 0-6.699-1.023l-19.17 11.07c-8.096-6.887-17.4-12.28-27.45-15.82V295.1c0-2.514-1.861-4.746-4.281-5.213c-16.56-3.723-33.5-3.629-49.32 0c-1.53 1.313-3.33 3.613-3.33 5.213v22.24c-10.05 3.537-19.36 8.932-27.45 15.82l-19.26-11.07c-2.139-1.303-4.932-.838-6.697 1.023c-11.17 12.1-19.73 26.71-24.66 42.71c-.744 2.512.28 5.117 2.42 6.326l19.17 11.17a90.449 90.449 0 0 0 0 31.64l-19.17 11.17c-2.234 1.209-3.164 3.816-2.42 6.328c4.932 16.01 13.49 30.52 24.66 42.71c1.766 1.863 4.467 2.328 6.697 1.025l19.26-11.07c8.094 6.887 17.4 12.28 27.45 15.82v22.24c0 2.514 1.77 4.746 4.188 5.211c16.66 3.723 33.5 3.629 49.32 0c2.42-.465 4.281-2.697 4.281-5.211v-22.24c10.05-3.535 19.36-8.932 27.45-15.82l19.17 11.07c2.141 1.303 5.025.838 6.699-1.025c11.17-12.1 19.73-26.7 24.75-42.71c.744-2.512-.277-5.119-2.512-6.328l-19.17-11.17a86.164 86.164 0 0 0 0-31.64l19.17-11.17c2.254-.349 3.254-2.949 1.654-5.449zM512 432c-17.67 0-32-14.33-32-32s14.33-32 32-32s32 14.33 32 32c0 17.7-14.3 32-32 32z"/>
                                </svg>
                                <span>مدیریت کاربران</span>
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
                                <div class="w-full my-1">


                                    @permission('admin-view-admins')
                                    <x-sidebar-item-under @click="openSort = true" route="nAdmin.admins"
                                                          name="ادمین ها">
                                        <x-icons.admin class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-users')
                                    <x-sidebar-item-under route="nAdmin.users" name="کاربران">
                                        <x-icons.user class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-groups')
                                    <x-sidebar-item-under route="nAdmin.groups" name="گروه ها">
                                        <x-icons.group class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission

                                    @permission('admin-view-permissions')
                                    <x-sidebar-item-under route="nAdmin.permissions" name="مجوز ها">
                                        <x-icons.key class="w-5 h-5 inline"/>
                                    </x-sidebar-item-under>
                                    @endpermission


                                </div>
                            </div>
                        </div>

                    </div>
                </li>
                <hr>


                {{--                <x-sidebar-item route="switch" name="تغییر پنل">--}}
                {{--                    <x-icons.view class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}

                {{--                <x-sidebar-item route="nAdmin.profile" name="پروفایل">--}}
                {{--                    <x-icons.user class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}

                {{--                <x-sidebar-item route="nAdmin.dashboard" name="داشبورد">--}}
                {{--                    <x-icons.home class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}

                {{--                <x-sidebar-item route="nAdmin.geo" name="ژئو فیزیک">--}}
                {{--                    <x-icons.home class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}

                {{--                <x-sidebar-item route="nAdmin.finance" name="امور مالی">--}}
                {{--                    <x-icons.money class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}

                {{--                @permission('admin-view-monitoring')--}}
                {{--                <x-sidebar-item route="nAdmin.monitoring" name="مانیتورینگ">--}}
                {{--                    <x-icons.monitor class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-requests')--}}
                {{--                <x-sidebar-item route="nAdmin.requests" name="درخواست ها">--}}
                {{--                    <x-icons.request class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-holes')--}}
                {{--                <x-sidebar-item route="nAdmin.holes" name="چاه ها">--}}
                {{--                    <x-icons.hole class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-owners')--}}
                {{--                <x-sidebar-item route="nAdmin.owners" name="کشاورزان">--}}
                {{--                    <x-icons.farmer class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-agricultures')--}}
                {{--                <x-sidebar-item route="nAdmin.agricultures" name="کارشناسان">--}}
                {{--                    <x-icons.office-worker class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-agents')--}}
                {{--                <x-sidebar-item route="nAdmin.agents" name="متصدیان">--}}
                {{--                    <x-icons.worker class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-pieces')--}}
                {{--                <x-sidebar-item route="nAdmin.pieces" name="قطعات">--}}
                {{--                    <x-icons.piece class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-devices')--}}
                {{--                <x-sidebar-item route="nAdmin.devices" name="دستگاه ها">--}}
                {{--                    <x-icons.device class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-alerts')--}}
                {{--                <x-sidebar-item route="nAdmin.alerts" name="هشدار ها">--}}
                {{--                    <x-icons.alert class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-products')--}}
                {{--                <x-sidebar-item route="nAdmin.products" name="محصولات">--}}
                {{--                    <x-icons.product class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-pests')--}}
                {{--                <x-sidebar-item route="nAdmin.pests" name="آفات">--}}
                {{--                    <x-icons.product class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-advices')--}}
                {{--                <x-sidebar-item route="nAdmin.advices" name="توصیه ها">--}}
                {{--                    <x-icons.advice class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}
                {{--                --}}
                {{--                @permission('admin-view-online-learnings')--}}
                {{--                <x-sidebar-item route="nAdmin.online-learnings" name="یادگیری آنلاین">--}}
                {{--                    <x-icons.learn class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-technical-forecasts')--}}
                {{--                <x-sidebar-item route="nAdmin.forecasts.public" name="پیش بینی های عمومی">--}}
                {{--                    <x-icons.public-forecast class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-public-forecasts')--}}
                {{--                <x-sidebar-item route="nAdmin.forecasts.technical" name="پیش بینی های تخصصی">--}}
                {{--                    <x-icons.technical-forecast class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-i-sms')--}}
                {{--                <x-sidebar-item route="nAdmin.i-sms" name="پیامک های دریافتی">--}}
                {{--                    <x-icons.sms class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}
                {{--                --}}
                {{--                @permission('admin-view-o-sms')--}}
                {{--                <x-sidebar-item route="nAdmin.o-sms" name="پیامک های ارسالی">--}}
                {{--                    <x-icons.sms class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}
                {{--                --}}
                {{--                @permission('admin-view-o-calls')--}}
                {{--                <x-sidebar-item route="nAdmin.o-calls" name="تماس های خروجی">--}}
                {{--                    <x-icons.call class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-admins')--}}
                {{--                <x-sidebar-item route="nAdmin.admins" name="ادمین ها">--}}
                {{--                    <x-icons.admin class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-users')--}}
                {{--                <x-sidebar-item route="nAdmin.users" name="کاربران">--}}
                {{--                    <x-icons.user class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-groups')--}}
                {{--                <x-sidebar-item route="nAdmin.groups" name="گروه ها">--}}
                {{--                    <x-icons.group class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-view-permissions')--}}
                {{--                <x-sidebar-item route="nAdmin.permissions" name="مجوز ها">--}}
                {{--                    <x-icons.key class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}


                {{--                @permission('admin-view-TextualContent')--}}
                {{--                <x-sidebar-item route="nAdmin.Textual-content" name="محتوای متنی">--}}
                {{--                    <x-icons.text-bold class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}


                {{--                @permission('admin-view-apis')--}}
                {{--                <x-sidebar-item route="nAdmin.apis" name="APIs">--}}
                {{--                    <x-icons.api class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}

                {{--                @permission('admin-general-inform')--}}
                {{--                <x-sidebar-item route="nAdmin.general-inform" name="اطلاع رسانی جامع">--}}
                {{--                    <x-icons.inform class="w-6 h-6"/>--}}
                {{--                </x-sidebar-item>--}}
                {{--                @endpermission--}}


                <li class="h-12"></li>


            </ul>
        </nav>

        @include('layouts.global.sidebar-footer')
    </div>
</aside>
