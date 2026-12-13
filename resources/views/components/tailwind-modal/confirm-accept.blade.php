@props(['id'])
<x-tailwind-modal.javascript-modal id="accept-modal-{{ $id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
    <div class="grid gap-4">
        <h3 class="text-1xl font-bold">تایید پذیرش</h3>
        <p>آیا از پذیرش مطمعن هستید؟</p>
        <div>
            <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                    @click="hideModal('accept-modal-{{ $id }}')">
                انصراف
            </button>
            <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                    @click="hideModal('accept-modal-{{ $id }}')"
                    wire:click="accept('{{ $id }}')">
                پذیرش
            </button>
        </div>
    </div>
</x-tailwind-modal.javascript-modal>
