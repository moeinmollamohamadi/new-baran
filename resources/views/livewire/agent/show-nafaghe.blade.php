<div>
    <x-tailwind-list.bar class="mt-4">
        <x-tailwind-list.bar-link-btn href="{{ route('nAgent.add-nafaghe') }}">
            <x-slot name="icon">
                <x-icons.plus class="w-5 h-5"/>
            </x-slot>
            <x-slot name="title">ثبت نفقه</x-slot>
        </x-tailwind-list.bar-link-btn>
    </x-tailwind-list.bar>

    <x-select-box model="hid" class="mt-4">
        <x-slot name="options">
            <option value="0">همه چاه ها</option>
            @foreach($holes as $hole)
                <option value="{{ $hole->id }}">
                    {{$hole->id}}
                    -
                    چاه
                    {{ $hole->Name }}
                </option>
            @endforeach
        </x-slot>
    </x-select-box>
    @if($nafaghes->count())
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
                            {{ $nafaghe->title }}
                        </x-slot>

                        <p class="text-xs">
                            {{ $nafaghe->description }}

                        </p>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                تاریخ صدور:
                                {{verta($nafaghe->created_at)->format('j %B Y')}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                کارشناس:
                                {{ $nafaghe->agent->Name_Lname??'ثبت نشده'}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                قیمت کل:
                                {{number_format( $nafaghe->sum_price)}}
                                تومان
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                قیمت هر حبه:
                                {{ number_format($nafaghe->unitPrice)}}
                                تومان
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                چاه
                                {{ $nafaghe->hole->Name}}

                            </x-tailwind-badge.badge>
                        </x-slot>

                        <x-tailwind-modal.confirm-delete id="{{ $nafaghe->id }}"/>
                        <x-slot name="buttons">
                            <x-tailwind-btn.btn
                                    color="red"
                                    tooltip="حذف "
                                    x-on:click="showModal('delete-modal-{{ $nafaghe->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.delete class="w-4 h-4"></x-icons.delete>
                            </x-tailwind-btn.btn>
                        </x-slot>
                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
        </div>

        <div class="mt-2">{{ $nafaghes->links() }}</div>

    @else
        <h1 CLASS="py-5 text-red-900 text-center text-xl">برای این چاه هیچ نفقه ای ثبت نشده است</h1>

    @endif

</div>
