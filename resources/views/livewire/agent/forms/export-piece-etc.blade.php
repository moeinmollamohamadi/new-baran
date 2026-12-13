<div>

    @push('scripts')
        <script>

        </script>
    @endpush

    <div>

        <x-form-section submit="export">

            <x-slot name="title">
                خروجی etc
            </x-slot>

            <x-slot name="description">

            </x-slot>

            <x-slot name="form">

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="year" value="سال"/>
                    <x-input id="year" type="number" class="mt-1 block w-full" wire:model.lazy="year"/>
                    <x-input-error for="year" class="mt-2"/>
                </div>

                <div class="col-span-6 sm:col-span-4">
                    <x-label for="month" value="ماه"/>
                    <select
                            wire:model.lazy="month"
                            name="month"
                            id="month"
                            class="form-input rounded-md shadow-sm mt-1 block w-full"
                    >
                        <option value="1">1 - فروردین</option>
                        <option value="2">2 - اردیبهشت</option>
                        <option value="3">3 - خرداد</option>
                        <option value="4">4 - تیر</option>
                        <option value="5">5 - مرداد</option>
                        <option value="6">6 - شهریور</option>
                        <option value="7">7 - مهر</option>
                        <option value="8">8 - آبان</option>
                        <option value="9">9 - آذر</option>
                        <option value="10">10 - دی</option>
                        <option value="11">11 - بهمن</option>
                        <option value="12">12 - اسفند</option>
                    </select>
                    <x-input-error for="month" class="mt-2"/>
                </div>

            </x-slot>

            <x-slot name="actions">

                <x-action-message class="ml-3" on="exported">
                    تولید شد.
                </x-action-message>

                <x-button class="p-2">
                    تولید
                </x-button>
            </x-slot>

        </x-form-section>

    </div>
</div>
