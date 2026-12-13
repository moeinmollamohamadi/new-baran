<div>
    <x-owner.breadcrumb title="مکالمه جدید"/>

    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nOwner.conversations') }}"/>
            <x-tailwind-tab.button index="1">کشاورزان</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">متصدی ها</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">کارشناسان</x-tailwind-tab.button>
            {{--            <x-tailwind-tab.button index="4">نفقه</x-tailwind-tab.button>--}}
            {{--            <x-tailwind-tab.button index="5">بیشتر</x-tailwind-tab.button>--}}
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:owner.forms.add-conversation-owners/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:owner.forms.add-conversation-agents/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="3">
                <livewire:owner.forms.add-conversation-agriculs/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
