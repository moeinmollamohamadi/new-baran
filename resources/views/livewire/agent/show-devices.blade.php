<div>

    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    <x-select-box model="hid" class="mt-4">
        <x-slot name="options">
            <option value="0">همه چاه ها</option>
            @foreach($holes as $hole)
                <option value="{{ $hole->id }}">
                    {{$hole->id}}
                    -
                    چاه
                    {{ $hole->Name }}
                </option>
            @endforeach
        </x-slot>
    </x-select-box>


    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif


    <div class="mt-4">
        @if (session()->has('success'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                {{ session('error') }}
            </div>
        @endif

        <x-tailwind-list.list>
            @foreach($devices as $device)

                <x-tailwind-list.item>
                    <x-tailwind-modal.confirm-modal id="activ_sensor{{$device->id}}">
                        <x-slot name="content">
                            <h3 class="text-xl text-center font-bold">
                                تغییر وضعیت سنسور امنیتی
                            </h3>
                            <br>
                            <div class="text-lg text-center ">
                                آیا نسبت به
                                <span class="text-green-600">
                                             فعالسازی
                             </span>
                                سنسور امنیتی

                                مطمئن هستید؟؟
                            </div>


                            <br>
                            <div>
                                <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('modal-modal-activ_sensor{{$device->id}}')">
                                    انصراف
                                </button>
                                <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                        wire:click="SetState({{$device}},1)">
                                    تایید
                                </button>
                            </div>
                        </x-slot>
                    </x-tailwind-modal.confirm-modal>
                    <x-tailwind-modal.confirm-modal id="deactiv_sensor{{$device->id}}">
                        <x-slot name="content">
                            <h3 class="text-xl text-center font-bold">
                                تغییر وضعیت سنسور امنیتی
                            </h3>
                            <br>
                            <div class="text-lg text-center ">
                                آیا نسبت به
                                <span class="text-red-600">
                               غیر فعالساز
                            </span>
                                سنسور امنیتی

                                مطمئن هستید؟؟
                            </div>


                            <br>
                            <div>
                                <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('modal-modal-deactiv_sensor{{$device->id}}')">
                                    انصراف
                                </button>
                                <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                        wire:click="SetState({{$device}},0)">
                                    تایید
                                </button>
                            </div>
                        </x-slot>
                    </x-tailwind-modal.confirm-modal>


                    <x-slot name="status">
                        @if($device->IsConfiged)
                            <x-tailwind-status.status color="green">
                                کانفیگ شده
                            </x-tailwind-status.status>
                        @elseif($device->Is_Startup)
                            <x-tailwind-status.status color="yellow">
                                راه اندازی شده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="red">
                                درحال راه اندازی
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="rslot">
                        <img src="{{ $device->getIcon() }}" class="w-12 h-16">
                    </x-slot>

                    <x-slot name="title">
                        دستگاه
                        {{ $device->type->name }}
                    </x-slot>

                    <p class="my-1 text-sm">
                        آخرین ارتباط (دمای دریافتی)
                        :
                        @if($device->hole)
                            {{ verta($device->getLastTempDateTime())->formatDifference() }}
                            در
                            {{ verta($device->getLastTempDateTime())->formatJalaliDatetime() }}
                        @endif
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            چاه
                            :
                            @if($device->hole)
                                {{ $device->hole->Name }}, {{ $device->Place }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            گیاه
                            :
                            {{ $device->Giah }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            باتری
                            :
                            {{ $device->Battry_Charge ?? '--' }}٪
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            آنتن
                            :
                            {{ $device->Last_Antena_Percent ?? '--' }}٪
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            سریال
                            :
                            {{ $device->Serial ?? '' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            کد
                            :
                            {{ $device->code ?? '' }}
                        </x-tailwind-badge.badge>
                        @if( $device->type->PIR ==1 )
                            @if($device->PIR_Status)
                                <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                    وضعیت دزدگیر
                                    :
                                    روشن

                                </x-tailwind-badge.badge>
                            @else
                                <x-tailwind-badge.badge class="m-1 p-1" color="red">
                                    وضعیت دزدگیر
                                    :

                                    خاموش

                                </x-tailwind-badge.badge>
                            @endif
                        @endif

                    </x-slot>

                    <x-slot name="buttons">
                        {{--                        <x-tailwind-btn.link-btn--}}
                        {{--                            href="{{ route('nAdmin.edit-device', $device) }}"--}}
                        {{--                            color="purple"--}}
                        {{--                            class="p-1 mr-auto">--}}
                        {{--                            <x-icon.edit class="w-4 h-4"></x-icon.edit>--}}
                        {{--                        </x-tailwind-btn.link-btn>--}}
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgent.show-device', $device) }}"
                                color="purple"
                                class="p-1 mr-2">
                            <x-icons.view class="w-4 h-4"></x-icons.view>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgent.show-device', [$device,'state'=>1,'config'=>1]) }}"
                                color="pink"
                                class="p-1 mr-2">
                            <x-icons.alert class="w-4 h-4"></x-icons.alert>
                        </x-tailwind-btn.link-btn>

                        @if( $device->type->PIR ==1 )
                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAgent.show-device', [$device,'alert'=>1,'state'=>1,'config'=>0]) }}"
                                    color="blue"

                                    class="p-1 mr-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"
                                     aria-hidden="true" focusable="false"
                                     width="1em" height="1em"
                                     style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 32 32">
                                    <path d="M16 1.466C7.973 1.466 1.466 7.973 1.466 16c0 8.027 6.507 14.534 14.534 14.534c8.027 0 14.534-6.507 14.534-14.534c0-8.027-6.507-14.534-14.534-14.534zm8.386 13.502a5.36 5.36 0 0 1-5.685 1.586l-7.187 8.266a2.113 2.113 0 0 1-3.187-2.775l7.198-8.274a5.348 5.348 0 0 1 6.137-7.497l-2.755 3.212l.9 2.62l2.723.53l2.76-3.22a5.339 5.339 0 0 1-.902 5.553z"
                                          fill="currentColor"/>
                                    <rect x="0" y="0" width="32" height="32" fill="rgba(0, 0, 0, 0)"/>
                                </svg>
                            </x-tailwind-btn.link-btn>
                            <x-tailwind-btn.link-btn
                                    color="red"
                                    x-on:click="showModal('modal-modal-deactiv_sensor{{$device->id}}')"
                                    class="p-1 mr-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"
                                     aria-hidden="true" focusable="false"
                                     width="1em" height="1em"
                                     style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 16 16">
                                    <g fill="currentColor" fill-rule="evenodd">
                                        <path d="M2 12h11v2H2z"/>
                                        <path d="M12 11H3V9.667C3 7.826 3.75 5 7.5 5S12 7.826 12 9.667V11z"/>
                                        <path d="M7 2h1v2H7z"/>
                                        <path d="M2.597 3.44l.707-.708l1.414 1.414l-.707.707z"/>
                                        <path d="M13.01 3.147l.707.707l-1.414 1.414l-.707-.707z"/>
                                        <path d="M13 8h2v1h-2z"/>
                                        <path d="M0 8h1.75v1H0z"/>
                                    </g>
                                    <rect x="0" y="0" width="16" height="16" fill="rgba(0, 0, 0, 0)"/>
                                </svg>
                            </x-tailwind-btn.link-btn>
                            <x-tailwind-btn.link-btn
                                    color="green"
                                    x-on:click="showModal('modal-modal-activ_sensor{{$device->id}}')"
                                    class="p-1 mr-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"
                                     aria-hidden="true" focusable="false"
                                     width="1em" height="1em"
                                     style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
                                     preserveAspectRatio="xMidYMid meet" viewBox="0 0 16 16">
                                    <g fill="currentColor" fill-rule="evenodd">
                                        <path d="M2 12h11v2H2z"/>
                                        <path d="M12 11H3V9.667C3 7.826 3.75 5 7.5 5S12 7.826 12 9.667V11z"/>
                                        <path d="M7 2h1v2H7z"/>
                                        <path d="M2.597 3.44l.707-.708l1.414 1.414l-.707.707z"/>
                                        <path d="M13.01 3.147l.707.707l-1.414 1.414l-.707-.707z"/>
                                        <path d="M13 8h2v1h-2z"/>
                                        <path d="M0 8h1.75v1H0z"/>
                                    </g>
                                    <rect x="0" y="0" width="16" height="16" fill="rgba(0, 0, 0, 0)"/>
                                </svg>
                            </x-tailwind-btn.link-btn>
                        @endif

                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $devices->links() }}</div>

</div>
