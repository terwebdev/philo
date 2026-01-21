<div class="container text-center">
    <h2>
        การยอมรับ
    </h2>
    <p>
        สำหรับในปีนี้การตรวจวัดความไม่พึงพอใจ อาศัยแนวคิดทั้งจากการสอบถามความไม่พึงพอใจโดยตรง ผนวกกับความผิดหวังในช่องทาง
    </p>
</div>

<div class="chart-container">
    <canvas id="performanceLineChart2"></canvas>
</div>



<script>
    Chart.register(ChartDataLabels);

    const branchLabelsLine2 = [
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

    const performanceDataLine2 = {
        spark: [97.04, 96.66, 96.53, 97.40, 97.65, 97.32, 97.19, 97.19, 97.45, 97.56],
        cc:    [96.84, 96.48, 96.45, 97.16, 97.35, 97.12, 96.98, 97.08, 97.30, 97.37],
        cg:    [96.78, 96.49, 96.28, 97.10, 97.35, 97.09, 97.09, 97.06, 97.12, 97.32],
        cbe:   [96.68, 96.41, 96.22, 97.00, 97.20, 97.19, 96.95, 96.76, 97.08, 97.24],
        seam:  [97.30, 97.14, 96.85, 97.59, 97.72, 97.54, 97.47, 97.49, 97.62, 97.76]
    };

    const ctxLine2 = document.getElementById('performanceLineChart2').getContext('2d');
    
    let myLineChart2 = new Chart(ctxLine2, {
        type: 'line', // เปลี่ยนเป็น line chart
        data: {
            labels: branchLabelsLine2,
            datasets: [
                { label: 'SPARK', data: [...performanceDataLine2.spark], borderColor: '#43A047', backgroundColor: '#43A047', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'circle' },
                { label: 'Corporate Governance: CG', data: [...performanceDataLine2.cg], borderColor: '#9CCC65', backgroundColor: '#9CCC65', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'rect' },
                { label: 'Core Competency: CC', data: [...performanceDataLine2.cc], borderColor: '#D4E157', backgroundColor: '#D4E157', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'triangle' },
                { label: 'Core Business Enablers: CBE', data: [...performanceDataLine2.cbe], borderColor: '#00897B', backgroundColor: '#00897B', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'dash' },
                { label: 'SE-AM / มาตรฐานจริยธรรม', data: [...performanceDataLine2.seam], borderColor: '#26C6DA', backgroundColor: '#26C6DA', fill: false, pointRadius: 5, pointHoverRadius: 8, pointStyle: 'star' }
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
    // branchLabelsLine2.forEach((label, i) => {
    //     const div = document.createElement('div');
    //     div.className = 'checkbox-item';
    //     div.innerHTML = `<input type="checkbox" class="b-check" value="${i}" checked onchange="updateLineChart()"> <label>${label}</label>`;
    //     container.appendChild(div);
    // });

    // function updateLineChart() {
    //     const selected = Array.from(document.querySelectorAll('.b-check'))
    //         .filter(c => c.checked)
    //         .map(c => parseInt(c.value));

    //     myLineChart2.data.labels = selected.map(i => branchLabelsLine2[i]);
    //     myLineChart2.data.datasets[0].data = selected.map(i => performanceDataLine2.spark[i]);
    //     myLineChart2.data.datasets[1].data = selected.map(i => performanceDataLine2.cg[i]);
    //     myLineChart2.data.datasets[2].data = selected.map(i => performanceDataLine2.cc[i]);
    //     myLineChart2.data.datasets[3].data = selected.map(i => performanceDataLine2.cbe[i]);
    //     myLineChart2.data.datasets[4].data = selected.map(i => performanceDataLine2.seam[i]);
        
    //     myLineChart2.update();
    // }

    
</script>

</body>
</html>