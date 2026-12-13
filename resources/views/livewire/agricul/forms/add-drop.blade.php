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
                $("#start_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setStartDate', unix);
                    }
                });
                $("#end_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setEndDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            ثبت آفت جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="name" value="نام"/>
                <select id="name" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="name">
                    @foreach(\App\Models\AgriculDrops::all() as $drop)
                        <option value="{{ $drop->name }}">{{ $drop->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="name" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="start_date" value="تاریخ شروع"/>
                <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full" value="{{ $start_date }}"/>
                <x-input-error for="start_date" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="end_date" value="تاریخ پایان"/>
                <x-input wire:ignore type="text" id="end_date" class="mt-1 block w-full" value="{{ $end_date }}"/>
                <x-input-error for="end_date" class="mt-2"/>
            </div>

            @foreach($holeList as $h)
                <div class="col-span-6 sm:col-span-4">
                    <label
                            class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                        <input type="checkbox"
                               wire:loading.attr="disable"
                               wire:model.lazy="holes.{{$h['id']}}"
                               class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                        چاه {{ $h['Name'] }}
                    </label>
                </div>
            @endforeach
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
