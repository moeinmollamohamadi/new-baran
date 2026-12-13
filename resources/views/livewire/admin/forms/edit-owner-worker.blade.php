<div>
    <x-form-section submit="storeOwner">

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="worker_name" value="نام و نام خانوادگی"/>
                <x-input id="worker_name" type="text" class="mt-1 block w-full border-gray-400"
                         wire:model.lazy="worker_name"/>
                <x-input-error for="worker_name" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="worker_mobile" value="موبایل"/>
                <x-input id="worker_mobile" type="text" class="mt-1 block w-full border-gray-400"
                         wire:model.lazy="worker_mobile"/>
                <x-input-error for="worker_mobile" class="mt-2"/>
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
