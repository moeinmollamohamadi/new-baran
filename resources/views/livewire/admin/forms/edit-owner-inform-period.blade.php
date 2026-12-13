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

        <x-slot name="form">

            <div class="col-span-6">
                <x-label value="پیامک"/>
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

            <div class="col-span-6">
                <x-label value="تماس"/>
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

            <x-button color="green" class="p-2">
                ذخیره
            </x-button>
        </x-slot>

    </x-form-section>

</div>
