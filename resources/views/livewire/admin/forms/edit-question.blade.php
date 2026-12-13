<div>
    <div>
        <div class="px-3 md:px-8 h-auto lg:w-2/3 lg:mx-auto">
            <div class="w-full">
                <div class="w-full bg-white rounded-xl shadow-md p-4 ">
                    <div>
                        <div class="w-full flex items-center justify-center">
                            <h2 class="text-gray-900 font-bold text-xl">
                                ویرایش سوالات متداول
                            </h2>
                        </div>
                    </div>

                    <div class="px-4">
                        <div class="overflow-x-auto">
                            <div class="">
                                <form wire:submit.prevent="store">
                                    <div class=" overflow-hidden w-full sm:rounded-md">
                                        <div class="px-4 py-5  sm:p-6">
                                            <div class="grid grid-cols-6 gap-6 text-right" style="direction: rtl;">
                                                <div class="col-span-6 ">
                                                    @if (session()->has('error'))
                                                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                                                            {{ session('error') }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="col-span-6 ">
                                                    <x-label for="question" value="سوال :"/>
                                                    <x-textarea rows="10" id="question" type="text"
                                                                class="mt-1 block w-full" wire:model.defer="question"/>
                                                    <x-input-error for="question" class="mt-2"/>
                                                </div>
                                                <div class="col-span-6 ">
                                                    <x-label for="answer" value="پاسخ :"/>
                                                    <x-textarea rows="10" id="answer" type="text"
                                                                class="mt-1 block w-full" wire:model.defer="answer"/>
                                                    <x-input-error for="answer" class="mt-2"/>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="flex items-center justify-end px-4 py-3 text-right sm:px-6">

                                            <x-button wire:click="store" color="green" type="button" class="p-2 ml-2">
                                                ثبت
                                            </x-button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
