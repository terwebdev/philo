<script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
   
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawVisualization);

    function drawVisualization() {

       var data = google.visualization.arrayToDataTable([
            
            ['Name','Percent',{ role: 'annotation'},{ role: 'style' }],
            ['รวม',100,'100 %',"#FFC000"],
            ['ค่าตอบแทนและสวัสดิการที่เหมาะสม และดึงดูดใจ',64.63,'64.63 %',"#FFC000"],
            ['การบริหารจัดการงานและชีวิตส่วนตัวได้อย่างดี (Work-life integration)',47.96,'47.96 %',"#FFC000"],
            ['ธสน. มีโครงสร้าง ขั้นตอน และระบบการทำงานที่กระชับ รวดเร็ว',40.84,'40.84 %',"#FFC000"],
            ['ธสน. มีการจัดสรรกำลังคนในการทำงานที่เหมาะสม เพื่อลดภาระงานที่มากเกินไปของ',39.44,'39.44 %',"#FFC000"],
            ['บรรยากาศและสภาพแวดล้อมในการทำงานที่ดี',36.90,'36.90 %',"#FFC000"],
            ['เทคโนโลยี เครื่องมือ และอุปกรณ์ต่าง ๆ ที่ช่วยสนับสนุนการทำงานของคุณให้รวดเร็ว',30.66,'30.66 %',"#FFC000"],
            ['ความมั่นคงในการทำงาน',27.74,'27.74 %',"#FFC000"],
            ['การทำงานที่มีการประสานงานร่วมกันและมีการช่วยเหลือซึ่งกันและกัน',27.48,'27.48 %',"#FFC000"],
            ['หัวหน้างานที่เข้าใจและสนับสนุนการทำงานของคุณ',26.72,'26.72 %',"#FFC000"],
            ['การเติบโตและก้าวหน้าในการทำงานที่ ธสน.',25.83,'25.83 %',"#FFC000"],
            ['ทำงานโดยมุ่งเน้นผลลัพธ์และให้ความสำคัญกับคุณภาพของงานเป็นสำคัญ',18.45,'18.45 %',"#FFC000"],
            ['การสื่อสารที่ชัดเจน และทันท่วงที จากผู้บริหารระดับสูงและหัวหน้างาน',15.27,'15.27 %',"#FFC000"],
            ['ผลการประเมินที่สะท้อนผลการปฏิบัติงานที่แท้จริงของคุณ',15.14,'15.14 %',"#FFC000"],
            ['ผู้บริหารระดับสูงที่สร้างความเชื่อมั่น และเป็นแบบอย่างที่ดีขององค์กร',12.34,'12.34 %',"#FFC000"],
            ['รายละเอียดในการทำงาน และใส่ใจกับองค์ความรู้ในการปฏิบัติงาน',9.03,'9.03 %',"#FFC000"],
            ['ความแตกต่างหลากหลายและเคารพต่อลูกค้า ผู้มีส่วนได้ส่วนเสีย และเพื่อนร่วมงาน',7.12,'7.12 %',"#FFC000"],
            ['ธสน. มีภาพลักษณ์ที่ดี เพื่อสร้างความภูมิใจในฐานะเป็นบุคลากรของ ธสน.',7.00,'7.00 %',"#FFC000"],
            ['การแนะนำในการทำงาน โดย ธสน. ต้องจัดให้มี Coach แบบมืออาชีพ',4.83,'4.83 %',"#FFC000"],
            ['งานที่รับผิดชอบและส่งผลลัพธ์เชิงบวกต่อเศรษฐกิจ ชุมชน สังคม และประเทศชาติ',4.20,'4.20 %',"#FFC000"],
            ['โอกาสในการแสดงความสามารถ หรือผลงานของคุณ',4.07,'4.07 %',"#FFC000"],
            ['การยอมรับหรือการชื่นชม หากสามารถทำงานได้ดี',3.94,'3.94 %',"#FFC000"],
            ['ทดลองแนวคิดใหม่ ๆ และไม่ปล่อยโอกาสในการสร้างสรรค์ให้หลุดมือไป',3.94,'3.94 %',"#FFC000"],
            ['อำนาจในการตัดสินใจ ในการทำงานเพิ่มมากขึ้น',2.54,'2.54 %',"#FFC000"],
            ['งานที่ท้าทาย และมีการแข่งขัน',1.91,'1.91 %',"#FFC000"]

        ]);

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
            chartArea:{left:600,right:100,top:0,bottom:0,width:"100%",height:"100%"},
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
        
        var chart = new google.visualization.BarChart(document.getElementById('bar1Report'));
        chart.draw(data, options);

    }

    function getResponsiveFontSize() {
        // Example: Calculate font size based on window width
        return Math.max(5, Math.min(15, window.innerWidth / 2));
    }

    window.onresize = function() {
        drawVisualization();
    };

</script>

<div id="bar1Report"></div>
