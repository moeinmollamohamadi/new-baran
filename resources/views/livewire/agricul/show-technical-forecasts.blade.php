<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAgricul.add-technical-forecast') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن پیش بینی</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($forecasts as $forecast)
                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($forecast->accepted_at)
                            <x-tailwind-status.status color="green">
                                تایید شده
                            </x-tailwind-status.status>
                        @elseif($forecast->rejected_at)
                            <x-tailwind-status.status color="red">
                                رد شده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                درحال بررسی
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">{{ $forecast->agricul->getName() }}</x-slot>

                    <p class="my-1 text-sm">{{ $forecast->type }}</p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            چاه
                            :
                            {{ $forecast->hole->Name }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            {{ verta($forecast->date)->format('d %B Y') }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $forecast->id }}"/>

                    <x-slot name="buttons">

                        <x-tailwind-btn.link-btn
                                color="purple"
                                tooltip="ویرایش "
                                href="{{ route('nAgricul.edit-technical-forecast', $forecast) }}"
                                class="p-1 mr-2">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>

                        <x-tailwind-btn.btn
                                color="red"
                                tooltip="حذف "
                                x-on:click="showModal('delete-modal-{{ $forecast->id }}')"
                                class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.btn>

                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $forecasts->links() }}</div>

</div>
