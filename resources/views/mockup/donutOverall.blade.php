<?php
    $id = uniqid('chart');
?>
<style>
#<?php echo $id;?> .c3-axis-y text 
{
  /* change the size of the fonts */
  /* font-size: 12px  !important; */ 
  
    font-size: calc(10px + 0.25em); 
}

#<?php echo $id;?> .c3-axis-x text 
{
  /* change the size of the fonts */
  /* font-size: 12px  !important; */ 
  
    font-size: calc(10px + 0.25em);
}

#<?php echo $id;?> .c3-tooltip th {
  /* for the header */
  color: black !important;
  background-color:white; 
}

#<?php echo $id;?> .c3-tooltip td.name {
  /* for the title cells */
  color: black !important;
}

#<?php echo $id;?> .c3-tooltip td.value {
  /* for the value cells */
  color: green !important;
}

#<?php echo $id;?> .c3-legend-item {
 /* for the size of legend */
	
	font-size: calc(10px + 0.25em);
}

.c3 svg {
	/*annotation */
 	font-size: 7pt;
} 

 .c3 text {
/* 	fill: black !important; */
/* 	font-weight: bold; */
/*  text-shadow: -0.25px 0 black, 0 0.25px black, 0.25px 0 black, 0 -0.25px black; */
}

#<?php echo $id;?> .c3-chart-texts .c3-text-0 {
	font-size: 8pt!important; 
	fill: black !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-text-1 {
	font-size: 8pt!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-2 {
	font-size: 8pt!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-3 {
	font-size: 8pt!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-4 {
	font-size: 8pt!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-5 {
	font-size: 8pt!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-6 {
	font-size: 8pt!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-circle {
/*  r: 5; */
/*     stroke-width: 2px; */
/*     stroke: #fff; */
}
/* END change annotation color */

#<?php echo $id;?> .c3-chart-arcs-title {
  fill: black;
   font-size: calc(15px + 1.25em);
}

</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<div id="<?php echo $id;?>" style="width: 100%; min-height:300px;"></div>
{{-- <h1 class="text-center"> {{ $data['name']; }} </h1> --}}
 	
<script type="text/javascript">
var allDataset = JSON.parse('<?php echo json_encode($data['data'])?>');

var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
var aDataset = [];
for (i = 0; i < oAllDataset.length; i++) {
	aDataset.push(oAllDataset[i]);
}

var color = JSON.parse('<?php echo json_encode($data['color'])?>');

var chart = c3.generate({
	bindto: '#<?php echo $id;?>',
    data: {
    	onclick: function(event) { 
        	console.log(event); 
    	},
    	columns: aDataset,
        type: 'donut'
    },
    padding: { 
    	bottom: 0,
    },
    legend: {
    	position: 'bottom',
        show: true,
    },
    donut: {
    	// title: '<?php echo $data['title'];?>',
    	width: 60,
	      	label: {
  	        show: true
  	    },
		label: {
			format: function (value, ratio, id) {
				return d3.format('%')(ratio); // Display percentage values
			}
        }
    },
    color: {
		pattern:color
    },
});

// Change font size for the donut labels
d3.selectAll('.c3-chart-arcs text')
  .style('font-size', '20px'); // Change '20px' to your desired size

// Change font size for the donut title
d3.select('.c3-chart-arcs-title')
  .style('font-size', '20px'); // Adjust size as needed

$(window).resize(function(){
	chart.resize();
});
	
</script>