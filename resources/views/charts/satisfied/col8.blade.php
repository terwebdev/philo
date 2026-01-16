<div id="cCol8"></div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    // Load the Google Charts library
    google.charts.load('current', { packages: ['corechart'] });

    // Set a callback to run when the Google Visualization API is loaded
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ['Name', 'Score',{ role: 'annotation'},{ role: 'style'}],
            ['ภาพรวม', 74.16, '74.16%','#E51E28'],
            ['รายงานตรงต่อกรรมการผู้จัดการ', 83.14, '83.14%','#FF6D6D'],
            ['เทคโนโลยีสารสนเทศ', 73.95, '73.95%','#FF6D6D'],
            ['กลยุทธ์', 71.57, '71.57%','#FF6D6D'],
            ['การเงิน', 81.88, '81.88%','#FF6D6D'],
            ['บริหารความเสี่ยงและกำกับ', 74.83, '74.83%','#FF6D6D'],
            ['ปฏิบัติการ', 72.55, '72.55%','#FF6D6D'],
            ['รับประกัน	', 70.48, '70.48%','#FF6D6D'],
            ['วิสาหกิจขนาดใหญ่ 1', 80.29, '80.29%','#FF6D6D'],
            ['วิสาหกิจขนาดใหญ่ 2', 80.25, '80.25%','#FF6D6D'],
            ['วิสาหกิจขนาดกลางและขนาดย่อม', 69.10, '69.10%','#FF6D6D'],
           
        ]);

        // Define the chart options
        var options = {
            width:"100%",
            height:500,
            bar: {groupWidth: "40%"},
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
                minValue: 60,
                maxValue:90,
                ticks: [60, 70, 80,90],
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
            document.getElementById('cCol8')
        );

    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>