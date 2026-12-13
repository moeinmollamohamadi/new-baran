<div class="">
    @push('head')

        <style>
            .text-green-c{
                color: #ffffff;
                font-size: 12px;

            }
            .bg-green-c{
                background: rgb(32, 187, 27);

            }
            .border-green-c{
                border-color: #20bb1b;
            }

            .bg-blue-c{
                background: #007bff;
            }
            .bg-red-c{
                background: #ff0000;
            }
            .eleven:hover {
                box-shadow: 0 0px 0px #535353, inset 0 0 10px #787878;
            }
            .eleven {
                box-shadow: 0 3px 5px #bababa, inset 0 0 0px #bababa;
                display: inline-block;
                color: #383b3a;
                border-radius: 5px;
                transition: transform 2000ms;

            }
            .button {
                font-weight: 500;
                color: #ffffff;
                cursor: pointer;
                border: none;
            }
        </style>
    @endpush

    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-admin') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">افزودن ادمین</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

    <div class="mt-4 ">
        <x-tailwind-list.list>
            @foreach($admins as $admin)

                <x-global.modal id="delete-modal-{{ $admin->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                    <div class="grid gap-4">
                        <h3 class="text-1xl font-bold">تایید حذف</h3>
                        <p>آیا از حذف ادمین    <span class="text-red-500">{{ $admin->full_name }}</span>   مطمعن هستید؟
                        </p>
                        <div>
                            <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                    @click="hideModal('delete-modal-{{ $admin->id }}')">انصراف
                            </button>
                            <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                                    @click="hideModal('delete-modal-{{ $admin->id }}')"
                                    wire:click="delete('{{$admin->id}}')">حذف
                            </button>
                        </div>
                    </div>
                </x-global.modal>


                <x-tailwind-list.item  >


                    <x-slot name="rslot">

                    </x-slot>

                    <x-slot name="status">
                        @if($admin->is_active)
                            <x-tailwind-status.status class="font-bold" color="green">
                                فعال
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status class="font-bold" color="red">
                                غیرفعال
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">

                        <div class="flex justify-start items-center gap-2">
                            <div>
                                <img src="{{ url('images/profile.png') }}"
                                     class="w-16 h-16 rounded-full inline-block border-2 border-gray-500">

                            </div>
                            <div>
                        <span>
                            {{ $admin->full_name }}
                        </span>
                                <br>
                                <span class="text-sm text-gray-600">
                            {{ $admin->Mobile }}
                        </span>
                            </div>

                        </div>


                    </x-slot>

                    <x-slot name="badges">
{{--                        <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
{{--                            {{ $admin->Mobile }}--}}
{{--                        </x-tailwind-badge.badge>--}}
                    </x-slot>

                    <x-slot name="buttons">
                        <button @click="showModal('delete-modal-{{ $admin->id }}')"
                                data-bs-toggle="حذف"
                                title="حذف" class="eleven button px-2 py-1 m-1 text-sm  bg-red-c">
                            <x-icons.delete class="w-4 h-4 inline-block"></x-icons.delete>
                            حذف

                        </button>
                        <a tooltip="ویرایش اطلاعات " href="{{ route('nAdmin.edit-admin', $admin) }}" class="eleven button px-2 py-1 m-1 text-sm  bg-blue-c">
                            <x-icons.edit class="w-4 h-4 inline-block"></x-icons.edit>
                            ویرایش

                        </a>

{{--                        <x-tailwind-btn.link-btn--}}
{{--                                href="{{ route('nAdmin.edit-admin', $admin) }}"--}}
{{--                                color="purple"--}}
{{--                                tooltip="ویرایش اطلاعات "--}}
{{--                                class="p-1 mr-auto">--}}
{{--                            <x-icons.edit class="w-4 h-4"></x-icons.edit>--}}
{{--                        </x-tailwind-btn.link-btn>--}}
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $admins->links() }}</div>


</div>
