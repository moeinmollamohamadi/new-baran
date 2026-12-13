<div>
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
        {{--        <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-piece', $oid) }}">--}}
        {{--            <x-slot name="icon">--}}
        {{--                <x-icons.plus class="w-5 h-5"/>--}}
        {{--            </x-slot>--}}
        {{--            <x-slot name="title">افزودن قطعه</x-slot>--}}
        {{--        </x-tailwind-list.bar-link-btn>--}}
    </x-tailwind-list.bar>

    <div class="mt-4">
        <div class="overflow-x-auto bg-white rounded-lg shadow overflow-y-auto relative">
            <table class="border-collapse table-auto w-full whitespace-no-wrap bg-white table-striped relative">
                <thead>
                <tr class="text-right">

                    <th class="py-2 px-3 sticky top-0 border-b border-gray-200 bg-gray-100">
                        #

                    </th>

                    <th class="bg-gray-100 sticky top-0 border-b border-gray-200 px-2 py-2 text-gray-600 font-bold tracking-wider uppercase text-xs">
                        نام
                    </th>

                    <th class="bg-gray-100 sticky top-0 border-b border-gray-200 px-2 py-2 text-gray-600 font-bold tracking-wider uppercase text-xs">
                        عملیات
                    </th>
                </tr>
                </thead>
                <tbody>
                @foreach($permissions as $key=>$permission)
                    <tr class="">
                        <td class="p-8 border-dashed border-t border-gray-200 px-3">
                            {{$key+1}}
                        </td>

                        <td class="p-2 border-dashed border-t border-gray-200">

                                <x-icons.key class="w-10 h-10 inline-block text-gray-700"/>

                            <span class="text-gray-700 ">
                                {{ $permission->name }}
                            </span>
                        </td>


                        <td class="p-2 border-dashed border-t border-gray-200">
                            <a tooltip="ویرایش اطلاعات " title="ویرایش اطلاعات"  href="{{ route('nAdmin.permission-members', $permission) }}" class="eleven button px-2 py-1 m-1 text-sm  bg-blue-c">
                                <x-icons.edit class="w-4 h-4 inline-block"></x-icons.edit>
                                ویرایش

                            </a>
                        </td>

                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

{{--        <x-tailwind-list.list>--}}
{{--            @foreach($permissions as $permission)--}}
{{--                <x-tailwind-list.item>--}}

{{--                    <x-slot name="rslot">--}}
{{--                        <x-icons.key class="w-12 h-12 hidden md:block"/>--}}
{{--                    </x-slot>--}}

{{--                    <x-slot name="title">--}}
{{--                        {{ $permission->name }}--}}
{{--                    </x-slot>--}}

{{--                    <p>--}}
{{--                        {{ $permission->description }}--}}
{{--                    </p>--}}

{{--                    <x-slot name="buttons">--}}
{{--                        <x-tailwind-btn.link-btn--}}
{{--                                href="{{ route('nAdmin.permission-members', $permission) }}"--}}
{{--                                color="purple"--}}
{{--                                tooltip="ویرایش"--}}
{{--                                class="p-1 mr-2">--}}
{{--                            <x-icons.edit class="w-4 h-4"></x-icons.edit>--}}
{{--                        </x-tailwind-btn.link-btn>--}}
{{--                        <x-tailwind-btn.menu-btn--}}
{{--                                color="blue"--}}
{{--                                class="p-1 mr-2">--}}

{{--                        </x-tailwind-btn.menu-btn>--}}
{{--                    </x-slot>--}}

{{--                </x-tailwind-list.item>--}}
{{--            @endforeach--}}
{{--        </x-tailwind-list.list>--}}
    </div>

    <div class="mt-2">{{ $permissions->links() }}</div>

</div>
