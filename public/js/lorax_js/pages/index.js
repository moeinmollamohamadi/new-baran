'use strict';
$(function () {


    $('#chat-conversation').slimscroll({
        height: '264px',
        size: '5px'
    });
    initCardChart();
    initSparkline();
    initLineChart();
    initSalesChart();

    initChartReport1();
    initChartReport2();
});

function initCardChart() {


    //Chart Bar
    $('.chart.chart-bar').sparkline([6, 4, 8, 6, 8, 10, 5, 6, 7, 9, 5, 6, 4, 8, 6, 8, 10, 5, 6, 7, 9, 5], {
        type: 'bar',
        barColor: '#FF9800',
        negBarColor: '#fff',
        barWidth: '4px',
        height: '45px'
    });


    //Chart Pie
    $('.chart.chart-pie').sparkline([30, 35, 25, 8], {
        type: 'pie',
        height: '45px',
        sliceColors: ['#65BAF2', '#F39517', '#F44586', '#6ADF42']
    });


    //Chart Line
    $('.chart.chart-line').sparkline([9, 4, 6, 5, 6, 4, 7, 3], {
        type: 'line',
        width: '60px',
        height: '45px',
        lineColor: '#65BAF2',
        lineWidth: 2,
        fillColor: 'rgba(0,0,0,0)',
        spotColor: '#F39517',
        maxSpotColor: '#F39517',
        minSpotColor: '#F39517',
        spotRadius: 3,
        highlightSpotColor: '#F44586'
    });

    // live chart
    var mrefreshinterval = 500; // update display every 500ms
    var lastmousex = -1;
    var lastmousey = -1;
    var lastmousetime;
    var mousetravel = 0;
    var mpoints = [];
    var mpoints_max = 30;
    $('html').on("mousemove", function (e) {
        var mousex = e.pageX;
        var mousey = e.pageY;
        if (lastmousex > -1) {
            mousetravel += Math.max(Math.abs(mousex - lastmousex), Math.abs(mousey - lastmousey));
        }
        lastmousex = mousex;
        lastmousey = mousey;
    });
    var mdraw = function () {
        var md = new Date();
        var timenow = md.getTime();
        if (lastmousetime && lastmousetime != timenow) {
            var pps = Math.round(mousetravel / (timenow - lastmousetime) * 1000);
            mpoints.push(pps);
            if (mpoints.length > mpoints_max)
                mpoints.splice(0, 1);
            mousetravel = 0;
            $('#liveChart').sparkline(mpoints, {
                width: mpoints.length * 2,
                height: '45px',
                tooltipSuffix: ' پیکسل در ثانیه'
            });
        }
        lastmousetime = timenow;
        setTimeout(mdraw, mrefreshinterval);
    };
    // We could use setInterval instead, but I prefer to do it this way
    setTimeout(mdraw, mrefreshinterval);
}

function initChartReport1() {
}

function initChartReport2() {
}

function initSparkline() {
    $(".sparkline").each(function () {
        var $this = $(this);
        $this.sparkline('html', $this.data());
    });
}

function initLineChart() {
    try {

        //line chart
        var ctx = document.getElementById("lineChart");
        if (ctx) {
            ctx.height = 150;
            var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ["ژانویه", "فوریه", "مارس", "آوریل", "مه", "ژوئن", "ژولای"],
                    defaultFontFamily: "Poppins",
                    datasets: [
                        {
                            label: "مجموعه داده اول من",
                            borderColor: "rgba(0,0,0,.09)",
                            borderWidth: "1",
                            backgroundColor: "rgba(0,0,0,.07)",
                            data: [22, 44, 67, 43, 76, 45, 12]
                        },
                        {
                            label: "مجموعه داده دوم من",
                            borderColor: "rgba(0, 123, 255, 0.9)",
                            borderWidth: "1",
                            backgroundColor: "rgba(0, 123, 255, 0.5)",
                            pointHighlightStroke: "rgba(26,179,148,1)",
                            data: [16, 32, 18, 26, 42, 33, 44]
                        }
                    ]
                },
                options: {
                    legend: {
                        position: 'top',
                        labels: {
                            fontFamily: "IRANSansDN"
                        }

                    },
                    responsive: true,
                    tooltips: {
                        mode: 'index',
                        intersect: false
                    },
                    hover: {
                        mode: 'nearest',
                        intersect: true
                    },
                    scales: {
                        xAxes: [{
                            ticks: {
                                fontFamily: "IRANSansDN"

                            }
                        }],
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                fontFamily: "IRANSansDN"
                            }
                        }]
                    }

                }
            });
        }


    } catch (error) {
        console.log(error);
    }
}

function initSalesChart() {

    try {
        //Sales chart
        var ctx = document.getElementById("sales-chart");
        if (ctx) {
            ctx.height = 150;
            var myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ["2010", "2011", "2012", "2013", "2014", "2015", "2016"],
                    type: 'line',
                    defaultFontFamily: "IRANSansDN",
                    datasets: [{
                        label: "غذا",
                        data: [0, 30, 10, 120, 50, 63, 10],
                        backgroundColor: 'transparent',
                        borderColor: '#222222',
                        borderWidth: 2,
                        pointStyle: 'circle',
                        pointRadius: 3,
                        pointBorderColor: 'transparent',
                        pointBackgroundColor: '#222222',
                    }, {
                        label: "الکترونیک",
                        data: [0, 50, 40, 80, 40, 79, 120],
                        backgroundColor: 'transparent',
                        borderColor: '#f96332',
                        borderWidth: 2,
                        pointStyle: 'circle',
                        pointRadius: 3,
                        pointBorderColor: 'transparent',
                        pointBackgroundColor: '#f96332',
                    }]
                },
                options: {
                    responsive: true,
                    tooltips: {
                        mode: 'index',
                        titleFontSize: 12,
                        titleFontColor: '#000',
                        bodyFontColor: '#000',
                        backgroundColor: '#fff',
                        titleFontFamily: "IRANSansDN",
                        bodyFontFamily: "IRANSansDN",
                        cornerRadius: 3,
                        intersect: false,
                    },
                    legend: {
                        display: false,
                        labels: {
                            usePointStyle: true,
                            fontFamily: "IRANSansDN",
                        },
                    },
                    scales: {
                        xAxes: [{
                            display: true,
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            scaleLabel: {
                                display: false,
                                labelString: 'Month'
                            },
                            ticks: {
                                fontFamily: "IRANSansDN",
                            }
                        }],
                        yAxes: [{
                            display: true,
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'Value',
                                fontFamily: "IRANSansDN",

                            },
                            ticks: {
                                fontFamily: "IRANSansDN",
                            }
                        }]
                    },
                    title: {
                        display: false,
                        text: 'Normal Legend'
                    }
                }
            });
        }


    } catch (error) {
        console.log(error);
    }
}
