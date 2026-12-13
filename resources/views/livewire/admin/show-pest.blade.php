<div>

    <x-tailwind-tab.tab class="mt-2">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nAdmin.pests') }}"/>
            <x-tailwind-tab.button index="1">پارامتر ها</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">محصولات</x-tailwind-tab.button>
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:admin.forms.edit-pest-params :pest="$pest"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:admin.show-pest-products :pest="$pest"/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
