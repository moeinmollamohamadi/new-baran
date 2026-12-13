<div class="bg-white border p-2 rounded">

    <button class="text-blue-500 shadow mt-4 mb-1 w-full border border-blue-300 rounded hover:bg-blue-200 text-center p-2"
            @click="showModal('{{$modal}}-select-hole')">انتخاب و اضافه کردن چاه
    </button>

    {{--    <button class="text-yellow-500 shadow mb-2 w-full border border-yellow-300 rounded hover:bg-yellow-200 text-center p-2"--}}
    {{--            @click="hideModal('{{$modal}}')"--}}
    {{--            wire:click="$emit('{{ $event }}',{{json_encode($hids)}})"--}}
    {{--    >تایید و بستن</button>--}}

    <x-global.modal id="{{$modal}}-select-hole" class="w-auto sm:w-1/2 m-4">
        <livewire:select-hole modal="{{$modal}}-select-hole" :hid="$hid"/>
    </x-global.modal>

    <div class="pt-2 relative w-auto text-gray-600">
        <input
                wire:model.debounce.100ms="search"
                class="border-2 w-full border-gray-300 bg-white h-10 px-5 pl-16 rounded-lg text-sm focus:outline-none"
                type="search" name="search" placeholder="جست و جو در چاه های انتخاب شده">
        <button
                wire:click="clearSearch"
                class="absolute left-0 top-0 mt-5 ml-4">
            @if($search)
                <span class="text-gray-600 h-4 w-4 fill-current iconify"
                      data-icon="maki-cross-11" data-inline="false"></span>
            @else
                <svg class="text-gray-200 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                     version="1.1" id="Capa_1" x="0px" y="0px"
                     viewBox="0 0 56.966 56.966" style="enable-background:new 0 0 56.966 56.966;"
                     xml:space="preserve"
                     width="512px" height="512px">
                    <path
                            d="M55.146,51.887L41.588,37.786c3.486-4.144,5.396-9.358,5.396-14.786c0-12.682-10.318-23-23-23s-23,10.318-23,23  s10.318,23,23,23c4.761,0,9.298-1.436,13.177-4.162l13.661,14.208c0.571,0.593,1.339,0.92,2.162,0.92  c0.779,0,1.518-0.297,2.079-0.837C56.255,54.982,56.293,53.08,55.146,51.887z M23.984,6c9.374,0,17,7.626,17,17s-7.626,17-17,17  s-17-7.626-17-17S14.61,6,23.984,6z"/>
                </svg>
            @endif
        </button>
    </div>

    <div class="boder-gray-500 rounded mt-4" style="max-height: 50vh; overflow-y: auto">
        @foreach($holes as $hole)
            <div class="flex border my-2 rounded">
                <div class="flex-1 p-2">
                    <div class="">
                        {{ $hole->Name }}
                    </div>
                    <div class="text-gray-500 group-hover:text-gray-200">
                        {{ $hole->township ? $hole->township->standard_name : '--' }}
                    </div>
                </div>
                <button class="inline w-12 text-red-500 hover:bg-red-200 text-center p-2"
                        wire:click="remove({{$hole}})">
                    <x-icons.delete class="w-8 h-8 inline-block"/>
                </button>
            </div>
        @endforeach
    </div>
</div>
