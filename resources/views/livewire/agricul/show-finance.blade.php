<div>
    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.button index="1">صورتحساب جاری</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">صورتحساب های گذشته</x-tailwind-tab.button>
        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:agricul.show-not-invoice-items/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:agricul.show-invoices/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
