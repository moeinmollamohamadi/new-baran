<div>

    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    @push('scripts')
        <script>
            $(document).ready(function () {
                $("#date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            ویرایش قطعه
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <h3 class="col-span-6 sm:col-span-4 font-bold">{{ $piece->Name }}</h3>

            <p class="col-span-6 sm:col-span-4 text-sm">مرحله رشد فعلی
                : {{ $piece->level['title'] ?? 'مرحله یافت نشد!' }}</p>

            <div class="col-span-6 sm:col-span-4 text-xs flex flex-wrap items-center justify-content-center">
                <span class="m-1 text-blue-500 border border-blue-300 text-center rounded-md p-1">
                    چاه {{ $piece->hole->Name }}
                </span>

                <span class="m-1 text-purple-500 border border-purple-300 text-center rounded-md p-1">
                                {{$piece->owner->Name}} {{$piece->owner->Lname}}
                </span>

                <span class="m-1 text-green-500 border border-green-300 text-center rounded-md p-1">
                                {{ $piece->product->Name }} {{ $piece->product->Type }}
                </span>

                <span class="m-1 text-yellow-500 border border-yellow-300 text-center rounded-md p-1">
                                {{ $piece->soil_name ?? '' }}
                </span>

                <div class="w-full h-2 md:hidden"></div>

            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="level" value="مرحله رشد"/>
                <select id="level" class="form-input rounded-md shadow-sm mt-1 block w-full" wire:model="level">
                    @foreach($levels as $l)
                        <option value="{{ $l->id }}">{{ $l->title }}</option>
                    @endforeach
                </select>
                <x-input-error for="level" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="date" value="تاریخ شروع مرحله"/>
                <x-input wire:ignore type="text" id="date" class="mt-1 block w-full" value="{{ $date }}"/>
                <x-input-error for="date" class="mt-2"/>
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
