<div id="columnChart"></div>
<script>
    document.addEventListener("DOMContentLoaded", () => {
    new ApexCharts(document.querySelector("#columnChart"), {
        series: [
            {
                name: 'Percent',
                data: [60,70]
            }
        ],
        chart: {
        type: 'bar',
        height: 100
        },
        plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'
        },
        },
        dataLabels: {
        enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: ['ชุมชนและผู้นำ', 'ประชาชนทั่วไป'],
        },
        yaxis: {
            title: {
                text: '$ (thousands)'
            }
        },
        fill: {
        opacity: 1
        },
        tooltip: {
        y: {
            formatter: function(val) {
            return "$ " + val + " thousands"
            }
        }
        }
    }).render();
    });
</script>