<div>

    <div class="mt-4">
        <div class="flex flex-wrap">
            @foreach($invoices as $invoice)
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

                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                            تاریخ
                            :
                            {{ verta($invoice->created_at)->formatJalaliDate() }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            قابل پرداخت
                            :
                            {{ $invoice->total }}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            پرداخت شده
                            :
                            {{ $invoice->paid }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                            مانده
                            :
                            {{ $invoice->rest }}
                        </x-tailwind-badge.badge>

                        <x-tailwind-badge.badge class="m-1 p-1" color="gray">
                            وضعیت
                            :
                            {{ $invoice->status_text }}
                        </x-tailwind-badge.badge>
                    </x-slot>

                    <x-slot name="buttons">
                        <x-tailwind-btn.link-btn
                                href="{{ route('nAdmin.show-invoice', ['invoice'=>$invoice]) }}"
                                color="purple"
                                class="p-1 mr-auto">
                            <x-icons.view class="w-4 h-4"></x-icons.view>
                        </x-tailwind-btn.link-btn>
                    </x-slot>

                </x-tailwind-list.item>
            @endforeach
        </div>
    </div>

</div>
