<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAgricul.add-public-forecast') }}">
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

                    <p class="my-1 text-sm">
                        @php($string = ( mb_strlen($forecast->text) > 50) ? mb_substr($forecast->text,0,45).'...' :$forecast->text )

                        {{ $string }}
                    </p>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            چاه
                            :
                            {{ $forecast->hole->Name }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            {{ verta($forecast->date)->format('d %B Y') }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $forecast->id }}"/>

                    <x-tailwind-modal.javascript-modal id="view-modal-{{ $forecast->id }}"
                                                       class="w-auto sm:w-4/5 lg:w-2/3 m-4">
                        <div class="grid gap-4">
                            <h2 class="text-center text-body py-3">
                                متن پیش بینی
                            </h2>
                            <p class="text-sm text-center">
                                {{ $forecast->text }}
                            </p>
                            <div class="flex justify-center my-2">
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('view-modal-{{ $forecast->id }}')">بستن
                                </button>
                            </div>
                        </div>
                    </x-tailwind-modal.javascript-modal>


                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                color="purple"
                                tooltip="ویرایش "
                                href="{{ route('nAgricul.edit-public-forecast', $forecast) }}"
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

                        <x-tailwind-btn.btn
                                color="green"
                                tooltip="نمایش کامل "
                                x-on:click="showModal('view-modal-{{ $forecast->id }}')"
                                class="p-1 mr-2">
                            <x-icons.view class="w-4 h-4"></x-icons.view>
                        </x-tailwind-btn.btn>

                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $forecasts->links() }}</div>

</div>
