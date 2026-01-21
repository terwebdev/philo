<div class="container text-center">
    <h2 class="topic">ความไม่พึงพอใจของบุคลากร</h2>
</div>

<div id="dissatisfactionChart" style="min-height: 400px;"></div>

<script>
    // แยก Scope ของตัวแปรเพื่อไม่ให้ซ้ำกับ Chart อื่น
    (function() {
        const BRANCH_ID3 = {{ $info['branch_id'] }};
        let chartInstance03 = null; 

        // 1. เปลี่ยนชื่อฟังก์ชันเป็น loadDissatisfactionData
        function loadDissatisfactionData(branchId) {
            $.ajax({
                url: `${window.Laravel.baseUrl}/api/chart/3/${branchId}`,
                type: 'GET',
                dataType: 'json',
                success: function(apiData) {
                    renderDissatisfactionChart(apiData.labels, apiData.datasets);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error (Chart 3):', error);
                }
            });
        }

        // 2. เปลี่ยนชื่อฟังก์ชันเป็น renderDissatisfactionChart
        function renderDissatisfactionChart(labels, performanceData) {
            const options = {
                series: [
                    {
                        name: 'ความไม่พึงพอใจ 2568',
                        type: 'column',
                        data: performanceData
                    },
                    {
                        name: 'ภาพรวม',
                        type: 'line',
                        // สมมติเกณฑ์ความไม่พึงพอใจไม่ควรเกิน 5%
                        data: Array(labels.length).fill(11.51) 
                    }
                ],
                chart: {
                    height: 400,
                    type: 'line',
                    toolbar: { show: false },
                    id: 'chart_dissatisfaction' // กำหนด ID ภายใน ApexCharts
                },
                stroke: {
                    width: [0, 3],
                    dashArray: [0, 8]
                },
                // เปลี่ยนสีเป็นโทน ส้ม/แดง ให้ต่างจากกราฟความพึงพอใจ
                colors: ['#FF8F8F', '#D24545'], 
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '45%',
                        dataLabels: { position: 'top' }
                    }
                },
                dataLabels: {
                    enabled: true,
                    enabledOnSeries: [0],
                    offsetY: -20,
                    style: {
                        fontSize: '12px',
                        colors: ["#333"]
                    },
                    formatter: (val) => val.toFixed(2)
                },
                xaxis: {
                    categories: labels
                },
                yaxis: {
                    // กราฟความไม่พึงพอใจอาจจะเริ่มที่ 0
                    min: 0,
                    max: 15, 
                    labels: { show: false }
                },
                legend: { position: 'bottom' },
                tooltip: {
                    shared: true,
                    y: {
                        formatter: (y) => y ? y.toFixed(2) + " %" : y
                    }
                }
            };

            if (chartInstance03) {
                chartInstance03.destroy();
            }
            
            chartInstance03 = new ApexCharts(document.querySelector("#dissatisfactionChart"), options);
            chartInstance03.render();
        }

        // เรียกใช้งานเมื่อ Document พร้อม
        $(document).ready(function () {
            loadDissatisfactionData(BRANCH_ID3);
        });
    })(); // ครอบด้วย Self-Executing Function เพื่อความปลอดภัยของตัวแปร
</script>