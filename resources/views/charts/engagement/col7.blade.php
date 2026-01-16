<div id="eCol7"></div>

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
            ['ฝ่ายกลุ่มอุตสาหกรรม 1', 79.75,'79.75%','#4a76a0'],
            ['ฝ่ายกลุ่มอุตสาหกรรม 2', 91.04,'91.04%','#58d68d'],
            ['ฝ่ายกลุ่มอุตสาหกรรม 3', 77.27,'77.27%','#4a76a0'],
            ['ฝ่ายกลุ่มอุตสาหกรรม 4', 90.92,'90.92%','#58d68d'],
            ['ฝ่ายการตลาดวิสาหกิจขนาดกลางและขนาดย่อม', 70.55,'70.55%','#e74c3c'],
            ['ฝ่ายกิจการสาขา', 81.11,'81.11%','#4a76a0'],
            ['ศูนย์ความเป็นเลิศด้านการค้า', 74.10,'74.10%','#e74c3c'],
            ['ฝ่ายพันธมิตรและสำนักงานผู้แทน', 77.16,'77.16%','#4a76a0'],
            ['ฝ่ายวิเคราะห์และปฏิบัติการรับประกัน', 79.77,'79.77%','#4a76a0'],
            ['ฝ่ายส่งเสริมการรับประกันการส่งออกและการลงทุน', 74.71,'74.71%','#4a76a0'],
            ['ฝ่ายกลยุทธ์องค์กร', 78.89,'78.89%','#4a76a0'],
            ['ฝ่ายพัฒนากระบวนการและนวัตกรรม', 82.29,'82.29%','#4a76a0'],
            ['ฝ่ายพัฒนาผลิตภัณฑ์', 90.28,'90.28%','#58d68d'],
            ['ฝ่ายวิจัยธุรกิจ', 72.14,'72.14%','#e74c3c'],
            ['ฝ่ายกฎหมายและนิติกรรม', 77.44,'77.44%','#4a76a0'],
            ['ฝ่ายธุรกิจธนาคาร', 81.04,'81.04%','#4a76a0'],
            ['ฝ่ายบริหารหนี้', 81.07,'81.07%','#4a76a0'],
            ['ฝ่ายวิเคราะห์สินเชื่อขนาดใหญ่', 75.71,'75.71%','#4a76a0'],
            ['ฝ่ายวิเคราะห์สินเชื่อขนาดกลางและขนาดย่อม', 88.98,'88.98%','#4a76a0'],
            ['ฝ่ายบริหารและพัฒนาเทคโนโลยีสารสนเทศ', 75.42,'75.42%','#e74c3c'],
            ['ฝ่ายปฏิบัติการเทคโนโลยีสารสนเทศ', 80.93,'80.93%','#4a76a0'],
            ['ฝ่ายธุรการ', 88.08,'88.08%','#4a76a0'],
            ['ฝ่ายบริหารเงิน', 91.46,'91.46%','#58d68d'],
            ['ฝ่ายบัญชี', 85.56,'85.56%','#4a76a0'],
            ['ฝ่ายกำกับการปฏิบัติงาน', 78.12,'78.12%','#4a76a0'],
            ['ฝ่ายบริหารความเสี่ยง', 87.16,'87.16%','#4a76a0'],
            ['สำนักกรรมการผู้จัดการ', 76.06,'76.06%','#4a76a0'],
            ['ฝ่ายตรวจสอบ', 94.44,'94.44%','#58d68d'],
            ['ฝ่ายทรัพยากรบุคคล', 87.55,'87.55%','#4a76a0'],
            ['ฝ่ายส่งเสริมภาพลักษณ์และสื่อสารองค์กร', 76.32,'76.32%','#4a76a0'],
            ['รายงานตรงต่อกรรมการผู้จัดการ', 83.17,'83.17%','#4a76a0'],
            
        ]);
        

        // Define the chart options
        var options = {
            height: 700,
            width:"100%",
            bar: {groupWidth: "35%"},
            legend: { 
                position: 'none'
            },
            hAxis: { 
                textStyle: {
                    fontName: 'Noto Serif Thai',
                    fontSize: 14,
                    fontWeight: 'bold'
                },
                gridlines: {
                    color: 'transparent'
                },
                
            },
            vAxis: {
                gridlines: {
                    color: 'transparent'
                },
                minValue: 10, 
                maxValue: 100,
                ticks: [10, 15, 20],
                textStyle: {
                    fontName: 'Noto Serif Thai',
                    fontSize: 14,
                    fontWeight: 'bold'
                }
            },
            backgroundColor: 'transparent',
            seriesType: 'bars',
            chartArea:{left:600,right:100,top:0,bottom:0,width:"100%",height:"100%"},
            annotations: {
                textStyle: {
                    fontSize: 17,
                },
                alwaysOutside: true
            },
            isStacked: true,
            // series: {
            //     0:{color:'#ee3224'},
            //     1:{color:'#f5f1f1'}
            // }
            animation: {
                startup: true,
                duration: 3000,
                easing: 'out',
            },
            
        };

        // Create and draw the chart
        var chart = new google.visualization.BarChart(
            document.getElementById('eCol7')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>