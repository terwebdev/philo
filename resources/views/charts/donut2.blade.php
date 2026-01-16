@php
    $id = uniqid('chart');
@endphp

<style>

        #<?php echo $id;?> .c3-chart-arcs-title {
        fill: #E51E28;
        font-size: calc(15px + 1.25em);
        font-weight: 600;
        
    }
  
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div id="<?php echo $id;?>" style="width: 100%; min-height:300px;"></div>

<script type="text/javascript">

    var color = ['#cccccc','#E51E28'];

    var chart = c3.generate({
        bindto: '#<?php echo $id;?>',
        data: {
            columns: [
                ['data1', 25.74],
                ['data2', 74.16],
            ],
            type: 'donut'
        },
        padding: { 
            bottom: 0,
        },
        legend: {
            show: false,
        },
        donut: {
            title: '74.16%',
            width: 50,
            label: {
                show: false
            }
        },
        color: {
            pattern:color
        },
    });

    $(window).resize(function(){
        chart.resize();
    });
	
</script>