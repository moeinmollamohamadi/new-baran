<div>
    <div
            class="modal z-20 h-screen w-full fixed left-0 top-0 flex justify-center items-center bg-black bg-opacity-50">
        <div
                wire:click.away="$emit('deleteCanceled')"
                style="max-height: 75vh; overflow-y: auto"
                class="bg-white p-4 rounded shadow-lg w-auto sm:w-1/2 m-4">

            <h3 class="text-gray-700 text-2xl font-medium">حذف</h3>

            <p class="pt-2 w-auto text-gray-600">
                آیا مطمعن هستید؟
            </p>

            <div class="grid gap-4 grid-cols-2">
                <button wire:click="$emit('deleteConfirmed')"
                        class="shadow-lg mt-2 p-2 text-right bg-blue-600 w-full hover:bg-blue-700 rounded text-white">
                    تایید
                </button>
                <button wire:click="$emit('deleteCanceled')"
                        class="shadow-lg mt-2 p-2 text-right bg-red-600 w-full hover:bg-red-700 rounded text-white">
                    لغو
                </button>
            </div>

        </div>

    </div>
</div>
