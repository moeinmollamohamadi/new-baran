<div>

    <p class="p-2 mt-2 rounded text-sm font-bold border border-blue-500 bg-blue-200 text-blue-500 text-center">
        غیرفعال سازی کاربران در این صفحه مانع از لاگین مجدد آنها به سیستم میشود.
    </p>

    <x-tailwind-list.bar class="mt-4"></x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($users as $user)
                <x-tailwind-list.item>

                    <x-slot name="status">
                        @if($user->is_active)
                            <x-tailwind-status.status color="green">
                                فعال
                            </x-tailwind-status.status>
                        @else
                            <x-tailwind-status.status color="red">
                                غیرفعال
                            </x-tailwind-status.status>
                        @endif
                    </x-slot>

                    <x-slot name="rslot">
                        <div class="w-full justify-start items-start h-full h-100 lg:flex">
                            <div>
                                <img src="{{ url('images/profile.png') }}"
                                     class="w-16 h-16 rounded-full border-2 border-gray-500">

                            </div>
                            <div class="h-full h-100">
                                <div class="text-lg items-center h-full h-100 flex font-bold mr-2">
                                <span>
                                    {{ $user->getNameAttribute() }}
                                </span>
                                </div>
                            </div>
                        </div>
                    </x-slot>

                    <x-slot name="title">

                    </x-slot>

                    <p class="my-1 text-sm">
                        @if($user->isOwner())
                            <span
                                    class="px-2 text-xs rounded-full border border-green-500 inline-block text-green-800">
                                    کشاورز
                                </span>
                        @endif
                        @if($user->isOwnerWorker())
                            <span
                                    class="px-2 text-xs rounded-full border border-green-500 inline-block text-green-800">
                                    نماینده کشاورز
                                </span>
                        @endif
                        @if($user->isAgent())
                            <span
                                    class="px-2 text-xs rounded-full border border-green-500 inline-block text-green-800">
                                    متصدی
                                </span>
                        @endif
                        @if($user->isAgricul())
                            <span
                                    class="px-2 text-xs rounded-full border border-green-500 inline-block text-green-800">
                                    کارشناس
                                </span>
                        @endif
                        @if($user->isAdmin())
                            <span
                                    class="px-2 text-xs rounded-full border border-green-500 inline-block text-green-800">
                                    ادمین
                                </span>
                        @endif
                        @if($user->isApiCompany())
                            <span
                                    class="px-2 text-xs rounded-full border border-green-500 inline-block text-green-800">
                                    رابط API
                                </span>
                        @endif
                    </p>

                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            {{ $user->mobile }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            تعداد دریافت رمز عبور
                            :
                            {{ $user->pass_sent_count }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            آخرین ورود
                            :
                            {{$user->lastLogin()? verta($user->lastLogin())->formatDifference():'ثبت نشده' }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            {{ verta($user->start)->format('j %B') }}
                            تا
                            {{ verta($user->expire)->format('j %B y') }}
                        </x-tailwind-badge.badge>

                    </x-slot>

                    <x-tailwind-modal.confirm-delete id="{{ $user->id }}"/>
                    <x-tailwind-modal.confirm-reset-pass-sent-count id="{{ $user->id }}"/>
                    <x-tailwind-modal.javascript-modal id="toggleActivation-modal-{{ $user->id }}">
                        <div class="grid gap-4">
                            <h3 class="text-1xl font-bold">تایید {{ $user->getActivationToggleStatusText() }}
                                سازی</h3>
                            <p>آیا از {{ $user->getActivationToggleStatusText() }}
                                سازی {{ $user->name ?? $user->mobile }} مطمعن هستید؟</p>
                            <div>
                                <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                                        @click="hideModal('toggleActivation-modal-{{ $user->id }}')">انصراف
                                </button>
                                <button
                                        class="inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-2"
                                        @click="hideModal('toggleActivation-modal-{{ $user->id }}')"
                                        wire:click="toggleActivation({{ $user->id }})">{{ $user->getActivationToggleStatusText() }}
                                    سازی
                                </button>
                            </div>
                        </div>
                    </x-tailwind-modal.javascript-modal>

                    <x-slot name="buttons">
                        <x-tailwind-btn.btn
                                color="yellow"
                                tooltip="فعال یا غیرفعالسازی"
                                @click="showModal('toggleActivation-modal-{{ $user->id }}')"
                                class="p-1 mr-auto">
                            @if($user->is_active)
                                <x-icons.sad class="w-4 h-4"></x-icons.sad>
                            @else
                                <x-icons.happy class="w-4 h-4"></x-icons.happy>
                            @endif
                        </x-tailwind-btn.btn>

                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.edit-user', $user) }}"
                                color="purple"
                                tooltip="ویرایش"
                                class="p-1 mr-2">
                            <x-icons.edit class="w-4 h-4"></x-icons.edit>
                        </x-tailwind-btn.link-btn>
                        <x-tailwind-btn.btn
                                color="green"
                                tooltip=" ریست تعداد رمز عبور ارسالی "
                                @click="showModal('reset-pass-sent-count-modal-{{ $user->id }}')"
                                class="p-1 mr-2">
                            <x-icons.redo class="w-4 h-4"></x-icons.redo>
                        </x-tailwind-btn.btn>
                        <x-tailwind-btn.btn
                                color="red"
                                tooltip="حذف"
                                @click="showModal('delete-modal-{{ $user->id }}')"
                                class="p-1 mr-2">
                            <x-icons.delete class="w-4 h-4"></x-icons.delete>
                        </x-tailwind-btn.btn>
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $users->links() }}</div>

</div>
