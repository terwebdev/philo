<div id="cCol1"></div>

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
            ['ชื่อเสียงองค์กร', 82.44,'82.44%','#FF6D6D'],
            ['ความมั่นคงในการทำงาน', 83.58,'83.58%','#FF6D6D'],
            ['วิสัยทัศน์และค่านิยม', 80.28,'80.28%','#FF6D6D'],
            ['การสื่อสารขององค์กร', 83.71,'83.71%','#FF6D6D'],
            ['สวัสดิภาพ ความปลอดภัย อาชีวอนามัย และสิ่งแวดล้อม', 87.87,'87.87%','#FF6D6D'],
            ['ทรัพยากรในการทำงาน', 77.40,'77.40%','#FF6D6D'],
            ['กระบวนการทำงาน', 73.60,'73.60%','#FF6D6D'],
            ['การบริหารคุณภาพและปริมาณของบุคลากร', 73.06,'73.06%','#FF6D6D'],
            ['ผู้บริหารระดับสูงของธนาคาร', 85.63,'85.63%','#FF6D6D'],
            ['ผู้บังคับบัญชาโดยตรง', 81.44,'81.44%','#FF6D6D'],
            ['เพื่อนร่วมงาน', 85.39,'85.39%','#FF6D6D'],
            ['การแบ่งความรับผิดชอบและการให้อำนาจในการตัดสินใจ', 81.76,'81.76%','#FF6D6D'],
            ['ลักษณะงานที่ทำ', 81.19,'81.19%','#FF6D6D'],
            ['การประเมินผลงาน', 76.47,'76.47%','#FF6D6D'],
            ['ค่าตอบแทน สวัสดิการ และสิทธิประโยชน์', 75.81,'75.81%','#FF6D6D'],
            ['การยกย่องชมเชย', 77.11,'77.11%','#FF6D6D'],
            ['การให้ความร่วมมือและประสานงานในที่ทำงาน', 76.54,'76.54%','#FF6D6D'],
            ['การยอมรับความแตกต่าง', 81.07,'81.07%','#FF6D6D'],
            ['การบริหารจัดการงาน และชีวิตส่วนตัว', 73.39,'73.39%','#FF6D6D'],
            ['การเรียนรู้และการพัฒนา', 76.36,'76.36%','#FF6D6D'],
            ['โอกาสในการเติบโตก้าวหน้า', 71.19,'71.19%','#FF6D6D'],
            
            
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
                }
                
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
            chartArea:{left:500,right:100,top:0,bottom:0,width:"100%",height:"100%"},
            annotations: {
                textStyle: {
                    fontSize: 14,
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
            document.getElementById('cCol1')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>