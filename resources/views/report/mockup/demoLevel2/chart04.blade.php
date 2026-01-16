<div class="container text-center">
    <h2>
        การรับรู้
    </h2>
</div>


<div class="chart-container">
    <canvas id="groupedChart"></canvas>
</div>

<script>

    Chart.register(ChartDataLabels);

    const branchLabels = [
        'ฝสข.นบ (n=1,991)', 'ฝสข.นล (n=2,270)', 'ฝสข.อบ (n=3,382)', 
        'ฝสข.อล (n=3,123)', 'ฝสข.กล (n=1,237)', 'ฝสข.ตอ (n=1,019)', 
        'ฝสข.ตต (n=1,043)', 'ฝสข.ตบ (n=922)', 'ฝสข.ตล (n=1,666)', 'สนญ. (n=5,061)'
    ];

    // ข้อมูลจำลองตามภาพ (5 มิติ)
    const rawData = {
        spark: [97.04, 96.66, 96.53, 97.45, 97.56, 97.32, 97.19, 97.19, 97.40, 96.41],
        cc:    [96.84, 96.48, 96.45, 97.30, 97.37, 97.12, 97.08, 96.98, 97.16, 96.17],
        cg:    [96.78, 96.49, 96.28, 97.12, 97.32, 97.09, 97.06, 97.09, 97.10, 96.13],
        cbe:   [96.68, 96.41, 96.22, 97.08, 97.24, 97.19, 96.76, 96.95, 97.00, 95.96],
        ethic: [97.30, 97.14, 96.85, 97.62, 97.76, 97.54, 97.49, 97.47, 97.59, 96.75]
    };

    const ctxGroupedChart = document.getElementById('groupedChart').getContext('2d');
    let groupedChart = new Chart(ctxGroupedChart, {
        type: 'bar',
        data: {
            labels: branchLabels,
            datasets: [
                { label: 'SPARK', data: [...rawData.spark], backgroundColor: '#43A047' },
                { label: 'Core Competency: CC', data: [...rawData.cc], backgroundColor: '#9CCC65' },
                { label: 'Corporate Governance: CG', data: [...rawData.cg], backgroundColor: '#CDDC39' },
                { label: 'Core Business Enablers: CBE', data: [...rawData.cbe], backgroundColor: '#00897B' },
                { label: 'มาตรฐานจริยธรรม...', data: [...rawData.ethic], backgroundColor: '#26C6DA' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top', 
                labels: { boxWidth: 12, font: { size: 11 } } },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    rotation: -90, // หมุนตัวเลขเป็นแนวตั้งตามภาพ
                    offset: 5,
                    formatter: (v) => v.toFixed(2),
                    font: { size: 9, weight: 'bold' },
                    color: '#000000'
                }
            },
            scales: {
                y: {
                    min: 90, // ปรับฐานให้เห็นความต่างชัดขึ้นเหมือนในภาพ
                    max: 100,
                    ticks: { display: false },
                    grid: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: { 
                        color: '#000000' 
                    }
                    
                }
            }
        }
    });

    // สร้าง Checkbox Filter
    // const container = document.getElementById('checkboxContainer');
    // branchLabels.forEach((label, index) => {
    //     const div = document.createElement('div');
    //     div.style.display = 'flex';
    //     div.style.alignItems = 'center';
    //     div.innerHTML = `<input type="checkbox" class="branch-check" value="${index}" checked onchange="updateChart()"> 
    //                      <label style="margin-left:5px; font-size:12px;">${label}</label>`;
    //     container.appendChild(div);
    // });

    // function updateChart() {
    //     const checkboxes = document.querySelectorAll('.branch-check');
    //     const selectedIndices = Array.from(checkboxes).filter(cb => cb.checked).map(cb => parseInt(cb.value));

    //     groupedChart.data.labels = selectedIndices.map(i => branchLabels[i]);
    //     groupedChart.data.datasets[0].data = selectedIndices.map(i => rawData.spark[i]);
    //     groupedChart.data.datasets[1].data = selectedIndices.map(i => rawData.cc[i]);
    //     groupedChart.data.datasets[2].data = selectedIndices.map(i => rawData.cg[i]);
    //     groupedChart.data.datasets[3].data = selectedIndices.map(i => rawData.cbe[i]);
    //     groupedChart.data.datasets[4].data = selectedIndices.map(i => rawData.ethic[i]);
        
    //     groupedChart.update();
    // }
</script>