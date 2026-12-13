<div>
    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($nafaghes as $nafaghe)
                <x-tailwind-list.item>
                    {{--
                                        <x-slot name="rslot">
                                            <x-icons.money class="w-12 h-12 mt-3 hidden md:inline text-green-500	"/>
                                        </x-slot>
                    --}}


                    <x-slot name="title">
                        {{ $nafaghe->Nafaghe->title }}
                    </x-slot>

                    <p class="text-xs">
                        {{ $nafaghe->Nafaghe->description }}

                    </p>

                    <x-tailwind-modal.javascript-modal id="view-modal-{{ $nafaghe->id }}"
                                                       class="w-auto sm:w-4/5 lg:w-2/3 m-4">
                        <div class="grid gap-4">
                            <h4 class="py-4 text-center">
                                با عرض پوزش درحال حاضر این امکان وجود ندارد...
                            </h4>
                            <div class="flex justify-center my-2">
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('view-modal-{{ $nafaghe->id }}')">بستن
                                </button>
                            </div>
                        </div>
                    </x-tailwind-modal.javascript-modal>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">

                            تاریخ صدور:
                            {{verta($nafaghe->created_at)->format('j %B Y')}}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                            کارشناس:
                            {{ $nafaghe->Nafaghe->agent->Name_Lname}}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            قیمت:
                            {{number_format( $nafaghe->sumPrice)}}
                            تومان
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            چاه
                            {{ $nafaghe->Nafaghe->hole->Name}}

                        </x-tailwind-badge.badge>
                    </x-slot>


                    <x-slot name="buttons">
                        <x-tailwind-btn.btn
                                color="green"
                                x-on:click="showModal('view-modal-{{ $nafaghe->id }}')"
                                class="p-1 mr-auto">
                            پرداخت
                            {{--<x-icons.view class="w-4 h-4"></x-icons.view>--}}
                        </x-tailwind-btn.btn>
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $nafaghes->links() }}</div>


</div>
