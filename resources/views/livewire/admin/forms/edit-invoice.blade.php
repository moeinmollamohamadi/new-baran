<div>
    <x-form-section submit="submit">

        @push('head')
            <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
            <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
        @endpush

        @push('scripts')
            <script>
                $(document).ready(function () {
                    $("#date").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setDate', unix);
                        }
                    });
                    $("#dueDate").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setDueDate', unix);
                        }
                    });
                });
            </script>
        @endpush

        <x-slot name="title">
            ویرایش فاکتور جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="date" value="تاریخ"/>
                <x-input wire:ignore type="text" id="date" class="mt-1 block w-full" value="{{ $date }}"/>
                <x-input-error for="date" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="dueDate" value="تاریخ سررسید"/>
                <x-input wire:ignore type="text" id="dueDate" class="mt-1 block w-full" value="{{ $dueDate }}"/>
                <x-input-error for="dueDate" class="mt-2"/>
            </div>

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ثبت شد.
            </x-action-message>

            <x-button class="p-2">
                ثبت فاکتور
            </x-button>
        </x-slot>
    </x-form-section>
</div>
