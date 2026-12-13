<div>
    <x-tailwind-tab.tab class="mt-4">

        <div class="mt-4">
            <div class="flex flex-wrap">
                <x-tailwind-list.item>

                    <x-slot name="title">
                        صورتحساب شماره
                        :
                        {{ $invoice->id }}
                    </x-slot>

                    <p class=px-1">
                        {{ $invoice->user->name }}
                    </p>

                    <x-slot name="badges">

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            تخفیف
                            :
                            {{ $invoice->discount }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            مالیات
                            :
                            {{ $invoice->tax }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                            مجموع
                            :
                            {{ $invoice->sum }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            تاریخ
                            :
                            {{ verta($invoice->created_at)->formatJalaliDate() }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="red">
                            قابل پرداخت
                            :
                            {{ $invoice->total }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            پرداخت شده
                            :
                            {{ $invoice->paid }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                            مانده
                            :
                            {{ $invoice->rest }}
                        </x-tailwind-badge.badge>

                        {{--                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">--}}
                        {{--                            وضعیت--}}
                        {{--                            :--}}
                        {{--                            {{ $invoice->status_text }}--}}
                        {{--                        </x-tailwind-badge.badge>--}}
                    </x-slot>

                    <x-slot name="status">
                        <x-tailwind-status.status color="purple">
                            وضعیت
                            :
                            {{ $invoice->status_text }}
                        </x-tailwind-status.status>

                    </x-slot>

                    <x-slot name="buttons">

                        <x-tailwind-btn.link-btn
                                href="{{ route('nAgricul.show-invoice-print', $invoice) }}"
                                color="purple"
                                tooltip="چاپ فاکتور"
                                class="p-1 mr-auto border-white text-gray-500">
                            <span class="text-sm font-italic">چاپ فاکتور</span>

                        </x-tailwind-btn.link-btn>
                    </x-slot>


                </x-tailwind-list.item>
            </div>
        </div>

        <x-tailwind-tab.bar>
            <x-tailwind-tab.button index="1">اقلام</x-tailwind-tab.button>
            <x-tailwind-tab.button index="2">عملیات</x-tailwind-tab.button>
        </x-tailwind-tab.bar>

        <x-tailwind-tab.contents>

            <x-tailwind-tab.content index="1">
                <livewire:admin.show-invoice-items :invoice="$invoice"/>
            </x-tailwind-tab.content>

            <x-tailwind-tab.content index="2">
                {{--                <livewire:admin.show-invoice-operations :invoice="$invoice"  />--}}
            </x-tailwind-tab.content>

        </x-tailwind-tab.contents>

    </x-tailwind-tab.tab>
</div>
