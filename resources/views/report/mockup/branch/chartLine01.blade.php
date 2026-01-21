<div class="container text-center">
    <h2>การรับรู้</h2>
    <p>
        สำหรับในปีนี้การตรวจวัดความไม่พึงพอใจ อาศัยแนวคิดทั้งจากการสอบถามความไม่พึงพอใจโดยตรง ผนวกกับความผิดหวังในช่องทาง
    </p>
</div>

<div id="perceptionLineChart" style="min-height: 450px;"></div>

<script>
    (function() {
        const BRANCH_ID_LINE = {{ $info['branch_id'] }};
        let apexLineChartInstance = null;

        function loadLineChartData(branchId) {
            $.ajax({
                url: `${window.Laravel.baseUrl}/api/chart/4/${branchId}`,
                type: 'GET',
                dataType: 'json',
                success: function(apiData) {
                    // Mapping ข้อมูลจาก API (ใช้ Key เดียวกับกราฟที่แล้ว)
                    const formattedSeries = [
                        { name: 'SPARK', data: apiData.datasets.spark.map(Number) },
                        { name: 'Corporate Governance: CG', data: apiData.datasets.cg.map(Number) },
                        { name: 'Core Competency: CC', data: apiData.datasets.cc.map(Number) },
                        { name: 'Core Business Enablers: CBE', data: apiData.datasets.cbe.map(Number) },
                        { name: 'SE-AM / มาตรฐานจริยธรรม', data: apiData.datasets.ethic.map(Number) }
                    ];

                    renderApexLineChart(apiData.labels, formattedSeries);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error (Line Chart):', error);
                }
            });
        }

        function renderApexLineChart(labels, seriesData) {
            const options = {
                series: seriesData,
                chart: {
                    height: 450,
                    type: 'line', // กำหนดเป็นกราฟเส้น
                    toolbar: { show: false },
                    zoom: { enabled: false }
                },
                colors: ['#43A047', '#9CCC65', '#D4E157', '#00897B', '#26C6DA'],
                stroke: {
                    width: 3,
                    curve: 'smooth' // ทำให้เส้นโค้งมนดูทันสมัย
                },
                // ตั้งค่าจุด (Markers) ให้มีรูปทรงต่างกันตามต้นฉบับ
                markers: {
                    size: 5,
                    shape: ["circle", "square", "triangle", "circle", "square"], 
                    hover: { size: 8 }
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -10,
                    style: {
                        fontSize: '10px',
                        fontWeight: 'bold'
                    },
                    formatter: (val) => val ? val.toFixed(2) : ''
                },
                xaxis: {
                    categories: labels,
                    labels: { style: { fontWeight: 'bold' } }
                },
                yaxis: {
                    min: 95.0,
                    max: 98.5,
                    labels: { show: false } // ซ่อนแกน Y เหมือนเดิม
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'center',
                    fontFamily: 'Sarabun'
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: (val) => val.toFixed(2) + " %"
                    }
                },
                grid: {
                    show: false // ปิดเส้นตารางเพื่อให้กราฟดูสะอาด
                }
            };

            if (apexLineChartInstance) {
                apexLineChartInstance.destroy();
            }

            apexLineChartInstance = new ApexCharts(document.querySelector("#perceptionLineChart"), options);
            apexLineChartInstance.render();
        }

        $(document).ready(function () {
            loadLineChartData(BRANCH_ID_LINE);
        });
    })();
</script>