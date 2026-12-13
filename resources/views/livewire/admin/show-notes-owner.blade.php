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
    <x-tailwind-list.bar class="mt-4">

        <x-tailwind-list.bar-link-btn class="w-auto" href="{{ route('nAdmin.add-note-owner' , ['owner_id'=>$owner->id]) }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">ثبت یادداشت جدید</x-slot>
        </x-tailwind-list.bar-link-btn>

    </x-tailwind-list.bar>


    @if($owner)

        <p class="my-2 p-2 text-lg text-center text-green-500 border border-green-500 bg-green-200 rounded">
            لیست یادداشت های کشاورز
            {{$owner->getFullNameAttribute()}}
        </p>
    @endif

        <div class="lg:grid lg:grid-cols-2 gap-2 my-2">
            @foreach($notes as $key => $note)

                <div class="rounded-lg p-3 shadow-lg border bg-white">
                    <div>
                        <h3 class="text-center font-bold text-md py-2">

                            {{$note->title}}
                        </h3>
                    </div>
                    <div>
                        <hr>
                        <p class="text-gray-700 my-2 text-xs">
                            {{$note->description}}
                        </p>
                        <hr>

                        <p class="my-2 text-xs font-bold text-left" style="direction: ltr;">
                            {{verta($note->created_at)->format('Y/m/d H:i')}}
                        </p>


                    </div>
                    <div class="flex justify-start items-center mt-3 ">
                        <x-global.modal id="delete-modal-{{ $note->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                            <div class="grid gap-4">
                                <h3 class="text-1xl font-bold">تایید حذف</h3>
                                <p>آیا از حذف این یادداشت آب مطمعن هستید؟
                                </p>
                                <div>
                                    <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                            @click="hideModal('delete-modal-{{ $note->id }}')">انصراف
                                    </button>
                                    <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                                            @click="hideModal('delete-modal-{{ $note->id }}')"
                                            wire:click="delete('{{$note->id}}')">حذف
                                    </button>
                                </div>
                            </div>
                        </x-global.modal>

                        <div class="">
                            <a class="eleven text-xs button p-2 text-xs  bg-green-c mb-1"  data-bs-toggle="ویرایش این یادداشت" title=" ویرایش این یادداشت " href="{{ route('nAdmin.edit-note-owner', ['note_id'=>$note->id]) }}" >
                                <x-icons.edit class="w-4 h-4 inline"></x-icons.edit>
                                ویرایش
                            </a>
                            <button class="eleven text-xs button p-2 text-xs  bg-red-c mb-1"  type="button" @click="showModal('delete-modal-{{ $note->id }}')" >
                                حذف
                            </button>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>
</div>
