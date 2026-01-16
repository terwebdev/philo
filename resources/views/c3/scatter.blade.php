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

#<?php echo $id;?> .c3-circle {
	r: 5; 
/*     stroke-width: 2px; */
/*     stroke: #fff; */
}

 

</style>

 <?php  //dd( $config, $config['scatter']);?>

<div id="<?php echo $id;?>" style="width: 100%; height: 500px;"></div>
 
<script>
/* custom legend size / style / margin */
var runW = 100;
d3.selectAll("#<?php echo $id;?> .c3-legend-item")
  .style("font-size","16px")
  .each(function(d){
    var node = this,
        self = d3.select(this);
    setTimeout(function(){
      self.selectAll('rect').attr('x', runW);
        self.select('text').attr('x', runW + 15);
      runW += node.getBBox().width + 15;
    }, 1000);
  });
/* END custom legend */

var allDataset = JSON.parse('<?php echo json_encode($data)?>');
// var oAllDataset = Object.values(allDataset);
var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });

var aDataset = [];
for (i = 0; i < oAllDataset.length; i++) {
	aDataset.push(oAllDataset[i]);
}

var color = JSON.parse('<?php echo json_encode($config['color'])?>');
var allCategoriesNames = JSON.parse('<?php echo json_encode($categories)?>');
var <?php echo $id;?> = c3.generate({
	bindto: '#<?php echo $id;?>',
	padding: {
        top: 40,
        right: 100,
        bottom: 40,
        left: 100,
    },
    data: {
        xs: {
        	<?php 
                	foreach($config['scatter'] as $key => $value){
                		
                		echo "'$key' : '$value',";
                	}
          	?>
        },
        // iris data from R
        columns: aDataset,
//      type: 'bar',
        types: {
        	<?php 
        	foreach($config['type'] as $key => $value){
        		
        		echo "'$key' : '$value',";
        	}
        	?>
        },
    },
	   grid: {
	        x: {
	            lines: [
	                {value: 4.4192, text: 'Y'},
	          
	            ]
				
	        },
	        y: {
	            lines: [
	                {value: 41.88, text: 'X'},
	          
	            ]
	        },
	    },
	    legend: {
			/*position: 'inset',
			        inset: {
			        	  anchor: 'top-left',
			        	  x: 10,
			        	  y: 0,
			        	  step: 1
			        	},*/
	        show: true,
//	         position: 'bottom',
	    },
	    axis: {
	        x: {
	            min:4.25,
				max:4.7,	
				padding:{top :10,bottom:0},			
	            tick: {
	            	format: d3.format('.4f'),
	                fit: false
	            }
	        },
	        y: {
	            //label: 'Petal.Width'
				min:0,
				max:80,
				padding:{top :10,bottom:0},
	            tick: {
		            format: d3.format('.2f')
//	 	            format: function (d) { return "$" + d; }
	            }
	        }
	    },
	    tooltip: {
	        format: {
	            title: function (d) { return 'Data ' + d; },
	           /* value: function (value, ratio, id) {
	                var format = id === 'data1' ? d3.format(',') : d3.format('$');
	                return  id: d3.format(".4f");
	            }*/
	            value: d3.format('.4f') // apply this format to both y and y2
	        }
	    },
		color: {
			pattern:color
	    },
     
});




//d3.select('#<?php echo $id;?>').selectAll('text.c3-text').attr('dy', 0).attr('dy', 20);
 
</script>
 
