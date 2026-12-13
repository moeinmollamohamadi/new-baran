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
                    $("#census_start").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setCensusStart', unix);
                        }
                    });
                });
                $(document).ready(function () {
                    $("#census_end").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setCensusEnd', unix);
                        }
                    });
                });
            </script>
        @endpush

        <x-slot name="title">
            ثبت محصول جدید برای آفت
            {{ $pest->name }}
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="product_id" value="محصول"/>
                <select id="product_id" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model.lazy="product_id">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">{{ $p->full_name }}</option>
                    @endforeach
                </select>
                <x-input-error for="product_id" class="mt-2"/>
            </div>

            <hr class="col-span-6 sm:col-span-4">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="peak_1" value="Peak 1 Sum GDD"/>
                <x-input id="peak_1" type="number" step="0.01" class="mt-1 block w-full" wire:model.lazy="peak_1"/>
                <x-input-error for="peak_1" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="peak_2" value="Peak 2 Sum GDD"/>
                <x-input id="peak_2" type="number" step="0.01" class="mt-1 block w-full" wire:model.lazy="peak_2"/>
                <x-input-error for="peak_2" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="peak_3" value="Peak 3 Sum GDD"/>
                <x-input id="peak_3" type="number" step="0.01" class="mt-1 block w-full" wire:model.lazy="peak_3"/>
                <x-input-error for="peak_3" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="peak_4" value="Peak 4 Sum GDD"/>
                <x-input id="peak_4" type="number" step="0.01" class="mt-1 block w-full" wire:model.lazy="peak_4"/>
                <x-input-error for="peak_4" class="mt-2"/>
            </div>

            <h3 class="col-span-6 sm:col-span-4 font-bold text-sm">
                در طول دوره نمونه برداری GDD آفت به منظور پیش بینی طغیان اندازه گیری میشود.
            </h3>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="census_start" value="تاریخ شروع نمونه برداری"/>
                <x-input wire:ignore type="text" id="census_start" class="mt-1 block w-full"
                         value="{{ $census_start }}"/>
                <x-input-error for="census_start" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="census_end" value="تاریخ پایان نمونه برداری"/>
                <x-input wire:ignore type="text" id="census_end" class="mt-1 block w-full" value="{{ $census_end }}"/>
                <x-input-error for="census_end" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="gdd_temp_base" value="دمای پایه(min) GDD"/>
                <x-input type="number" step="0.001" id="gdd_temp_base" class="mt-1 block w-full"
                         wire:model.lazy="gdd_temp_base"/>
                <x-input-error for="gdd_temp_base" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="gdd_temp_limit" value="دمای حد(max) GDD"/>
                <x-input type="number" step="0.001" id="gdd_temp_limit" class="mt-1 block w-full"
                         wire:model.lazy="gdd_temp_limit"/>
                <x-input-error for="gdd_temp_limit" class="mt-2"/>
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
