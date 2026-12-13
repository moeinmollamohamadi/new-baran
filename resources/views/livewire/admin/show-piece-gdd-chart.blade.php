<div>
    @section('scripts')
        <script src="{{ url('js/Chart.bundle.min.js') }}"></script>
        <script>
            function drawGddChart() {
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
                                    label: 'gdd',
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
                                    label: 'sum gdd',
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
                                text: 'Grow Level Development'
                            },

                            scales: {
                                xAxes: [{

                                    display: true,
                                    scaleLabel: {
                                        display: true,
                                        labelString: 'تاریخ'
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
            }

            // window.onload = function () {
                drawGddChart()
            // }
        </script>
    @endsection
    <div class="mt-4 p-2 bg-white rounded-md overflow-hidenf shadow" style="height: 75vh">
        <canvas id="myChart"></canvas>
    </div>
</div>
