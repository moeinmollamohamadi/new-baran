<div>
    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    @if(count($agriculs)!=0)
        <div class="mt-4">
            <x-tailwind-list.list>
                @foreach($agriculs as $agriculture)
                    <x-tailwind-list.item>
                        <x-tailwind-modal.confirm-delete id="{{ $agriculture->id }}"/>

                        <x-slot name="rslot">
                            <x-icons.office-worker class="w-12 h-12 hidden md:block"/>
                        </x-slot>

                        <x-slot name="status">
                            <x-tailwind-status.status color="green">
                                <div class="inline-block " style="direction: ltr;">
                                    {{verta( $agriculture->created_at )->format('Y/m/d H:i')}}
                                </div>
                            </x-tailwind-status.status>

                        </x-slot>

                        <x-slot name="title">
                            {{ $agriculture->first_name.' '.$agriculture->last_name }}
                        </x-slot>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                شماره تماس:
                                {{ $agriculture->mobile }}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                مدرک:
                                {{ $agriculture->madrak ?? 'ثبت نشده!' }}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                کدملی:
                                {{ $agriculture->national_code ?? 'ثبت نشده!'}}
                            </x-tailwind-badge.badge>
                        </x-slot>

                        <x-slot name="buttons">
                            <x-tailwind-btn.link-btn
                                    href="{{ route('nAdmin.add-agricul', ['agricul_id'=>$agriculture]) }}"
                                    color="green"
                                    tooltip="تایید"
                                    class="p-1 mr-auto">
                                <x-icons.accept class="w-4 h-4"></x-icons.accept>
                            </x-tailwind-btn.link-btn>
                            <x-tailwind-btn.btn
                                    color="red"
                                    tooltip="حذف"
                                    onclick="showModal('delete-modal-{{ $agriculture->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.delete class="w-4 h-4"></x-icons.delete>
                            </x-tailwind-btn.btn>
                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
        </div>

        <div class="mt-2">{{ $agriculs->links() }}</div>
    @else
        <h3 class="text-center my-10 text-red-600 font-bold">
            هنوز هیچ کارشناسی ثبتنام نکرده است.
        </h3>

    @endif

</div>
