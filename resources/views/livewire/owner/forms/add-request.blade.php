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
                $("#end_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setEndDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            ثبت درخواست جدید
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @if (session()->has('error'))
                <div class="col-span-6 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="col-span-6 sm:col-span-4">
                <x-label for="city" value="نوع درخواست"/>
                <select id="city" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model.lazy="req_id">
                    @foreach($requests as $request)
                        <option value="{{$request->id}}">{{$request->title}}</option>
                    @endforeach
                </select>
                <x-input-error for="city" class="mt-2"/>
            </div>
            <div class="col-span-6 sm:col-span-4">
                <x-label for="city" value="انتخاب باغ"/>
                <select id="city" class="form-input rounded-md shadow-sm mt-1 block w-full"
                        wire:model.lazy="piece_id">
                    @foreach(auth()->user()->owners as $owner)
                        @foreach($owner->pieces as $piece)
                            <option value="{{ $piece->id }}">{{ $piece->Name }}</option>
                        @endforeach
                    @endforeach
                </select>
                <x-input-error for="city" class="mt-2"/>
            </div>
            @if($show)

                <div class="col-span-6 sm:col-span-4">
                    <div
                            {{--                        x-data="{ shown: false, timeout: null }"--}}
                            {{--                         x-init="@this.on('show', () => { clearTimeout(timeout); shown = true;   })"--}}
                            {{--                         x-show.transition.opacity.out.duration.1500ms="shown"--}}
                            {{--                         style="display: none;"--}}
                    >
                        <x-label for="agricul" value="انتخاب کارشناس"/>
                        <select id="agricul" class="form-input rounded-md shadow-sm mt-1 block w-full"
                                wire:model.lazy="agri_id">
                            @foreach($agris as  $agri)
                                <option value="{{$agri->id}}">{{$agri->Name." ".$agri->Lname}}</option>
                            @endforeach
                        </select>
                        <x-input-error for="agricul" class="mt-2"/>
                    </div>
                </div>

            @endif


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
