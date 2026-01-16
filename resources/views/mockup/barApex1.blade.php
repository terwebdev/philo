<div id ="chartApex" style="width: 100%; max-width: 100%;"></div>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", () => {
        
        var options = {
            series: [
                {
                    name: 'On Process',
                    data: [20, 50],
                    color: '#cccccc'
                }
                , 
                {
                    name: 'Success',
                    data: [80, 50],
                    color: '#fe5000'
                }
                    
            ],
            chart: {
            type: 'bar',
            height: 350,
                stacked: true,
            },
            dataLabels: {
                style: {
                    fontSize: '22px',
                    fontFamily: "DB Ozone X, sans-serif",
                    fontWeight: 900,
                    colors: ['#000','#fffeee']
                },
                enabled: true,
                formatter: function (val, opts) {
                    const seriesIndex = opts.seriesIndex;
                    const dataPointIndex = opts.dataPointIndex;
                    let total = 0;
                    opts.w.config.series.forEach(s => {
                        total += s.data[dataPointIndex];
                    });

                    if (total === 0) return '0%';

                    const percent = (val / total) * 100;
                    return percent.toFixed(1) + '%';
                },
            },
            plotOptions: {
                bar: {
                    horizontal: true,
                    columnWidth: '50%',
                    barHeight: '50%',
                    dataLabels: {
                        total: {
                            enabled: true,
                            offsetX: 10,
                            style: {
                                fontSize: '22px',
                                fontFamily: "DB Ozone X, sans-serif",
                                fontWeight: 900
                            },
                            formatter: function (val, opts) {
                                const dataPointIndex = opts.dataPointIndex;
                                let total = 0;
                                opts.w.config.series.forEach(s => {
                                    total += s.data[dataPointIndex];
                                });
                                return total + ' %';
                            },
                        },
                    }
                },
            },
            stroke: {
                width: 0,
                colors: ['#fff']
            },
            // title: {
            //     text: 'Fiction Books Sales'
            // },
            xaxis: {
                categories: [
                    'ผู้นำชุมชน',
                    'ประชาชนทั่วไป'
                ],
                labels: {
                    show: false,
                }
            },
            yaxis: {

                labels: {
                    style: {
                        fontSize: '22px',
                        fontFamily: "DB Ozone X, sans-serif",
                    },
                    maxWidth: 350
                }
                
            },
            tooltip: {
                 style: {
                    fontSize: '22px',
                    fontFamily: "DB Ozone X, sans-serif",
                },
                y: {
                    formatter: function (val) {
                        return val + " ราย"
                    }
                }
            },
            fill: {
                opacity: 1
            },
            legend: {
                position: 'top',
                horizontalAlign: 'center',
                offsetY: 10,
                labels: {
                    fontSize: '20px'
                },
            },  
           toolbar: {
                show: true,
                tools: {
                    download: false
                }
            },
            grid: {
                show: false
            },
            responsive: [
                {
                    breakpoint: 1440, // หน้าจอมือถือ/แท็บเล็ต
                    options: {
                        yaxis: {
                            labels: {
                                maxWidth: 250 // แคบลงบนหน้าจอเล็ก
                            }
                        }
                    }
                },
                {
                    breakpoint: 1024, // หน้าจอมือถือ/แท็บเล็ต
                    options: {
                        yaxis: {
                            labels: {
                                maxWidth: 200 // แคบลงบนหน้าจอเล็ก
                            }
                        }
                    }
                },
            ]
            
        };

        var chart = new ApexCharts(document.querySelector("#chartApex"), options);
        chart.render();

    });
</script>