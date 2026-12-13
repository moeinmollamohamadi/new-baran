<div>

    <x-admin.breadcrumb title="ویرایش چاه های API"/>

    <x-global.floating-button
            @click="window.location = '{{ route('nAdmin.apis') }}'"
            class="bg-red-600 rounded-full hover:bg-red-800"
    >
        <x-icons.reject class="w-8 h-8 inline-block"/>
    </x-global.floating-button>

    <div class="mt-10">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full justify-start">

            <div class="md:col-start-1">
                <label class="block text-gray-700 font-bold mb-2">
                    نام شرکت
                </label>
                <input
                        name="name"
                        disabled
                        type="text"
                        value="{{ $api->name }}"
                        class="form-input block w-full sm:text-sm sm:leading-5"
                >
            </div>

            <div class="md:col-start-1">
                <livewire:multi-select-hole modal="holes-multiselect"
                                            :hids="$api->getHoleIds()"/>
            </div>
        </div>
    </div>
</div>
