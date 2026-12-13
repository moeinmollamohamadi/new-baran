<div>
    <x-admin.breadcrumb title="لیست همکاران "/>

    @extends('layouts.style-water-level')

    <div class="w-full text-right px-2 py-2">


        <div class="lg:flex justify-content-start gap-4">
            <input type="search" wire:model.debounce.2s="search" wire:loading.attr="disabled"
                   class="w-full mb-1 pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 bg-white md:w-1/3 border-0 text-gray-600 font-medium"
                   placeholder="جست و جو ..">
            <select wire:loading.class="bg-gray-100" wire:target="dev_id" wire:model="dev_id"
                    class="w-full mb-1 rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

                <option value="0">انتخاب کنید</option>
                @foreach($devices as $dev)
                    <option value="{{ $dev->id }}">
                        {{$dev->number}}
                        -
                        {{ $dev->name }}
                    </option>
                @endforeach

            </select>
            <div class="">
                <div class="lg:flex justify-between items-center">
                    <div class=" rounded-lg relative mr-2">
                        <a href="{{route('nAdmin.add-api-device-water-level',['water_level_id'=>$device->id??null] )}}"
                           class="rounded-lg inline-flex items-center bg-white hover:text-green-500 focus:outline-none focus:shadow-outline text-gray-500 py-2 px-2 md:px-4">
                    <span class="md:ml-2">
                            <x-icons.plus class="w-5 h-5"/>
                    </span>
                            <span class="hidden md:block">
                         انتصاب همکار جدید
                    </span>
                        </a>
                    </div>

                </div>
            </div>

        </div>

    </div>


    @if($device)
        @php($date=$device->LasteData())
        @if(isset($date['volume'])&&$date['volume']!='--')
            @php($darsad=($date['volume']*100)/$device->volume)
        @else
            @php($darsad=5)
        @endif
        <div class="mt-4 p-2 border border-2 border-blue-700 text-center text-bold bg-blue-50 rounded ">
            <h3 class="font-bold text-right text-lg py-2">
                {{ $device->number??'---' }}-
                دستگاه سطح آب
                {{ $device->name }}
            </h3>
            <div class="flex justify-start items-center gap-2">
                <div class="mx-1">
                    <div class="pool-container">
                        <div  class="@if($device->type==1) pool1 @elseif($device->type==2) pool2 @endif ">
                            <div style="height: {{$darsad}}%;" class="water"></div>
                        </div>
                    </div>
                </div>
                <div class="mx-1 text-blue-700 font-bold text-lg text-right">
                    <ul class="text-sm font-weight-normal" style="font-weight: normal">
                        <li class="">
                            شوری آب:
                            <span class="font-bold text-blue-700">
                                        {{$date['saltiness']}}
                                        </span>
                        </li>
                        <li class="pt-2">
                            اکسیژن آب:
                            <span class="font-bold text-blue-700">
                                        {{$date['oxygen']}}%
                                         </span>
                        </li>
                        <li class="pt-2">
                            حجم آب موجود در استخر
                            :
                            <span class="font-bold text-blue-700">
                                            {{$date['volume']}}
                                            لیتر
                                        </span>


                        </li>
                        <li class="pt-2">
                            بروزرسانی
                            :
                            <p class="font-bold text-purple-700" style="direction: ltr;text-align: left;display: inline-block">
                                {{$date['update_at']}}
                            </p>
                        </li>

                    </ul>


                </div>
            </div>

            <div class="w-full text-xs flex mt-2 flex-wrap items-center justify-right">
                <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                    چاه
                    :
                    @if($device->Hole())
                        {{ $device->Hole()->Name }}
                    @else
                        بدون چاه
                    @endif
                </x-tailwind-badge.badge>
                <x-tailwind-badge.badge class="m-1 p-1" color="green">
                    نوع
                    :
                    @if($device->type==1)

                        مستطیل
                    @elseif($device->type==2)

                        ذوزنقه
                    @else
                        --
                    @endif
                </x-tailwind-badge.badge>

                <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                    شماره سیمکارت
                    :
                    {{ $device->sim_number ?? '--' }}
                </x-tailwind-badge.badge>

                <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                    فاصله سنسورتالبه استخر
                    :

                    {{$device->distance}}سانتی متر


                </x-tailwind-badge.badge>
                <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                    حجم استخر
                    :

                    {{$device->volume}}مترمکعب


                </x-tailwind-badge.badge>


            </div>

        </div>
    @endif

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($apis as $key=> $api)

                <x-tailwind-list.item>

                    <x-slot name="status">
                    </x-slot>

                    <x-slot name="rslot">
                        <div class="lg:flex justify-start items-center">
                            <div>
                                <x-icons.api class="rounded-full w-16 h-16 border border-gray-500"></x-icons.api>

{{--                                <img title="{{ $owner->full_name }}" src="{{url($photo_url?$photo_url->address:'images/profile.png') }}"--}}
{{--                                     class="rounded-full w-16 h-16 border border-gray-500"/>--}}

                            </div>

                            <div class="font-bold text-lg mx-1">
                                {{ $api->name }}

                            </div>

                        </div>


                        {{-- <x-icons.farmer class="w-12 h-12 hidden md:block"/>--}}
                    </x-slot>


                    <x-slot name="title">
                    </x-slot>


                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            شماره تماس رابط
                            :

                            {{ $api->contact_mobile }}


                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">


                            {{ $api->contact_name }}


                        </x-tailwind-badge.badge>

                    </x-slot>
                    <x-tailwind-modal.javascript-modal id="delete-modal-{{$api->id}}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                        <div class="grid gap-4">
                            <h3 class="text-1xl font-bold">تایید حذف</h3>
                            <p>آیا از حذف

                                همکار
                                {{ $api->name }}
                                از دستگاه
                                {{$device->name}}
                                مطمعن هستید؟</p>
                            <div>
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('delete-modal-{{$api->id}}')">
                                    انصراف
                                </button>
                                <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                                        @click="hideModal('delete-modal-{{$api->id}}')"
                                        wire:click="delete({{$api->id}})">
                                    حذف
                                </button>
                            </div>
                        </div>
                    </x-tailwind-modal.javascript-modal>

                    <x-slot name="buttons">

                        <x-tailwind-btn.btn
                                color="red"
                                tooltip="حذف همکار از این دستگاه"
                                onclick="showModal('delete-modal-{{$api->id}}')"
                                class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.btn>



                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    {{--    <div class="mt-2">{{ $devices->links() }}</div>--}}

</div>
