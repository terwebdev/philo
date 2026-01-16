
{{-- 
    <div class="filter-card">
        <strong>ตัวกรองสาขา (ควบคุมทุกกราฟ):</strong>
        <div style="margin-top: 10px;">
            <button onclick="toggleAll(true)">เลือกทั้งหมด</button>
            <button onclick="toggleAll(false)">ล้างทั้งหมด</button>
        </div>
        <div id="checkboxContainer" class="checkbox-grid"></div>
    </div> --}}

<div class="container text-center">
    <h2 class="topic">ความผูกพันของบุคลากรเปรียบเทียบย้อนหลัง 2 ปี</h2>
    <p>&nbsp;</p>
</div>

<div class="chart-container">
    <canvas id="engagementChart"></canvas>
</div>


<script>

    Chart.register(ChartDataLabels);

    const ctx = document.getElementById('engagementChart').getContext('2d');

    // ข้อมูลจำลองสำหรับ 10 สาขา (คะแนนเต็ม 5.0)
    const branches = [
        'ภาพรวม (n=21,714)',
        'ฝสข.นบ (n=1,991)' , 
        'ฝสข.นล (n=2,270)', 
        'ฝสข.อบ (n=3,382)', 
        'ฝสข.อล (n=3,123)', 
        'ฝสข.กล (n=1,237)', 
        'ฝสข.ตอ (n=1,019)', 
        'ฝสข.ตต (n=1,043)', 
        'ฝสข.ตบ (n=922)', 
        'ฝสข.ตล (n=1,666)', 
        'สนญ. (n=5,061)'];
    const data2024 = [96.00, 96.00, 96.00, 96.00, 96.00, 97.00, 95.00, 97.00, 97.00, 97.00, 91.00 ];
    const data2025 = [98.13, 98.35, 97.90, 98.37, 98.62, 98.11, 97.78, 98.08, 98.31, 98.63, 97.59];

    // ข้อมูล Overall (Line Chart) - ทำเป็น Array ให้ยาวเท่ากับจำนวนสาขาเพื่อให้เส้นลากยาวผ่านทุกแท่ง
    const overall2024 = Array(14).fill(96.00);
    const overall2025 = Array(14).fill(98.13);

    const engagementChart = new Chart(ctx, {
        type: 'bar', // ประเภทหลักคือ bar
        data: {
            labels: branches,
            datasets: [
                // Line Chart: Overall 2025
                {
                    label: 'ภาพรวม 2568',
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
                    label: 'ภาพรวม 2567',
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
                    label: 'ความผูกพัน 2568',
                    data: data2025,
                    backgroundColor: '#A8DF8E',
                    borderColor: '#8EBC7A',
                    borderWidth: 1,
                    order: 3,
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: '#000000',
                        font: { size: 11 }
                    }
                },
                // Bar Chart: 2024
                {
                    label: 'ความผูกพัน 2567',
                    data: data2024,
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderColor: '#3498DB',
                    borderWidth: 1,
                    order: 4,
                    datalabels: {
                        anchor: 'end',
                        align: 'top',
                        color: 'rgba(52, 152, 219, 0.9)',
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
            
        }
    });
</script>
    