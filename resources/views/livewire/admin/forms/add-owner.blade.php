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
                $("#abiari_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setAbiariDate', unix);
                    },
                });
                $("#abiari_time").pDatepicker({
                    format: 'HH:mm:ss',
                    initialValueType: 'gregorian',
                    onlyTimePicker: true,
                    onSelect: function (unix) {
                        livewire.emit('setAbiariTime', unix);
                    },
                });
            });
        </script>
    @endpush


        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-yellow-400 bg-yellow-100 rounded text-yellow-700 p-4">
            چاه
            {{ $hole->Name }}
            {{ $hole->Dang }}
            دانگ است و تا کنون
            {{$Habbehe_owners}}
            حبه برای کشاورزان ثبت شده. لذا حد اکثر مجاز به ثبت
            {{$max_habbehe}}
            حبه دیگر برای این چاه هستید.

        </div>


        <x-form-section submit="storeOwner">

        <x-slot name="title">
            ثبت کشاورز جدید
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

            <div class="col-span-6 lg:col-span-3">
                <x-label for="hole" value="چاه"/>
                <x-input id="hole" disabled type="text" class="mt-1 block w-full border-gray-400"
                         value="{{ $hole->id }} {{ $hole->Name }} - {{ $hole->township->standard_name }}"/>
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

            <hr class="col-span-3 sm:col-span-6">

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
                        <option value="{{ $hole->Dang*$i }}">{{ $hole->Dang*$i }} روزه</option>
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

            <div class="col-span-6 sm:col-span-6">
                <x-label class="mb-1" for="nafaghe" value="تصویر برگه نفقه"/>

                @if ($nafaghe)
                    <img class="mb-2 border rounded-md border-gray-400" src="{{ $nafaghe->temporaryUrl() }}">
                    <button wire:click="$set('nafaghe',null)"
                            class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">
                        <span class="flex-auto">حذف تصویر</span>
                        <x-icons.delete class="h-6 w-6"/>
                    </button>
                @else
                    <div class="border rounded-md border-gray-400 relative">
                        <input type="file" wire:model="nafaghe"
                               class="cursor-pointer relative block opacity-0 w-full p-8 z-10">
                        <div class="text-center p-5 absolute top-0 right-0 left-0 m-auto">
                            <p class="">بارگذاری تصویر نفقه</p>
                            <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                               wire:target="nafaghe">درحال آپلود ...</p>
                        </div>
                    </div>
                @endif

                <x-input-error for="nafaghe" class="mt-2"/>

            </div>

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button color="green" class="p-2" wire:loading.attr="disabled">
                ذخیره
            </x-button>
        </x-slot>

    </x-form-section>

</div>
