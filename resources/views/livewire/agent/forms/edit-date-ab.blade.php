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
                $("#time_ab_badi").pDatepicker({
                    format: 'HH:mm',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setTimeAbBadi', String(unix));
                    },
                });
                $("#date_ab_badi").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setDateAbBadi', unix);
                    }
                });

            });

        </script>
    @endpush



        @push('head')
            <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
            <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
        @endpush

        @push('scripts')
            <script>
                $(document).ready(function () {
                    $("#abiari_date").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setAbiariDate', String(unix));
                        },
                    });
                    $("#abiari_time").pDatepicker({
                        format: 'HH:mm:ss',
                        initialValueType: 'gregorian',
                        onlyTimePicker: true,
                        onSelect: function (unix) {
                            livewire.emit('setAbiariTime', String(unix));
                        },
                    });
                });
            </script>
        @endpush

        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-yellow-400 bg-yellow-100 rounded text-yellow-700 p-4">
            چاه
            {{ $owner->hole->Name }}
            {{ $owner->hole->Dang }}
            دانگ است و تا کنون
            {{$Habbehe_owners}}
            حبه برای کشاورزان ثبت شده. لذا حد اکثر مجاز به ثبت
            {{$max_habbehe}}
            حبه دیگر برای این چاه هستید.

        </div>


        <x-form-section submit="storeOwner">

            <x-slot name="form">
                <div class="col-span-6 sm:col-span-6">
                    @if (session()->has('error'))
                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                            {{ session('error') }}
                        </div>
                    @endif
                </div>

                <div class="col-span-6 sm:col-span-6">
                    <x-label for="hole" value="چاه"/>
                    <x-input id="hole" disabled type="text" class="mt-1 block w-full border-gray-400"
                             wire:model.lazy="hole"/>
                    <x-input-error for="hole" class="mt-2"/>
                </div>

                <hr class="col-span-6 sm:col-span-6">

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="name" value="نام"/>
                    <x-input id="name" type="text" class="mt-1 block w-full border-gray-400" wire:model.lazy="name"/>
                    <x-input-error for="name" class="mt-2"/>
                </div>

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="last_name" value="نام خانوادگی"/>
                    <x-input id="last_name" type="text" class="mt-1 block w-full border-gray-400"
                             wire:model.lazy="last_name"/>
                    <x-input-error for="last_name" class="mt-2"/>
                </div>

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="national_code" value="کد ملی"/>
                    <x-input id="national_code" type="text" class="mt-1 block w-full border-gray-400"
                             wire:model.lazy="national_code"/>
                    <x-input-error for="national_code" class="mt-2"/>
                </div>

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="mobile" value="موبایل"/>
                    <x-input id="mobile" type="text" class="mt-1 block w-full border-gray-400" wire:model.lazy="mobile"/>
                    <x-input-error for="mobile" class="mt-2"/>
                </div>

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="gender" value="جنسیت کشاورز"/>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="inline-flex items-center mt-3">
                            <input wire:model.lazy="gender" name="gender" type="radio" class="form-radio h-5 w-5" value="1"><span
                                    class="mr-2">آقا</span>
                        </label>
                        <label class="inline-flex items-center mt-3">
                            <input wire:model.lazy="gender" name="gender" type="radio" class="form-radio h-5 w-5" value="0"><span
                                    class="mr-2">خانم</span>
                        </label>
                    </div>
                </div>

                <hr class="col-span-6 sm:col-span-6">

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="habbeh" value="تعداد حبه"/>
                    <x-input id="habbeh" type="number" step="0.001" class="mt-1 block w-full border-gray-400"
                             wire:model.lazy="habbeh"/>
                    <x-input-error for="habbeh" class="mt-2"/>
                </div>

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="abiari_period" value="دوره آبیاری به روز"/>
                    <select id="abiari_period" class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                            wire:model.lazy="abiari_period">
                        <option value="0">انتخاب کنید</option>
                        @for($i=1;$i<=10;$i++)
                            <option value="{{ $owner->hole->Dang*$i }}">{{ $owner->hole->Dang*$i }} روزه</option>
                        @endfor
                    </select>
                    <x-input-error for="abiari_period" class="mt-2"/>

                    {{--                <x-label for="abiari_period" value="دوره آبیاری به روز"/>--}}
                    {{--                <x-input id="abiari_period" type="number" class="mt-1 block w-full border-gray-400"--}}
                    {{--                         wire:model.lazy="abiari_period"/>--}}
                    {{--                <x-input-error for="abiari_period" class="mt-2"/>--}}
                </div>


                <div class="col-span-3 sm:col-span-3">
                    <x-label for="abiari_time" value="زمان آبیاری بعدی"/>
                    <x-input wire:ignore id="abiari_time" type="text" class="mt-1 block w-full border-gray-400"
                             value="{{ $abiari_time }}"/>
                    <x-input-error for="abiari_time" class="mt-2"/>
                </div>

                <div class="col-span-3 sm:col-span-3">
                    <x-label for="abiari_date" value="تاریخ آبیاری بعدی"/>
                    <x-input wire:ignore id="abiari_date" type="text" class="mt-1 block w-full border-gray-400"
                             value="{{ $abiari_date }}"/>
                    <x-input-error for="abiari_date" class="mt-2"/>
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

</div>
