@php
    $id = uniqid('chart');
@endphp

<style>
.c3-chart-arcs-title {
    fill: #0a5cbb;
    font-size: calc(15px + 1.25em);
    font-weight: 600;
}
  
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div id="<?php echo $id;?>" style="width: 100%; min-height:300px;"></div>

<script type="text/javascript">

    var color = ['#cccccc','#0a5cbb'];

    var chart = c3.generate({
        bindto: '#<?php echo $id;?>',
        data: {
            columns: [
                ['data1', 19.70],
                ['data2', 80.30],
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
            title: '80.30%',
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