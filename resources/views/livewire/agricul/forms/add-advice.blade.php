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
                $("#start_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setStartDate', unix);
                    }
                });
                $("#expire_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setExpireDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            ثبت توصیه جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">
            <div class="col-span-6 sm:col-span-4">
                <x-label for="title_id" value="عنوان:"/>
                <select id="title_id" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model.lazy="title_id">
                    <option value="{{null}}">انتخاب کنید</option>

                    @foreach(\App\Models\TitleAdvice::query()->get() as $titleadvice)
                        <option value="{{ $titleadvice->id }}">{{ $titleadvice->title }}</option>
                    @endforeach
                    <option value="other_title">سایر</option>
                </select>
                <x-input-error for="title_id" class="mt-2"/>
            </div>


            {{--            <div class="col-span-6 sm:col-span-4">--}}
            {{--                <x-label for="title" value=" عنوان (قدیمی):"/>--}}
            {{--                <x-input id="title" type="text" class="mt-1 block w-full" wire:model.lazy="title"/>--}}
            {{--                <x-input-error for="title" class="mt-2"/>--}}
            {{--            </div>--}}

            @if($show_other_title==1)
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="other_title" value=" عنوان :"/>
                    <x-input id="other_title" type="text" class="mt-1 block w-full" wire:model.lazy="other_title"/>
                    <x-input-error for="other_title" class="mt-2"/>
                </div>
            @endif

            <div class="col-span-6 sm:col-span-4">
                <x-label for="txt" value="متن"/>
                <x-textarea rows="15" id="txt" class="mt-1 block w-full" wire:model.lazy="text"/>
                <x-input-error for="txt" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="link" value=" لینک"/>
                <x-input wire:model="link" type="text" id="link" class="mt-1 block w-full" value="{{ $link }}"/>
                <x-input-error for="link" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="start_date" value="تاریخ شروع"/>
                <x-input wire:ignore type="text" id="start_date" class="mt-1 block w-full" value="{{ $start_date }}"/>
                <x-input-error for="start_date" class="mt-2"/>
            </div>

            <div class="col-span-6 sm:col-span-4">
                <x-label for="expire_date" value="تاریخ انقضا"/>
                <x-input wire:ignore type="text" id="expire_date" class="mt-1 block w-full" value="{{ $expire_date }}"/>
                <x-input-error for="expire_date" class="mt-2"/>
            </div>

            {{--            <div class="col-span-6 sm:col-span-4">--}}
            {{--                <label--}}
            {{--                    class="text-teal-500 inline-flex w-full border border-gray-500 mt-2  justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">--}}
            {{--                    <input type="checkbox"--}}
            {{--                           wire:loading.attr="disable"--}}
            {{--                           wire:model.lazy="sms"--}}
            {{--                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">--}}
            {{--                    پیامک--}}
            {{--                </label>--}}
            {{--            </div>--}}

            {{--            <div class="col-span-3 col-start-3 sm:col-span-2 sm:col-start-3">--}}
            {{--                <label--}}
            {{--                    class="text-gray-500 inline-flex w-full border border-gray-300 justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">--}}
            {{--                    <input type="checkbox"--}}
            {{--                           disabled--}}
            {{--                           wire:loading.attr="disable"--}}
            {{--                           wire:model.lazy="call"--}}
            {{--                           class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">--}}
            {{--                    تماس--}}
            {{--                </label>--}}
            {{--            </div>--}}

            {{--            <div class="col-span-6 sm:col-span-4">--}}
            {{--                <x-label for="category" value="نوع ثبت"/>--}}
            {{--                <select id="category" class="form-input rounded-md shadow-sm mt-1 block w-full"--}}
            {{--                        wire:model="category">--}}
            {{--                    <option value="انتخاب شهر">انتخاب شهر</option>--}}
            {{--                    <option value="انتخاب چاه ها">انتخاب چاه ها</option>--}}
            {{--                </select>--}}
            {{--                <x-input-error for="category" class="mt-2"/>--}}
            {{--            </div>--}}

            @if($category!='انتخاب شهر')
                @foreach($holeList as $h)
                    <div class="col-span-6 sm:col-span-4">
                        <label
                                class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                            <input type="checkbox"
                                   wire:loading.attr="disable"
                                   wire:model.lazy="holes.{{$h['id']}}"
                                   class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">
                            چاه {{ $h['Name'] }}
                        </label>
                    </div>
                @endforeach
            @else
                <div class="col-span-6 sm:col-span-4">
                    <x-label for="ostan" value="استان"/>
                    <select id="ostan" class="form-input rounded-md shadow-sm mt-1 block w-full"
                            wire:model.lazy="ostan">
                        @foreach(\App\Models\Ostan::all() as $o)
                            <option value="{{ $o->Ostan }}">{{ $o->Name }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="ostan" class="mt-2"/>
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="city" value="شهرستان"/>
                    <select id="city" class="form-input rounded-md shadow-sm mt-1 block w-full"
                            wire:model.lazy="city">
                        @foreach(\App\Models\City::query()->where('Ostan', $ostan)->get() as $c)
                            <option value="{{ $c->City }}">{{ $c->Name }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="city" class="mt-2"/>
                </div>
            @endif
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button color="green" class="p-2">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>
</div>
