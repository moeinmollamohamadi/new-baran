<div>

    @push('head')

    @endpush

    @push('scripts')
        <script>

        </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            ویرایش آموزش مجازی
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            <div class="col-span-6 sm:col-span-4">
                <x-label for="title" value="عنوان"/>
                <x-input id="title" type="text" class="mt-1 block w-full" wire:model.lazy="title"/>
                <x-input-error for="title" class="mt-2"/>
            </div>

            <x-laravel-blade-sortable::sortable
                    wire:onSortOrderChange="handleSortOrderChange"
                    class="col-start-1 col-span-6 sm:col-span-4 sm:col-start-1">
                @foreach($content as $i=>$item)
                    <x-laravel-blade-sortable::sortable-item
                            class="my-2 border border-gray-500 focus-within:border-blue-500 rounded"
                            sort-key="{{$i}}">

                        <div class="flex flex-row">
                            @if($item['type']=='text')
                                <button wire:click="rightItem('{{$i}}')" type="button"
                                        class="p-2 m-1 @if($item['align']=='right') rounded-full border border-yellow-500 @endif text-yellow-500">
                                    <x-icons.align-right/>
                                </button>
                                <button wire:click="centerItem('{{$i}}')" type="button"
                                        class="p-2 m-1 @if($item['align']=='center') rounded-full border border-yellow-500 @endif text-yellow-500">
                                    <x-icons.align-center/>
                                </button>
                                <button wire:click="leftItem('{{$i}}')" type="button"
                                        class="p-2 m-1 @if($item['align']=='left') rounded-full border border-yellow-500 @endif text-yellow-500">
                                    <x-icons.align-left/>
                                </button>
                                <button wire:click="boldItem('{{$i}}')" type="button"
                                        class="p-2 m-1 @if($item['bold']) rounded-full border border-purple-500 @endif text-purple-500">
                                    <x-icons.text-bold/>
                                </button>
                            @endif

                            <div class="mx-auto"></div>
                            <button wire:click="remItem('{{$i}}')" type="button" class="p-2 m-1 rounded text-red-500">
                                <x-icons.delete/>
                            </button>
                        </div>

                        @if($item['type']=='text')
                            <textarea
                                    class="mt-1 text-{{$item['align']}} @if($item['bold']) font-bold @endif block w-full border-0 border-gray-500 focus-within:border-gray-500"
                                    rows="5" id="content.{{$i}}.text"
                                    wire:model.lazy="content.{{$i}}.text"></textarea>
                            <x-input-error for="content.{{$i}}.text" class="mt-2"/>
                        @elseif($item['type']=='image')
                            @if(!empty($item['image']) && is_object($item['image']))
                                <img class="w-full" src="{{ $item['image']->temporaryUrl() }}">
                            @elseif(!empty($item['image']))
                                <img class="w-full" src="{{ $this->getFileUrl($item['image']) }}">
                            @else
                                <div class="bg-white relative">
                                    <input accept="image/*" wire:model="content.{{$i}}.image" type="file"
                                           class="cursor-pointer relative block opacity-0 w-full h-full p-1 z-50">
                                    <div class="text-center px-2 absolute top-0 right-0 left-0 m-auto">
                                        <span class="text-blue-500">تصویر را رها کرده یا برای انتخاب کلیک کنید.</span>
                                    </div>
                                    <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                                       wire:target="content.{{$i}}.image">درحال آپلود ...</p>
                                </div>
                            @endif
                            <x-input-error for="content.{{$i}}.image" class="mt-2"/>
                        @elseif($item['type']=='video')
                            @if(!empty($item['video']) && is_object($item['video']))
                                <video controls class="w-full" src="{{ $item['video']->temporaryUrl() }}"></video>
                            @elseif(!empty($item['video']))
                                <video controls class="w-full" src="{{ $this->getFileUrl($item['video']) }}"></video>
                            @else
                                <div class="bg-white relative">
                                    <input accept=".webm,.ogg,.mp4" wire:model="content.{{$i}}.video" type="file"
                                           class="cursor-pointer relative block opacity-0 w-full h-full p-1 z-50">
                                    <div class="text-center px-2 absolute top-0 right-0 left-0 m-auto">
                                        <span class="text-blue-500">ویدئو را رها کرده یا برای انتخاب کلیک کنید.</span>
                                    </div>
                                    <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                                       wire:target="content.{{$i}}.video">درحال آپلود ...</p>
                                </div>
                            @endif
                            <x-input-error for="content.{{$i}}.video" class="mt-2"/>
                        @endif
                    </x-laravel-blade-sortable::sortable-item>
                @endforeach
            </x-laravel-blade-sortable::sortable>
        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button wire:click="addTxt" color="pink" type="button" class="p-2 ml-2">
                افزودن متن
            </x-button>

            <x-button wire:click="addImg" color="purple" type="button" class="p-2 ml-2">
                افزودن تصویر
            </x-button>

            <x-button wire:click="addVid" color="yellow" type="button" class="p-2 ml-2">
                افزودن ویدئو
            </x-button>

            <x-button class="p-2">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>
</div>
