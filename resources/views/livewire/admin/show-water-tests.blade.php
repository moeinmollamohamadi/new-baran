<div>

    @push('head')
        <style>


            .bg-blue-c{
                background: #ff5100;
            }
            .bg-green-c{
                background: #058e00;
            }
            .bg-red-c{
                background: #d50000;
            }
            .eleven:hover {
                box-shadow: 0 0px 0px #bababa, inset 0 0 10px #bababa;
            }
            .eleven {
                box-shadow: 0 0 3px rgba(0, 0, 0, 0.4);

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
        <div class="mt-4 lg:flex justify-between items-center">
                <div class="">
                    <select wire:loading.class="bg-gray-100" wire:target="hid" wire:model="hid" class="relative rounded-lg shadow overflow-hidden bg-white  border-0 text-gray-600 font-medium">
                        <option value="0">همه چاه ها</option>
                        <?php $holes=\App\Models\Hole::query()->orderBy('id','desc')->get(); ?>
                        @foreach( $holes as $h)
                            <option value="{{ $h->id }}">
                                {{$h->id}}
                                -
                                چاه
                                {{ $h->Name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <x-tailwind-list.bar-link-btn class="w-auto" href="{{ route('nAdmin.add-water-test' , ['hid'=>$hole?$hole->id:'']) }}">
                    <x-slot name="icon">
                        <x-icons.plus class="w-5 h-5"/>
                    </x-slot>
                    <x-slot name="title">ثبت آزمایش آب</x-slot>
                </x-tailwind-list.bar-link-btn>

        </div>

    @if(isset($hole))

        <p class="my-2 p-2 text-lg text-center text-blue-500 border border-blue-500 bg-blue-200 rounded">
            آزمایشات آب چاه
            {{$hole->Name}}

        </p>
    @endif

    <div class="lg:grid lg:grid-cols-2 gap-2 my-2">
        @foreach($water_tests as $key => $water_test)

        <div class="rounded-lg p-3 shadow-lg border bg-white">
            <div>
                <h3 class="text-center font-bold text-md py-2">
                    آزمایشات چاه
                    {{$water_test->GetHoleName()}}
                </h3>
            </div>
            <div>
                <table class="min-w-full">
                    <thead class="bg-gray-200 border-b">
                    <tr>
                        <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                           #
                        </th>
                        <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                            آزمایش
                        </th>
                        <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                            نتیجه
                        </th>
                        <th scope="col" class="text-sm font-medium text-gray-900 px-6 py-4 text-right">
                            تاریخ
                        </th>
                    </tr>
                    </thead>
                    <tbody class="border">
                    <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            1
                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            ec
                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            {{$water_test->ec??'--'}}

                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            {{verta($water_test->created_at)->format('Y/m/d')}}


                        </td>

                    </tr>
                    <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            2
                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            nacl
                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            {{$water_test->nacl??'--'}}

                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            {{verta($water_test->created_at)->format('Y/m/d')}}


                        </td>
                    </tr>
                    <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            3
                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            tdh
                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            {{$water_test->tdh??'--'}}

                        </td>
                        <td class="text-sm text-gray-900 font-bold px-6 py-4">
                            {{verta($water_test->created_at)->format('Y/m/d')}}


                        </td>
                    </tr>
                    <tr class="bg-white border-b transition duration-300 ease-in-out hover:bg-gray-100">
                        <td colspan="3" class="text-xs text-gray-900 px-6 py-4">
                            سایر
                            توضیحات:
                            {{$water_test->description}}
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex justify-end items-center mt-3 ">
                <x-global.modal id="delete-modal-{{ $water_test->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                    <div class="grid gap-4">
                        <h3 class="text-1xl font-bold">تایید حذف</h3>
                        <p>آیا از حذف این آزمایش آب مطمعن هستید؟
                        </p>
                        <div>
                            <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                    @click="hideModal('delete-modal-{{ $water_test->id }}')">انصراف
                            </button>
                            <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                                    @click="hideModal('delete-modal-{{ $water_test->id }}')"
                                    wire:click="delete('{{$water_test->id}}')">حذف
                            </button>
                        </div>
                    </div>
                </x-global.modal>

                <div class="">
                    <a class="eleven text-xs button p-2 text-xs  bg-blue-c mb-1"  data-bs-toggle="وبرایش آزمایش آب " title=" وبرایش آزمایش آب " href="{{ route('nAdmin.edit-water-test', ['watertest_id'=>$water_test->id]) }}" >
                        <x-icons.edit class="w-4 h-4 inline"></x-icons.edit>
                        ویرایش
                    </a>
                    <a target="_blank" class="eleven text-xs button p-2 text-xs  bg-green-c mb-1"  data-bs-toggle="چاپ آزمایش آب" title="چاپ آزمایش آب" href="{{ route('nAdmin.print-water-test', ['watertest_id'=>$water_test->id]) }}"  >
                        <x-icons.print class="w-4 h-4 inline"></x-icons.print>
                        چاپ
                    </a>
                    <button class="eleven text-xs button p-2 text-xs  bg-red-c mb-1"  type="button" @click="showModal('delete-modal-{{ $water_test->id }}')" >
                        حذف
                    </button>

                </div>
            </div>

        </div>
        @endforeach

    </div>

</div>
