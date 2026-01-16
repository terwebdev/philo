<div id="eCol6"></div>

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
            ['รายงานตรงต่อกรรมการผู้จัดการ', 86.58, '86.58%','#4a76a0'],
            ['เทคโนโลยีสารสนเทศ', 78.04, '78.04%','#4a76a0'],
            ['กลยุทธ์', 79.96, '79.96%','#4a76a0'],
            ['การเงิน', 88.50, '88.50%','#4a76a0'],
            ['บริหารความเสี่ยงและกำกับ', 81.30, '81.30%','#4a76a0'],
            ['ปฏิบัติการ', 80.26, '80.26%','#4a76a0'],
            ['รับประกัน', 77.66, '77.66%','#4a76a0'],
            ['วิสาหกิจขนาดใหญ่ 1', 84.95, '84.95%','#4a76a0'],
            ['วิสาหกิจขนาดใหญ่ 2', 83.14, '83.14%','#4a76a0'],
            ['วิสาหกิจขนาดกลางและขนาดย่อม', 74.46, '74.46%','#4a76a0'],
            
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
                maxValue:100,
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
            document.getElementById('eCol6')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>