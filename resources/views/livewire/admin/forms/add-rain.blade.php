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
        @push('scripts')
            <script>
                $(document).ready(function () {
                    $("#endtime").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function (unix) {
                            livewire.emit('EndTime', String(unix));
                        },
                    });
                    $("#starttime").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function (unix) {
                            livewire.emit('StartTime', String(unix));
                        },
                    });

                });

            </script>
        @endpush

        <x-form-section submit="store">

            <x-slot name="title">
                ثبت باران برای
                ایستگاه

                {{$hole->Name}}

            </x-slot>

            <x-slot name="description">

            </x-slot>

            <x-slot name="form">



                <div class="col-span-6 sm:col-span-4">
                    <x-label for="value" value="مقدار(mm):"/>


                    <x-input wire:model.lazy="value" step="0.001" type="number" id="value" class="mt-1 block w-full"/>
                    <x-input-error for="value" class="mt-2"/>
                </div>
                <div class="col-span-3 sm:col-span-3">
                    <x-label for="start_date" value="تاریخ شروع"/>
                    <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full"
                             value="{{ $start_date }}"/>
                    <x-input-error for="start_date" class="mt-2"/>
                </div>
                <div class="col-span-3 sm:col-span-3">
                    <x-label for="starttime" value="ساعت شروع:"/>
                    <x-input id="starttime" type="text" class="mt-1 block w-full border-gray-400" wire:ignore
                             value="{{$starttime}}"/>
                    <x-input-error for="starttime" class="mt-2"/>
                </div>


                <div class="col-span-3 sm:col-span-3">
                    <x-label for="end_date" value="تاریخ پایان"/>
                    <x-input wire:ignore type="text" id="end_date" class="mt-1 block w-full"
                             value="{{ $end_date }}"/>
                    <x-input-error for="end_date" class="mt-2"/>
                </div>
                <div class="col-span-3 sm:col-span-3">
                    <x-label for="endtime" value="ساعت پایان:"/>
                    <x-input id="endtime" type="text" class="mt-1 block w-full border-gray-400" wire:ignore
                             value="{{$endtime}}"/>
                    <x-input-error for="endtime" class="mt-2"/>
                </div>

                <x-slot name="actions">

                    <x-action-message class="ml-3" on="store">
                        ذخیره شد.
                    </x-action-message>

                    <x-button color="green" class="p-2">
                        ذخیره
                    </x-button>
                </x-slot>

            </x-slot>
        </x-form-section>

</div>
