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
                    $("#start_date").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setStartDate', unix);
                        }
                    });
                    $("#expire_date").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setExpireDate', unix);
                        }
                    });
                });
            </script>
        @endpush

        <x-slot name="title">
            ایجاد API جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="api.name" value="نام شرکت"/>
                <x-input id="api.name" type="text" class="mt-1 block w-full" wire:model.lazy="api.name"/>
                <x-input-error for="api.name" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="api.tel" value="تلفن شرکت"/>
                <x-input id="api.tel" type="number" class="mt-1 block w-full" wire:model.lazy="api.tel"/>
                <x-input-error for="api.tel" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="api.contact_name" value="نام و نام خانوادگی رابط"/>
                <x-input id="api.contact_name" type="text" class="mt-1 block w-full"
                         wire:model.lazy="api.contact_name"/>
                <x-input-error for="api.contact_name" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="api.contact_mobile" value="موبایل رابط"/>
                <x-input id="api.contact_mobile" type="text" class="mt-1 block w-full"
                         wire:model.lazy="api.contact_mobile"/>
                <x-input-error for="api.contact_mobile" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="start_date" value="تاریخ شروع همکاری"/>
                <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full" value="{{ $start_date }}"/>
                <x-input-error for="start_date" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="expire_date" value="تاریخ انقضا"/>
                <x-input wire:ignore type="text" id="expire_date" class="mt-1 block w-full" value="{{ $expire_date }}"/>
                <x-input-error for="expire_date" class="mt-2"/>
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
