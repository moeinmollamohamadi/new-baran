<div>

    <x-tailwind-tab.tab class="mt-2">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nAdmin.pieces') }}"/>
            <x-tailwind-tab.button index="1">پارامتر ها</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">تاریخچه رشد</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">نمودار رشد</x-tailwind-tab.button>
            <x-tailwind-tab.button index="4">سرویس های فعال</x-tailwind-tab.button>
            <x-tailwind-tab.button index="5">etc</x-tailwind-tab.button>
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:admin.forms.edit-piece-params :piece="$piece"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:admin.show-piece-level-history :piece="$piece"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="3">
                <livewire:admin.show-piece-gdd-chart :piece="$piece"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="4">
                <livewire:admin.show-piece-services :piece="$piece"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="5">
                <livewire:admin.forms.export-piece-etc :piece="$piece"/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
