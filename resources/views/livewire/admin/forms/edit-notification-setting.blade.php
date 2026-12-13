<div>

    <x-form-section submit="store">

        @push('head')
            <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
            <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
        @endpush

        @push('scripts')
            <script>
                $(document).ready(function () {
                    $("#push_at").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function (unix) {
                            livewire.emit('setPushTime', unix);
                        },
                    });

                    $("#sms_at").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function (unix) {
                            livewire.emit('setSMSTime', unix);
                        },
                    });

                    $("#call_at").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function (unix) {
                            livewire.emit('setCallTime', unix);
                        },
                    });
                });
            </script>
        @endpush

        <x-slot name="form">

            <p class="col-span-6 sm:col-span-4 text-2xl font-bold mb-6">
                {{ $setting->code }} {{ $setting->title }}
            </p>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="push" value="ارسال پوش"/>
                <div class="grid grid-cols-3 gap-2 text-sm">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="push" name="push" type="radio" class="form-radio h-5 w-5"
                               value="-1"><span class="mr-2">بلافاصله</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="push" name="push" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">در زمان مشخص</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="push" name="push" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="push" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="push_at" value="زمان ارسال پوش"/>
                <x-input wire:ignore id="push_at" type="text" class="mt-1 block w-full border-gray-400"
                         value="{{ $push_at }}"/>
                <x-input-error for="push_at" class="mt-2"/>
            </div>

            <hr class="col-span-6 sm:col-span-4 my-2">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sms" value="ارسال پیامک"/>
                <div class="grid grid-cols-3 gap-2">
                    <label class="inline-flex items-center mt-3 text-sm">
                        <input wire:model.lazy="sms" name="sms" type="radio" class="form-radio h-5 w-5" value="-1"><span
                                class="mr-2">بلافاصله</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="sms" name="sms" type="radio" class="form-radio h-5 w-5" value="1"><span
                                class="mr-2">در زمان مشخص</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="sms" name="sms" type="radio" class="form-radio h-5 w-5" value="0"><span
                                class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="sms" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="sms_at" value="زمان ارسال پیامک"/>
                <x-input wire:ignore id="sms_at" type="text" class="mt-1 block w-full border-gray-400"
                         value="{{ $sms_at }}"/>
                <x-input-error for="sms_at" class="mt-2"/>
            </div>

            <hr class="col-span-6 sm:col-span-4 my-2">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="call" value="ارسال تماس"/>
                <div class="grid grid-cols-3 gap-2 text-sm">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="call" name="call" type="radio" class="form-radio h-5 w-5"
                               value="-1"><span class="mr-2">بلافاصله</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="call" name="call" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">در زمان مشخص</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="call" name="call" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="call" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="call_at" value="زمان ارسال تماس"/>
                <x-input wire:ignore id="call_at" type="text" class="mt-1 block w-full border-gray-400"
                         value="{{ $call_at }}"/>
                <x-input-error for="call_at" class="mt-2"/>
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
