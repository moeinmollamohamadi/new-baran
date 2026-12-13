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

    <h2 class="text-right font-bold text-lg py-2">
        انتخاب باغ از ایستگاه
        <u>
            {{ $hole->Name }}
        </u>
    </h2>
    @if (session()->has('error'))
        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
            {{ session('error') }}
        </div>
    @endif
    @if (session()->has('success'))
        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
            {{ session('success') }}
        </div>
            <script>
                setTimeout(function () {
                    window.location.href = "{{ route('nAdmin.pieces', ['hid' => $hole_id]) }}";
                }, 6000); // 2000ms = 2 ثانیه
            </script>

        @endif
    <div class="my-2 p-3 border"
         style="height: 20em;overflow: scroll;background: white;box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);">
        <div class="grid grid-cols-3 gap-2">
            @foreach($pieces as $piece)
                @php
                    $isChecked = collect($pieces_select_id)->contains('id', $piece->id);
                @endphp
                <div class="">
                    <label
                            class="text-teal-500 inline-flex w-full border border-gray-500   justify-start items-center hover:bg-gray-200 px-2 py-2 rounded-lg cursor-pointer">
                        <input type="checkbox"
                               wire:loading.attr="disable"
                               wire:click="PieceSelect({{$piece->id}})"
                               class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline "  @if($isChecked) checked @endif >
                         {{ $piece->Name }}-{{ $piece->hole->Name }}
                    </label>
                </div>
            @endforeach
        </div>

    </div>
        @if($selected_product_id)
    <div class="my-2 border p-3" style=";overflow: scroll;background: white;box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);">
       <div class="grid grid-cols-2 gap-4">
           <div class="col-span-2">
               <div class="w-full justify-center items-center flex h-full">
                   <div>
                       <x-label for="level" value="مرحله رشد"/>
                       <select id="level" class="form-input rounded-md shadow-sm mt-1 block w-full" wire:model="level">
                           @foreach($levels as $l)
                               <option value="{{ $l->id }}">{{ $l->title }}</option>
                           @endforeach
                       </select>
                       <x-input-error for="level" class="mt-2"/>

                   </div>
               </div>

           </div>
           <div class="col-span-2">
               <div class="w-full justify-center items-center flex h-full">
                   <x-button style="box-shadow: 0 0 10px rgba(0, 0, 0, 0.6);" wire:click="store" color="green" type="button"
                             class="p-2 text-sm font-bold px-4">
                       ذخیره
                   </x-button>
               </div>

           </div>

       </div>
        </div>

        @endif
</div>
