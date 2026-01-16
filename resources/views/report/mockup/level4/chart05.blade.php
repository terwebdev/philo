<div class="container text-center">
    <h2>
        ความเข้าใจ
    </h2>
</div>

 <div class="chart-container">
    <canvas id="l4Chart5"></canvas>
</div>

<script>
    Chart.register(ChartDataLabels);

    // 1. ข้อมูลชื่อสาขาตามโจทย์
    const branchesl4Chart5 = [
        'ฝสข.นบ (n=1,991)', 'ฝสข.นล (n=2,270)', 'ฝสข.อบ (n=3,382)', 
        'ฝสข.อล (n=3,123)', 'ฝสข.กล (n=1,237)', 'ฝสข.ตอ (n=1,019)', 
        'ฝสข.ตต (n=1,043)', 'ฝสข.ตบ (n=922)', 'ฝสข.ตล (n=1,666)', 'สนญ. (n=5,061)'
    ];

    // 2. ข้อมูลคะแนน 5 มิติตามภาพ (ตัวอย่างตัวเลข)
    const datasetValuesl4Chart5 = {
        spark: [97.04, 96.66, 96.53, 97.45, 97.56, 97.32, 97.19, 97.19, 97.40, 96.41],
        cc:    [96.84, 96.48, 96.45, 97.30, 97.37, 97.12, 96.98, 96.98, 97.16, 96.17],
        cg:    [96.78, 96.49, 96.28, 97.12, 97.32, 97.09, 97.06, 97.09, 97.10, 96.13],
        cbe:   [96.68, 96.41, 96.22, 97.08, 97.24, 97.19, 96.76, 96.95, 97.00, 95.96],
        ethic: [97.30, 97.14, 96.85, 97.62, 97.76, 97.54, 97.49, 97.47, 97.59, 96.75]
    };

    const ctxl4Chart5 = document.getElementById('l4Chart5').getContext('2d');
    let groupedChartL4C5 = new Chart(ctxl4Chart5, {
        type: 'bar',
        data: {
            labels: branchesl4Chart5,
            datasets: [
                { label: 'SPARK', data: [...datasetValuesl4Chart5.spark], backgroundColor: '#43A047' },
                { label: 'Core Competency: CC', data: [...datasetValuesl4Chart5.cc], backgroundColor: '#9CCC65' },
                { label: 'Corporate Governance: CG', data: [...datasetValuesl4Chart5.cg], backgroundColor: '#CDDC39' },
                { label: 'Core Business Enablers: CBE', data: [...datasetValuesl4Chart5.cbe], backgroundColor: '#00897B' },
                { label: 'มาตรฐานจริยธรรม...', data: [...datasetValuesl4Chart5.ethic], backgroundColor: '#26C6DA' }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { boxWidth: 12, font: { size: 11, family: 'Sarabun' } }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    rotation: -90, // หมุนตัวเลขเป็นแนวตั้งตามภาพ
                    offset: 8,
                    formatter: (v) => v.toFixed(2),
                    font: { size: 10, weight: 'bold' },
                    color: '#444'
                }
            },
            scales: {
                y: {
                    min: 94, // ปรับฐานให้เริ่มที่ 94 เพื่อให้เห็นความต่างชัดเจนตามภาพ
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

    // สร้างระบบ Checkbox
    // const container = document.getElementById('checkboxContainer');
    // branches.forEach((name, i) => {
    //     const div = document.createElement('div');
    //     div.className = 'checkbox-item';
    //     div.style.display = 'flex';
    //     div.style.alignItems = 'center';
    //     div.innerHTML = `<input type="checkbox" class="branch-check" value="${i}" checked onchange="updateView()"> 
    //                      <label style="margin-left:8px; font-size:12px;">${name}</label>`;
    //     container.appendChild(div);
    // });

    // function updateView() {
    //     const selected = Array.from(document.querySelectorAll('.branch-check'))
    //         .filter(cb => cb.checked)
    //         .map(cb => parseInt(cb.value));

    //     groupedChartL4C5.data.labels = selected.map(i => branches[i]);
    //     groupedChartL4C5.data.datasets[0].data = selected.map(i => datasetValuesl4Chart5.spark[i]);
    //     groupedChartL4C5.data.datasets[1].data = selected.map(i => datasetValuesl4Chart5.cc[i]);
    //     groupedChartL4C5.data.datasets[2].data = selected.map(i => datasetValuesl4Chart5.cg[i]);
    //     groupedChartL4C5.data.datasets[3].data = selected.map(i => datasetValuesl4Chart5.cbe[i]);
    //     groupedChartL4C5.data.datasets[4].data = selected.map(i => datasetValuesl4Chart5.ethic[i]);
        
    //     groupedChartL4C5.update();
    // }
</script>

</body>
</html>