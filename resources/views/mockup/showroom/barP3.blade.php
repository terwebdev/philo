<input id="actualP3" type="hidden" value="{{ $actual }}">

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawVisualization);

    function drawVisualization() {

        var actualP3 = $("#actualP3").val()

        var data = google.visualization.arrayToDataTable([
            ['Topic', 'Big Wing',{ role: 'annotation' },{ role: 'style' }],
            ['Planned',  33,33,'#52BE80'],
            ['Actual',  actualP3,actualP3,'#D7F7CF'],
           
        ]);


        var options = {
            height: 300,
            // animation:{
            //     duration: 1000,
            //     easing: 'in'
            // },
            bar: { groupWidth: '55%' },
            legend: { 
                position: 'none', 
                // alignment: 'center', 
                // textStyle: {
                //     fontSize: 20,
                //     bold: true,
                // } 
            },
            hAxis: { 
                textStyle : {
                    fontSize: 16
                },
                // minValue: 80, 
                //maxValue: 1000,
                // ticks: [80,85,90,95,100] 
            },
            vAxis: {
                gridlines: {
                    color: 'transparent'
                },
            },
            // curveType: 'function',
            // pointSize: 3,
            backgroundColor: 'transparent',
            seriesType: 'bars',
            // pointSize: 4,
            // series: {
            //     1: {
            //         type: 'line',
            //         pointShape: 'circle'
            //     }
            // },
            chartArea:{left:0,top:10, right:0 ,bottom:100,width:"100%",height:"100%"},
            annotations: {
                textStyle: {
                    fontSize: 18,
                    align: 'center',
                },
                alwaysOutside: false
            }
            
        };

        var chart = new google.visualization.ComboChart(document.getElementById('barP3'));
        
        chart.draw(data, options);
    }

    $(window).resize(function(){
        drawVisualization();
    });

</script>

<div id="barP3"></div>
