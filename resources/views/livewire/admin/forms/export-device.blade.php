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
                $("#export_from").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setExportFrom', unix);
                    }
                });
                $("#export_to").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setExportTo', unix);
                    }
                });
            });
        </script>
    @endpush

    <x-form-section submit="exportWeather">

        <x-slot name="title">
            دریافت خروجی ایستگاه
        </x-slot>

        <x-slot name="description">
            لطفا به دلیل محدودیت های نرم افزاری اقدام به دریافت خروجی در بازه های بیشتر از 60 روز نفرمایید.
        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="export_from" value="تاریخ شروع"/>
                <x-input wire:ignore type="text" id="export_from" class="mt-1 block w-full" value="{{ $export_from }}"/>
                <x-input-error for="export_from" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="export_to" value="تاریخ پایان"/>
                <x-input wire:ignore type="text" id="export_to" class="mt-1 block w-full" value="{{ $export_to }}"/>
                <x-input-error for="export_to" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="piece_id" value="قطعه"/>
                <select id="piece_id" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="piece_id">
                    @foreach($pieces as $p)
                        <option value="{{ $p->id }}">{{ $p->Name }}</option>
                    @endforeach
                </select>
                <x-input-error for="piece_id" class="mt-2"/>
            </div>

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                تولید و ارسال شد.
            </x-action-message>

            <x-button type="button" color="blue" wire:click="exportGDD" class="p-2 ml-2">
                خروجی GDD
            </x-button>

            <x-button class="p-2">
                خروجی هواشناسی
            </x-button>
        </x-slot>

    </x-form-section>
</div>
