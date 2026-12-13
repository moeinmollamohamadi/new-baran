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
                $("#date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            ثبت پیش بینی جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-3 sm:col-span-3">
                <x-label for="category" value="نوع پیش بینی"/>
                <select id="category" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="category">
                    <option value="باد">باد</option>
                    <option value="باران">باران</option>
                    <option value="سرمازدگی">سرمازدگی</option>
                    <option value="گرمازدگی">گرمازدگی</option>
                    <option value="گرد و غبار">گرد و غبار</option>
                    <option value="تگرگ">تگرگ</option>
                    <option value="برف">برف</option>
                    <option value="یخبندان">یخبندان</option>
                    <option value="سیل">سیل</option>
                    <option value="خشکسالی">خشکسالی</option>
                </select>
                <x-input-error for="category" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="date" value="تاریخ"/>
                <x-input wire:ignore type="text" id="date" class="mt-1 block w-full" value="{{ $date }}"/>
                <x-input-error for="date" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-6" style="height: 25em; overflow-y: scroll">
                <div class="col-span-6 my-2 sm:col-span-4">
                    <label
                            class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                        <input type="checkbox"
                               wire:loading.attr="disable"
                               wire:click="AllHole()"
                               class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                        همه چاه ها
                    </label>
                </div>

                @foreach($holeList as $h)
                    <div class="col-span-6 my-2 sm:col-span-4">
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

            </div>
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
