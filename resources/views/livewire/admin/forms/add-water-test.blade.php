<div>
    <x-form-section submit="store">

        <x-slot name="title">
            ثبت آزمایش آب
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @if (session()->has('error'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif

{{--            @if(isset($hole))--}}
{{--            <div class="col-span-6 sm:col-span-4">--}}
{{--                <x-label for="hole" value="چاه"/>--}}
{{--                <x-input id="hole" disabled type="text" class="mt-1 block w-full border-gray-400"--}}
{{--                         value="{{ $hole->id }} {{ $hole->Name }} - {{ $hole->township->standard_name }}"/>--}}
{{--                <x-input-error for="hole" class="mt-2"/>--}}
{{--            </div>--}}
{{--                @else--}}
                    <div class="col-span-6 sm:col-span-4">
                        <x-label for="hid" value="چاه:"/>
                        <select id="hid" class="form-input rounded-md shadow-sm mt-1 block w-full"
                                wire:model="hid">
                            <option value="0">
                                انتخاب کنید
                            </option>

                        @foreach(\App\Models\Hole::cursor() as $hole)
                                <option value="{{ $hole->id }}">
                                    {{$hole->id}}
                                    -
                                    چاه
                                    {{ $hole->Name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error for="hid" class="mt-2"/>
                    </div>

{{--                @endif--}}

            <div class="col-span-6 sm:col-span-4">
                <x-label for="ec" value=":ec"/>
                <x-input id="ec" type="text" class="mt-1 block w-full" wire:model.lazy="ec"/>
                <x-input-error for="ec" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="tdh" value=":tdh"/>
                <x-input id="tdh" type="text" class="mt-1 block w-full" wire:model.lazy="tdh"/>
                <x-input-error for="tdh" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="nacl" value=":nacl"/>
                <x-input id="nacl" type="text" class="mt-1 block w-full" wire:model.lazy="nacl"/>
                <x-input-error for="nacl" class="mt-2"/>
            </div>
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="description" value="سایر توضیحات :"/>
                    <x-textarea rows="5" id="description" type="text"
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
