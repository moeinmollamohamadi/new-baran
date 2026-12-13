<div {{ $attributes->merge(['class'=>"flex justify-between items-center"]) }}>
    <div class="flex-1">
        <div wire:loading.class="bg-gray-100"
             wire:target="search"
             class="relative rounded-lg shadow overflow-hidden bg-white md:w-1/3">
            <input type="search"
                   wire:model.debounce.2s="search"
                   wire:loading.attr="disabled"
                   class="w-full pl-10 pr-4 py-2 bg-transparent rounded-lg border-0 text-gray-600 font-medium"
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
    <div>
        <div class="flex">
            {{ $slot }}
        </div>
    </div>
</div>
