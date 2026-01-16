<div id ="chartApex1_2" style="width: 100%; max-width: 100%;"></div>

<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", () => {
        
        var options = {
            series: [
                {
                    name: 'On Process',
                    data: [120],
                    color: '#cccccc'
                }
                , 
                {
                    name: 'Success',
                    data: [300],
                    color: '#fe5000'
                }
                    
            ],
            chart: {
            type: 'bar',
            width:620,
            height: 120,
                stacked: true,
            },
            dataLabels: {
                style: {
                    fontSize: '22px',
                    fontFamily: "DB Ozone X, sans-serif",
                    fontWeight: 900,
                    colors: ['#000','#FFF']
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
                    columnWidth: '80%',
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
                                return 'โควต้า ' + total + '';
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
                    'ประชาชน',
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
                    maxWidth: 250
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
                show: false,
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

        var chart = new ApexCharts(document.querySelector("#chartApex1_2"), options);
        chart.render();

    });
</script>