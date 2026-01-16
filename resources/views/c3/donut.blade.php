<?php
$id = uniqid('chart');
?>
<style>
#<?php echo $id;?> .c3-axis-y text 
{
  /* change the size of the fonts */
  /* font-size: 12px  !important; */ 
  
    font-size: calc(8px + 0.25em); 
}

#<?php echo $id;?> .c3-axis-x text 
{
  /* change the size of the fonts */
  /* font-size: 12px  !important; */ 
  
    font-size: calc(8px + 0.25em);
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
/* 	font-size: 14px !important; */
}

#<?php echo $id;?> .c3-tooltip-name-attr {
	display:none;
 /* for the size of legend */
/* 	font-size: 14px !important; */
} 


.c3 svg {
	/*annotation */
 	/*font-size: 10pt;*/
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
  font-size: calc(10px + 1em) !important;
}

</style>
<div id="<?php echo $id;?>" style="width: 100%;min-height:300px;"></div>
 	
<script type="text/javascript">
var allDataset = JSON.parse('<?php echo json_encode($data['data'])?>');

var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
var aDataset = [];
for (i = 0; i < oAllDataset.length; i++) {
	aDataset.push(oAllDataset[i]);
}

var color = JSON.parse('<?php echo json_encode($data['color'])?>');
var tooltipname<?php echo $id;?> = JSON.parse('<?php echo json_encode(!empty($tooltipname)? $tooltipname : '')?>');

var chart = c3.generate({
	bindto: '#<?php echo $id;?>',
    data: {
    	onclick: function(event) { 
        	//clickhandler(event)
        	console.log(event); 
    	},
    	columns: aDataset,
        type: 'donut'
    },
    padding: { 
        // change position of legends
    	  bottom: 0,
    	  //left: 20,
    },
    legend: {
    	position: 'right',
		/*position: 'inset',
		        inset: {
		        	  anchor: 'top-left',
		        	  x: 10,
		        	  y: 0,
		        	  step: 1
		        	},*/
        show: false,
//         position: 'bottom',
    },
    donut: {
    	title: '<?php echo $data['title'];?> %',
    	width: 40,
	      label: {
  	        show: false
  	      }
    },
    color: {
//      pattern:['#ebebeb', '#1f77b4']
		pattern:color
	},
	
	tooltip: {
        format: {
            // title: function (d) { 
			// 	// console.log(i);
			// 	return 'Data ' ; 
			// },
			name: function(name, ratio, id, index){
				// return tooltipname;
				return tooltipname<?php echo $id;?>
			},
            value: function (value, ratio, id) {
				return value.toFixed(2) + '';
				// return id==='attr' ? '' : value.toFixed(2)*10 + '%'  ;
                // var format = id === 'attr' ? d3.toFixed(2) : d3.toFixed(2);
                // return format(value);
            }
        }
    },
});


$(window).resize(function(){
	chart.resize();
});
	
</script>