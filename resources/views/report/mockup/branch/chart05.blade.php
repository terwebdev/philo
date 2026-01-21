<div class="container text-center">
    <h2 class="topic">
        ความเข้าใจ
    </h2>
</div>

<div id="perceptionChart05" style="min-height: 450px;"></div>

<script>
    (function() {
        // เปลี่ยนชื่อตัวแปรให้เป็น BRANCH_ID5 เพื่อไม่ให้ซ้ำกับตัวแปรภายนอก
        const BRANCH_ID5 = {{ $info['branch_id'] }};
        let apexGroupedChart05 = null; 

        // เปลี่ยนชื่อฟังก์ชันเป็น loadPerceptionData05
        function loadPerceptionData05(branchId) {
            $.ajax({
                // ปรับ URL เป็น api/chart/5
                url: `${window.Laravel.baseUrl}/api/chart/5/${branchId}`,
                type: 'GET',
                dataType: 'json',
                success: function(apiData) {
                    const formattedDatasets = [
                        { name: 'SPARK', data: apiData.datasets.spark.map(Number) },
                        { name: 'Core Competency: CC', data: apiData.datasets.cc.map(Number) },
                        { name: 'Corporate Governance: CG', data: apiData.datasets.cg.map(Number) },
                        { name: 'Core Business Enablers: CBE', data: apiData.datasets.cbe.map(Number) },
                        { name: 'มาตรฐานจริยธรรม', data: apiData.datasets.ethic.map(Number) }
                    ];

                    renderPerceptionChart05(apiData.labels, formattedDatasets);
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error (Chart 5):', error);
                }
            });
        }

        // เปลี่ยนชื่อฟังก์ชันเป็น renderPerceptionChart05
        function renderPerceptionChart05(labels, seriesData) {
            const options = {
                series: seriesData,
                chart: {
                    type: 'bar',
                    height: 450,
                    toolbar: { show: false },
                    // กำหนด ID ภายใน ApexCharts เพื่อป้องกันการตีกันของ Global Events
                    id: 'perception-chart-v5' 
                },
                tooltip: {
                    enabled: true,
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: function (val) {
                            return val ? val.toFixed(2) + " %" : "0.00 %";
                        }
                    },
                    style: { fontSize: '12px' },
                    theme: 'light'
                },
                // ใช้โทนสีเดิมหรือปรับตามใจชอบ
                colors: ['#43A047', '#9CCC65', '#CDDC39', '#00897B', '#26C6DA'],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '75%',
                        borderRadius: 4,
                        dataLabels: { position: 'top' }
                    }
                },
                dataLabels: {
                    enabled: true,
                    rotate: -90,
                    offsetY: -15,
                    style: {
                        fontSize: '10px',
                        colors: ["#333"]
                    },
                    formatter: (val) => val ? val.toFixed(2) : ''
                },
                xaxis: {
                    categories: labels,
                    labels: { style: { fontWeight: 'bold' } }
                },
                yaxis: {
                    min: 90,
                    max: 100,
                    labels: { show: false }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'center'
                }
            };

            if (apexGroupedChart05) {
                apexGroupedChart05.destroy();
            }
            
            // ชี้ไปที่ ID ใหม่ perceptionChart05
            apexGroupedChart05 = new ApexCharts(document.querySelector("#perceptionChart05"), options);
            apexGroupedChart05.render();
        }

        $(document).ready(function () {
            loadPerceptionData05(BRANCH_ID5);
        });
    })();
</script>