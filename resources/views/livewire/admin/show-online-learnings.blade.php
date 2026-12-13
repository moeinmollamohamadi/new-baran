<div>
    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($onlineLearnings as $ol)
                <x-tailwind-list.item>
                    <x-slot name="status">
                        @if($ol->accepted_at)
                            <x-tailwind-status.status color="green">
                                تایید شده
                            </x-tailwind-status.status>
                        @elseif($ol->rejected_at)
                            <x-tailwind-status.status color="red">
                                رد شده
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="yellow">
                                درحال بررسی
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="title">
                        {{ $ol->title }}
                    </x-slot>

                    <x-tailwind-modal.javascript-modal id="view-modal-{{ $ol->id }}"
                                                       class="w-auto sm:w-4/5 lg:w-2/3 m-4">
                        <div class="grid gap-4">
                            @foreach($ol->content ?? [] as $c)
                                @if($c['type']=='text')
                                    <p class="my-2 text-{{$c['align']}} @if($c['bold']) font-bold @endif">{!! nl2br($c['text']) !!}</p>
                                @elseif($c['type']=='image')
                                    <img src="{{ \App\Models\File::getFileUrl($c['image']) }}" alt=""
                                         class="w-full my-2">
                                @elseif($c['type']=='video')
                                    <video controls src="{{ \App\Models\File::getFileUrl($c['video']) }}"
                                           class="w-full my-2"></video>
                                @endif
                            @endforeach
                            <div class="flex justify-center my-2">
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('view-modal-{{ $ol->id }}')">بستن
                                </button>
                            </div>
                        </div>
                    </x-tailwind-modal.javascript-modal>

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            {{ verta($ol->created_at)->format('j %B Y') }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            کارشناس
                            {{$ol->agricul?$ol->agricul->getName():'--' }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $ol->id }}"/>
                    <x-tailwind-modal.confirm-accept id="{{ $ol->id }}"/>
                    <x-tailwind-modal.confirm-reject id="{{ $ol->id }}"/>

                    <x-slot name="buttons">
                        <x-tailwind-btn.btn
                                color="purple"
                                tooltip="نمایش"
                                @click="showModal('view-modal-{{ $ol->id }}')"
                                class="p-1 mr-auto">
                            <x-icons.view class="w-4 h-4"></x-icons.view>
                        </x-tailwind-btn.btn>
                        @if(!$ol->accepted_at && !$ol->rejected_at)
                            <x-tailwind-btn.btn
                                    color="yellow"
                                    tooltip="ردآموزش"
                                    @click="showModal('reject-modal-{{ $ol->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.reject class="w-4 h-4"></x-icons.reject>
                            </x-tailwind-btn.btn>
                            <x-tailwind-btn.btn
                                    color="green"
                                    tooltip="تاییدآموزش"
                                    @click="showModal('accept-modal-{{ $ol->id }}')"
                                    class="p-1 mr-2">
                                <x-icons.accept class="w-4 h-4"></x-icons.accept>
                            </x-tailwind-btn.btn>
                        @endif
                        <x-tailwind-btn.btn
                                color="red"
                                tooltip="حذف آموزش"
                                @click="showModal('delete-modal-{{ $ol->id }}')"
                                class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.btn>
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $onlineLearnings->links() }}</div>

</div>
