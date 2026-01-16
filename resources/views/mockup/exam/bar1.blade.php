<html>
  <head>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <script type="text/javascript">

    google.charts.load('current', {packages: ['corechart', 'bar']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = new google.visualization.DataTable();
        data.addColumn('string', 'ภูมิภาค');
        data.addColumn('number', 'เปอร์เซ็นต์');
        data.addColumn({ type: 'string', role: 'annotation' });
        data.addColumn({ type: 'string', role: 'style' });

        data.addRows([
        ['กรุงเทพมหานครและปริมณฑล (632)', 30.17, '30.17%', 'color: #E86C28'],
        ['ตะวันออกเฉียงเหนือ (570)', 27.21, '27.21%', 'color: #B0B0B0'],
        ['ใต้ (335)', 15.99, '15.99%', 'color: #B0B0B0'],
        ['เหนือ (321)', 15.32, '15.32%', 'color: #B0B0B0'],
        ['กลาง/ตะวันตก/ตะวันออก (230)', 11.31, '11.31%', 'color: #B0B0B0']
        ]);

        var options = {
        title: '',
        legend: { position: 'none' },
        chartArea: { left: 300, top: 0, width: '100%', height: '100%' },
        height: 450,
        hAxis: {
            minValue: 0,
            maxValue: 40,
            format: '##.##\'%\''
        },
        annotations: {
            alwaysOutside: false, // ให้อยู่ในแท่ง
            textStyle: {
            fontSize: 12,
            bold: true,
            color: '#000'
            }
        },
        bars: 'horizontal'
        };

        var chart = new google.visualization.BarChart(document.getElementById('ex_p1'));
        chart.draw(data, options);
    }

    $(window).resize(function(){
        draw();
    });

    </script>

    </head>
    <body>
        <div id="ex_p1"></div>
    </body>
</html>
