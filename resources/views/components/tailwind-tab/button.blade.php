@props(['index'])
<button
        @click="index = '{{ $index }}'"
        :class="{'text-blue-500 border-b-2 font-medium border-blue-500 bg-blue-50' : index === '{{ $index }}'}"
        class="flex-shrink-0 text-gray-600 pt-2 pb-4 mt-2 rounded-t-md px-4 block hover:text-blue-500 focus:outline-none">
    {{ $slot }}
</button>
