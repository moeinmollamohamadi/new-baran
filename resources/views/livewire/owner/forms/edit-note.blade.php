<div>
    <x-form-section submit="store">
        <x-slot name="title">
            ویرایش یادداشت
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="title" value="عنوان یادداشت"/>
                <x-textarea rows="1" id="title" class="mt-1 block w-full" wire:model.lazy="title"/>
                <x-input-error for="title" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="txt" value="متن یادداشت"/>
                <x-textarea rows="15" id="txt" class="mt-1 block w-full" wire:model.lazy="body"/>
                <x-input-error for="txt" class="mt-2"/>
            </div>


            <div class="col-span-6 sm:col-span-4">
                <x-label for="city" value="انتخاب باغ"/>
                <select id="city" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model.lazy="pid">
                    <option value="">هیچ کدام</option>
                    @foreach(auth()->user()->owners as $owner)
                        @foreach($owner->pieces as $piece)
                            <option value="{{ $piece->id }}">{{ $piece->Name }}</option>
                        @endforeach
                    @endforeach
                </select>
                <x-input-error for="city" class="mt-2"/>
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
