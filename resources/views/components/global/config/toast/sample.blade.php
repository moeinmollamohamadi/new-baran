<div class="flex items-center justify-center h-screen w-screen">
    <button x-data="{}"
            @click="$dispatch('notice', {type: 'success', text: 'آلرت ساکسس'})"
            class="m-4 bg-green-500 text-lg font-bold p-6 py-2 text-white shadow-md rounded">
        Success
    </button>
    <button x-data="{}"
            @click="$dispatch('notice', {type: 'info', text: 'آلرت اینفو'})"
            class="m-4 bg-blue-500 text-lg font-bold p-6 py-2 text-white shadow-md rounded">
        Info
    </button>
    <button x-data="{}"
            @click="$dispatch('notice', {type: 'warning', text: 'آلرت وارنینگ'})"
            class="m-4 bg-orange-500 text-lg font-bold p-6 py-2 text-white shadow-md rounded">
        Warning
    </button>
    <button x-data="{}"
            x-on:click="$dispatch('notice', {type: 'danger', text: 'آلرت دنجر'})"
            class="m-4 bg-red-500 text-lg font-bold p-6 py-2 text-white shadow-md rounded">
        Danger
    </button>
</div>
