<div>
    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    @push('scripts')
        <script>
            $(document).ready(function () {
                $("#start_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setStartDate', unix);
                    }
                });
                $("#end_date").pDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValueType: 'gregorian',
                    onSelect: function (unix) {
                        livewire.emit('setEndDate', unix);
                    }
                });
            });
        </script>
    @endpush

    <x-form-section submit="store">
        <x-slot name="title">
            گزارش بیماری درخت
        </x-slot>

        <x-slot name="description">

        </x-slot>

        <x-slot name="form">

            @if (session()->has('error'))
                <div class="col-span-6 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                    {{ session('error') }}
                </div>
            @endif


            {{--            <div class="col-span-6 gap-2 sm:col-span-4">--}}
            {{--                <x-label for="title" value="عنوان :"/>--}}
            {{--                <x-input id="title" type="text" class="mt-1 block w-full" wire:model.lazy="title"/>--}}
            {{--                <x-input-error for="title" class="mt-2"/>--}}
            {{--            </div>--}}
            <div class="col-span-6 gap-2 sm:col-span-4">
                <x-label class="mb-1" for="nafaghe" value="تصویر برگ گیاه :"/>

                @if ($image)
                    <img class="mb-2 border rounded-md border-gray-400" src="{{ $image->temporaryUrl() }}">
                    <button wire:click="$set('image',null)"
                            class="shadow flex disabled:opacity-50 disabled:cursor-not-allowed text-right w-full p-2 bg-red-600 w-full hover:bg-red-700 rounded text-white">
                        <span class="flex-auto">حذف تصویر</span>
                        <x-icons.delete class="h-6 w-6"/>
                    </button>
                @else
                    <div class="border-gray-800 border-2 border-dashed rounded-md bg-gray-50 relative">
                        <input type="file" wire:model="image"
                               class="cursor-pointer relative block opacity-0 w-full p-8 z-10">
                        <div class="text-center p-5 absolute top-0 right-0 left-0 m-auto">
                            <p class="text-gray-600">بارگذاری تصویر </p>
                            <p class="text-center w-full p-2 font-bold text-yellow-400" wire:loading
                               wire:target="image">درحال آپلود ...</p>
                        </div>
                    </div>
                @endif

                <x-input-error for="image" class="mt-2"/>

            </div>

            {{--            <div class="col-span-6 gap-2 sm:col-span-4">--}}
            {{--                <div class="relative  border-gray-200" x-data="{selected:null}">--}}
            {{--                    <div class="w-100 xl:grid lg:grid-cols-1  xl:gap-4">--}}
            {{--                        <div class="my-3">--}}
            {{--                            <div class="cursor-pointer text-left" @click="selected !== 4 ? selected = 4 : selected = null">--}}
            {{--                                <div class=" text-center">--}}
            {{--                                    <div class="flex justify-start text-blue-600">--}}
            {{--                                        <x-icons.plus class="w-7 h-7 "/>--}}
            {{--                                        <h3 class="text-base">--}}
            {{--                                            افزودن جزئیات--}}
            {{--                                        </h3>--}}
            {{--                                    </div>--}}
            {{--                                </div>--}}
            {{--                            </div>--}}

            {{--                            <div class="relative  overflow-hidden   transition-all max-h-0 duration-700" style="" x-ref="container4" x-bind:style="selected == 4 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">--}}

            {{--                                <div class="p-2">--}}
            {{--                                    <x-label for="description" value="جزئیات"/>--}}
            {{--                                    <x-textarea rows="3" id="description" class="mt-1 block w-full" wire:model.lazy="description"/>--}}
            {{--                                    <x-input-error for="description" class="mt-2"/>--}}
            {{--                                </div>--}}
            {{--                            </div>--}}
            {{--                        </div>--}}


            {{--                    </div>--}}


            {{--                </div>--}}
            {{--            </div>--}}


        </x-slot>

        <x-slot name="actions">

            <x-action-message class="ml-3 p-2" on="saved">
                ذخیره شد.
            </x-action-message>

            <x-button color="green" class="p-2">
                ذخیره
            </x-button>
        </x-slot>
    </x-form-section>
</div>
