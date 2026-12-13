<div>
    @push('head')
        <style>


            .bg-blue-c {
                background: #ff5100;
            }

            .bg-green-c {
                background: #058e00;
            }

            .bg-red-c {
                background: #0080d5;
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

    </x-tailwind-list.bar>

    <div class="mt-4">
        <x-tailwind-list.list>
            @foreach($settings as $setting)
                <x-tailwind-list.item>

                    <x-slot name="rslot">
                        <div class="flex justify-start items-center">
                            <div>
                                <svg style="color: #f39200" class="w-16 ml-1 h-16 " xmlns="http://www.w3.org/2000/svg"
                                     width="24" height="24" viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                          d="M6.429 2.413a.75.75 0 0 0-1.13-.986l-1.292 1.48a4.75 4.75 0 0 0-1.17 3.024L2.78 8.65a.75.75 0 0 0 1.5.031l.056-2.718a3.25 3.25 0 0 1 .801-2.069l1.292-1.48Z"/>
                                    <path fill="currentColor" fill-rule="evenodd"
                                          d="M6.237 7.7a4.214 4.214 0 0 1 4.206-3.95H11V3a1 1 0 1 1 2 0v.75h.557a4.214 4.214 0 0 1 4.206 3.95l.221 3.534a7.376 7.376 0 0 0 1.308 3.754a1.617 1.617 0 0 1-1.135 2.529l-3.407.408V19a2.75 2.75 0 1 1-5.5 0v-1.075l-3.407-.409a1.617 1.617 0 0 1-1.135-2.528a7.377 7.377 0 0 0 1.308-3.754l.221-3.533ZM10.75 19a1.25 1.25 0 0 0 2.5 0v-.75h-2.5V19Z"
                                          clip-rule="evenodd"/>
                                    <path fill="currentColor"
                                          d="M17.643 1.355a.75.75 0 0 0-.072 1.058l1.292 1.48a3.25 3.25 0 0 1 .8 2.07l.057 2.717a.75.75 0 1 0 1.5-.031l-.057-2.718a4.75 4.75 0 0 0-1.17-3.024l-1.292-1.48a.75.75 0 0 0-1.058-.072Z"/>
                                </svg>
                            </div>
                            <div class="font-bold text-lg">
                                <p>{{ $setting->code }} {{ $setting->title }}</p>
                                <span class="text-gray-600 text-xs font-bold ">
                                                                نوع
                                            :
                                            {{ $setting->type }}

                                 </span>

                            </div>


                        </div>

                    </x-slot>

                    {{--                    <x-slot name="status">--}}
                    {{--                        <x-tailwind-status.status color="green">--}}
                    {{--                            {{ verta($setting->Date.' '.$setting->Time)->formatJalaliDatetime() }}--}}
                    {{--                        </x-tailwind-status.status>--}}
                    {{--                    </x-slot>--}}

                    <x-slot name="title">
                        {{--                        {{ $setting->code }} {{ $setting->title }}--}}
                    </x-slot>

                    {{--
                                        <p class="my-1 text-sm">
                                            نوع
                                            :
                                            {{ $setting->type }}
                                        </p>
                    --}}

                    <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            ارسال پوش
                            {{ $setting->push_at ? $setting->push_at == 'now' ? 'بلافاصله' : $setting->push_at : 'غیرفعال' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            ارسال پیامک
                            {{ $setting->sms_at ? $setting->sms_at == 'now' ? 'بلافاصله' : $setting->sms_at : 'غیرفعال' }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="red">
                            ارسال تماس
                            {{ $setting->call_at ? $setting->call_at == 'now' ? 'بلافاصله' : $setting->call_at : 'غیرفعال' }}
                        </x-tailwind-badge.badge>
                        {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="green">--}}
                        {{--                            نوع--}}
                        {{--                            :--}}
                        {{--                            {{ $setting->type }}--}}
                        {{--                        </x-tailwind-badge.badge>--}}
                    </x-slot>

                    <x-slot name="buttons">
                        <a href="{{ route('nAdmin.edit-notification-setting', $setting->code) }}"
                           class="eleven text-xs button p-2 text-xs  bg-red-c mb-1">
                            <x-icons.edit class="w-4 h-4 inline-block"/>
                            <span>
                                ویرایش
                            </span>
                        </a>
                        <button wire:click="resetSetting('{{ $setting->id }}')"
                           class="eleven text-xs button p-2 text-xs  bg-green-c mb-1">
                            <x-icons.redo class="w-4 h-4 inline-block"/>
                            <span>
                                ریست
                            </span>
                        </button>

{{--                        <x-tailwind-btn.btn--}}
{{--                                type="button"--}}
{{--                                wire:click="resetSetting('{{ $setting->id }}')"--}}
{{--                                color="purple"--}}
{{--                                class="p-1 mr-auto">--}}
{{--                            <x-icons.edit class="w-4 h-4"/>--}}
{{--                        </x-tailwind-btn.btn>--}}

                        {{--                        <x-tailwind-btn.link-btn--}}
                        {{--                                href="{{ route('nAdmin.edit-notification-setting', $setting->code) }}"--}}
                        {{--                                color="purple"--}}
                        {{--                                class="p-1 mr-auto">--}}
                        {{--                            <x-icons.edit class="w-4 h-4"/>--}}
                        {{--                        </x-tailwind-btn.link-btn>--}}
                    </x-slot>
                </x-tailwind-list.item>
            @endforeach
        </x-tailwind-list.list>
    </div>

    <div class="mt-2">{{ $settings->links() }}</div>

</div>
