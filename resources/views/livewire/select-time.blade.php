<div>
    <h3 class="text-gray-700 text-2xl font-medium">انتخاب زمان</h3>

    <x-global.button wire:click="select" class="bg-blue-600 mt-2 w-full hover:bg-blue-700 rounded text-white"
                     @click="hideModal('{{$modal}}')" text="تایید"/>

    <div class="w-full mt-4" style="overflow-y: auto">

        <div class="flex flex-col grid-cols-5 text-center">

            <div class="flex">
                <button wire:click="$set('s',{{ $s+1 }})"
                        class="flex-1 shadow p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                    <span class="iconify" data-icon="ant-design:caret-up-filled" data-inline="false"></span>
                </button>
                <span class="w-4 flex-none"></span>
                <button wire:click="$set('i',{{ $i+1 }})"
                        class="flex-1 shadow p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                    <span class="iconify" data-icon="ant-design:caret-up-filled" data-inline="false"></span>
                </button>
                <span class="w-4 flex-none"></span>
                <button wire:click="$set('h',{{ $h+1 }})"
                        class="flex-1 shadow p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                    <span class="iconify" data-icon="ant-design:caret-up-filled" data-inline="false"></span>
                </button>
            </div>

            <div class="flex my-2">
                <input wire:model.debounce.100ms="s" id="s" type="number"
                       class="form-input w-20 flex-auto sm:text-sm sm:leading-5">
                <span class="w-4 pt-2 flex-none font-bold">:</span>
                <input wire:model.debounce.100ms="i" id="i" type="number"
                       class="form-input w-20 flex-auto sm:text-sm sm:leading-5">
                <span class="w-4 pt-2 flex-none font-bold">:</span>
                <input wire:model.debounce.100ms="h" id="h" type="number"
                       class="form-input w-20 flex-auto sm:text-sm sm:leading-5">
            </div>

            <div class="flex">
                <button wire:click="$set('s',{{ $s-1 }})"
                        class="flex-1 shadow p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                    <span class="iconify" data-icon="ant-design:caret-down-filled" data-inline="false"></span>
                </button>
                <span class="w-4 flex-none"></span>
                <button wire:click="$set('i',{{ $i-1 }})"
                        class="flex-1 shadow p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                    <span class="iconify" data-icon="ant-design:caret-down-filled" data-inline="false"></span>
                </button>
                <span class="w-4 flex-none"></span>
                <button wire:click="$set('h',{{ $h-1 }})"
                        class="flex-1 shadow p-2 bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                    <span class="iconify" data-icon="ant-design:caret-down-filled" data-inline="false"></span>
                </button>
            </div>

        </div>

    </div>
</div>
