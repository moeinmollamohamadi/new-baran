<div>

    <div class="w-full text-right px-2 py-2  bg-purple-100 border-2 border-dashed border-purple-500">

        <h4 class="text-sm font-bold my-2">
            فیلتر ها:
        </h4>
        <div class="lg:flex justify-content-start gap-4">
            <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled"
                   class="w-full mb-1 pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 bg-white md:w-1/3 border-0 text-gray-600 font-medium"
                   placeholder="جست و جو ..">
            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                <option value="0">همه چاه ها</option>
                @foreach($holes as $hole)
                    <option value="{{ $hole->id }}">
                        {{$hole->id}}
                        -
                        چاه
                        {{ $hole->Name }}
                    </option>
                @endforeach

            </select>
            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="filter"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                <option value="0">نمایش همه</option>
                <option value="1">نمایش قطع ارتباط</option>
                                <option value="2">نمایش درحال ریست</option>
                                <option value="3">نمایش ریست شده ها</option>
                <option value="4">نمایش کانفیگ شده</option>
                <option value="5">نمایش راه اندازی شده</option>
            </select>
        </div>

    </div>

    <div class="my-4">
        <div class=" rounded-lg relative mr-2">
            <a href="{{ route('nAdmin.add-device') }}"
               class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
        <span class="md:ml-2">
                <x-icons.plus class="w-5 h-5"/>
        </span>
                <span class="hidden md:block">
            افزودن دستگاه جدید
        </span>
            </a>
        </div>
    </div>

    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif
@if (session()->has('success'))
    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
        {{ session('success') }}
    </div>
@endif
@if (session()->has('errorDataloger'))
        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
            {{ session('errorDataloger') }}
        </div>
    @endif

@if($filter)
        <div class="mt-4 p-2 text-center text-bold bg-yellow-200 rounded text-yellow-500">
            فیلتر شده بر اساس
            @if($filter==1)
                دستگاه هایی که ارتباطشون قطع شده است.
            @elseif($filter==4)
                دستگاه هایی که کانفیگ شده اند .
            @elseif($filter==5)
                دستگاه هایی که راه اندازی شده اند اما کانفیگ نشده اند .
            @endif
        </div>
    @endif

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($devices as $device)
                <x-tailwind-list.item>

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
                        <div class="flex justify-start items-center">
{{--                            <div>--}}
{{--                                <img src="{{ $device->getIcon() }}" class="w-10 h-10">--}}
{{--                            </div>--}}
                            <div class="font-bold">

                            </div>

                        </div>
                    </x-slot>

                    <x-slot name="title">
                        دیتالاگر
                        {{ $device->type->name }}

                    </x-slot>


                    <p class="my-1 text-sm">
                        آخرین ارتباط (دمای دریافتی)
                        :
                        @if($device->hole)
                                <?php  $time=$device->getLastTempDateTime() ?>
                            {{ verta($time)->formatDifference() }}
                            در
                            {{ verta($time)->format('H:i Y/m/d ') }}
                        @endif
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1 font-bold" color="gray">
                            چاه
                            :
                            @if($device->hole)
                                {{ $device->hole->Name }}, {{ $device->Place }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1 font-bold" color="green">
                            شماره چاه
                            :
                            @if($device->hole)
                                {{ $device->hole->HoleMobile }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
{{--                            گیاه--}}
{{--                            :--}}
{{--                            {{ $device->Giah }}--}}
{{--                        </x-tailwind-badge.badge>--}}
{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">--}}
{{--                            باتری--}}
{{--                            :--}}
{{--                            {{ $device->Battry_Charge ?? '--' }}٪--}}
{{--                        </x-tailwind-badge.badge>--}}
                        <x-tailwind-badge.badge class="m-1 p-1 font-bold" color="yellow">
                            آنتن
                            :
                            {{ $device->Last_Antena_Percent ?? '--' }}٪
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1  font-bold" color="blue">
                            سریال
                            :
                            {{ $device->Serial ?? '' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1 font-bold" color="blue">
                            کد
                            :
                            {{ $device->code ?? '' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1 font-bold" color="pink">
                            وضعیت
                            :
{{--                            {{ $device->getIconstate()??'' }}--}}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-slot name="buttons">
                        {{--                        <x-tailwind-btn.link-btn--}}
                        {{--                            href="{{ route('nAdmin.edit-device', $device) }}"--}}
                        {{--                            color="purple"--}}
                        {{--                            class="p-1 mr-auto">--}}
                        {{--                            <x-icons.edit class="w-4 h-4"></x-icons.edit>--}}
                        {{--                        </x-tailwind-btn.link-btn>--}}
{{--                        <x-tailwind-btn.link-btn--}}
{{--                                href="{{ route('nAdmin.show-device', $device) }}"--}}
{{--                                color="purple"--}}
{{--                                tooltip="نمایش  جزئیات دستگاه "--}}
{{--                                class="p-1 mr-auto">--}}
{{--                            <x-icons.view class="w-4 h-4"></x-icons.view>--}}
{{--                        </x-tailwind-btn.link-btn>--}}
                        <a
                                style="background: #fb247f;"
                                href="{{ route('nAdmin.show-device', $device) }}"
                                class="box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">
                            <x-icons.view class="w-4 h-4 inline-block"></x-icons.view>
                            <span>
                                جزئیات
                            </span>
                        </a>


                        <button wire:click="SendSmslDataloger('{{$device->id}}')"
                                class="bg-blue-c box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">

                            <span>
                                تنظیم پیامکی
                            </span>
                            <span class="inline" id="timerconnand2{{$device->id}}"></span>
                        </button>
                        <button wire:click="SendUrlDataloger('{{$device->id}}')"
                                class="bg-green-c box-shadow px-3 py-1 text-xs text-white rounded transition">

                            <span>
                                تنظیم اینترنتی
                            </span>
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendUrlDataloger('{{$device->id}}')"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            <span class="inline" id="timerconnand{{$device->id}}"></span>
                        </button>
                        @push('scripts')
                            <script >

                                Livewire.on('timerconnand{{$device->id}}', () => {
                                    var seconds = 300;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand{{$device->id}}').innerHTML = seconds--;
                                    }, 1100);
                                })
                                Livewire.on('timerconnand2{{$device->id}}', () => {
                                    var seconds = 30;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand2{{$device->id}}').innerHTML = seconds--;
                                    }, 1100);
                                })
                            </script>
                        @endpush

                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
        @if($hid_all_devices)
            @foreach($soile_moistures as $d)
                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($d->is_configed)
                            <x-tailwind-status.status color="green">
                                کانفیگ شده
                            </x-tailwind-status.status>
                        @elseif($d->is_startup)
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
                        {{--                        <img src="{{ $device->getIcon() }}" class="w-16 h-16">--}}
                    </x-slot>

                    <x-slot name="title">
                        رطوبت خاک
                        {{ $d->name }}
                    </x-slot>

                    <p class="my-1 text-sm">
                        آخرین  رطوبت دریافتی
                        :
                        @php($d?$Soilmoisture=$d->GetLastSoilmOisture():$Soilmoisture=null)

                        {{$Soilmoisture?$Soilmoisture->value.'%' : '--'}}
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            چاه
                            :
                            @if($d->Hole())
                                {{ $d->Hole()->Name }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            باغ
                            :
                            @if($d->Piece())
                                {{ $d->Piece()->Name }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
                        @if($d->sim_charge)
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                شماره سیمکارت
                                :
                                {{ $d->sim_number ?? '--' }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                شارژسیمکارت
                                :
                                {{ $d->sim_charge ?? '--' }}٪

                            </x-tailwind-badge.badge>
                        @endif
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            نوع دستگاه
                            :
                            {{ $d->type->name }}

                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            سریال
                            :

                            {{ $d->serial_number??'---' }}


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            تاریخ نصب
                            :

                            {{ $d->Installation_date?verta($d->Installation_date)->format('Y/m/d'):'---' }}


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            بروزرسانی
                            :

                            {{$Soilmoisture?verta($Soilmoisture->updated_at)->format('Y/m/d H:i'):'--'}}


                        </x-tailwind-badge.badge>

                    </x-slot>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{route('nAdmin.edit-soil-moisture',['device_id'=>$d->id] )}}"
                                color="purple"
                                class="p-1 mr-auto">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>

                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
                @foreach($control_pumps as $control_pump)
                    <x-tailwind-list.item>

                        <x-slot name="status">
                            @if($control_pump->is_configed)
                                <x-tailwind-status.status color="green">
                                    کانفیگ شده
                                </x-tailwind-status.status>
                            @elseif($control_pump->is_startup)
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
                            {{--                        <img src="{{ $device->getIcon() }}" class="w-16 h-16">--}}
                        </x-slot>

                        <x-slot name="title">
                            کنترل پمپ شماره
                            {{ $control_pump->number }}
                        </x-slot>

                        <p class="my-1 text-sm">
                            آخرین  ارتباط
                            :
                            {{--                        @php($device?$Soilmoisture=$device->GetLastSoilmOisture():$Soilmoisture=null)--}}

                            {{--                        {{$Soilmoisture?$Soilmoisture->value.'%' : '--'}}--}}
                        </p>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                                چاه
                                :
                                @if($control_pump->Hole())
                                    {{ $control_pump->Hole()->Name }}
                                @else
                                    بدون چاه
                                @endif
                            </x-tailwind-badge.badge>

                            @if($control_pump->sim_number)
                                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                    شماره سیمکارت
                                    :
                                    {{ $control_pump->sim_number ?? '--' }}
                                </x-tailwind-badge.badge>

                                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                    شارژسیمکارت
                                    :
                                    ٪{{ $control_pump->sim_charge ?? '--' }}

                                </x-tailwind-badge.badge>
                            @endif
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                نوع دستگاه
                                :
                                {{ $control_pump->type->name }}

                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                سریال
                                :

                                {{ $control_pump->serial_number??'---' }}


                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                تاریخ نصب
                                :
                                {{ $control_pump->installation_date?verta($control_pump->installation_date)->format('Y/m/d'):'---' }}

                            </x-tailwind-badge.badge>

                        </x-slot>

                        <x-slot name="buttons">
                            <x-tailwind-btn.link-btn
                                    href="{{route('nAdmin.edit-control-pump',['device_id'=>$control_pump->id] )}}"
                                    color="purple"
                                    class="p-1 mr-auto">
                                <x-icons.edit class="w-4 h-4"></x-icons.edit>
                            </x-tailwind-btn.link-btn>

                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach

        @endif

    </div>

    <div class="mt-2">{{ $devices->links() }}</div>

</div>
