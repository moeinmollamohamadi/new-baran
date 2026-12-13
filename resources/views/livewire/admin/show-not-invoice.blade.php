<div>
    <x-tailwind-tab.tab class="mt-4">

        <div class="mt-4">
            <div class="flex flex-wrap">
                <x-tailwind-list.item>

                    <x-slot name="title">
                        {{ $user->name }}
                    </x-slot>

                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            تخفیف
                            :
                            {{ $user->discount }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            مالیات
                            :
                            {{ $user->tax }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            مجموع
                            :
                            {{ $user->budget }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                </x-tailwind-list.item>
            </div>
        </div>

        <x-tailwind-tab.bar>
            <x-tailwind-tab.button index="1">اقلام</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">عملیات</x-tailwind-tab.button>
        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:admin.show-not-invoice-items :user="$user"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:admin.show-not-invoice-operations :user="$user"/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
