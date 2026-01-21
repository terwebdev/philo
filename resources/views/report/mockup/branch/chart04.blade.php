<div class="container text-center">
    <h2 class="topic">การรับรู้</h2>
</div>

<div id="perceptionChart" style="min-height: 450px;"></div>

<script>
    (function() {
        const BRANCH_ID4 = {{ $info['branch_id'] }};
        let apexGroupedChart = null;

        function loadPerceptionData(branchId) {
            $.ajax({
                url: `${window.Laravel.baseUrl}/api/chart/4/${branchId}`,
                type: 'GET',
                dataType: 'json',
                success: function(apiData) {
                    // --- แปลงข้อมูลจาก API ให้เข้ากับ Format ของ ApexCharts ---
                    const formattedDatasets = [
                        { name: 'SPARK', data: apiData.datasets.spark.map(Number) },
                        { name: 'Core Competency: CC', data: apiData.datasets.cc.map(Number) },
                        { name: 'Corporate Governance: CG', data: apiData.datasets.cg.map(Number) },
                        { name: 'Core Business Enablers: CBE', data: apiData.datasets.cbe.map(Number) },
                        { name: 'มาตรฐานจริยธรรม', data: apiData.datasets.ethic.map(Number) }
                    ];

                    renderPerceptionChart(apiData.labels, formattedDatasets);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error (Chart 4):', error);
                }
            });
        }

        function renderPerceptionChart(labels, seriesData) {
            const options = {
                series: seriesData,
               chart: {
                    type: 'bar',
                    height: 450,
                    toolbar: { show: false },
                    // เพิ่มเติม: ปิดระบบการดึงดูดของเมาส์ที่อาจไปขัดแย้ง
                },
                tooltip: {
                    enabled: true,
                    shared: true,      // เปิดให้โชว์ข้อมูลทุกตัวในกลุ่มเดียวกัน
                    intersect: false,   // ต้องเป็น false เพื่อให้ shared ทำงานได้
                    inverseOrder: false,
                    y: {
                        formatter: function (val) {
                            return val ? val.toFixed(2) + " %" : "0.00 %";
                        }
                    },
                    style: {
                        fontSize: '12px'
                    },
                    theme: 'light' // หรือ 'dark' ตามดีไซน์
                },
                colors: ['#43A047', '#9CCC65', '#CDDC39', '#00897B', '#26C6DA'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '70%',
                        borderRadius: 4,
                        dataLabels: {
                            position: 'top',
                        },
                    }
                },
                dataLabels: {
                    enabled: true,
                    rotate: -90,
                    offsetY: -15, // ดันตัวเลขขึ้นเหนือแท่ง
                    style: {
                        fontSize: '10px',
                        colors: ["#333"]
                    },
                    formatter: function (val) {
                        return val ? val.toFixed(2) : '';
                    }
                },
                xaxis: {
                    categories: labels,
                    labels: {
                        style: { fontWeight: 'bold' }
                    }
                },
                yaxis: {
                    min: 90,
                    max: 100,
                    labels: { show: false }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'center'
                },
                
            };

            if (apexGroupedChart) {
                apexGroupedChart.destroy();
            }
            
            apexGroupedChart = new ApexCharts(document.querySelector("#perceptionChart"), options);
            apexGroupedChart.render();
        }

        $(document).ready(function () {
            loadPerceptionData(BRANCH_ID4);
        });
    })();
</script>