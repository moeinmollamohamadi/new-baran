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
                    $("#birthday").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setBirthDay', unix);
                        }
                    });
                });
            </script>
        @endpush


        <x-slot name="title">
            ثبت دستگاه ردیاب
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">


            <div class="col-span-6 sm:col-span-6">
                @if (session()->has('error'))
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                        {{ session('error') }}
                    </div>
                @endif
            </div>



            <div class="col-span-3 sm:col-span-3">
                <x-label for="name" value="نام دستگاه"/>
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                <x-input-error for="name" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="mobile" value="موبایل"/>
                <x-input id="mobile" type="text" class="mt-1 block w-full" wire:model.lazy="mobile"/>
                <x-input-error for="mobile" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="serial_number" value="سریال"/>
                <x-input id="serial_number" type="text" class="mt-1 block w-full" wire:model.lazy="serial_number"/>
                <x-input-error for="serial_number" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="birthday" value="تاریخ نصب"/>
                <x-input wire:ignore type="text" id="birthday" class="mt-1 block w-full" value="{{ $birthday }}"/>
                <x-input-error for="birthday" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-6">
                <x-label for="is_configed" value="وضعیت راه اندازی"/>
                <div class="grid grid-cols-2 mb-3 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="is_configed" name="is_configed" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">راه اندازی شده</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="is_configed" name="is_configed" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">راه اندازی نشده</span>
                    </label>
                </div>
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
