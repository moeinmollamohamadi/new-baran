<div>

    <div class="w-full p-2 mx-auto bg-white" style="overflow: hidden">
        <div class="col-span-6 my-2 sm:col-span-6 text-center font-bold  text-lg p-2">
            نمایش نوبت های آبیاری کشاورزان ایستگاه
            {{$hole->Name}}
        </div>

        <canvas wire:ignore class="p-2 mx-auto" id="irrigationChart" style="height: 60vh;width: 80%"></canvas>

    </div>
    <div class="">
        <x-form-section submit="calculateDate" class="w-full border border-2 border-dashed border-gray-900">

            <x-slot name="title">

            </x-slot>

            <x-slot name="description">

            </x-slot>

            <x-slot name="form" class="mt-1">
                <div class="col-span-6 mb-1">
                    <h1>
                        <b>
                            **
                            پیشنهاد ساعت و تاریخ آبیاری برای ثبت کشاورز جدید
                        </b>
                    </h1>

                </div>

            @if (session()->has('error'))
                <div class="col-span-6 sm:col-span-6">

                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-red-400 bg-red-100 rounded text-red-700 p-4">
                            {{ session('error') }}
                        </div>

                </div>
                @endif
                @if (session()->has('success'))
                <div class="col-span-6 sm:col-span-6">


                        <div class="col-span-6 my-2 sm:col-span-6 text-center text-bold border border-green-400 bg-green-100 rounded text-green-700 p-4">
                            {{ session('success') }}
                        </div>


                </div>
                @endif
                <div class="col-span-3 sm:col-span-3">
                    <x-label for="abiari_period" value="دوره آبیاری به روز"/>
                    <select id="abiari_period" class="form-input rounded-md border border-gray-300 shadow-sm mt-1 block w-full"
                            wire:model.lazy="abiari_period">
                        <option value="0">انتخاب کنید</option>
                        @for($i=1;$i<=10;$i++)
                            <option value="{{ $hole->Dang*$i }}">{{ $hole->Dang*$i }} روزه</option>
                        @endfor
                    </select>
                    <x-input-error for="abiari_period" class="mt-2"/>
                </div>
                    <div class="col-span-3 sm:col-span-3">
                        <x-label for="habbeh" value="تعداد حبه"/>
                        <x-input id="habbeh" type="number" step="0.001" class="mt-1 block w-full border-gray-400"
                                 wire:model.lazy="habbeh"/>
                        <x-input-error for="habbeh" class="mt-2"/>
                    </div>



            </x-slot>

            <x-slot name="actions">

                <div class="block" tabindex="0" data-bs-toggle="پیشنهاد دوره آبیاری" title="پیشنهاد دوره آبیاری">
                    <button wire:click="calculateDate()" data-bs-toggle="پیشنهاد دوره آبیاری" title="پیشنهاد دوره آبیاری" class="  disabled:opacity-25 transition ease-in-out duration-150 p-2 mr-2  eleven text-sm button   bg-green-c ">
                        <svg class="h-4 h-4 inline  " aria-hidden="true" wire:loading.remove="" wire:target="calculateDate" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                        </svg>
                        <svg class="h-4 h-4  inline animate animate-spin" wire:loading="" wire:target="calculateDate" aria-hidden="true" focusable="false" data-prefix="far" data-icon="sync-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path fill="currentColor" d="M483.515 28.485L431.35 80.65C386.475 35.767 324.485 8 256 8 123.228 8 14.824 112.338 8.31 243.493 7.971 250.311 13.475 256 20.301 256h28.045c6.353 0 11.613-4.952 11.973-11.294C66.161 141.649 151.453 60 256 60c54.163 0 103.157 21.923 138.614 57.386l-54.128 54.129c-7.56 7.56-2.206 20.485 8.485 20.485H492c6.627 0 12-5.373 12-12V36.971c0-10.691-12.926-16.045-20.485-8.486zM491.699 256h-28.045c-6.353 0-11.613 4.952-11.973 11.294C445.839 370.351 360.547 452 256 452c-54.163 0-103.157-21.923-138.614-57.386l54.128-54.129c7.56-7.56 2.206-20.485-8.485-20.485H20c-6.627 0-12 5.373-12 12v143.029c0 10.691 12.926 16.045 20.485 8.485L80.65 431.35C125.525 476.233 187.516 504 256 504c132.773 0 241.176-104.338 247.69-235.493.339-6.818-5.165-12.507-11.991-12.507z"></path>
                        </svg>
                        <span>پیشنهاد دوره آبیاری</span>
                    </button>
                </div>
            </x-slot>

        </x-form-section>

    </div>

    @push('scripts')

        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>
        <script>
            const owners = [
                    @foreach($owners as $owner)
                {
                    name: '{{ $owner->getFullNameAttribute() }}',
                    startDate: '{{ $owner->DateAbBadi ? verta($owner->DateAbBadi)->format('H:i Y/m/d') : '' }}',
                    endDate: '{{ $owner->DateAbBadi ? verta($owner->DateAbBadi)->addHours($owner->HourSum)->format('H:i Y/m/d') : '' }}',
                    hours: '{{ $owner->HourSum }}',
                },
                @endforeach
            ];

            document.addEventListener("DOMContentLoaded", function () {
                // تنظیمات پیش‌فرض فونت
                Chart.defaults.global.defaultFontFamily = 'Vazir';
                Chart.defaults.global.defaultFontStyle = 'bold';

                const ctx = document.getElementById('irrigationChart').getContext('2d');

                const data = {
                    datasets: [{
                        data: [
                            @foreach($owners as $owner)
                                    {{ $owner->HourSum ?? '' }},
                            @endforeach
                        ], // زمان‌های آبیاری در ساعت
                        backgroundColor: [
                            @foreach($owners as $owner)
                                '{{ sprintf('#%06X', mt_rand(0, 0xFFFFFF)) }}',
                            @endforeach
                        ],
                    }],
                    labels: [
                        @foreach($owners as $owner)
                            '{{ $owner->getFullNameAttribute() }}{{$owner->HourSum?'('.$owner->HourSum.'ساعت)' : '(ساعت آبیاری ثبت نشده)'}}',
                        @endforeach
                    ]
                };


                const options = {
                    responsive: true,
                    legend: {
                        position: 'left',
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                const index = tooltipItem.index; // استفاده از index برای دسترسی به داده‌ها
                                const owner = owners[index];
                                return [
                                    'نام: ' + owner.name,
                                    'شروع: ' + owner.startDate,
                                    'پایان: ' + owner.endDate,
                                    'مدت زمان: ' + owner.hours + ' ساعت',
                                ];
                            }
                        }
                    }
                };

                new Chart(ctx, {
                    type: 'pie',
                    data: data,
                    options: options
                });
            });
        </script>

    @endpush
</div>
