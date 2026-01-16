<div id="cCol2"></div>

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
            ['การดึงดูดบุคลากร', 72.85, '72.85%','#FF6D6D'],
            ['การสรรหา คัดเลือก', 72.00, '72.00%','#FF6D6D'],
            ['การสร้างความมั่นใจในการร่วมงาน', 75.31, '75.31%','#FF6D6D'],
            ['การสร้างความผูกพัน', 74.21, '74.21%','#FF6D6D'],
            ['การประเมินการทำงาน', 73.46, '73.46%','#FF6D6D'],
            ['การพัฒนาบุคลากร', 75.24, '75.24%','#FF6D6D'],
            ['การออกจากงาน', 67.76, '67.76%','#FF6D6D'],
     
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
                maxValue:80,
                ticks: [60, 70, 80],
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
            document.getElementById('cCol2')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>