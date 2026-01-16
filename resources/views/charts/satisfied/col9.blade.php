<div id="cCol9"></div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    // Load the Google Charts library
    google.charts.load('current', { packages: ['corechart'] });

    // Set a callback to run when the Google Visualization API is loaded
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ['Name', 'Score',{ role: 'annotation'},{ role: 'style'}],
            ['รวม', 74.16, '74.16%','#E51E28'],
            ['ฝ่ายกลุ่มอุตสาหกรรม 1', 75.00,'75.00%','#FF6D6D'],
            ['ฝ่ายกลุ่มอุตสาหกรรม 2', 88.13,'88.13%','#58d68d'],
            ['ฝ่ายกลุ่มอุตสาหกรรม 3', 74.09,'74.09%','#FF6D6D'],
            ['ฝ่ายกลุ่มอุตสาหกรรม 4', 88.24,'88.24%','#58d68d'],
            ['ฝ่ายการตลาดวิสาหกิจขนาดกลางและขนาดย่อม', 68.28,'68.28%','#FF6D6D'],
            ['ฝ่ายกิจการสาขา', 73.27,'73.27%','#FF6D6D'],
            ['ศูนย์ความเป็นเลิศด้านการค้า', 61.25,'61.25%','#FF6D6D'],
            ['ฝ่ายพันธมิตรและสำนักงานผู้แทน', 57.78,'57.78%','#FF6D6D'],
            ['ฝ่ายวิเคราะห์และปฏิบัติการรับประกัน', 73.85,'73.85%','#FF6D6D'],
            ['ฝ่ายส่งเสริมการรับประกันการส่งออกและการลงทุน', 69.12,'69.12%','#FF6D6D'],
            ['ฝ่ายกลยุทธ์องค์กร', 70.00,'70.00%','#FF6D6D'],
            ['ฝ่ายพัฒนากระบวนการและนวัตกรรม', 71.18,'71.18%','#FF6D6D'],
            ['ฝ่ายพัฒนาผลิตภัณฑ์', 85.00,'85.00%','#58d68d'],
            ['ฝ่ายวิจัยธุรกิจ', 66.15,'66.15%','#FF6D6D'],
            ['ฝ่ายกฎหมายและนิติกรรม', 71.28,'71.28%','#FF6D6D'],
            ['ฝ่ายธุรกิจธนาคาร', 73.16,'73.16%','#FF6D6D'],
            ['ฝ่ายบริหารหนี้', 72.80,'72.80%','#FF6D6D'],
            ['ฝ่ายวิเคราะห์สินเชื่อขนาดใหญ่', 69.09,'69.09%','#FF6D6D'],
            ['ฝ่ายวิเคราะห์สินเชื่อขนาดกลางและขนาดย่อม', 76.67,'76.67%','#FF6D6D'],
            ['ฝ่ายบริหารและพัฒนาเทคโนโลยีสารสนเทศ', 70.83,'70.83%','#FF6D6D'],
            ['ฝ่ายปฏิบัติการเทคโนโลยีสารสนเทศ', 79.44,'79.44%','#FF6D6D'],
            ['ฝ่ายธุรการ', 79.66,'79.66%','#FF6D6D'],
            ['ฝ่ายบริหารเงิน', 88.18,'88.18%','#58d68d'],
            ['ฝ่ายบัญชี', 77.78,'77.78%','#FF6D6D'],
            ['ฝ่ายกำกับการปฏิบัติงาน', 69.23,'69.23%','#FF6D6D'],
            ['ฝ่ายบริหารความเสี่ยง', 84.80,'84.80%','#FF6D6D'],
            ['สำนักกรรมการผู้จัดการ', 66.00,'66.00%','#FF6D6D'],
            ['ฝ่ายตรวจสอบ', 90.00,'90.00%','#58d68d'],
            ['ฝ่ายทรัพยากรบุคคล', 85.00,'85.00%','#58d68d'],
            ['ฝ่ายส่งเสริมภาพลักษณ์และสื่อสารองค์กร', 72.31,'72.31%','#FF6D6D'],
            ['รายงานตรงต่อกรรมการผู้จัดการ', 68.57,'68.57%','#FF6D6D'],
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
                    fontSize: 16,
                    fontWeight: 'bold'
                }
            },
            backgroundColor: 'transparent',
            seriesType: 'bars',
            chartArea:{left:500,right:100,top:0,bottom:0,width:"100%",height:"100%"},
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
            document.getElementById('cCol9')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>