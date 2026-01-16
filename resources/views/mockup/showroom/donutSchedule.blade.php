<?php
	$id = uniqid('chart');
?>
<style>

	.c3-chart-arc text {
		font-size: 16px;
		dominant-baseline: middle; /* Adjust vertical alignment */
        text-anchor: middle; /* Adjust horizontal alignment */
	}

	.c3-legend-item {
		font-size: 18px;
	}

	/* .c3 svg {
		font-size: 14pt!important;
	} 

	.c3 text {
		font-size: 14pt!important;
	} */

</style>

<div id="<?php echo $id;?>" style="width: 100%; min-height:300px;"></div>

<script type="text/javascript">

	var allDataset = JSON.parse('<?php echo json_encode($data['data'])?>');
	var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
	var aDataset = [];
	for (i = 0; i < oAllDataset.length; i++) {
		aDataset.push(oAllDataset[i]);
	}

	var color = ["#007bff","#dc3545"];

	var chart = c3.generate({
		bindto: '#<?php echo $id;?>',
		data: {
			onclick: function(event) { 
				console.log(event); 
			},
			columns: aDataset,
			type: 'pie'
		},
		padding: { 
			top:0,
			bottom: 0,
		},
		legend: {
			position: 'bottom',
			show: true,
		},
		transition: {
			duration: 500
		},
		color: {
			pattern:color
		},
		// tooltip: {
        //     position: function (data, width, height, element) {
        //         // in this case, tooltip will appear x,30 and y:20
        //         return {
        //             top: 20, left: 0
        //         };
        //     }
        // }
	});

	$(window).resize(function(){
		chart.resize();
	});
	
</script>