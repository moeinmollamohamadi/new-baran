<div>

    <div class="mb-4 mt-5 flex justify-between items-center">
        <div class="flex-1 pl-4">
            <div wire:loading.class="bg-gray-100"
                 wire:target="search"
                 class="relative rounded-lg shadow overflow-hidden bg-white md:w-1/3">
                <input type="search"
                       wire:model.debounce.2s="search"
                       wire:loading.attr="disabled"
                       class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg focus:outline-none focus:shadow-outline text-gray-600 font-medium"
                       placeholder="جست و جو ..">
                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24"
                         stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="0" y="0" width="24" height="24" stroke="none"></rect>
                        <circle cx="10" cy="10" r="7"/>
                        <line x1="21" y1="21" x2="15" y2="15"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>


    @if($to)
        <div class="mt-4 p-2 text-center text-bold bg-blue-200 rounded text-blue-500">
            فیلتر شده بر اساس شماره گیرنده : {{ $to }}
        </div>
    @endif

    <div class="mt-4">
        <div class="flex flex-wrap">
            @foreach($sms as $sm)
                <div class="text-center md:text-right md:flex-column m-1 w-full px-3 py-2 shadow rounded-md bg-white">
                    <h3 class="font-bold text-right">{{ $sm->to }}</h3>
                    <p class="">{!! str_replace("\n",'<br>', $sm->text) !!}</p>
                    <p class="text-blue-500 text-sm text-left">
                        {{ verta($sm->created_at)->formatDatetime() }}
                        <x-button tooltip="بروزرسانی " color="blue" class="p-1" wire:click="resend('{{$sm->id}}')">
                            <x-icons.redo></x-icons.redo>
                        </x-button>
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-2">{{ $sms->links() }}</div>

</div>
