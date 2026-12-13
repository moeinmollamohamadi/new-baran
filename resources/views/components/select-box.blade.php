@props(['model'])
<div {{ $attributes->merge(['class'=>"flex justify-between items-center"]) }}>
    <div class="flex-1">
        <select wire:loading.class="bg-gray-100"
                wire:target="{{ $model }}"
                wire:model="{{ $model }}"
                class="relative rounded-lg shadow overflow-hidden bg-white md:w-1/3 border-0 text-gray-600 font-medium">

            @isset($options)
                {{ $options }}
            @endisset
        </select>
    </div>
    <div>
        <div class="flex">
            {{$slot}}
        </div>
    </div>
</div>


