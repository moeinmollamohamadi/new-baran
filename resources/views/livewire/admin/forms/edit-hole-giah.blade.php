<div>
    <x-form-section submit="store">

        <x-slot name="form">


            <div class="col-span-6 sm:col-span-4">
                <x-label for="product" value="نام گیاه غالب"/>
                <x-input id="product" type="text" class="mt-1 block w-full" wire:model.lazy="product"/>
                <x-input-error for="product" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="subproduct" value="نژاد گیاه غالب"/>
                <x-input id="subproduct" type="text" class="mt-1 block w-full" wire:model.lazy="subproduct"/>
                <x-input-error for="subproduct" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="afat" value="آفت رایج"/>
                <x-input id="afat" type="text" class="mt-1 block w-full" wire:model.lazy="afat"/>
                <x-input-error for="afat" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="gharghabi" value="درصد غرق آبی"/>
                <x-input id="gharghabi" type="number" class="mt-1 block w-full"
                         wire:model.lazy="gharghabi"/>
                <x-input-error for="gharghabi" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="zirsathi" value="درصد زیرسطحی"/>
                <x-input id="zirsathi" type="number" class="mt-1 block w-full"
                         wire:model.lazy="zirsathi"/>
                <x-input-error for="zirsathi" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="ghatrea" value="درصد قطره ای"/>
                <x-input id="ghatrea" type="number" class="mt-1 block w-full"
                         wire:model.lazy="ghatrea"/>
                <x-input-error for="ghatrea" class="mt-2"/>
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
