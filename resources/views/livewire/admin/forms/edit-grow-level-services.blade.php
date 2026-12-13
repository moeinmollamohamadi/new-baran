<div>
    <x-form-section submit="store">
        <x-slot name="title">
            ویرایش سرویس های مرحله رشد
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @foreach($level->services ?? [] as $service)
                <div class="col-span-6 sm:col-span-4 border border-gray-200 shadow rounded-md p-2">
                    <div class="flex">
                    <span class="ml-auto">
                        {{ \App\Models\GrowLevelService::query()->where('name', $service)->value('title') ?? 'سرویس نامعتبر' }}
                    </span>
                        <x-button color="red" type="button" wire:click="remove('{{ $service }}')" class="p-2">
                            حذف
                        </x-button>
                    </div>
                </div>
            @endforeach

            @if($level->services)
            @if(\App\Models\GrowLevelService::query()->whereNotIn('name', $level->services)->count() > 0)
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="selected_service" value="سرویس جدید"/>
                    <select id="selected_service" class="form-input rounded-md shadow-sm mt-1 block w-full"
                            wire:model="selected_service">
                        <option value="none">لطفا یک سرویس را جهت افزودن انتخاب کنید</option>
                        @foreach(\App\Models\GrowLevelService::query()->whereNotIn('name', $level->services)->get() as $s)
                            <option value="{{ $s->name }}">{{ $s->title }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="selected_service" class="mt-2"/>
                </div>
            @endif
            @endif


        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button class="p-2">
                افزودن
            </x-button>
        </x-slot>
    </x-form-section>
</div>
