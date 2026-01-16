
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Sarabun', sans-serif; background-color: #ffffff; padding: 20px; }
    .container { width: 100%; max-width: 1200px; margin: 0 auto; }
    .filter-section { margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 10px; }
    .checkbox-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 10px; }
    .chart-container { position: relative; height: 500px; width: 100%; margin-top: 30px; }
    h2 { color: #333; font-size: 1.6rem; }
</style>

<div class="container text-center">
    <h2>
        การรับรู้
    </h2>
</div>

<div class="chart-container">
    <canvas id="mainGroupedChart4"></canvas>
</div>

<script>

    let mainChart; // instance

    Chart.register(ChartDataLabels);

    window.Laravel = {
        baseUrl: '{{ url("/") }}'
    };

    // Call API
    async function loadChartData() {

        try {
            // const response = await fetch('/api/chart/4');
            const response = await fetch(`${window.Laravel.baseUrl}/api/chart/4`);
            const data = await response.json();
            
            renderChart(data.labels, data.datasets);

            generateCheckboxes(data.labels, data.datasets);

        } catch (error) {
            console.error('Error fetching chart data:', error);
        }
    }

    function renderChart(labelsApi, performanceData) {
        const ctx = document.getElementById('mainGroupedChart4').getContext('2d');
        
        mainChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsApi,
                datasets: [
                    { label: 'SPARK', data: performanceData.spark, backgroundColor: '#43A047' },
                    { label: 'Corporate Governance: CG', data: performanceData.cg, backgroundColor: '#9CCC65' },
                    { label: 'Core Competency: CC', data: performanceData.cc, backgroundColor: '#D4E157' },
                    { label: 'Core Business Enablers: CBE', data: performanceData.cbe, backgroundColor: '#00897B' },
                    { label: 'SE-AM', data: performanceData.seam, backgroundColor: '#26C6DA' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', align: 'end', labelsApi: { boxWidth: 15, font: { size: 11 } } },
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        rotation: -90, // หมุนตัวเลขเป็นแนวตั้งตามภาพ
                        offset: 5,
                        formatter: (v) => v.toFixed(2),
                        font: { size: 9, weight: 'bold' },
                        color: '#444'
                    }
                },
                scales: {
                    y: {
                        min: 90, // ปรับฐานให้เห็นความต่างชัดขึ้นเหมือนในภาพ
                        max: 100,
                        ticks: { stepSize: 2 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
        
        // เก็บข้อมูลดิบไว้ใช้ตอน filter
        mainChart.rawPerformanceData = performanceData;
        mainChart.originalLabels = labelsApi;
    }

    // เรียกใช้งานเมื่อโหลดหน้าเว็บ
    document.addEventListener('DOMContentLoaded', loadChartData);

    // function generateCheckboxes(labelsApi, performanceData) {
    //     const container = document.getElementById('checkboxContainer');
    //     container.innerHTML = ''; // ล้างค่าเก่า
        
    //     labelsApi.forEach((label, i) => {
    //         const div = document.createElement('div');
    //         div.className = 'checkbox-item';
    //         div.innerHTML = `
    //             <input type="checkbox" class="b-check" value="${i}" checked onchange="syncCharts()"> 
    //             <label>${label}</label>
    //         `;
    //         container.appendChild(div);
    //     });
    // }

    function syncCharts() {
        const selected = Array.from(document.querySelectorAll('.b-check'))
            .filter(c => c.checked)
            .map(c => parseInt(c.value));

        const raw = mainChart.rawPerformanceData;
        
        mainChart.data.labels = selected.map(i => mainChart.originalLabels[i]);
        mainChart.data.datasets[0].data = selected.map(i => raw.spark[i]);
        mainChart.data.datasets[1].data = selected.map(i => raw.cg[i]);
        mainChart.data.datasets[2].data = selected.map(i => raw.cc[i]);
        mainChart.data.datasets[3].data = selected.map(i => raw.cbe[i]);
        mainChart.data.datasets[4].data = selected.map(i => raw.seam[i]);
        
        mainChart.update();
    }

</script>