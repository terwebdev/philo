<div class="container text-center">
    <h2 class="topic">ความพึงพอใจของบุคลากร</h2>
</div>

<div id="satisfactionChartContainer" style="min-height: 400px;"></div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    window.Laravel = {
        baseUrl: '{{ url("/") }}'
    };

    const BRANCH_ID2 = {{ $info['branch_id'] }};
    let chart; // สำหรับเก็บ instance ของ apexchart

    // 1. ฟังก์ชันดึงข้อมูล AJAX
    function loadChartData(branchId) {
        $.ajax({
            url: `${window.Laravel.baseUrl}/api/chart/2/${branchId}`,
            type: 'GET',
            dataType: 'json',
            success: function(apiData) {
                // apiData.labels คือ ชื่อเดือน
                // apiData.datasets คือ คะแนน
                renderApexChart(apiData.labels, apiData.datasets);
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    }

    // 2. ฟังก์ชันสร้าง/อัปเดตกราฟ
    function renderApexChart(labels, performanceData) {
        const options = {
            series: [
                {
                    name: 'ความพึงพอใจ 2568',
                    type: 'column', // กราฟแท่ง
                    data: performanceData
                },
                {
                    name: 'ภาพรวม 2568',
                    type: 'line', // เส้นประ (Benchmark)
                    data: Array(labels.length).fill(95.62)
                }
            ],
            chart: {
                height: 400,
                type: 'line', // กราฟผสม (Mixed Chart)
                toolbar: { show: false }
            },
            stroke: {
                width: [0, 2], // แท่งไม่เอาขอบ, เส้นหนา 2
                dashArray: [0, 5] // เส้นที่สอง (index 1) ให้เป็นเส้นประ
            },
            colors: ['#A8DF8E', '#4F6F52'], // สีเขียวอ่อน (แท่ง), สีเขียวเข้ม (เส้น)
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '50%',
                    dataLabels: {
                        position: 'top', // ให้ตัวเลขอยู่ด้านบนแท่ง
                    }
                }
            },
            dataLabels: {
                enabled: true,
                enabledOnSeries: [0], // เปิดตัวเลขเฉพาะ Series ที่ 0 (กราฟแท่ง)
                offsetY: -20, // ขยับตัวเลขขึ้นไปข้างบนแท่ง
                style: {
                    fontSize: '12px',
                    colors: ["#304758"]
                },
                formatter: function (val) {
                    return val.toFixed(2);
                }
            },
            xaxis: {
                categories: labels,
                position: 'bottom'
            },
            yaxis: {
                min: 90.0,
                max: 100.0,
                labels: { show: false }, // ซ่อนตัวเลขแกน Y ด้านข้าง
                axisBorder: { show: false }
            },
            legend: {
                position: 'bottom'
            },
            tooltip: {
                shared: true,
                intersect: false,
                y: {
                    formatter: function (y) {
                        return y ? y.toFixed(2) + " %" : y;
                    }
                }
            }
        };

        // ถ้ามีกราฟอยู่แล้วให้ทำลายก่อนสร้างใหม่ (หรือใช้ chart.updateOptions)
        if (chart) {
            chart.destroy();
        }
        
        chart = new ApexCharts(document.querySelector("#satisfactionChartContainer"), options);
        chart.render();
    }

    // เริ่มทำงานเมื่อหน้าโหลดเสร็จ
    $(document).ready(function () {
        loadChartData(BRANCH_ID2);
    });
</script>