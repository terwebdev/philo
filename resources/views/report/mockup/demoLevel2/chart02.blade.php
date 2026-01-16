<div class="container text-center">
    <h2 class="topic">ความพึงพอใจของบุคลากร</h2>
    {{-- <p>by Employee Experience Journey</p> --}}
</div>


<div class="chart-container">
    <canvas id="satisfactionChart"></canvas>
</div>

<script>

    // ลงทะเบียน Plugin
    Chart.register(ChartDataLabels);

    const satisfactionChart = document.getElementById('satisfactionChart').getContext('2d');

    const labels = ['ภาพรวม (n=21,714)','ฝสข.นบ (n=1,991)' , 'ฝสข.นล (n=2,270)', 'ฝสข.อบ (n=3,382)', 
    'ฝสข.อล (n=3,123)', 'ฝสข.กล (n=1,237)', 'ฝสข.ตอ (n=1,019)', 
    'ฝสข.ตต (n=1,043)', 'ฝสข.ตบ (n=922)', 'ฝสข.ตล (n=1,666)', 'สนญ. (n=5,061)'];
    
    // ข้อมูลสมมติ (Max 5.0)
    // const barData2024 = [95.13, 95.35, 95.90, 95.37, 95.62, 95.11, 95.78, 95.08, 96.31, 96.63, 95.00];
    const barData2025 = [95.62, 95.28, 95.25, 95.86, 96.49, 95.74, 95.33, 95.58, 96.08, 96.72, 94.80];

    new Chart(satisfactionChart, {
        data: {
            labels: labels,
            datasets: [
               
                // {
                //     label: 'Overall 2024',
                //     data: Array(12).fill(95.00),
                //     type: 'line',
                //     borderColor: '#818FB4', // สีเทาฟ้าหม่นเพื่อให้ดูซอฟต์
                //     borderWidth: 2,
                //     borderDash: [5, 5],
                //     pointRadius: 0,
                //     fill: false,
                //     order: 1,
                //     datalabels: { display: false }
                // },
               
                {
                    label: 'ภาพรวม 2568',
                    data: Array(12).fill(95.62),
                    type: 'line',
                    borderColor: '#4F6F52', // สีเขียวเข้มเพื่อเป็นจุดสังเกต
                    borderWidth: 2,
                    borderDash: [5, 5],
                    pointRadius: 0,
                    fill: false,
                    order: 1,
                    datalabels: { display: false }
                },
              
                // {
                //     label: 'Satisfaction 2024',
                //     data: barData2024,
                //     type: 'bar',
                //     backgroundColor: '#E3F2C1', // เขียวอ่อนพาสเทล
                //     borderRadius: 8,
                //     order: 4,
                //     datalabels: {
                //         anchor: 'end',
                //         align: 'top',
                //         color: '#777',
                //         font: { size: 10 }
                //     }
                // },
            
                {
                    label: 'ความพึงพอใ 2568',
                    data: barData2025,
                    type: 'bar',
                    backgroundColor: '#A8DF8E', // เขียวสดที่คุณเลือก
                    borderRadius: 8,
                    order: 2,
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#000000',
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
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 14 },
                        color: '#000',
                        // font: { size: 12, family: 'Sarabun' }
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
            scales: {
                y: {
                    beginAtZero: false,
                    min: 90.0, // เริ่มที่ 3 เพื่อให้เห็นความต่างชัดเจนขึ้น
                    max: 99.0,
                    title: {
                        display: false,
                        text: 'Score (Max 100.0)'
                    },
                    ticks: { display: false },
                    grid: { display: false }
                },
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#000000'
                    }
                }
            },
        }
    });
</script>