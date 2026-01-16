<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawVisualization);

    function drawVisualization() {

        var allDataset = JSON.parse('<?php echo json_encode($aEntries["barBlockP2"])?>');
        var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
        var aDataset = [];
        for (i = 0; i < oAllDataset.length; i++) {
            aDataset.push(oAllDataset[i]);
        }
        var data = google.visualization.arrayToDataTable(aDataset);

        // var data = google.visualization.arrayToDataTable([
        //     // ['Topic', 'Wing Center',{ role: 'annotation' },{ role: 'style' }],
        //     // ['Planned',  1814,1814,'#6495ED'],
        //     // ['Actual',  1300,1300,'#AED6F1'],

        //     ['Block', 'Planned',{ role: 'annotation' }, 'Actual',{ role: 'annotation' }],
        //     ['Block1', 50,50, 25,25],
        //     ['Block2', 45,45, 30,30],
        //     ['Block3', 45,45, 20,20],
        //     ['Block4', 50,50, 10,10],
        //     ['Block5', 50,50, 20,20],
        //     ['Block6', 50,50, 30,30],
        //     ['Block7', 50,50, 35,35]
           
        // ]);


        var options = {
            height: 400,
            // animation:{
            //     duration: 1000,
            //     easing: 'in'
            // },
            bar: { groupWidth: '55%' },
            legend: { 
                position: 'bottom', 
                alignment: 'center', 
                textStyle: {
                    fontSize: 20,
                    bold: true,
                } 
            },
            hAxis: { 
                textStyle : {
                    fontSize: 16
                },
                // minValue: 80, 
                // maxValue: 2000,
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
            series: {
                0: {
                    color: '#40E0D0'
                },
                1: {
                    color: '#CFF7EE'
                },
            },
            chartArea:{left:0,top:10, right:0 ,bottom:100,width:"100%",height:"100%"},
            annotations: {
                textStyle: {
                    fontSize: 14,
                    align: 'left',
                    color:'#000'
                },
                alwaysOutside: true
            }
            
        };

        // var chart = new google.charts.Bar(document.getElementById('barBlockWingCenter'));

        // chart.draw(data, google.charts.Bar.convertOptions(options));

        var chart = new google.visualization.ComboChart(document.getElementById('barBlock2'));
        
        chart.draw(data, options);
    }

    $(window).resize(function(){
        drawVisualization();
    });

</script>

<div id="barBlock2"></div>
