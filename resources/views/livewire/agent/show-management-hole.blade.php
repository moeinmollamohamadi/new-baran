<div>

        <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>
        <x-select-box model="get_hole_id" class="mt-4">
            <x-slot name="options">
                @foreach($holes as $hol)
                    <option value="{{ $hol->id }}">
                        {{$hol->id}}
                        -
                        چاه
                        {{ $hol->Name }}
                    </option>
                @endforeach
            </x-slot>
        </x-select-box>


@if($control_pumps)
    <div class="mt-4">
        @if (session()->has('error'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                {{ session('error') }}
            </div>
        @endif
        @if (session()->has('success'))
            <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                {{ session('success') }}
            </div>
        @endif


        <x-tailwind-list.list>
            @foreach($control_pumps as $control_pump)
                <?php
                $last_date_control_pump=$control_pump->GetLastStatus();
                    $voltazh_control_pump=$control_pump->GetLastVoltazh();

                    $hole=$control_pump->Hole();
                ?>
            <x-tailwind-list.item>

                    <x-slot name="rslot">
                        <div class="w-full flex-column">
                        </div>
                    </x-slot>

                    <x-slot name="status">
                        @if($last_date_control_pump)
                            @if($last_date_control_pump->status)
                                <x-tailwind-status.status color="green">
                                    پمپ روشن
                                </x-tailwind-status.status>
                            @else
                                <x-tailwind-status.status color="red">
                                    پمپ خاموش
                                </x-tailwind-status.status>
                            @endif

                            @else
                                <x-tailwind-status.status color="red">
                                    ارتباط برقرار نشده
                                </x-tailwind-status.status>

                        @endif
                    </x-slot>
                <x-slot name="title" >
                    <div class="text-center">
                        کنترل پمپ

                        <span class="text-blue-700 font-bold">{{ $control_pump->type->name }}</span>
                        شماره
                        <span class="text-blue-700 font-bold">{{ $control_pump->number }}</span>
                    </div>
                </x-slot>
                <div class="my-1 text-sm text-center">
                    آخرین  ارتباط
                    :


                    @if($last_date_control_pump)
                        در
                        تاریخ
                        <p class="inline-block" style="direction: ltr;">
                            {{verta($last_date_control_pump->updated_at)->format('Y/m/d H:i')}}
                        </p>
                        وضعیت موتور
                    @if($last_date_control_pump->status)
                            <span class="font-bold text-green-600 text-lg">روشن</span>
                        @else
                            <span class="font-bold text-red-600 text-lg">خاموش</span>

                        @endif
                        بوده است.
                    @else
                        برقرار نشده.

                    @endif
                    <div class="block text-purple-700 text-center text-sm">
                        <u class="mx-2 font-bold">V1:{{$voltazh_control_pump->v1}}</u>
                        <u class="mx-2 font-bold">V2:{{$voltazh_control_pump->v2}}</u>
                        <u class="mx-2 font-bold">V3:{{$voltazh_control_pump->v3}}</u>
                    </div>

                </div>


                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            چاه
                            :
                            @if($hole)
                                {{ $hole->Name }}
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

                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                شارژسیمکارت
                                :
                                ٪{{ $control_pump->sim_charge ?? '--' }}

                            </x-tailwind-badge.badge>
                        @endif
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

{{--                        <x-tailwind-modal.confirm-modal id="money{{$hole->id}}">--}}
{{--                            <x-slot name="content">--}}
{{--                                <h3 class="text-xl text-center font-bold">--}}
{{--                                    تغییر قیمت آب چاه--}}
{{--                                    <span class="text-green-600">{{ $hole->Name }}</span>--}}
{{--                                </h3>--}}
{{--                                <br>--}}
{{--                                <form wire:submit.prevent="change_price({{ $hole->id }})">--}}
{{--                                    <div class="col-span-6 sm:col-span-4" style="direction: ltr">--}}
{{--                                        <x-label for="price" value=":قیمت(تومان)"/>--}}
{{--                                        <x-input wire:change="$set('price',$event.target.value)" type="number"--}}
{{--                                                 class="mt-1 block w-full border-gray-400"--}}
{{--                                                 value="{{ $hole->UnitPrice }}"/>--}}
{{--                                        <x-input-error for="price" class="mt-2"/>--}}
{{--                                    </div>--}}
{{--                                    <br>--}}
{{--                                    <div>--}}
{{--                                        <a class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"--}}
{{--                                           @click="hideModal('modal-modal-money{{$hole->id}}')">--}}
{{--                                            انصراف--}}
{{--                                        </a>--}}
{{--                                        <button type="submit"--}}
{{--                                                class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"--}}

{{--                                        >--}}
{{--                                            تایید--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                </form>--}}
{{--                            </x-slot>--}}

{{--                        </x-tailwind-modal.confirm-modal>--}}

                        <x-tailwind-modal.confirm-modal id="on-pump{{$control_pump->id}}">
                            <x-slot name="content">
                                <h3 class="text-xl text-center font-bold">
                                    روشن کردن پمپ چاه
                                    <span class="text-green-600">
                                       @if($control_pump->Hole())
                                            {{ $control_pump->Hole()->Name }}
                                        @else
                                            بدون چاه
                                        @endif

                                    </span>
                                </h3>
                                <br>
                                <div class="text-lg text-center ">
                                    آیا نسبت به
                                        <span class="text-green-600">

                                        روشن کردن پمپ
                                            چاه
                                             @if($control_pump->Hole())
                                                {{ $control_pump->Hole()->Name }}
                                            @else
                                                بدون چاه
                                            @endif

                                        </span>


                                    مطمعن هستید؟؟
                                </div>


                                <br>
                                <div>
                                    <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                            @click="hideModal('modal-modal-on-pump{{$control_pump->id}}')">
                                        انصراف
                                    </button>
                                    <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                            @click="hideModal('modal-modal-on-pump{{$control_pump->id}}')"
                                            wire:click="turnonPumpStatus('{{ $control_pump->id }}')">
                                        تایید
                                    </button>
                                </div>
                            </x-slot>

                        </x-tailwind-modal.confirm-modal>
                        <x-tailwind-modal.confirm-modal id="off-pump{{$control_pump->id}}">
                            <x-slot name="content">
                                <h3 class="text-xl text-center font-bold">
                                    خاموش کردن پمپ چاه
                                    <span class="text-red-600">
                                       @if($hole)
                                            {{ $hole->Name }}
                                        @else
                                            بدون چاه
                                        @endif

                                    </span>
                                </h3>
                                <br>
                                <div class="text-lg text-center ">
                                    آیا نسبت به
                                        <span class="text-red-600">

                                        خاموش کردن پمپ
                                            چاه
                                             @if($hole)
                                                {{ $hole->Name }}
                                            @else
                                                بدون چاه
                                            @endif

                                        </span>


                                    مطمعن هستید؟؟
                                </div>


                                <br>
                                <div>
                                    <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                            @click="hideModal('modal-modal-off-pump{{$control_pump->id}}')">
                                        انصراف
                                    </button>
                                    <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                            @click="hideModal('modal-modal-off-pump{{$control_pump->id}}')"
                                            wire:click="turnoffPumpStatus('{{ $control_pump->id }}')">
                                        تایید
                                    </button>
                                </div>
                            </x-slot>


                        </x-tailwind-modal.confirm-modal>
                        @if($last_date_control_pump)
                        @if($last_date_control_pump->status)
                            <x-tailwind-btn.link-btn
                                    @click="showModal('modal-modal-off-pump{{$control_pump->id}}')"
                                    color="red"
                                    title="خاموش کردن کنترل پمپ"
                                    class="p-1 mr-2">
                                <x-icons.pump class="w-4 h-4"></x-icons.pump>
                                <span class="inline" id="{{$control_pump->id}}"></span>

                            </x-tailwind-btn.link-btn>
                        @else
                            <x-tailwind-btn.link-btn
                                    @click="showModal('modal-modal-on-pump{{$control_pump->id}}')"
                                    color="blue"
                                    title="روشن کردن کنترل پمپ"
                                    class="p-1 mr-2">
                                <x-icons.pump class="w-4 h-4"></x-icons.pump>
                                <span class="inline" id="{{$control_pump->id}}"></span>

                            </x-tailwind-btn.link-btn>
                        @endif
                        @endif


                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>

    </div>

    <div class="mt-2">{{ $control_pumps->links() }}</div>
    @endif

    @push('scripts')
        <script>
            setTimeout(function () {

                window.location.href = window.location;
            }, 75000);
        </script>
        <script type="text/javascript">

                Livewire.on('refresh_sent3', ($id) => {
                    var seconds = 30;
                    setInterval(function () {
                        if (seconds >= 0)
                            document.getElementById($id).innerHTML = seconds--;
                    }, 1100);
                    setTimeout(function () {

                        window.location.href = window.location;
                    }, 30000);
                })

        </script>

    @endpush
</div>
