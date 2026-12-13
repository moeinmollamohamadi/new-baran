@props(['id'])

<x-tailwind-modal.javascript-modal id="modal-modal-{{ $id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
    <div class="grid gap-4">

        @isset($content)
            {{ $content }}
        @endisset

    </div>


</x-tailwind-modal.javascript-modal>
