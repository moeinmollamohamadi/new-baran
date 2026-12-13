<div>

    <div class="mt-4">
        <div class="flex flex-wrap">
            @foreach($users as $user)
                <x-tailwind-list.item>

                    <x-slot name="title">
                        {{ $user->name }}
                    </x-slot>

                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            مجموع
                            :
                            {{ $user->budget }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.show-not-invoice', ['user'=>$user]) }}"
                                color="purple"
                                tooltip="نمایش"

                                class="p-1 mr-auto">
                            <x-icons.view class="w-4 h-4"></x-icons.view>
                        </x-tailwind-btn.link-btn>
                    </x-slot>

                </x-tailwind-list.item>
            @endforeach
        </div>
    </div>

</div>
