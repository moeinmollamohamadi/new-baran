@props(['id'])
<x-tailwind-modal.javascript-modal id="reset-pass-sent-count-modal-{{ $id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
    <div class="grid gap-4">
        <h3 class="text-1xl font-bold">تایید ریست تعداد رمز عبور ارسالی</h3>
        <p>آیا از ریست تعداد رمز عبور ارسالی مطمعن هستید؟</p>
        <div>
            <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                    @click="hideModal('reset-pass-sent-count-modal-{{ $id }}')">
                انصراف
            </button>
            <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                    @click="hideModal('reset-pass-sent-count-modal-{{ $id }}')"
                    wire:click="resetPassSetCount('{{ $id }}')">
                ریست تعداد رمز عبور ارسالی
            </button>
        </div>
    </div>
</x-tailwind-modal.javascript-modal>
