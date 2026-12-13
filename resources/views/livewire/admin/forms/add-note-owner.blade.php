<div class="my-2">
    <div>
        <x-form-section submit="store">

            <x-slot name="title">
                ثبت یادداشت
                برای کشاورز
                <span class="font-bold text-md text-green-700">
                    {{$owner->getFullNameAttribute()}}
                </span>
            </x-slot>

            <x-slot name="description">

            </x-slot>

            <x-slot name="form">

                @if (session()->has('error'))
                    <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                        {{ session('error') }}
                    </div>
                @endif



                <div class="col-span-6 sm:col-span-4">
                    <x-label for="title" value="عنوان یادداشت"/>
                    <x-input id="title" type="text" class="mt-1 block w-full" wire:model.lazy="title"/>
                    <x-input-error for="title" class="mt-2"/>
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="description" value=" توضیحات :"/>
                    <x-textarea rows="15" id="description" type="text"
                                class="mt-1 block w-full" wire:model.defer="description"/>
                    <x-input-error for="description" class="mt-2"/>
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
