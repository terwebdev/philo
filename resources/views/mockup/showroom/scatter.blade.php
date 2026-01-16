<div id="mychart"></div>

<script>

$(document).ready(function() {

    // Load the Visualization API and the corechart package.
    google.charts.load('current', {'packages':['corechart']});

    // Set a callback to run when the Google Visualization API is loaded.
    google.charts.setOnLoadCallback(drawChart);
    
    function drawChart() {
       
        var sTitle = "SWOT ANALYSIS CSI";

        /// Write Chart ///
        // var data = google.visualization.arrayToDataTable([
        //   ['x', 'y'],
        //   [ 8, 9],
        //   [ 4, 5.5],
        //   [ 6,7],
        //   [ 2,9],
        //   [ 3,5.9],
        //   [ 6.5,7]
        // ]);

        var data = new google.visualization.DataTable();

        data.addColumn('number', 'x');
        data.addColumn('number', 'y');
        data.addColumn( {'type': 'string', 'role': 'style'} );
        data.addRows([
            [8,9, 'point {size: 7; fill-color: #065902'], 
            [4,5.5, 'point {size: 7; fill-color: #F90808'],
            [8,3, 'point {size: 7; fill-color: #25A4F9'], 
            [2,1, 'point {size: 7; fill-color: #FEC503'], 
            [6.5,7, 'point {size: 7; fill-color: #065902'],
        ]);


        var formatter = new google.visualization.NumberFormat({
            pattern:'0.00'
        });

        for (var i = 1; i < data.getNumberOfColumns(); i++) {
            formatter.format(data, i);
        }

        var view = new google.visualization.DataView(data);

        /// Setting Scale
        // var ticksX = [parseFloat(5)-0.2, parseFloat(5)+0.2];
        var ticksX = [0,10];
        // var ticksY = [0, 50];
        var ticksY = [0, 10];
        
        
        data.addColumn('number', '');
        data.addColumn({type:'string', role:'annotation'});
        
        //Make line (vertical)
        ticksY.forEach(function (value, i) {

            // data.addRow([5, null, value,'x=5',]);
            data.addRow([5, null, null, value,'',]);

            // data.addRow([response.xLine, null, null, null, null, value, ]);

            // if(i==1){
            //     data.addRow([response.xLine, null, null, null, value,  null ]);
            // }else{
            //     data.addRow([response.xLine, null, null, null, value, 'X ='+response.xLine.toFixed(2), ]);
            // }
            
        });

        //Make line (horizontal)
        data.addColumn('number', '');
        data.addColumn({type:'string', role:'annotation'});

        ticksX.forEach(function (value, i) {

            // data.addRow([value, null, null,null,5,'y=5']);
            data.addRow([value, null, null ,null ,null,5,'']);

            // data.addRow([value, null, null ,null,null, null,5, 'Y ='+5]);

            // data.addRow([value, null, null, null, null, response.yLine,]);
            // if(i==1){
            //     data.addRow([value, null, null, null, null, null, response.yLine,  null]);
            // }else{
            //     data.addRow([value, null, null, null, null, null, response.yLine, 'Y ='+response.yLine]);
            // }
            
        });
        
        // data.sort([{column: 0}]);

        var options = {
            title: sTitle,
            titleTextStyle: {
                fontSize:25
            },
            legend: {position: 'none'},
            height: 700,
            interpolateNulls: true,
            seriesType: 'scatter',
            series: {
                1: {
                    color: '#888',
                    type: 'line'    ,
                    annotations: {
                        boxStyle: {
                            // Color of the box outline.
                            stroke: '#888',
                            // Thickness of the box outline.
                            strokeWidth: 1,
                            // x-radius of the corner curvature.

                        },
                        textStyle: {
                            fontName: 'Times-Roman',
                            fontSize: 14,
                            bold: true,
                            italic: true,
                            // The color of the text.
                            color: '#871b47',
                            // The color of the text outline.
                        }
                    },                                         
                },
                2: {
                    color: '#888',
                    type: 'line',
                    annotations: {
                        boxStyle: {
                            // Color of the box outline.
                            stroke: '#888',
                            // Thickness of the box outline.
                            strokeWidth: 1,
                            // x-radius of the corner curvature.
                        },
                        textStyle: {
                            fontName: 'Times-Roman',
                            fontSize: 14,
                            bold: true,
                            italic: true,
                            // The color of the text.
                            color: '#871b47',
                            // The color of the text outline.
                        }
                    },    
                },
            },
            vAxis: {
                viewWindow: {
                    min: 0,
                    max: 10,
                },
                gridlines: {
                    count: 0,
                    color: 'transparent'
                }
            },
            hAxis: {
                minValue:0,
                maxValue:10,
                gridlines: {
                    count: 0,
                    color: 'transparent'
                }
            },
            chartArea: {
                backgroundColor: {
                    stroke: '#002060',
                    strokeWidth: 1,
                    fill: '#FEF9E7'
                }
            },
            
        };

        var chart = new google.visualization.ComboChart(document.getElementById("mychart"));
        chart.draw(data, options);
    
        /// END Chart ///


    }



});

</script>