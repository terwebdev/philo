<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawVisualization);

    function drawVisualization() {

        var allDataset = JSON.parse('<?php echo json_encode($aEntries["barBlockP4"])?>');
        var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
        var aDataset = [];
        for (i = 0; i < oAllDataset.length; i++) {
            aDataset.push(oAllDataset[i]);
        }
        var data = google.visualization.arrayToDataTable(aDataset);

        var options = {
            height: 300,
            // animation:{
            //     duration: 1000,
            //     easing: 'in'
            // },
            bar: { groupWidth: '25%' },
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
                    color: '#FFBF00'
                },
                1: {
                    color: '#F7F2CF'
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

        var chart = new google.visualization.ComboChart(document.getElementById('barBlock4'));
        
        chart.draw(data, options);
    }

    $(window).resize(function(){
        drawVisualization();
    });

</script>

<div id="barBlock4"></div>
