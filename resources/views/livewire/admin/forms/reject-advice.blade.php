<div>
    <x-form-section submit="store">

        <x-slot name="form">


            <div class="col-span-6 sm:col-span-4">
                <h1 class="text-center font-bold text-lg">
                    رد توصیه
                </h1>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <p class="text-lg font-bold text-right">
                    {{$advice->title}}
                </p>
                <p class="text-sm text-right">
                    {{$advice->text}}
                </p>

            </div>

            <div class="col-span-6 sm:col-span-4">
                <span class="bg-blue-300 text-blue-600 text-center text-xs rounded-md m-1 p-1 ">
                        {{ verta($advice->start)->format('j %B') }}
                        تا
                        {{ verta($advice->expire)->format('j %B y') }}
                </span>
                <span class="bg-green-300 text-green-600 text-center text-xs rounded-md m-1 p-1 ">
                            @if($advice->getHole)
                        {{ $advice->getHole->Name }}
                    @else
                        نامشخص
                    @endif
                </span>
                <span class="bg-purple-300 text-purple-600 text-center text-xs rounded-md m-1 p-1 ">
                    {{ $advice->getAuthorName() }}
                </span>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <hr>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="reason_refused" value="دلیل رد توصیه:"/>
                <x-textarea id="reason_refused" class="mt-1 block w-full"
                            wire:model.lazy="reason_refused"/>
                <x-input-error for="reason_refused" class="mt-2"/>
            </div>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button color="blue" class="p-2">
                ذخیره
            </x-button>
        </x-slot>

    </x-form-section>
</div>
