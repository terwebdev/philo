<div id="cCol6"></div>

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
            ['อยู่ระหว่างทดลองการปฏิบัติงาน', 78.85, '78.85%','#FF6D6D'],
            ['อายุงานน้อยกว่า 1 ปี', 73.26, '73.26%','#FF6D6D'],
            ['ตั้งแต่ 1 ปี แต่ไม่เกิน 2 ปี', 76.79, '76.79%','#FF6D6D'],
            ['มากกว่า 2 ปี แต่ไม่เกิน 5 ปี', 76.03, '76.03%','#FF6D6D'],
            ['มากกว่า 5 ปี แต่ไม่เกิน 10 ปี', 73.48, '73.48%','#FF6D6D'],
            ['มากกว่า 10 ปี แต่ไม่เกิน 15 ปี', 67.00, '67.00%','#FF6D6D'],
            ['มากกว่า 15 ปี แต่ไม่เกิน 20 ปี', 73.90, '73.90%','#FF6D6D'],
            ['มากกว่า 20 ปีขึ้นไป', 72.06, '72.06%','#FF6D6D'],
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
                maxValue:85,
                ticks: [60, 70, 80,85],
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
            document.getElementById('cCol6')
        );

    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>