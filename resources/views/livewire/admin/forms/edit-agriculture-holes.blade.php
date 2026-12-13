<div>

    <x-admin.breadcrumb title="ویرایش چاه های کارشناس"/>

    <x-global.floating-button
            @click="window.location = '{{ route('nAdmin.agricultures') }}'"
            class="bg-red-600 rounded-full hover:bg-red-800"
    >
        <span class="iconify w-8 h-8 inline-block" data-icon="gridicons-cross" data-inline="false"></span>
    </x-global.floating-button>

    <div class="mt-10">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-full justify-start">

            <div class="md:col-start-1">
                <label class="block text-gray-700 font-bold mb-2">
                    کارشناس
                </label>
                <input
                        name="name"
                        disabled
                        type="text"
                        value="{{ $agriculture->getName() }}"
                        class="form-input block w-full sm:text-sm sm:leading-5"
                >
            </div>

            <div class="md:col-start-1">
                <livewire:multi-select-hole modal="holes-multiselect"
                                            :hids="$agriculture->getHoleIds()??[]"/>
            </div>
        </div>
    </div>
</div>
