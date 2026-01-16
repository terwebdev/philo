<div id="eCol4"></div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    // Load the Google Charts library
    google.charts.load('current', { packages: ['corechart'] });

    // Set a callback to run when the Google Visualization API is loaded
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ['Name', 'Score',{ role: 'annotation'},{ role: 'style'}],
            ['ภาพรวม', 80.30, '80.30%','#0a5cbb'],
            ['อยู่ระหว่างทดลองการปฏิบัติงาน', 83.38, '83.38%','#4a76a0'],
            ['อายุงานน้อยกว่า 1 ปี', 78.55, '78.55%','#4a76a0'],
            ['ตั้งแต่ 1 ปี แต่ไม่เกิน 2 ปี', 81.41, '81.41%','#4a76a0'],
            ['มากกว่า 2 ปี แต่ไม่เกิน 5 ปี', 79.81, '79.81%','#4a76a0'],
            ['มากกว่า 5 ปี แต่ไม่เกิน 10 ปี', 80.62, '80.62%','#4a76a0'],
            ['มากกว่า 10 ปี แต่ไม่เกิน 15 ปี', 77.71, '77.71%','#4a76a0'],
            ['มากกว่า 15 ปี แต่ไม่เกิน 20 ปี', 82.05, '82.05%','#4a76a0'],
            ['มากกว่า 20 ปีขึ้นไป', 78.38, '78.38%','#4a76a0'],
        ]);

        // Define the chart options
        var options = {
            width:"100%",
            height:500,
            bar: {groupWidth: "35%"},
            legend: { 
                position: 'none'
            },
            annotations: {
                textStyle: {
                    fontSize: 18,
                },
                alwaysOutside: true
            },
            hAxis: { 
                textStyle: {
                    fontName: 'Noto Serif Thai',
                    fontSize: 14,
                    fontWeight: 'bold'
                }
            },
            vAxis: {
                minValue: 70,
                maxValue:90,
                ticks: [70, 75, 80, 85,90],
                textPosition: 'none',
                textStyle: {
                    fontName: 'Noto Serif Thai',
                    fontSize: 14,
                    fontWeight: 'bold'
                }
            },
            seriesType: 'bars',
        };

        // Create and draw the chart
        var chart = new google.visualization.ComboChart(
            document.getElementById('eCol4')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>