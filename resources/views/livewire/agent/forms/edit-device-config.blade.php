<div>

    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    @push('scripts')
        <script>
            $(document).ready(function () {
                $("#end_config").pDatepicker({
                    format: 'HH',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('end_config', String(unix));
                    },
                });
                $("#start_config").pDatepicker({
                    format: 'HH',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('start_config', String(unix));
                    },
                });

            });

        </script>
    @endpush


    <x-form-section submit="storeTime">


        <x-slot name="form">

            @if (session()->has('success'))
                <div class="col-span-6 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                    {{ session('success') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="col-span-6 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif

            {{--
                        <x-tailwind-modal.confirm-modal id="state_sensor{{$device->id}}" >
                            <x-slot name="content">
                                <h3 class="text-xl text-center font-bold">
                                    تغییر وضعیت سنسور امنیتی
                                </h3>
                                <br>
                                <div class="text-lg text-center ">
                                    آیا نسبت به
                                    @if($device->PIR_Status)

                                        <span class="text-red-600">
                                                              غیر فعالساز

                                                    </span>

                                    @else

                                        <span class="text-green-600">
                                                         فعالسازی
                                                    </span>


                                    @endif

                                    سنسور امنیتی

                                    مطمئن هستید؟؟
                                </div>


                                <br>
                                <div>
                                    <button class="inline text-lg text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                            @click="hideModal('modal-modal-state_sensor{{$device->id}}')">
                                        انصراف
                                    </button>
                                    <button class="inline text-lg text-red-500 hover:bg-red-200 text-center rounded p-2"
                                            wire:click="state_sensor('{{ $device->id }}')">
                                        تایید
                                    </button>
                                </div>
                            </x-slot>
                        </x-tailwind-modal.confirm-modal>
            --}}

            <div class="col-span-6 sm:col-span-6 ">کانفیگ وضعیت عملکرد سنسور امنیتی دستگاه
                @if($device)
                    <span class="text-green-600 font-extrabold">
                         {{ $device->type->name }}
                    </span>
                @endif
                از چاه
                @if($hole)
                    <span class="text-green-600 font-extrabold">
                         {{ $hole['Name'] }}
                    </span>
                @endif
            </div>


            <div class="form-group col-span-6 sm:col-span-4 ">
                <div class="checkbox ">
                    @if($device->PIR_Status)
                        <div>

                            <p class="text-green-700 font-bold">
                                ** سنسور امنیتی دستگاه فعال میباشد
                            </p>
                            <p class="text-gray-700 text-xs py-3">
                                چنانچه دزدگیر همچنان غیرفعال باقی مانده میتوانید آن را غیرفعال کنید
                            </p>


                            {{--
                                                        <div>
                                                            <a x-on:click="showModal('modal-modal-state_sensor{{$device->id}}')"  class="xl:inline block text-center my-2 text-red-700  border-red-700  border  text-xs	hover:bg-red-700 hover:text-white py-2 px-4 rounded">
                                                                غیرفعال سازی سنسور
                                                            </a>
                                                        </div>
                            --}}
                        </div>
                    @else
                        <div>

                            <p class="text-red-700 font-bold">
                                ** سنسور امنیتی دستگاه غیر فعال می باشد
                            </p>
                            <p class="text-gray-700 text-xs py-3">
                                چنانچه دزدگیر همچنان فعال باقی مانده میتوانید آن را غیرفعال کنید
                            </p>

                            {{--
                                                        <div>
                                                            <a x-on:click="showModal('modal-modal-state_sensor{{$device->id}}')"  class="xl:inline block text-center my-2 text-green-700  border-green-700  border  text-xs	hover:bg-green-700 hover:text-white py-2 px-4 rounded">
                                                                فعال سازی سنسور
                                                            </a>
                                                        </div>
                            --}}
                        </div>
                    @endif
                </div>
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
                                    wire:click="SetState('1')">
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
                                    wire:click="SetState('0')">
                                تایید
                            </button>
                        </div>
                    </x-slot>
                </x-tailwind-modal.confirm-modal>
                <div class="lg:flex justify-between col-span-6 sm:col-span-4 ">
                    <div>
                        <a x-on:click="showModal('modal-modal-deactiv_sensor{{$device->id}}')"
                           class="xl:inline block text-center my-2 text-red-700  border-red-700  border  text-xs	hover:bg-red-700 hover:text-white py-2 px-4 rounded">
                            غیرفعال سازی سنسور
                        </a>
                    </div>
                    <div>
                        <a x-on:click="showModal('modal-modal-activ_sensor{{$device->id}}')"
                           class="xl:inline block text-center my-2 text-green-700  border-green-700  border  text-xs	hover:bg-green-700 hover:text-white py-2 px-4 rounded">
                            فعال سازی سنسور
                        </a>
                    </div>
                </div>
            </div>


            <div class="col-span-6 sm:col-span-6 ">
                کانفیگ زمان عملکرد سنسور امنیتی دستگاه
                @if($device)
                    <span class="text-green-600 font-extrabold">
                         {{ $device->type->name }}
                    </span>
                @endif
                از چاه
                @if($hole)
                    <span class="text-green-600 font-extrabold">
                         {{ $hole['Name'] }}
                    </span>
                @endif
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="end_config" value="از ساعت:"/>
                <x-input id="end_config" type="text" class="mt-1 block w-full border-gray-400" wire:ignore
                         value="{{$PIR_On_TIME}}"/>
                <x-input-error for="end_config" class="mt-2"/>
            </div>


            <div class="col-span-6 sm:col-span-4">
                <x-label for="start_config" value="تا ساعت :"/>
                <x-input id="start_config" type="text" class="mt-1 block w-full border-gray-400" wire:ignore
                         value="{{$PIR_OFF_TIME}}"/>
                <x-input-error for="start_config" class="mt-2"/>
            </div>


        </x-slot>


        <x-slot name="actions">

            <x-action-message class="ml-3" on="store">
                ذخیره شد.
            </x-action-message>

            <x-button class="p-2">
                ذخیره ساعات فعالسازی دزدگیر
            </x-button>
        </x-slot>

    </x-form-section>


</div>
