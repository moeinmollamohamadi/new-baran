<div>

    <div class="flex justify-between items-center mt-4">
        <div class="flex-1">
            <div wire:loading.class="bg-gray-100" wire:target="search" class="relative rounded-lg shadow overflow-hidden bg-white ">
                <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled" class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium" placeholder="جست و جو ..">
                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                        <circle cx="10" cy="10" r="7"></circle>
                        <line x1="21" y1="21" x2="15" y2="15"></line>
                    </svg>
                </div>
            </div>
        </div>
        <div>
            <div class="flex">
                <x-tailwind-list.bar-link-btn href="">
                    <x-slot name="icon">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                                <path d="M17 9.002c2.175.012 3.353.109 4.121.877C22 10.758 22 12.172 22 15v1c0 2.829 0 4.243-.879 5.122C20.243 22 18.828 22 16 22H8c-2.828 0-4.243 0-5.121-.878C2 20.242 2 18.829 2 16v-1c0-2.828 0-4.242.879-5.121c.768-.768 1.946-.865 4.121-.877"/>
                                <path stroke-linejoin="round" d="M12 15V2m0 0l3 3.5M12 2L9 5.5"/>
                            </g>
                        </svg>
                    </x-slot>
                    <x-slot name="title">آپلود اکسل چاه ها</x-slot>
                </x-tailwind-list.bar-link-btn>
                <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-hole') }}">
                    <x-slot name="icon">
                        <x-icons.plus class="w-5 h-5"/>
                    </x-slot>
                    <x-slot name="title">افزودن چاه</x-slot>
                </x-tailwind-list.bar-link-btn>
                <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.holes-last-status') }}">
                    <x-slot name="icon">
                        <x-icons.plus class="w-5 h-5"/>
                    </x-slot>
                    <x-slot name="title">گزارش ایستگاه ها</x-slot>
                </x-tailwind-list.bar-link-btn>
                <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.export-holes-rain') }}">
                    <x-slot name="icon">
                        <x-icons.plus class="w-5 h-5"/>
                    </x-slot>
                    <x-slot name="title">گزارش بارش ایستگاه ها</x-slot>
                </x-tailwind-list.bar-link-btn>
                <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.agriculture-climate-engine') }}">
                    <x-slot name="icon">
                        <x-icons.plus class="w-5 h-5"/>
                    </x-slot>
                    <x-slot name="title">موتور تحلیل اقلیم کشاورزی</x-slot>
                </x-tailwind-list.bar-link-btn>

                <div class="block" tabindex="0" data-bs-toggle="محاسبه مساحت باغ ها" title="محاسبه مساحت باغ ها">
                    <button
                            wire:click="calculateSum()"
                            data-bs-toggle="محاسبه مساحت باغ ها"
                            title="محاسبه مساحت باغ ها"
                            class="  disabled:opacity-25 transition ease-in-out duration-150 p-2 mr-2  eleven text-sm button   bg-blue-c " >
                        <svg class="h-4 h-4 inline  " aria-hidden="true"
                             wire:loading.remove
                             wire:target="calculateSum"
                             focusable="false" data-prefix="far"
                             data-icon="sync-alt"
                             role="img"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 512 512">
                            <path fill="currentColor"
                                  d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                        </svg>
                        <svg class="h-4 h-4  inline animate animate-spin"
                             wire:loading wire:target="calculateSum"
                             aria-hidden="true" focusable="false" data-prefix="far"
                             data-icon="sync-alt" role="img"
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 512 512">
                            <path fill="currentColor"
                                  d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                        </svg>
                        <span>محاسبه مساحت باغ ها</span>
                    </button>
                </div>
                <div class="block">

                    <button
                            wire:click="checkDataLogger"
                            wire:loading.attr="disabled"
                            class="transition ease-in-out duration-150 p-2 mr-2 text-sm button bg-green-600 text-white">

                        کددیتالاگر

                    </button>

                </div>

            </div>
        </div>
    </div>



    <div class="grid lg:grid-cols-3 gap-4 mt-2">
        <div class="w-full ">
            <x-label for="state" value="استان"/>
            <select id="state" class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                    wire:model="state">
                <option value="0">همه</option>
                @foreach(\App\Models\State::all() as $s)
                    <option value="{{ $s->name }}">{{ $s->name }}</option>
                @endforeach
            </select>
            <x-input-error for="state" class="mt-2"/>
        </div>
        <div class="w-full ">
            <x-label for="township" value="شهرستان "/>
            <select wire:target="state" wire:loading.attr="disabled" id="township"
                    class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                    wire:model="township">
                <option value="0">همه</option>
                @if($townships)
                @foreach($townships as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
                @endif
            </select>
            <x-input-error for="township" class="mt-2"/>
        </div>

    </div>
    @if($state)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس چاه های استان {{ $state }} شهرستان {{ $name_township??'همه' }}
        </div>
    @endif


    <div class="mt-2">
        <x-tailwind-list.list>
            <div class="lg:grid gap-1 grid-cols-1 w-full">
            @foreach($holes as $hole)
{{--                <?php $area_piecs=\App\Models\Piece::query()->where('hole_id',$hole->id)->sum('area') ?>--}}
                <div class="">
                    <x-tailwind-list.item wire:key="{{$hole->id}}">

                        <x-slot name="rslot">
                            <div class="flex justify-start items-center">
                                <div class="font-bold text-lg">
                                    <p>{{ $hole->Name }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $hole->township->standard_name??'' }}
                                        @if(!$hole->township_id)
                                            <br>
                                            <span class="text-red-500">
                                            استان و شهرستان با سیستم جدید ثبت نگردیده و در هواکاو نمایش داده نخواهد شد.
                                        </span>
                                        @endif
                                    </p>
                                </div>


                            </div>
                        </x-slot>
                        <x-slot name="title">

                        </x-slot>
                        <x-slot name="status">
                            @if($hole->PumpStatus)
                                <x-tailwind-status.status color="green">
                                    پمپ روشن
                                </x-tailwind-status.status>
                            @else
                                <x-tailwind-status.status color="red">
                                    پمپ خاموش
                                </x-tailwind-status.status>
                            @endif
                        </x-slot>


                        <p class="my-1 text-sm">
                        </p>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">

                                بروزرسانی:
                                <p style="direction: ltr;text-align: left;display: inline-block;">
{{--                                    {{$hole->updated_at? verta($hole->updated_at)->format('H:i Y/m/d ') :'--'}}--}}

                                    {{ $hole->getLastTempDateTime() }}
                                </p>
                            </x-tailwind-badge.badge>

                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                {{ $hole->HoleMobile }}
                            </x-tailwind-badge.badge>
                            @if($hole->HasDevice())
                                <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                    ایستگاه دارد

                                </x-tailwind-badge.badge>

                            @else
                                <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                    ایستگاه ندارد

                                </x-tailwind-badge.badge>
                            @endif
                            {{--
@php($data_loger=$hole->get_data_loger())

@if($data_loger)
<x-tailwind-badge.badge class="m-1 p-1" color="blue">
    کددستگاه:
    {{$data_loger->code}}
</x-tailwind-badge.badge>
@endif
--}}
                            @if(isset($holesArray[$hole->id]['data_logger']))

                                @if($holesArray[$hole->id]['data_logger'])

                                    <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                        کددستگاه:
                                        {{$holesArray[$hole->id]['data_logger']}}
                                    </x-tailwind-badge.badge>

                                @else

                                    <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                        دیتا لاگر ندارد
                                    </x-tailwind-badge.badge>

                                @endif

                            @endif

                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                سطح زیرکشت:

                                {{$hole->CultivatedArea}}

                            </x-tailwind-badge.badge>

                            @if(isset($holesArray[$hole->id]['area']))
                            <x-tailwind-badge.badge  class="m-1 p-1" color="gray" >


                                مساحت
                                باغ ها
                                :
                                {{$holesArray[$hole->id]['area']??'--'}}
{{--                                {{round($area_piecs/10000,2)}}--}}
                                هکتار



                            </x-tailwind-badge.badge>
                            @endif

                        </x-slot>

                        <x-tailwind-modal.confirm-delete id="{{ $hole->id }}"/>

                        <x-slot name="buttons">
                            <x-tailwind-btn.link-btn
                                    href="{{url(route('nAdmin.edit-grow-level-hole', ['hole_id'=>$hole->id]))}}"
                                    tooltip="تغییرمرحله رشد باغ های ایستگاه"
                                    color="green"
                                    class="p-1 mr-2">
                                <svg  class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path fill="currentColor" d="M26 13a4.005 4.005 0 0 0 4-4V6h-3a3.98 3.98 0 0 0-2.747 1.106A6 6 0 0 0 19 4h-3v3a6.007 6.007 0 0 0 6 6h1v13H11v-5h1a4.005 4.005 0 0 0 4-4v-3h-3a3.98 3.98 0 0 0-2.747 1.106A6 6 0 0 0 5 12H2v3a6.007 6.007 0 0 0 6 6h1v5H2v2h28v-2h-5V13Zm-1-3a2 2 0 0 1 2-2h1v1a2 2 0 0 1-2 2h-1Zm-14 8a2 2 0 0 1 2-2h1v1a2 2 0 0 1-2 2h-1Zm-2 1H8a4.005 4.005 0 0 1-4-4v-1h1a4.005 4.005 0 0 1 4 4Zm14-8h-1a4.005 4.005 0 0 1-4-4V6h1a4.005 4.005 0 0 1 4 4Z"/></svg>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{url(route('nAdmin.chart-water-owners', ['hole_id'=>$hole->id]))}}"
                                    tooltip="نمایش نمودار آبیاری کشاورزان"
                                    color="purple"
                                    class="p-1 mr-2">
                                <svg  class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16"><path fill="currentColor" d="M15.985 8.5H8.207l-5.5 5.5a8 8 0 0 0 13.277-5.5zM2 13.292A8 8 0 0 1 7.5.015v7.778zM8.5.015V7.5h7.485A8 8 0 0 0 8.5.015"/></svg>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.export-hole', $hole) }}"
                                    color="gray"
                                    tooltip="دریافت خروجی ایستگاه "

                                    class="p-1 mr-2">
                                <x-icons.export class="w-4 h-4"></x-icons.export>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.edit-hole-media', $hole) }}"
                                    color="purple"
                                    tooltip="آپلود گیف به همراه یادداشت "
                                    class="p-1 mr-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                     viewBox="0 0 16 16">
                                    <path fill="currentColor" fill-rule="evenodd"
                                          d="M14 4.5V14a2 2 0 0 1-2 2H9v-1h3a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5L14 4.5ZM3.278 13.124a1.403 1.403 0 0 0-.14-.492a1.317 1.317 0 0 0-.314-.407a1.447 1.447 0 0 0-.48-.275a1.88 1.88 0 0 0-.636-.1c-.361 0-.67.076-.926.229a1.48 1.48 0 0 0-.583.632a2.136 2.136 0 0 0-.199.95v.506c0 .272.035.52.105.745c.07.224.177.417.32.58c.142.162.32.288.533.377c.215.088.466.132.753.132c.268 0 .5-.037.697-.111a1.29 1.29 0 0 0 .788-.77c.065-.174.097-.358.097-.551v-.797H1.717v.589h.823v.255c0 .132-.03.254-.09.363a.67.67 0 0 1-.273.264a.967.967 0 0 1-.457.096a.87.87 0 0 1-.519-.146a.881.881 0 0 1-.305-.413a1.785 1.785 0 0 1-.096-.615v-.499c0-.365.078-.648.234-.85c.158-.2.38-.301.665-.301a.96.96 0 0 1 .3.044c.09.03.17.071.236.126a.689.689 0 0 1 .17.19a.797.797 0 0 1 .097.25h.776Zm1.353 2.801v-3.999H3.84v4h.79Zm1.493-1.59v1.59h-.791v-3.999H7.88v.653H6.124v1.117h1.605v.638H6.124Z"/>
                                </svg>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{url(route('nAdmin.water-test', ['hid'=>$hole->id]))}}"
                                    color="pink"
                                    tooltip=" آزمایش آب چاه "
                                    class="p-1 mr-2">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                                    <mask id="ipSExperiment0">
                                        <g fill="none" stroke="#fff" stroke-width="4">
                                            <path stroke-linecap="round" d="M12 4h24"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="m10.777 30l7.242-14.961V4h12.01v11.039L37.245 30"/>
                                            <path fill="#fff" stroke-linejoin="round"
                                                  d="M7.794 43.673a3.273 3.273 0 0 1-1.52-4.372L10.777 30S18 35 24 30c6-5 13.246 0 13.246 0l4.49 9.305A3.273 3.273 0 0 1 38.787 44H9.22c-.494 0-.981-.112-1.426-.327Z"/>
                                        </g>
                                    </mask>
                                    <path fill="currentColor" d="M0 0h48v48H0z" mask="url(#ipSExperiment0)"/>
                                </svg>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.add-owner', $hole) }}"
                                    color="green"
                                    tooltip="ثبت کشاورز جدید "

                                    class="p-1 mr-2">
                                <x-icons.add class="w-4 h-4"></x-icons.add>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.add-agent', $hole) }}"
                                    color="blue"
                                    tooltip="ثبت متصدی جدید "

                                    class="p-1 mr-2">
                                <x-icons.add class="w-4 h-4"></x-icons.add>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.add-agricul', $hole) }}"
                                    color="yellow"
                                    tooltip="ثبت کارشناس جدید "
                                    class="p-1 mr-2">
                                <x-icons.add class="w-4 h-4"></x-icons.add>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.show-hole', $hole) }}"
                                    color="blue"
                                    tooltip="نمایش جزئیات چاه "
                                    class="p-1 mr-2">
                                <x-icons.view class="w-4 h-4"></x-icons.view>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.weather-hole', $hole) }}"
                                    color="purple"
                                    tooltip="نمایش وضعیت جوی"
                                    class="p-1 mr-2">
                                <x-icons.weather class="w-4 h-4"></x-icons.weather>
                            </x-tailwind-btn.link-btn>

                            <x-tailwind-btn.menu-btn
                                    color="gray"
                                    class="p-1 mr-2">
                                <x-tailwind-btn.menu-btn-link-item href="{{ route('nAdmin.add-rain', ['hole_id'=>$hole->id]) }}">
                                    <div class="flex">
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16"><path fill="currentColor" d="M4.158 12.025a.5.5 0 0 1 .316.633l-.5 1.5a.5.5 0 1 1-.948-.316l.5-1.5a.5.5 0 0 1 .632-.317m3 0a.5.5 0 0 1 .316.633l-1 3a.5.5 0 1 1-.948-.316l1-3a.5.5 0 0 1 .632-.317m3 0a.5.5 0 0 1 .316.633l-.5 1.5a.5.5 0 1 1-.948-.316l.5-1.5a.5.5 0 0 1 .632-.317m3 0a.5.5 0 0 1 .316.633l-1 3a.5.5 0 1 1-.948-.316l1-3a.5.5 0 0 1 .632-.317m.247-6.998a5.001 5.001 0 0 0-9.499-1.004A3.5 3.5 0 1 0 3.5 11H13a3 3 0 0 0 .405-5.973"/></svg>
                                        <span class="mr-2 ml-auto">ثبت مقدار بارش</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>

                                {{--                            <x-tailwind-btn.menu-btn-link-item href="{{ route('nAdmin.edit-hole-media', $hole) }}">--}}
                                {{--                                <div class="flex">--}}
                                {{--                                    <x-icons.edit class="w-4 h-4"></x-icons.edit>--}}
                                {{--                                    <span class="mr-2 ml-auto">ویرایش چندرسانه ای</span>--}}
                                {{--                                </div>--}}
                                {{--                            </x-tailwind-btn.menu-btn-link-item>--}}
                                <x-tailwind-btn.menu-btn-link-item href="{{ route('nAdmin.owners', ['hid'=>$hole]) }}">
                                    <div class="flex">
                                        <x-icons.view class="w-4 h-4"></x-icons.view>
                                        <span class="mr-2 ml-auto">لیست کشاورزان</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>
                                <x-tailwind-btn.menu-btn-link-item href="{{ route('nAdmin.pieces', ['hid'=>$hole->id]) }}">
                                    <div class="flex">
                                        <x-icons.view class="w-4 h-4"></x-icons.view>
                                        <span class="mr-2 ml-auto">لیست قطعات</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>
                                <x-tailwind-btn.menu-btn-link-item href="{{ route('nAdmin.devices', ['hid'=>$hole->id]) }}">
                                    <div class="flex">
                                        <x-icons.view class="w-4 h-4"></x-icons.view>
                                        <span class="mr-2 ml-auto">لیست دستگاها</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>
                                <x-tailwind-btn.menu-btn-link-item
                                        href="{{ route('nAdmin.i-sms', ['from'=>$hole->HoleMobile]) }}">
                                    <div class="flex">
                                        <x-icons.view class="w-4 h-4"></x-icons.view>
                                        <span class="mr-2 ml-auto">لیست پیام های دریافتی</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>
                                <x-tailwind-btn.menu-btn-link-item
                                        href="{{ route('nAdmin.o-sms', ['to'=>$hole->HoleMobile]) }}">
                                    <div class="flex">
                                        <x-icons.view class="w-4 h-4"></x-icons.view>
                                        <span class="mr-2 ml-auto">لیست پیام های ارسالی</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>
                                <x-tailwind-btn.menu-btn-link-item
                                        href="{{ route('nAdmin.agricultures', ['hid'=>$hole]) }}">
                                    <div class="flex">
                                        <x-icons.view class="w-4 h-4"></x-icons.view>
                                        <span class="mr-2 ml-auto">لیست کارشناسان</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>
                                <x-tailwind-btn.menu-btn-link-item href="{{ route('nAdmin.edit-hole-sumtemps', $hole) }}">
                                    <div class="flex">
                                        <x-icons.edit class="w-4 h-4"></x-icons.edit>
                                        <span class="mr-2 ml-auto">بروزرسانی داده</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-link-item>
                                <x-tailwind-btn.menu-btn-item color="red"
                                                              onclick="showModal('delete-modal-{{ $hole->id }}')">
                                    <div class="flex">
                                        <x-icons.delete class="w-4 h-4"></x-icons.delete>
                                        <span class="mr-2 ml-auto">حذف</span>
                                    </div>
                                </x-tailwind-btn.menu-btn-item>
                            </x-tailwind-btn.menu-btn>

                        </x-slot>
                    </x-tailwind-list.item>
                </div>
            @endforeach
            </div>
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $holes->links() }}</div>

</div>
