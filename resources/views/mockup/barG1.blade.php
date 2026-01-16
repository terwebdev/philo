<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
    google.charts.load('current', {'packages':['corechart']});
    google.charts.setOnLoadCallback(drawVisualization);

    function drawVisualization() {

        $.ajax({
            type : 'GET',
            url : '{{route("response.bar.g1")}}',
            success: function(response) {

                var getDataSet = [];

                $.each( response, function( key, value ) {
                    getDataSet.push(value);
                });

                var data = google.visualization.arrayToDataTable(getDataSet);
                var formatter = new google.visualization.NumberFormat({pattern:'0.00'});

                for (var i = 1; i < data.getNumberOfColumns(); i++) {
                    formatter.format(data, i);
                }

                var options = {
                    height: 500,
                    legend: { 
                        position: 'top',
                        alignment :'center'
                    },
                    hAxis: { 
                        textStyle : {
                            fontSize: 16,
                            fontName: 'DB Ozone X',
                            fontWeight: 'normal',
                            color: '#000000',
                           
                        },
                       
                    },
                    vAxis: {
                        gridlines: {
                            color: 'transparent'
                        },
                        minValue: 10, 
                        maxValue: 100,
                        // ticks: [10, 15, 20],
                        textStyle : {
                            fontSize: 18,
                            fontName: 'DB Ozone X',
                            fontWeight: 'normal',
                            color: '#000000'
                        }
                    },
                    backgroundColor: 'transparent',
                    seriesType: 'bars',
                    bar: { groupWidth: "35%" },
                    chartArea:{
                        left:0,right:0,top:80,bottom:100,width:"100%",height:"100%"},
                    annotations: {
                        alwaysOutside: false,
                        stem: {
                            length: 0
                        },
                        textStyle: {
                            fontSize: 15,
                            color: '#000000'
                        },
                        
                    },
                    isStacked: true,
                    series: {
                        0:{color:'#d64300'},
                        1:{color:'#f5f1f1'}
                    }
                    ,
                    animation: {
                        startup: true,
                        duration: 1500,
                        easing: 'out',
                    },
                    
                };
                
                var chart = new google.visualization.ComboChart(document.getElementById('barG1'));
                chart.draw(data, options);

            },
            error: function (xhr, ajaxOptions, thrownError) {
                alert(xhr.status);
                alert(thrownError);
            }
            
        });


    }

    $(window).resize(function(){
        drawVisualization();
    });

</script>

<div id="barG1"></div>
