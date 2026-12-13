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

    <x-form-section submit="store">

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="code" value="کد"/>
                <x-input id="code" type="text" class="mt-1 block w-full" wire:model.lazy="code"/>
                <x-input-error for="code" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="giah" value="گیاه"/>
                <x-input id="giah" type="text" class="mt-1 block w-full" wire:model.lazy="giah"/>
                <x-input-error for="giah" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="charge" value="شارژ سیم کارت"/>
                <x-input id="charge" type="number" class="mt-1 block w-full" wire:model.lazy="charge"/>
                <x-input-error for="charge" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="startup" value="وضعیت راه اندازی"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="startup" name="startup" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">راه اندازی شده</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="startup" name="startup" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">راه اندازی نشده</span>
                    </label>
                </div>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="config" value="وضعیت کانفیگ"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="config" name="config" type="radio" class="form-radio h-5 w-5" value="1"><span
                                class="mr-2">کانفیگ شده</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="config" name="config" type="radio" class="form-radio h-5 w-5" value="0"><span
                                class="mr-2">کانفیگ نشده</span>
                    </label>
                </div>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="birthday" value="تاریخ نصب"/>
                <x-input wire:ignore type="text" id="birthday" class="mt-1 block w-full" value="{{ $birthday }}"/>
                <x-input-error for="birthday" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="type" value="نوع دستگاه"/>
                <select id="type" class="form-input rounded-md shadow-sm mt-1 block w-full" wire:model="type">
                    @foreach(\App\Models\DeviceType::query()->where('data_loger',1)->get() as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="type" class="mt-2"/>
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
