<div>
    <x-form-section submit="store">

        @push('head')
            <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
            <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
            <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
        @endpush

        @push('scripts')
            <script>
                $(document).ready(function () {
                    $("#birthday").pDatepicker({
                        format: 'YYYY/MM/DD',
                        initialValueType: 'gregorian',
                        onSelect: function (unix) {
                            livewire.emit('setBirthDay', unix);
                        }
                    });
                });
            </script>
        @endpush

        <x-slot name="title">
            ویرایش اطلاعات ادمین
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">
            @if (session()->has('error'))
                <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="col-span-3 sm:col-span-3">
                <x-label for="name" value="نام"/>
                <x-input id="name" type="text" class="mt-1 block w-full" wire:model.lazy="name"/>
                <x-input-error for="name" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="last_name" value="نام خانوادگی"/>
                <x-input id="last_name" type="text" class="mt-1 block w-full" wire:model.lazy="last_name"/>
                <x-input-error for="last_name" class="mt-2"/>
            </div>

             <div class="col-span-3 sm:col-span-3">
                    <x-label for="national_code" value="کد ملی"/>
                    <x-input id="national_code" type="text" class="mt-1 block w-full"
                             wire:model.lazy="national_code"/>
                    <x-input-error for="national_code" class="mt-2"/>
                </div>
             <div class="col-span-3 sm:col-span-3">
                    <x-label for="mobile" value="موبایل"/>
                    <x-input id="mobile" type="text" class="mt-1 block w-full" wire:model.lazy="mobile"/>
                    <x-input-error for="mobile" class="mt-2"/>
                </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="gender" value="جنسیت"/>
                <div class="grid grid-cols-2 gap-2">
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="gender" name="gender" type="radio" class="form-radio h-5 w-5" value="1"><span
                                class="mr-2">آقا</span>
                    </label>
                    <label class="inline-flex items-center mt-3">
                        <input wire:model.lazy="gender" name="gender" type="radio" class="form-radio h-5 w-5" value="0"><span
                                class="mr-2">خانم</span>
                    </label>
                </div>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="active" value="وضعیت"/>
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
            </div>


            <div class="col-span-3 sm:col-span-3">
                <x-label for="ostan" value="استان"/>
                <select id="ostan" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="ostan">
                    @foreach(\App\Models\Ostan::all() as $o)
                        <option value="{{ $o->Ostan }}">{{ $o->Name }}</option>
                    @endforeach
                </select>
                <x-input-error for="ostan" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="city" value="شهرستان"/>
                <select id="city" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="city">
                    @foreach(\App\Models\City::query()->where('Ostan', $ostan)->get() as $c)
                        <option value="{{ $c->City }}">{{ $c->Name }}</option>
                    @endforeach
                </select>
                <x-input-error for="city" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                <x-label for="state" value="استان (سیستم جدید)"/>
                <select id="state" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="state">
                    @foreach(\App\Models\State::all() as $s)
                        <option value="{{ $s->name }}">{{ $s->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="state" class="mt-2"/>
            </div>
            <div class="col-span-3 sm:col-span-3">
                <x-label for="township" value="شهرستان (سیستم جدید)"/>
                <select id="township" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model="township">
                    @foreach(\App\Models\Township::query()->where('state', $state)->get() as $t)
                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
                <x-input-error for="township" class="mt-2"/>
            </div>

            <div class="col-span-3 sm:col-span-3">
                    <x-label for="address" value="آدرس"/>
                    <x-textarea id="address" type="text" class="mt-1 block w-full" wire:model.lazy="address"/>
                    <x-input-error for="address" class="mt-2"/>
                </div>
            <div class="col-span-3 sm:col-span-3">
                    <x-label for="birthday" value="تاریخ تولد"/>
                    <x-input wire:ignore type="text" id="birthday" class="mt-1 block w-full" value="{{ $birthday }}"/>
                    <x-input-error for="birthday" class="mt-2"/>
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
