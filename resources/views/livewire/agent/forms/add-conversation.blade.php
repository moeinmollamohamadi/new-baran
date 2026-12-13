<div>

    <x-agent.breadcrumb title="مکالمه جدید"/>

    <x-tailwind-tab.tab class="mt-4">

        <x-tailwind-tab.bar>
            <x-tailwind-tab.back-link url="{{ route('nAgent.conversations') }}"/>
            <x-tailwind-tab.button index="1">کشاورزان</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">متصدی ها</x-tailwind-tab.button>
            <x-tailwind-tab.button index="3">کارشناسان</x-tailwind-tab.button>
            {{--            <x-tailwind-tab.button index="4">نفقه</x-tailwind-tab.button>--}}
            {{--            <x-tailwind-tab.button index="5">بیشتر</x-tailwind-tab.button>--}}
        </x-tailwind-tab.bar>


        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:agent.forms.add-conversation-owners/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                <livewire:agent.forms.add-conversation-agents/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="3">
                <livewire:agent.forms.add-conversation-agriculs/>
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
