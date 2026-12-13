<div>
    @push('head')
        <script src="{{ url('persian-datepicker/jquery-3.6.0.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-date.min.js') }}"></script>
        <script src="{{ url('persian-datepicker/persian-datepicker.min.js') }}"></script>
        <link rel="stylesheet" href="{{ url('persian-datepicker/persian-datepicker.min.css') }}">
    @endpush

    <div class="w-full  text-right px-3 py-5 shadow rounded-md bg-white border">
        <div class="w-full" wire:ignore>
            <canvas class="mt-2 " id="myChart"></canvas>
        </div>
        <div>
            <h3 class="text-center my-4 text-xl font-bold text-green-600">
                «
                رویداد ها
                »
            </h3>
            <x-tailwind-list.list>

                @foreach($levels as $level)
                    <x-tailwind-list.item>


                        <x-slot name="title">
                            {{ $level['level'] }}
                        </x-slot>


                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">

                                {{$level['date']}}
                            </x-tailwind-badge.badge>
                        </x-slot>


                    </x-tailwind-list.item>
                @endforeach
            </x-tailwind-list.list>
        </div>
    </div>


    @push('scripts')
        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>
        @if(!empty($gddSum))
            <script>
                $(document).ready(function () {
                    if (document.getElementById("myChart")) {
                        var ctx = document.getElementById("myChart");
                        var config = {
                            type: 'line',
                            data: {
                                labels: [
                                    @foreach($dates as $item)
                                        '{{ $item }}',
                                    @endforeach
                                ],
                                datasets: [
                                    {
                                        label: 'رشد',
                                        backgroundColor: 'green',
                                        borderColor: 'lime',
                                        data: [
                                            @foreach($gdd as $item)
                                                    {{ $item }},
                                            @endforeach
                                        ],
                                        fill: false,
                                    },
                                    {
                                        label: 'مجموع رشد',
                                        backgroundColor: 'orange',
                                        borderColor: 'yellow',
                                        data: [
                                            @foreach($gddSum as $item)
                                                    {{ $item }},
                                            @endforeach
                                        ],
                                        fill: false,
                                    },
                                ]
                            },
                            options: {
                                responsive: true,
                                title: {
                                    display: true,
                                    text: 'نمودار مرحله رشد'
                                },

                                scales: {
                                    xAxes: [{

                                        display: true,
                                        scaleLabel: {
                                            display: true,
                                        },
                                    }],
                                    yAxes: [{

                                        display: true,
                                        scaleLabel: {
                                            display: true,
                                            labelString: 'مقدار'
                                        },
                                    }]
                                }
                            }
                        };
                        var scatterChart = new Chart(ctx, config);
                    }
                })
            </script>
        @endif
    @endpush

</div>
