{{--
<div>
    @push('head')
<script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
<script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
<script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
<link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    @push('scripts')
            <script>
                $(document).ready(function() {
                    $("#end_time_sms").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function(unix){
                            livewire.emit('setSMSEndTime', String(unix));
                        },
                    });
                    $("#start_time_sms").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function(unix){
                            livewire.emit('setSMSStartTime', String(unix));
                        },
                    });
                    $("#end_time_call").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function(unix){
                            livewire.emit('setCallEndTime', String(unix));
                        },
                    });
                    $("#start_time_call").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function(unix){
                            livewire.emit('setCallStartTime', String(unix));
                        },
                    });
                });
            </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">

            تنظیمات پیامک و تلفن گویا
            باغ
            {{session('piece_name')}}
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <div class="flex justify-start text-yellow-600">
                    <x-icons.inform class="w-7 h-7 "/>
                    <h3 class="text-base">
                        دریافت هشدار ها از طریق
                        پیامک
                    </h3>
                </div>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="is_active_sms" name="active-sms" type="radio" class="form-radio h-5 w-5" value="1"><span class="mr-2">فعال</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="is_active_sms" name="inactive-sms" type="radio" class="form-radio h-5 w-5" value="0"><span class="mr-2">غیرفعال</span>
                    </label>
                </div>
            </div>

            @if(!$all_sms)
            <div class="col-span-6 sm:col-span-4">
                <x-label for="start_time_sms" value="ساعت شروع"/>
                <x-input wire:ignore id="start_time_sms" type="text" class="time mt-1 block w-full border-gray-400" value="" />
                <x-input-error for="start_time_sms" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="end_time_sms" value="ساعت پایان"/>
                <x-input wire:ignore id="end_time_sms" type="text" class="time mt-1 block w-full border-gray-400" value="" />
                <x-input-error for="end_time_sms" class="mt-2"/>
            </div>
            @endif

            <div class="col-span-6 sm:col-span-4">
                <x-label for="end_date" value=""/>
                <div class="mb-1"></div>
                <label
                    class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                    <input type="radio"
                           wire:loading.attr="disable"
                           wire:model.lazy="all_sms"
                           name="type2"
                           value="1"
                           checked
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                    فعال در تمامی ساعات
                </label>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="end_date" value=""/>
                <div class="mb-1"></div>
                <label
                    class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                    <input type="radio"
                           wire:loading.attr="disable"
                           wire:model.lazy="all_sms"
                           name="type2"
                           value="0"
                           checked
                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                    انتخاب بازه زمانی
                </label>
            </div>


            <div class="col-span-6 sm:col-span-4">
                <hr>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <div class="flex justify-start text-blue-600">
                    <x-icons.call class="w-7 h-7 "/>
                    <h3 class="text-base">
                        دریافت هشدار ها از طریق
                        تماس تلفنی
                    </h3>
                </div>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="active_call" name="active_call" type="radio" class="form-radio h-5 w-5" value="1"><span class="mr-2">فعال</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="inactive_call" name="active_call" type="radio" class="form-radio h-5 w-5" value="0"><span class="mr-2">غیرفعال</span>
                    </label>
                </div>
            </div>
            @if(!$all_call)
            <div class="col-span-6 sm:col-span-4">
                <x-label for="start_time_call" value="ساعت شروع"/>
                <x-input wire:ignore id="start_time_call" type="text" class="mt-1 block w-full border-gray-400 time" value="" />
                <x-input-error for="start_time_call" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="end_time_call" value="ساعت پایان"/>
                <x-input wire:ignore id="end_time_call" type="text" class="mt-1 block w-full border-gray-400 time" value="" />
                <x-input-error for="end_time_call" class="mt-2"/>
            </div>
            @endif

            <div class="col-span-6 sm:col-span-4">
                            <x-label for="end_date" value=""/>
                            <div class="mb-1"></div>
                            <label
                                class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                                <input type="radio"
                                       wire:loading.attr="disable"
                                       wire:model.lazy="all_call"
                                       name="type"
                                       value="1"
                                       checked
                                       class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                                فعال در تمامی ساعات
                            </label>
                        </div>
            <div class="col-span-6 sm:col-span-4">
                            <x-label for="end_date" value=""/>
                            <div class="mb-1"></div>
                            <label
                                class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                                <input type="radio"
                                       wire:loading.attr="disable"
                                       wire:model.lazy="all_call"
                                       name="type"
                                       value="0"
                                       checked
                                       class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                               انتخاب بازه زمانی
                            </label>
                        </div>

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button class="p-2">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>
</div>
--}}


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
                $("#sms_end_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setSMSEndTime', String(unix));
                    },
                });
                $("#sms_start_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setSMSStartTime', String(unix));
                    },
                });
                $("#call_end_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setCallEndTime', String(unix));
                    },
                });
                $("#call_start_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setCallStartTime', String(unix));
                    },
                });
            });
        </script>
    @endpush

    <x-form-section submit="storeOwner">

        <x-slot name="title">

            تنظیمات پیامک و تلفن گویا
            باغ
            {{session('piece_name')}}
        </x-slot>

        <x-slot name="description"></x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <div class="flex justify-start text-yellow-600">
                    <x-icons.inform class="w-7 h-7 "/>
                    <h3 class="text-base">
                        دریافت هشدار ها از طریق
                        پیامک
                    </h3>
                </div>
            </div>

            <div class="col-span-6">
                <label class="inline-flex items-center mt-3 ml-2">
                    <input value="0" wire:model.lazy="sms" name="sms" type="radio"
                           class="form-radio h-5 w-5">
                    <span class="mr-2 text-gray-700">غیرفعال</span>
                </label>
                <label class="inline-flex items-center mt-3 ml-2">
                    <input value="1" wire:model.lazy="sms" name="sms" type="radio"
                           class="form-radio h-5 w-5">
                    <span class="mr-2 text-gray-700">فعال در تمامی ساعات</span>
                </label>
                <label class="inline-flex items-center mt-3 ml-2">
                    <input value="2" wire:model.lazy="sms" name="sms" type="radio"
                           class="form-radio h-5 w-5">
                    <span class="mr-2 text-gray-700">برنامه زمانی</span>
                </label>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sms_start_time" value="زمان شروع"/>
                <x-input id="sms_start_time" type="text"
                         class="mt-1 block w-full border-gray-400" wire:ignore value="{{ $sms_start_time }}"
                />
                <x-input-error for="sms_start_time" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sms_end_time" value="زمان پایان"/>
                <x-input id="sms_end_time" type="text"
                         class="mt-1 block w-full border-gray-400" wire:ignore value="{{ $sms_end_time }}"
                />
                <x-input-error for="sms_end_time" class="mt-2"/>
            </div>

            <hr class="col-span-6">

            <div class="col-span-6 sm:col-span-4">
                <div class="flex justify-start text-blue-600">
                    <x-icons.call class="w-7 h-7 "/>
                    <h3 class="text-base">
                        دریافت هشدار ها از طریق
                        تماس تلفنی
                    </h3>
                </div>
            </div>

            <div class="col-span-6">
                <label class="inline-flex items-center mt-3 ml-2">
                    <input value="0" wire:model.lazy="call" name="call" type="radio"
                           class="form-radio h-5 w-5">
                    <span class="mr-2 text-gray-700">غیرفعال</span>
                </label>
                <label class="inline-flex items-center mt-3 ml-2">
                    <input value="1" wire:model.lazy="call" name="call" type="radio"
                           class="form-radio h-5 w-5">
                    <span class="mr-2 text-gray-700">فعال در تمامی ساعات</span>
                </label>
                <label class="inline-flex items-center mt-3">
                    <input value="2" wire:model.lazy="call" name="call" type="radio"
                           class="form-radio h-5 w-5">
                    <span class="mr-2 text-gray-700">برنامه زمانی</span>
                </label>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="call_start_time" value="زمان شروع"/>
                <x-input id="call_start_time" type="text"
                         class="mt-1 block w-full border-gray-400" wire:ignore value="{{ $call_start_time }}"
                />
                <x-input-error for="call_start_time" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="call_end_time" value="زمان پایان"/>
                <x-input id="call_end_time" type="text"
                         class="mt-1 block w-full border-gray-400" wire:ignore value="{{ $call_end_time }}"
                />
                <x-input-error for="call_end_time" class="mt-2"/>
            </div>

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button class="p-2">
                ذخیره
            </x-button>
        </x-slot>

    </x-form-section>

</div>
