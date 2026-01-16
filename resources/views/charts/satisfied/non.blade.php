<div id="cNon"></div>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    // Load the Google Charts library
    google.charts.load('current', { packages: ['corechart'] });

    // Set a callback to run when the Google Visualization API is loaded
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var data = google.visualization.arrayToDataTable([
            ['Name', 'Score',{ role: 'annotation'},{ role: 'style'}],
            ['รวม', 100.00, '100.00%','#E51E28'],
            ['กระบวนการทำงาน ', 39.19, '39.19%','#E51E28'],
            ['การบริหารจัดการงาน และชีวิตส่วนตัว', 31.04, '31.04%','#E51E28'],
            ['การบริหารคุณภาพและปริมาณของบุคลากร', 28.50,'28.50%','#FF6D6D'],
            ['ค่าตอบแทน สวัสดิการ และสิทธิประโยชน์', 25.32,'25.32%','#FF6D6D'],
            ['โอกาสในการเติบโตก้าวหน้า', 21.50,'21.50%','#FF6D6D'],
            ['การให้ความร่วมมือและประสานงานในที่ทำงาน', 18.83,'18.83%','#FF6D6D'],
            ['ทรัพยากรในการทำงาน ', 18.07,'18.07%','#FF6D6D'],
            ['การประเมินผลงาน', 16.41,'16.41%','#FF6D6D'],
            ['การบริหารงานบุคคล', 14.12,'14.12%','#FF6D6D'],
            ['ไม่มีประเด็นที่ไม่พึงพอใจเลยในปีที่ผ่านมา', 12.47,'12.47%','#FF6D6D'],
            ['ผู้บริหารระดับสูงของธนาคาร ', 12.21,'12.21%','#FF6D6D'],
            ['ลักษณะงานที่ทำ', 12.09,'12.09%','#FF6D6D'],
            ['การสื่อสารภายในองค์กร', 11.45,'11.45%','#FF6D6D'],
            ['การแบ่งความรับผิดชอบและการให้อำนาจในการตัดสินใจ', 10.69,'10.69%','#FF6D6D'],
            ['ผู้บังคับบัญชาโดยตรง', 10.18,'10.18%','#FF6D6D'],
            ['อื่น ๆ', 7.89,'7.89%','#FF6D6D'],
            ['เพื่อนร่วมงาน ', 7.51,'7.51%','#FF6D6D'],
            ['การเรียนรู้และการพัฒนา', 5.09,'5.09%','#FF6D6D'],
            ['การยอมรับความแตกต่าง', 3.69,'3.69%','#FF6D6D'],
            ['สวัสดิภาพ ความปลอดภัย อาชีวอนามัย และสิ่งแวดล้อม ', 2.67,'2.67%','#FF6D6D'],
            ['การยกย่องชมเชย ', 2.54,'2.54%','#FF6D6D'],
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
            document.getElementById('cNon')
        );
    chart.draw(data, options);
    }

    window.onresize = function() {
        drawChart();
    };
    
</script>