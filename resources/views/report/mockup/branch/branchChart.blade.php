<div class="chart-container">
    ความพึงพอใจของบุคลากร (Engagement)
    <canvas id="Chartdata2"></canvas>
</div>
<div class="chart-container">
    ความไม่พึงพอใจของบุคลากร (Dissatisfaction)
    <canvas id="Chartdata3"></canvas>
</div>
<div class="chart-container">
    การรับรู้ (Awareness)
    <canvas id="Chartdata4"></canvas>
</div>
<div class="chart-container">
    ความเข้าใจ (Understanding)
    <canvas id="Chartdata5"></canvas>
</div>


<script>
window.Laravel = {
    baseUrl: '{{ url("/") }}'
};

async function loadChartData(branchId) {
    try {
        const [
            response2,
            response3,
            response4,
            response5
        ] = await Promise.all([
            fetch(`${window.Laravel.baseUrl}/api/chart/2/${branchId}`),
            fetch(`${window.Laravel.baseUrl}/api/chart/3/${branchId}`),
            fetch(`${window.Laravel.baseUrl}/api/chart/4/${branchId}`),
            fetch(`${window.Laravel.baseUrl}/api/chart/5/${branchId}`)
        ]);

        const data2 = await response2.json();
        const data3 = await response3.json();
        const data4 = await response4.json();
        const data5 = await response5.json();

        renderChart2(data2.labels, data2.datasets);
        renderChart3(data3.labels, data3.datasets);

        /* ---------- Chart 4 transform ---------- */
        const rawData4 = {
            spark: data4.datasets.spark.map(Number),
            cc:    data4.datasets.cc.map(Number),
            cg:    data4.datasets.cg.map(Number),
            cbe:   data4.datasets.cbe.map(Number),
            ethic: data4.datasets.ethic.map(Number),
        };
        const rawData5 = {
            spark: data5.datasets.spark.map(Number),
            cc:    data5.datasets.cc.map(Number),
            cg:    data5.datasets.cg.map(Number),
            cbe:   data5.datasets.cbe.map(Number),
            ethic: data5.datasets.ethic.map(Number),
        };


        console.log(rawData4);
        const chartDatasets4 = [
            { label: 'SPARK', data: rawData4.spark },
            { label: 'CC',    data: rawData4.cc },
            { label: 'CG',    data: rawData4.cg },
            { label: 'CBE',   data: rawData4.cbe },
            { label: 'ETHIC', data: rawData4.ethic }
        ];
        const chartDatasets5 = [
            { label: 'SPARK', data: rawData5.spark },
            { label: 'CC',    data: rawData5.cc },
            { label: 'CG',    data: rawData5.cg },
            { label: 'CBE',   data: rawData5.cbe },
            { label: 'ETHIC', data: rawData5.ethic }
        ];

        renderChart4(data4.labels, chartDatasets4);
        renderChart5(data5.labels, chartDatasets5);

        console.log('data4', data4);

        console.log('data5',data5)

    } catch (error) {
        console.error('Error fetching chart data:', error);
    }
}

const BRANCH_ID = {{ $info['branch_id'] }};
document.addEventListener('DOMContentLoaded', () => {
    loadChartData(BRANCH_ID);
});
</script>


<script>
     const Chartdata2 = document.getElementById('Chartdata2').getContext('2d');
     const Chartdata3 = document.getElementById('Chartdata3').getContext('2d');
</script>
<script>



    function renderChart2(labelsApi, performanceData) {

        new Chart(Chartdata2, {
            data: {
                labels: labelsApi,
                datasets: [
                    {
                        label: 'ภาพรวม 2568',
                        data: Array(12).fill(95.62),
                        type: 'line',
                        borderColor: '#4F6F52', // สีเขียวเข้มเพื่อเป็นจุดสังเกต
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointRadius: 0,
                        fill: false,
                        order: 1,
                        datalabels: { display: false }
                    },
                
                
                    {
                        label: 'ความพึงพอใจ 2568',
                        data: performanceData,
                        type: 'bar',
                        backgroundColor: '#A8DF8E', // เขียวสดที่คุณเลือก
                        borderRadius: 8,
                        order: 2,
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            color: '#000000',
                            font: { weight: 'bold', size: 11 }
                        }
                        
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { top: 30 } // เพิ่มพื้นที่ด้านบนเพื่อให้ตัวเลขไม่หลุดขอบ
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 14 },
                            color: '#000',
                            // font: { size: 12, family: 'Sarabun' }
                        }
                    },
                    datalabels: {
                        formatter: (value) => value.toFixed(2), // แสดงทศนิยม 2 ตำแหน่ง
                        clip: false // ยอมให้ตัวเลขแสดงนอกขอบเขตวาดรูปได้
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(255, 255, 255, 0.9)',
                        titleColor: '#333',
                        bodyColor: '#666',
                        borderColor: '#A8DF8E',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 90.0, // เริ่มที่ 3 เพื่อให้เห็นความต่างชัดเจนขึ้น
                        max: 99.0,
                        title: {
                            display: false,
                            text: 'Score (Max 100.0)'
                        },
                        ticks: { display: false },
                        grid: { display: false }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#000000'
                        }
                    }
                },
            }


        });
    }

</script>


<script>
        function renderChart3(labelsApi, performanceData) {
        new Chart(Chartdata3, {
        data: {
            labels: labelsApi,
            datasets: [
                {
                    label: 'ความไม่พึงพอใจ 2568',
                    data: performanceData,
                    type: 'bar',
                    backgroundColor: '#A8DF8E', // เขียวสดที่คุณเลือก
                    borderRadius: 8,
                    order: 1,
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#000000',
                        font: { weight: 'bold', size: 11 }
                    }
                    
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: { top: 30 }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 14 },
                        color: '#000',
                        // font: { size: 12, family: 'Sarabun' }
                    }
                },
                datalabels: {
                    formatter: (value) => value.toFixed(2), // แสดงทศนิยม 2 ตำแหน่ง
                    clip: false // ยอมให้ตัวเลขแสดงนอกขอบเขตวาดรูปได้
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    titleColor: '#333',
                    bodyColor: '#666',
                    borderColor: '#A8DF8E',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 8.0, // เริ่มที่ 3 เพื่อให้เห็นความต่างชัดเจนขึ้น
                    max: 13.0,
                    title: {
                        display: false,
                        text: 'Score (Max 100.0)'
                    },
                    ticks: { display: false },
                    grid: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#000000'
                    }
                }
            },
        }
    });
    }
</script>
<script>
const ctxChart4 = document.getElementById('Chartdata4').getContext('2d');
let chart4Instance = null;

function renderChart4(labelsApi, datasetsApi) {

    if (chart4Instance) {
        chart4Instance.destroy();
    }

    chart4Instance = new Chart(ctxChart4, {
        type: 'bar',
        data: {
            labels: labelsApi,
            datasets: datasetsApi,
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { boxWidth: 12, font: { size: 11 } }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    rotation: -90,
                    offset: 5,
                    formatter: v => v.toFixed(2),
                    font: { size: 9, weight: 'bold' },
                    color: '#000000'
                }
            },
            scales: {
                y: {
                    min: 90,
                    max: 100,
                    ticks: { display: false },
                    grid: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#000000' }
                }
            }
        }
    });
}
</script>


<script>
    let chart5Instance = null;
    const ctxChart5 = document.getElementById('Chartdata5').getContext('2d');

    function renderChart5(labelsApi, datasetsApi) {

        if (chart5Instance) {
            chart5Instance.destroy();
        }

        datasetsApi.forEach(ds => {
            ds.data = ds.data.map(Number);
            ds.borderRadius = 6;
        });

        chart5Instance = new Chart(ctxChart5, {
            type: 'bar',
            data: {
                labels: labelsApi,
                datasets: datasetsApi
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { top: 25 }
                },
                plugins: {
                    legend: {
                    position: 'top',
                    fullSize: true,
                    labels: {
                        boxWidth: 12,
                        padding: 20,
                        font: { size: 14 }
                    }
                },
                    datalabels: {
                    anchor: 'end',
                    align: 'center',
                    offset: 6,
                    clip: false,
                    formatter: v => v.toFixed(2),
                    font: { size: 14, weight: 'bold' },
                    color: '#000000'
                }

                },
                scales: {
                    y: {
                        min: 90,
                        max: 100,
                        ticks: { display: false },
                        grid: { display: false }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            },
            plugins: [ChartDataLabels]
        });
    }

</script>

