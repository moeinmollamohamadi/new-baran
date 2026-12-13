<div>

    <div class="w-full text-right px-2 py-2">


        <div class="lg:flex justify-content-start gap-4">
            <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled"
                   class="w-full mb-1 pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 bg-white md:w-1/3 border-0 text-gray-600 font-medium"
                   placeholder="جست و جو ..">
        </div>

    </div>

    <div class="my-4">
        <div class="col-span-6 sm:col-span-6">
            @if (session()->has('errorGps'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('errorGps') }}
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
                <a href="{{ route('nAdmin.add-device-gps') }}"
                   class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
        <span class="md:ml-2">
                <x-icons.plus class="w-5 h-5"/>
        </span>
                    <span class="hidden md:block">
             ثبت دستگاه جدید ردیاب
        </span>
                </a>
            </div>
            <div class=" rounded-lg relative mr-2">
                <a href="{{ route('nAdmin.support-gps') }}" class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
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


    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($devices as $device)
                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($device->is_configed)
                            <x-tailwind-status.status color="green">
                                کانفیگ شده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="red">
                                راه اندازی نشده
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="rslot">
                    </x-slot>

                    <x-slot name="title">
                        ردیاب
                        {{ $device->name }}
                    </x-slot>

                    <div class="my-1 text-xs">
                        آخرین  ارتباط
                        :

                        @php($device?$device_date=$device->GetLastStatus():$device_date=null)

                        @if($device_date)
                            در
                            تاریخ
                            <p class="inline-block" style="direction: ltr;">
                                {{verta($device_date->created_at)->format('Y/m/d H:i')}}
                            </p>
                            وضعیت موتور
                            <span class="font-bold">
                                {{$device_date->status?'روشن':'خاموش'}}
                            </span>
                            بوده است.
                        @else
                            برقرار نشده.

                        @endif
                    </div>


                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">

                            @if($device->GetUserName())
                                {{ $device->GetUserName() }}
                            @else
                                بدون کاربر
                            @endif
                        </x-tailwind-badge.badge>

                        @if($device->mobile)
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                شماره سیمکارت
                                :
                                {{ $device->mobile ?? '--' }}
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                سریال
                                :
                                {{ $device->serial_number ?? '--' }}

                            </x-tailwind-badge.badge>
                        @endif
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            تاریخ نصب
                            :
                            {{ $device->installation_date?verta($device->installation_date)->format('Y/m/d'):'---' }}

                        </x-tailwind-badge.badge>

                    </x-slot>

                    <x-slot name="buttons">
                        {{--                        <x-tailwind-btn.link-btn--}}
                        {{--                                href="{{route('nAdmin.edit-control-pump',['pump_id'=>$device->id] )}}"--}}
                        {{--                                color="purple"--}}
                        {{--                                class="p-1 mr-auto">--}}
                        {{--                            <x-icons.edit class="w-4 h-4"></x-icons.edit>--}}
                        {{--                        </x-tailwind-btn.link-btn>--}}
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

                        <button wire:click="SendConfigGps('{{ $device->id }}')"
                                class="bg-gray-600 box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">

                            <span>
                                کانفیگ موبایل ( پیامکی)
                            </span>
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendConfigGps('{{ $device->id }}')"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            <span class="inline" id="timerconnand3{{$device->id}}"></span>
                        </button>
                        <button wire:click="SendSmsGps('{{ $device->id }}')"
                                class="bg-blue-c box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">

                            <span>
                                بروزرسانی پیامکی
                            </span>
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendSmsGps('{{ $device->id }}')"
                                 aria-hidden="true" focusable="false" data-prefix="far"
                                 data-icon="sync-alt" role="img"
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 512 512">
                                <path fill="currentColor"
                                      d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                            </svg>

                            <span class="inline" id="timerconnand2{{$device->id}}"></span>
                        </button>
                        <button wire:click="SendUrlGps('{{ $device->id }}','sim:{{$device->sim_number}}end')"
                                class="bg-purple-600 box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">

                            <span>
                                بروزرسانی اینترنتی
                            </span>
                            <svg class="h-4 h-4  inline animate animate-spin" wire:loading
                                 wire:target="SendUrlGps('{{ $device->id }}','sim:{{$device->sim_number}}end')"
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
                                Livewire.on('timerconnand3{{$device->id}}', () => {
                                    var seconds = 30;
                                    setInterval(function () {
                                        if (seconds >= 0)
                                            document.getElementById('timerconnand3{{$device->id}}').innerHTML = seconds--;
                                    }, 1100);
                                })

                            </script>
                        @endpush

                        <a
                                style="background: #fbbf24;"
                                href="{{route('nAdmin.edit-device-gps',['device_id'=>$device->id] )}}"
                                class="box-shadow px-3 py-1 m-1 text-xs text-white rounded transition">
                            <x-icons.edit class="w-4 h-4 inline"></x-icons.edit>
                            <span>
                                ویرایش
                            </span>
                        </a>

                        <a
                                href="{{route('nAdmin.add-user-gps',['device_id'=>$device->id] )}}"
                                class="box-shadow px-3 py-1 m-1 text-xs text-white rounded transition bg-green-c">
                            <x-icons.edit class="w-4 h-4 inline"></x-icons.edit>
                            <span>
                                انتصاب کاربر
                            </span>
                        </a>



                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $devices->links() }}</div>

</div>
