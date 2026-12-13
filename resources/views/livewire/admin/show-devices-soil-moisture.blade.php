<div>

    <div class="w-full text-right px-2 py-2">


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

            {{--            <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="filter"--}}
            {{--                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">--}}

            {{--                <option value="0">نمایش همه</option>--}}
            {{--                <option value="1">نمایش قطع ارتباط</option>--}}
            {{--                <option value="2">نمایش دستگاه های وصل</option>--}}
            {{--            </select>--}}
        </div>

    </div>

    <div class="my-4">
        <div class="col-span-6 sm:col-span-6">
            @if (session()->has('errorsoilmoisture'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('errorsoilmoisture') }}
                </div>
            @endif
        </div>
        @if (session()->has('success'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="lg:flex justify-between items-center">
            <div class=" rounded-lg relative mr-2">
                <a href="{{ route('nAdmin.add-soil-moisture') }}"
                   class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
        <span class="md:ml-2">
                <x-icons.plus class="w-5 h-5"/>
        </span>
                    <span class="hidden md:block">
             ثبت دستگاه جدید رطوبت خاک
        </span>
                </a>
            </div>
            <div class=" rounded-lg relative mr-2">
                <a href="{{ route('nAdmin.support-soil-moisture') }}" class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
                    <span class="md:ml-2">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32"><path fill="currentColor" d="M9 11a7 7 0 1 1 14 0a1 1 0 1 0 2 0a9 9 0 1 0-14.385 7.212a9 9 0 0 0 3.558 1.602a2 2 0 1 0 .216-2A7 7 0 0 1 9 11m1 0a6 6 0 1 1 7.913 5.689A3 3 0 0 0 16 16c-.727 0-1.393.259-1.913.689A6 6 0 0 1 10 11m6 11a3 3 0 0 0 2.83-4h5.67a3.5 3.5 0 0 1 3.5 3.5v.5c0 2.393-1.523 4.417-3.685 5.793C22.141 29.177 19.198 30 16 30s-6.14-.823-8.315-2.207C5.523 26.417 4 24.393 4 22v-.5A3.5 3.5 0 0 1 7.5 18h1.359a10 10 0 0 0 4.662 2.69c.54.791 1.45 1.31 2.479 1.31"/></svg>
                    </span>
                    <span class="hidden md:block">
                         پشتیبانی
                    </span>
                </a>
            </div>

        </div>
    </div>

    @if($hid)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه : {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
        </div>
    @endif
    @if($filter)
        <div class="mt-4 p-2 text-center text-bold bg-yellow-200 rounded text-yellow-500">
            فیلتر شده بر اساس
            @if($filter==1)
                دستگاه هایی که ارتباطشون قطع شده است.
            @elseif($filter==2)
                دستگاه هایی که ارتباطشون وصل میباشد.
            @endif
        </div>
    @endif

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($devices as $device)
                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($device->is_configed)
                            <x-tailwind-status.status color="green">
                                کانفیگ شده
                            </x-tailwind-status.status>
                        @elseif($device->is_startup)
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
                        {{ $device->name }}
                    </x-slot>

                    <p class="my-1 text-sm">
                        آخرین  رطوبت دریافتی
                        :
                        @php($device?$Soilmoisture=$device->GetLastSoilmOisture():$Soilmoisture=null)

                        {{$Soilmoisture?$Soilmoisture->value.'%' : '--'}}
                    </p>

                    <x-slot name="badges">
                        @if($device->vip)
                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">

                                دستگاه vip است
                            </x-tailwind-badge.badge>
                        @endif

                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            چاه
                            :
                            @if($device->Hole())
                                {{ $device->Hole()->Name }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            باغ
                            :
                            @if($device->Piece())
                                {{ $device->Piece()->Name }}
                            @else
                                بدون چاه
                            @endif
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            کشاورز
                            :
                            @if($device->Piece())
                            @if($device->Piece()->owner)

                                {{ $device->Piece()->owner->getFullNameAttribute() }}
                            @else
                                بدون کشاورز
                            @endif
                            @endif
                        </x-tailwind-badge.badge>
                        @if($device->sim_charge)
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            شماره سیمکارت
                            :
                            {{ $device->sim_number ?? '--' }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            شارژسیمکارت
                            :
                            {{ $device->sim_charge ?? '--' }}٪

                        </x-tailwind-badge.badge>
                        @endif
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            نوع دستگاه
                            :
                            {{ $device->type->name }}

                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            سریال
                            :

                            {{ $device->serial_number??'---' }}


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            تاریخ نصب
                            :

                            {{ $device->Installation_date?verta($device->Installation_date)->format('Y/m/d'):'---' }}


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            بروزرسانی
                            :

                            {{$Soilmoisture?verta($Soilmoisture->updated_at)->format('Y/m/d H:i'):'--'}}


                        </x-tailwind-badge.badge>

                    </x-slot>

                    <x-slot name="buttons">
                        <button wire:click="SendSmslSoilmoisture('{{ $device->id }}')"
                                class="bg-blue-c box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">

                            <span>
                                تنظیم پیامکی
                            </span>
                            <span class="inline" id="timerconnand2{{$device->id}}"></span>
                        </button>
                        <button wire:click="SendUrlSoilmoisture('{{ $device->id }}','sim:{{$device->sim_number}}')"
                                class="bg-green-c box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">

                            <span>
                                تنظیم اینترنتی
                            </span>
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendUrlSoilmoisture('{{ $device->id }}','sim:{{$device->sim_number}}')"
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
                            <script type="text/javascript">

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
                        <a
                                style="background: #fb247f;"
                                href="{{route('nAdmin.edit-soil-moisture',['device_id'=>$device->id] )}}"
                                class="box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">
                            <x-icons.edit class="w-4 h-4 inline"></x-icons.edit>
                            <span>
                                ویرایش
                            </span>
                        </a>


                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $devices->links() }}</div>

</div>
