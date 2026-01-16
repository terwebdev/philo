<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">

<style>
  :root {
        --primary-green: #A8DF8E;
        --dark-green: #4F6F52;
        --bg-color: #f0f2f0;
    }
    body { font-family: 'Sarabun', sans-serif; background-color: var(--bg-color); padding: 20px; margin: 0; }
    /* .dashboard { max-width: 1100px; margin: 0 auto; } */
    
    /* Filter Styles */
    .filter-card { 
        background: white; padding: 20px; border-radius: 15px; 
        margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .checkbox-grid { 
        display: grid; grid-template-columns: repeat(auto-fill, minmax(110px, 1fr)); 
        gap: 10px; margin-top: 15px; 
    }
    .checkbox-item { display: flex; align-items: center; font-size: 0.85rem; cursor: pointer; }
    .checkbox-item input { margin-right: 6px; accent-color: var(--dark-green); }
    
    /* Grid Layout for Charts */
    .charts-grid { 
        display: grid; grid-template-columns: 1fr 1fr; gap: 20px; 
    }
    .chart-card { 
        background: white; padding: 20px; border-radius: 15px; 
        box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
    }
    .chart-container { position: relative; height: 350px; width: 100%; }
    
    h2 { color: var(--dark-green); margin-top: 0; font-size: 1.2rem; text-align: center; }
    button { 
        padding: 5px 15px; border: 1px solid #ddd; border-radius: 5px; 
        cursor: pointer; background: white; font-size: 0.8rem;
    }
    button:hover { background: var(--primary-green); }

    @media (max-width: 600px) {
        h2 { font-size: 1.3rem; }
        .chart-container { height: 350px; }
    }
</style>

<div class="dashboard">

    @if( Auth::check() && Auth::user()->level_id > 2 )

        <div class="filter-card">
            <strong>ตัวกรองสาขา (ควบคุมทุกกราฟ):</strong>
            <div style="margin-top: 10px;">
                <button onclick="toggleAll(true)">เลือกทั้งหมด</button>
                <button onclick="toggleAll(false)">ล้างทั้งหมด</button>
            </div>
            <div id="checkboxContainer" class="checkbox-grid"></div>
        </div>
        
    @endif

    <div class="charts-grid">
        
        <div class="chart-card">
            <h2>Engagement Score</h2>
            <div class="chart-container">
                <canvas id="engagementChart"></canvas>
            </div>
        </div>
        <div class="chart-card">
            <h2>Satisfaction Score <small>by Employee Experience Journey</small></h2>
            <div class="chart-container">
                <canvas id="satisfactionChart"></canvas>
            </div>
        </div>
    </div>

</div>

<script>

    Chart.register(ChartDataLabels);

    // 1. เตรียมข้อมูลชุดใหญ่
    const labels = ['สาขา 1', 'สาขา 2', 'สาขา 3', 'สาขา 4', 'สาขา 5', 'สาขา 6', 'สาขา 7', 'สาขา 8', 'สาขา 9', 'สาขา 10'];
        
    const satisfactionData = {
        overall24: 4.50, overall25: 4.35,
        v2024: [4.2, 4.4, 4.6, 4.3, 4.5, 4.7, 4.4, 4.6, 4.8, 4.5, 4.5],
        v2025: [4.0, 4.2, 4.5, 4.1, 4.3, 4.4, 4.2, 4.3, 4.6, 4.4, 4.5]
    };

    const engagementData = {
        overall24: 4.30, overall25: 4.38,
        v2024: [4.1, 3.8, 4.5, 4.2, 3.9, 4.6, 4.0, 4.3, 3.7, 4.4, 4.5],
        v2025: [4.3, 4.0, 4.6, 4.4, 4.1, 4.7, 4.2, 4.5, 4.0, 4.5, 4.5]
    };

    // เก็บ Instance ของกราฟไว้ใน Array เพื่อให้วนลูปอัปเดตได้ง่าย
    let allCharts = [];

    function createChart(canvasId, title, dataSet) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: `Avg ${title} 25`, data: Array(10).fill(dataSet.overall25), type: 'line', borderColor: '#4F6F52', borderDash: [5,5], pointRadius: 0, datalabels: {display: false} },
                    { label: `Avg ${title} 24`, data: Array(10).fill(dataSet.overall24), type: 'line', borderColor: '#A4BC92', borderDash: [5,5], pointRadius: 0, datalabels: {display: false} },
                    { label: '2025', data: [...dataSet.v2025], backgroundColor: '#A8DF8E', borderRadius: 5 },
                    { label: '2024', data: [...dataSet.v2024], backgroundColor: '#E3F2C1', borderRadius: 5 }
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { 
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: {size: 10} } },
                    datalabels: { anchor: 'end', align: 'top', formatter: v => v.toFixed(2), font: {size: 9} }
                },
                scales: { y: { min: 3.0, max: 5.0 }, x: { grid: {display: false} } }
            }
        });
        
        // เก็บข้อมูลดิบไว้ใน Object ของ Chart เพื่อใช้กรองภายหลัง
        chart.rawValues = dataSet;
        return chart;
    }

    // สร้างกราฟทั้งหมด
    allCharts.push(createChart('satisfactionChart', 'Sat', satisfactionData));
    allCharts.push(createChart('engagementChart', 'Eng', engagementData));

    // สร้าง Checkboxes
    const container = document.getElementById('checkboxContainer');
    labels.forEach((label, index) => {
        const div = document.createElement('div');
        div.className = 'checkbox-item';
        div.innerHTML = `<label><input type="checkbox" class="branch-check" value="${index}" checked onchange="updateAllCharts()"> ${label}</label>`;
        container.appendChild(div);
    });

    // ฟังก์ชันอัปเดต "ทุกกราฟ"
    function updateAllCharts() {
        const checkboxes = document.querySelectorAll('.branch-check');
        const selectedIndices = Array.from(checkboxes).filter(cb => cb.checked).map(cb => parseInt(cb.value));

        allCharts.forEach(chart => {
            const filteredLabels = selectedIndices.map(i => labels[i]);
            const filtered2025 = selectedIndices.map(i => chart.rawValues.v2025[i]);
            const filtered2024 = selectedIndices.map(i => chart.rawValues.v2024[i]);

            chart.data.labels = filteredLabels;
            chart.data.datasets[2].data = filtered2025;
            chart.data.datasets[3].data = filtered2024;
            chart.data.datasets[0].data = Array(selectedIndices.length).fill(chart.rawValues.overall25);
            chart.data.datasets[1].data = Array(selectedIndices.length).fill(chart.rawValues.overall24);
            
            chart.update();
        });
    }

    function toggleAll(checked) {
        document.querySelectorAll('.branch-check').forEach(cb => cb.checked = checked);
        updateAllCharts();
    }
</script>