<div class="flex-shrink pb-2 px-1 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">

    <div class="h-full border border-2 w-full grid gap-4 text-center px-3 py-4 shadow rounded-md @if(\Carbon\Carbon::parse($companyApi->expire_date)->isPast()) bg-red-100 border-red-400  @else bg-white border-green-400 @endif"
         style="overflow-y: auto"
    >
        <h3 class="text-1xl font-bold">
            {{ $companyApi->name }}
            @if($companyApi->is_active)
                <x-activation-status></x-activation-status>
            @else
                <x-activation-status status="yellow"></x-activation-status>
            @endif
        </h3>

        @if(\Carbon\Carbon::parse($companyApi->expire_date)->isPast())
            <p style="line-height: 0; color: red;">منقضی شد</p>
        @else
            <p style="line-height: 0">انقضا: {{ $companyApi->getExpireDateText() }}</p>
        @endif


        <hr class="my-0">
        <p class="text-xs font-bold my-0" style="line-height: 0">تعدادچاه ها: {{$companyApi->getHolecount()}}</p>

        <textarea
                id="key-{{ $companyApi->id }}"
                style="min-height: 6em;"
                class="form-input block w-full sm:text-sm sm:leading-5"
        >{{ $companyApi->key }}</textarea>

        <div class="flex flex-wrap gap-1 items-center">
            <a class="border border-blue-300 inline text-blue-500 hover:bg-blue-200 text-center rounded p-1 text-xs font-bold ml-1 mb-1"
               href="{{ route('nAdmin.edit-api-holes', $companyApi->id) }}">چاه ها
            </a>
            <a data-bs-toggle="ویرایش" title="ویرایش"
               class="border border-pink-300 inline text-pink-500 hover:bg-pink-200 text-center rounded px-2 py-1 text-xs font-bold mb-1 ml-1"
               href="{{ route('nAdmin.edit-api', $companyApi->id) }}">
                <x-icons.edit class="inline"></x-icons.edit>
            </a>

            <button class="border border-yellow-300 rounded inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-1 text-xs font-bold   mb-1"
                    @click="showModal('regenerate-modal-{{ $companyApi->id }}')">بازتولید کلید
            </button>
            <button data-bs-toggle="حذف" title="حذف"
                    class="border border-red-300 inline text-red-500 hover:bg-red-200 text-center rounded px-2 py-1 text-xs font-bold   mb-1"
                    @click="showModal('delete-modal-{{ $companyApi->id }}')">
                <x-icons.delete class="inline"></x-icons.delete>
            </button>
            <button @if($companyApi->is_active)data-bs-toggle="غیر فعال سازی" title="غیرفعال سازی"
                    @else data-bs-toggle=" فعال سازی" title="فعال سازی"
                    @endif class="border border-purple-300 inline text-purple-500 hover:bg-purple-200 text-center rounded px-2 py-1 text-xs font-bold mb-1"
                    @click="showModal('toggle-status-modal-{{ $companyApi->id }}')">
                @if($companyApi->is_active)
                    <x-icons.sad class="inline"></x-icons.sad>
                @else
                    <x-icons.happy class="inline"></x-icons.happy>
                @endif
            </button>
            <a
                    href="{{ route('nAdmin.notes-api', ['api_company_id' => $companyApi->id]) }}"
                    title="یادداشت ها"
                    aria-label="یادداشت ها"
                    class="border border-pink-300 inline-flex items-center justify-center text-pink-500 mb-1 hover:bg-pink-200 rounded px-2 py-1 text-xs font-bold transition"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 36 36">
                    <path fill="currentColor" d="m33 6.4l-3.7-3.7a1.71 1.71 0 0 0-2.36 0L23.65 6H6a2 2 0 0 0-2 2v22a2 2 0 0 0 2 2h22a2 2 0 0 0 2-2V11.76l3-3a1.67 1.67 0 0 0 0-2.36M18.83 20.13l-4.19.93l1-4.15l9.55-9.57l3.23 3.23ZM29.5 9.43L26.27 6.2l1.85-1.85l3.23 3.23Z"/>
                    <path fill="none" d="M0 0h36v36H0z"/>
                </svg>
            </a>

        </div>

        <div>
            <x-global.modal id="delete-modal-{{ $companyApi->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                <div class="grid gap-4">
                    <h3 class="text-1xl font-bold">تایید حذف</h3>
                    <p>آیا از حذف دسترسی <span class="text-red-500">{{ $companyApi->name }}</span> مطمعن هستید؟
                    </p>
                    <div>
                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                @click="hideModal('delete-modal-{{ $companyApi->id }}')">انصراف
                        </button>
                        <button class="inline text-red-500 hover:bg-red-200 text-center rounded p-2"
                                @click="hideModal('delete-modal-{{ $companyApi->id }}')"
                                wire:click="deleteApi()">حذف
                        </button>
                    </div>
                </div>
            </x-global.modal>
            <x-global.modal id="toggle-status-modal-{{ $companyApi->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                <div class="grid gap-4">
                    <h3 class="text-1xl font-bold">تایید {{ $companyApi->getToggleStatusText() }} سازی</h3>
                    <p>آیا از {{ $companyApi->getToggleStatusText() }} سازی <span
                                class="text-red-500">{{ $companyApi->name }}</span> مطمعن هستید؟
                    </p>
                    <div>
                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                @click="hideModal('toggle-status-modal-{{ $companyApi->id }}')">انصراف
                        </button>
                        <button class="inline text-purple-500 hover:bg-purple-200 text-center rounded p-2"
                                @click="hideModal('toggle-status-modal-{{ $companyApi->id }}')"
                                wire:click="toggleStatusApi()">{{ $companyApi->getToggleStatusText() }} سازی
                        </button>
                    </div>
                </div>
            </x-global.modal>
            <x-global.modal id="regenerate-modal-{{ $companyApi->id }}" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
                <div class="grid gap-4">
                    <h3 class="text-1xl font-bold">تایید بازتولید کلید</h3>
                    <p>آیا از بازتولید کلید <span class="text-red-500">{{ $companyApi->name }}</span> مطمعن هستید؟
                    </p>
                    <div>
                        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                @click="hideModal('regenerate-modal-{{ $companyApi->id }}')">انصراف
                        </button>
                        <button class="inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-2"
                                @click="hideModal('toggle-status-modal-{{ $companyApi->id }}')"
                                wire:click="regenerateKey()">بازتولید
                        </button>
                    </div>
                </div>
            </x-global.modal>
        </div>
    </div>
</div>
