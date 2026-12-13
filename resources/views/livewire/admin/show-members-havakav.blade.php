    <div >
            <x-admin.breadcrumb title="اطلاع رسانی جامع اعضای هواکاو"/>
            <x-form-section class="mt-4" submit="send">

                <x-slot name="form">
                    @if (session()->has('accepted'))
                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                            {{ session('accepted') }}
                        </div>
                    @endif
                    <div class="col-span-6 sm:col-span-6">
                        <x-label for="text" value="متن پیامک"/>
                        <p class="my-2 text-sm text-red-400">
                            **
                            به صورت خودکار در انتها نام شرکت اضافه خواهد گردید.
                        </p>
                        <x-textarea cols="10" rows="5" id="text" class="mt-1 block w-full" wire:model.lazy="text"/>
                        <x-input-error for="text" class="mt-2"/>
                    </div>



                </x-slot>

                <x-slot name="actions">

                    <x-action-message class="ml-3" on="saved">
                        ارسال شد.
                    </x-action-message>

                    <x-button color="green" class="p-2">
                        ارسال
                    </x-button>
                </x-slot>
            </x-form-section>
        <div class="md:grid md:grid-cols-3 md:gap-6 mt-4">
            <div class="mt-5 md:mt-0 md:col-span-2 md:col-start-1">
                <div class="col-span-6 sm:col-span-6 p-4 bg-white">
                    <div class="overflow-x-auto">
                        @if (session()->has('error'))
                            <div class=" text-center my-2 text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                                {{ session('error') }}
                            </div>
                        @endif

                        <table class="items-center w-full bg-transparent border-collapse">
                            <thead>
                            <tr>
                                <th class="px-2  border-b border-solid border-gray-200 py-3 text-sm  font-bold text-center">
                                    #
                                </th>
                                <th class="px-2  border-b border-solid border-gray-200 py-3 text-sm  font-bold text-center">
                                    شماره عضویت
                                </th>
                                <th class="px-2 border-b  border-solid border-gray-200 py-3 text-sm font-bold text-center">
                                    موبایل
                                </th>
                                <th class="px-2 border-b  border-solid border-gray-200 py-3 text-sm font-bold text-center">
                                    تاریخ عضویت
                                </th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($members as $i => $member)

                                <tr>
                                    <th class="border-b border-gray-200 align-middle  font-light text-sm px-2 py-4 text-center">
                                        <input type="checkbox"
                                               wire:model.lazy="members.{{$i}}.check"
                                               class="form-checkbox ml-2 rowCheckbox focus:outline-none focus:shadow-outline">

                                    </th>
                                    <td class="border-b border-gray-200 align-middle  text-sm  px-2 py-4 text-center">
                                        {{$member['id']}}
                                    </td>

                                    <td class="border-b border-gray-200 align-middle  text-sm  px-2 py-4 text-center">
                                        {{$member['mobile']}}
                                    </td>
                                    <td class="border-b border-gray-200 align-middle  text-sm  px-2 py-4 text-center">
                                        {{$member['updated_at']?verta($member['updated_at'])->format('Y/m/d'):'ثبت نشده'}}
                                    </td>
                                </tr>
                            @endforeach

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>
    </div>
