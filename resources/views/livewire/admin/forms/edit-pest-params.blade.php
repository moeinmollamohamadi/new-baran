<div>

    <div>

        <x-form-section submit="store">

            <x-slot name="title">
                ویرایش آفت
            </x-slot>

            <x-slot name="description">

            </x-slot>

            <x-slot name="form">

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="pest.name" value="نام"/>
                    <x-input id="pest.name" type="text" class="mt-1 block w-full" wire:model.lazy="pest.name"/>
                    <x-input-error for="pest.name" class="mt-2"/>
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
