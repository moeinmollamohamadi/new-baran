<div>

    <x-form-section submit="store">
        <x-slot name="title">
            پاسخ به درخواست
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="txt" value="پاسخ"/>
                <x-textarea rows="15" id="txt" class="mt-1 block w-full" wire:model.lazy="text"/>
                <x-input-error for="txt" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                @if(!empty($image) && is_object($image))
                    <img class="w-full" src="{{ $image->temporaryUrl() }}">
                @elseif(!empty($image))
                    <img class="w-full" src="{{ url($image) }}">
                @else
                    <div class="bg-white relative">
                        <input accept="image/*" wire:model="image" type="file"
                               class="cursor-pointer relative block opacity-0 w-full h-full p-1 z-50">
                        <div class="text-center px-2 absolute top-0 right-0 left-0 m-auto">
                            <span class="text-blue-500">تصویر ضمیمه را رها کرده یا برای انتخاب کلیک کنید.</span>
                        </div>
                        <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                           wire:target="image">درحال آپلود ...</p>
                    </div>
                @endif
                <x-input-error for="image" class="mt-2"/>
            </div>

        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button type="button" wire:click="$set('image',null)" color="red" class="ml-2 p-2">
                حذف تصویر
            </x-button>

            <x-button color="green" class="p-2">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>
</div>
