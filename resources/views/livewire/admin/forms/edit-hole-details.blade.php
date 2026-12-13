<div>

    @push('scripts')
        <script>
            Livewire.on('samed', () => {
                alert('برای چاه های هم منطقه تنظیم شد.');
            })
        </script>
    @endpush

    <x-form-section submit="store">

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="textual_content" value="نمایش در محتوا متنی"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="textual_content" name="textual_content" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">فعال</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="textual_content" name="textual_content" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="textual_content" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="havakav" value="نمایش در هواکاو"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="havakav" name="havakav" type="radio" class="form-radio h-5 w-5"
                               value="1"><span class="mr-2">فعال</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="havakav" name="havakav" type="radio" class="form-radio h-5 w-5"
                               value="0"><span class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="havakav" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="havakav" value="VIP"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="vip" name="vip" type="radio" class="form-radio h-5 w-5" value="1"><span
                                class="mr-2">فعال</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="vip" name="vip" type="radio" class="form-radio h-5 w-5" value="0"><span
                                class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="vip" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="havakav" value="فعال"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="active" name="active" type="radio" class="form-radio h-5 w-5" value="1"><span
                                class="mr-2">فعال</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="active" name="active" type="radio" class="form-radio h-5 w-5" value="0"><span
                                class="mr-2">غیرفعال</span>
                    </label>
                </div>
                <x-input-error for="active" class="mt-2"/>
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
