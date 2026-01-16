<div id="chart_div_bar2"></div>
 
<script type="text/javascript">
    google.charts.load('current', {packages: ['corechart']});
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {
        var data = google.visualization.arrayToDataTable([
            ['ช่วงอายุ', 'เปอร์เซ็นต์', { role: 'style' }, { role: 'annotation' }],
            ['15-24 ปี (299)', 14.27, '#9e9e9e', '14.27%'],
            ['25-34 ปี (383)', 18.28, '#9e9e9e', '18.28%'],
            ['35-44 ปี (378)', 18.04, '#9e9e9e', '18.04%'],
            ['45-54 ปี (390)', 18.62, '#E86C28', '18.62%'], // แท่งส้ม
            ['55-64 ปี (329)', 15.70, '#9e9e9e', '15.70%'],
            ['65 ปีขึ้นไป (316)', 15.08, '#9e9e9e', '15.08%']
        ]);

        var options = {
            title: '',
            titleTextStyle: { fontSize: 14, bold: true },
            chartArea: { left: 300, top: 30, width: '100%', height: '100%' },
            height: 400,
            legend: { position: 'none' },
            bar: { groupWidth: '60%' },
            hAxis: {
                minValue: 0,
                maxValue: 40,
                format: '##.##\'%\'',
                textStyle: { fontSize: 16 }
            },
            vAxis: {
                textStyle: { fontSize: 16 }
            },
            annotations: {
                alwaysOutside: true,
                textStyle: { fontSize: 16, color: '#000' }
            }
        };

        var chart = new google.visualization.BarChart(document.getElementById('chart_div_bar2'));
        chart.draw(data, options);
    }

    window.addEventListener('resize', drawChart);

</script>