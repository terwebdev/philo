<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
<style>
        :root {
            --primary-green: #A8DF8E;
            --soft-green: #F6FBF4;
            --dark-green: #4F6F52;
            --muted-green: #CFE8A9;
        }

        .chart-card {
            width: 100%;
            max-width: 1000px;
            background: white;
            padding: clamp(15px, 5vw, 30px);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(79, 111, 82, 0.1);
        }

        .header-text {
            text-align: center;
            margin-bottom: 25px;
        }

        h2 { color: var(--dark-green); margin: 0 0 5px 0; font-size: 1.6rem; }
        p { color: #888; font-size: 0.95rem; margin: 0; }

        /* การตั้งค่า Responsive สำหรับ Container */
        .chart-container {
            position: relative;
            width: 100%;
            /* กำหนดความสูงให้เหมาะสมทั้งมือถือและคอมพิวเตอร์ */
            height: 500px; 
        }

        @media (max-width: 600px) {
            h2 { font-size: 1.3rem; }
            .chart-container { height: 350px; }
        }
    </style>
<div class="container text-center">
    <h2>Engagement Score Comparison (2024 vs 2025)</h2>
    <p>&nbsp;</p>
</div>

<div class="chart-container">
    <canvas id="engagementChart"></canvas>
</div>

<script>

    Chart.register(ChartDataLabels);

    const ctx = document.getElementById('engagementChart').getContext('2d');

    // ข้อมูลจำลองสำหรับ 10 สาขา (คะแนนเต็ม 5.0)
    const branches = ['ภาพรวม (n=21,714)','ฝสข.นบ (n=1,991)' , 'ฝสข.นล (n=2,270)', 'ฝสข.อบ (n=3,382)', 
        'ฝสข.อล (n=3,123)', 'ฝสข.กล (n=1,237)', 'ฝสข.ตอ (n=1,019)', 
        'ฝสข.ตต (n=1,043)', 'ฝสข.ตบ (n=922)', 'ฝสข.ตล (n=1,666)', 'สนญ. (n=5,061)'];
    const data2024 = [ 98.13, 98.35, 98.9, 97.37, 97.62, 97.11, 97.78, 97.08, 97.31, 97.63, 97.00 ];
    const data2025 = [98.13, 98.35, 97.9, 98.37, 98.62, 98.11, 97.78, 98.08, 98.31, 98.63, 97.59];

    // ข้อมูล Overall (Line Chart) - ทำเป็น Array ให้ยาวเท่ากับจำนวนสาขาเพื่อให้เส้นลากยาวผ่านทุกแท่ง
    const overall2024 = Array(14).fill(97.78);
    const overall2025 = Array(14).fill(98.13);

    const engagementChart = new Chart(ctx, {
        type: 'bar', // ประเภทหลักคือ bar
        data: {
            labels: branches,
            datasets: [
                // Line Chart: Overall 2025
                {
                    label: 'Overall 2025',
                    data: overall2025,
                    type: 'line',
                    borderColor: '#8EBC7A',
                    borderWidth: 3,
                    pointRadius: 0, // ไม่แสดงจุดเพื่อให้เห็นเป็นเส้นพาดผ่าน
                    fill: false,
                    borderDash: [5, 5], // เส้นประ
                    order: 1,
                    datalabels: { display: false }
                },
                // Line Chart: Overall 2024
                {
                    label: 'Overall 2024',
                    data: overall2024,
                    type: 'line',
                    borderColor: '#3498DB',
                    borderWidth: 3,
                    pointRadius: 0,
                    fill: false,
                    borderDash: [5, 5],
                    order: 2,
                    datalabels: { display: false }
                },
                // Bar Chart: 2025
                {
                    label: 'Engagement 2025',
                    data: data2025,
                    backgroundColor: '#A8DF8E',
                    borderColor: '#8EBC7A',
                    borderWidth: 1,
                    order: 3,
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#777',
                        font: { size: 10 }
                    }
                },
                // Bar Chart: 2024
                {
                    label: 'Engagement 2024',
                    data: data2024,
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderColor: '#3498DB',
                    borderWidth: 1,
                    order: 4,
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#4F6F52',
                        font: { weight: 'bold', size: 11 }
                    }
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: { top: 30 } // เพิ่มพื้นที่ด้านบนเพื่อให้ตัวเลขไม่หลุดขอบ
            },
            scales: {
                y: {
                    beginAtZero: false,
                    min: 95.0, // เริ่มที่ 3 เพื่อให้เห็นความต่างชัดเจนขึ้น
                    max: 99.0,
                    title: {
                        display: false,
                        text: 'Score (Max 100.0)'
                    },
                    ticks: { display: false },
                    grid: { display: false }
                },
                x: {
                    grid: { display: false }
                }
            },
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 12, family: 'Sarabun' }
                    }
                },
                datalabels: {
                    formatter: (value) => value.toFixed(2), // แสดงทศนิยม 2 ตำแหน่ง
                    clip: false // ยอมให้ตัวเลขแสดงนอกขอบเขตวาดรูปได้
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    titleColor: '#333',
                    bodyColor: '#666',
                    borderColor: '#A8DF8E',
                    borderWidth: 1
                }
            },
            
        }
    });
</script>
    