<div class="container text-center">
    <h2>
        การรับรู้
    </h2>
    <p>
        สำหรับในปีนี้การตรวจวัดความไม่พึงพอใจ อาศัยแนวคิดทั้งจากการสอบถามความไม่พึงพอใจโดยตรง ผนวกกับความผิดหวังในช่องทาง
    </p>
</div>

<div class="chart-container">
    <canvas id="performanceLineChart1"></canvas>
</div>



<script>
    Chart.register(ChartDataLabels);

    const branchLabelsLine1 = [
        'ภาพรวม (n=21,714)',
        'ฝสข.นบ', 
        'ฝสข.นล', 
        'ฝสข.ตบ',
        'ฝสข.ตล',
        'ฝสข.ก',
        'ฝสข.ตต',
        'ฝสข.ตอ',
        'ฝสข.ฉบ', 
        'ฝสข.ฉล'
    ];

    const performanceDataLine1 = {
        spark: [97.35, 96.94, 96.83, 97.54, 97.95, 97.66, 97.43, 97.23, 97.59, 97.86],
        cg:    [96.46, 95.85, 95.85, 96.56, 97.26, 96.98, 96.65, 96.28, 96.76, 97.20],
        cc:    [96.61, 96.11, 95.93, 96.87, 97.38, 97.19, 96.80, 96.43, 96.90, 97.23],
        cbe:   [96.85, 96.33, 96.24, 97.02, 97.70, 97.20, 96.90, 96.75, 97.27, 97.43],
        seam:  [96.92, 96.31, 96.30, 97.06, 97.79, 97.34, 97.05, 96.83, 97.29, 97.47]
    };

    const ctxLine1 = document.getElementById('performanceLineChart1').getContext('2d');
    
    let myLineChart = new Chart(ctxLine1, {
        type: 'line', // เปลี่ยนเป็น line chart
        data: {
            labels: branchLabelsLine1,
            datasets: [
                { label: 'SPARK', data: [...performanceDataLine1.spark], borderColor: '#43A047', backgroundColor: '#43A047', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'circle' },
                { label: 'Corporate Governance: CG', data: [...performanceDataLine1.cg], borderColor: '#9CCC65', backgroundColor: '#9CCC65', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'rect' },
                { label: 'Core Competency: CC', data: [...performanceDataLine1.cc], borderColor: '#D4E157', backgroundColor: '#D4E157', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'triangle' },
                { label: 'Core Business Enablers: CBE', data: [...performanceDataLine1.cbe], borderColor: '#00897B', backgroundColor: '#00897B', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'dash' },
                { label: 'SE-AM / มาตรฐานจริยธรรม', data: [...performanceDataLine1.seam], borderColor: '#26C6DA', backgroundColor: '#26C6DA', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'star' }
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
                    position: 'top',
                    labels: { boxWidth: 12, 
                        font: { size: 12, family: 'Sarabun' }, padding: 20 
                    }
                },
                datalabels: {
                    align: 'end',      // แสดงตัวเลขที่ปลายข้อมูล
                    anchor: 'end',     // ตำแหน่งที่ตัวเลขยึด
                    formatter: (v) => v.toFixed(2),
                    font: { size: 10, weight: 'bold', family: 'Sarabun' },
                    color: '#000000',
                    align: function(context) {
                        var index = context.datasetIndex;
                        return index % 2 === 0 ? 'top' : 'bottom'; // สลับบน-ล่าง
                    },
                    offset: 5
                },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: {
                    min: 95.5, 
                    max: 98.2,
                    ticks: {
                        stepSize: 0.2,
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

    // สร้างระบบ Filter (Checkboxes)
    // const container = document.getElementById('checkboxContainer');
    // branchLabelsLine1.forEach((label, i) => {
    //     const div = document.createElement('div');
    //     div.className = 'checkbox-item';
    //     div.innerHTML = `<input type="checkbox" class="b-check" value="${i}" checked onchange="updateLineChart()"> <label>${label}</label>`;
    //     container.appendChild(div);
    // });

    // function updateLineChart() {
    //     const selected = Array.from(document.querySelectorAll('.b-check'))
    //         .filter(c => c.checked)
    //         .map(c => parseInt(c.value));

    //     myLineChart.data.labels = selected.map(i => branchLabelsLine1[i]);
    //     myLineChart.data.datasets[0].data = selected.map(i => performanceDataLine1.spark[i]);
    //     myLineChart.data.datasets[1].data = selected.map(i => performanceDataLine1.cg[i]);
    //     myLineChart.data.datasets[2].data = selected.map(i => performanceDataLine1.cc[i]);
    //     myLineChart.data.datasets[3].data = selected.map(i => performanceDataLine1.cbe[i]);
    //     myLineChart.data.datasets[4].data = selected.map(i => performanceDataLine1.seam[i]);
        
    //     myLineChart.update();
    // }


</script>

</body>
</html>