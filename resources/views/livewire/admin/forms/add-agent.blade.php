<x-form-section submit="storeAgent">

    <x-slot name="title">
        ثبت متصدی جدید
    </x-slot>

    <x-slot name="description">

    </x-slot>

    <x-slot name="form">

        <div class="col-span-6 sm:col-span-4">
            <x-label for="name" value="نام و نام خانوادگی"/>
            <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
            <x-input-error for="name" class="mt-2"/>
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="national_code" value="کد ملی"/>
            <x-input id="national_code" type="text" class="mt-1 block w-full"
                     wire:model.lazy="national_code"/>
            <x-input-error for="national_code" class="mt-2"/>
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="mobile" value="موبایل"/>
            <x-input id="mobile" type="text" class="mt-1 block w-full" wire:model.lazy="mobile"/>
            <x-input-error for="mobile" class="mt-2"/>
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-label for="mobile" value="تاریخ تولد"/>
            <x-input-date-event date="{{$birthday}}" event="setBirthday"/>
            <x-input-error for="mobile" class="mt-2"/>
        </div>
        <div class="col-span-6 sm:col-span-4">
            <x-label for="address" value="آدرس"/>
            <x-textarea id="address" type="text" class="mt-1 block w-full" wire:model.lazy="address"/>
            <x-input-error for="address" class="mt-2"/>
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
