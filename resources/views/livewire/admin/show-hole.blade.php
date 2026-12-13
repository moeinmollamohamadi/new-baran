<div>

    <x-tailwind-tab.tab class="mt-2">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nAdmin.holes') }}"/>
            <x-tailwind-tab.button index="1">جزئیات</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">چاه</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">مختصات</x-tailwind-tab.button>
            <x-tailwind-tab.button index="4">پارامتر ها</x-tailwind-tab.button>
            <x-tailwind-tab.button index="5">گیاه</x-tailwind-tab.button>
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:admin.forms.edit-hole-details :hole="$hole"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:admin.forms.edit-hole :hole="$hole"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="3">
                <livewire:admin.forms.edit-hole-coordinate :hole="$hole"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="4">
                <livewire:admin.forms.edit-hole-param :hole="$hole"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="5">
                <livewire:admin.forms.edit-hole-giah :hole="$hole"/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
