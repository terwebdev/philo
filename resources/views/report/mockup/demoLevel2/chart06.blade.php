<div class="container text-center">
    <h2>
        การพบเห็นผู้ปฏิบัติพฤติกรรม
    </h2>
</div>

<div class="chart-container">
    <canvas id="mainGroupedChart"></canvas>
</div>

<script>
    Chart.register(ChartDataLabels);

    // รายชื่อสาขาและจำนวน n ตามภาพ
    const branchLabelsC6 = [
        'ฝสข.นบ (n=1,991)', 'ฝสข.นล (n=2,270)', 'ฝสข.อบ (n=3,382)', 
        'ฝสข.อล (n=3,123)', 'ฝสข.กล (n=1,237)', 'ฝสข.ตอ (n=1,019)', 
        'ฝสข.ตต (n=1,043)', 'ฝสข.ตบ (n=922)', 'ฝสข.ตล (n=1,666)', 'สนญ. (n=5,061)'
    ];

    // ข้อมูลคะแนน 5 ชุด ตามโครงสร้างภาพ cc6.JPG
    const performanceData = {
        spark: [95.64, 95.75, 95.32, 95.75, 95.70, 95.99, 95.47, 95.54, 96.48, 95.84],
        cg:    [87.82, 87.74, 87.65, 87.54, 87.22, 89.51, 89.03, 88.76, 88.44, 88.00],
        cc:    [88.61, 88.52, 88.42, 88.50, 88.12, 90.24, 89.69, 89.29, 89.19, 88.73],
        cbe:   [95.17, 95.32, 94.90, 95.11, 95.17, 95.47, 95.54, 94.90, 96.12, 95.36],
        seam:  [95.17, 95.32, 94.90, 95.11, 95.17, 95.47, 95.54, 94.90, 96.12, 95.36]
    };

    const ctxBranchLabelsC6 = document.getElementById('mainGroupedChart').getContext('2d');
    let mainChart = new Chart(ctxBranchLabelsC6, {
        type: 'bar',
        data: {
            labels: branchLabelsC6,
            datasets: [
                { label: 'SPARK', data: [...performanceData.spark], backgroundColor: '#43A047' }, // เขียวเข้ม
                { label: 'Corporate Governance: CG', data: [...performanceData.cg], backgroundColor: '#9CCC65' }, // เขียวอ่อน
                { label: 'Core Competency: CC', data: [...performanceData.cc], backgroundColor: '#D4E157' }, // เหลืองเขียว
                { label: 'Core Business Enablers: CBE', data: [...performanceData.cbe], backgroundColor: '#00897B' }, // เขียวอมฟ้า
                { label: 'SE-AM', data: [...performanceData.seam], backgroundColor: '#26C6DA' } // ฟ้าสว่าง
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { boxWidth: 12, font: { size: 12, family: 'Sarabun' }, padding: 20 }
                },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    rotation: -90, // หมุนคะแนนแนวตั้งตามภาพ
                    offset: 10,
                    formatter: (v) => v.toFixed(2),
                    font: { size: 10, weight: 'bold' },
                    color: '#333'
                },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: {
                    min: 70, // เริ่มที่ 85 เพื่อให้เห็นความต่างของฐานข้อมูลในภาพ cc6.JPG
                    max: 100,
                    ticks: {
                        stepSize: 10,
                        display: false
                    },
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

    // สร้างระบบ Filter
    // const container = document.getElementById('checkboxContainer');
    // branchLabelsC6.forEach((label, i) => {
    //     const div = document.createElement('div');
    //     div.className = 'checkbox-item';
    //     div.innerHTML = `<input type="checkbox" class="b-check" value="${i}" checked onchange="syncCharts()"> <label>${label}</label>`;
    //     container.appendChild(div);
    // });

    function syncCharts() {
        const selected = Array.from(document.querySelectorAll('.b-check'))
            .filter(c => c.checked)
            .map(c => parseInt(c.value));

        mainChart.data.labels = selected.map(i => branchLabelsC6[i]);
        mainChart.data.datasets[0].data = selected.map(i => performanceData.spark[i]);
        mainChart.data.datasets[1].data = selected.map(i => performanceData.cg[i]);
        mainChart.data.datasets[2].data = selected.map(i => performanceData.cc[i]);
        mainChart.data.datasets[3].data = selected.map(i => performanceData.cbe[i]);
        mainChart.data.datasets[4].data = selected.map(i => performanceData.seam[i]);
        
        mainChart.update();
    }
</script>