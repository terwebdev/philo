<?php
$id = uniqid('chart');
if($config['nodata'] == __('report.no_data')){
  echo __('report.no_data');
  return;
}
?>
<style>
#<?php echo $id;?> .c3-axis-y text 
{
  /* change the size of the fonts */
  /* font-size: 12px  !important; */ 
  
    font-size: calc(6px + 0.5vw); 
    font-family: 'Chakra Petch', sans-serif;
}

#<?php echo $id;?> .c3-axis-x text 
{
  /* change the size of the fonts */
  /* font-size: 12px  !important; */ 
  
    font-size: calc(8px + 0.25vw);
    font-family: 'Chakra Petch', sans-serif;
}

#<?php echo $id;?> .c3-tooltip th {
  /* for the header */
  font-family: 'Chakra Petch', sans-serif;
  color: black !important;
  background-color:white; 
}

#<?php echo $id;?> .c3-tooltip td.name {
  /* for the title cells */
  font-family: 'Chakra Petch', sans-serif;
  color: black !important;
}

#<?php echo $id;?> .c3-tooltip td.value {
  /* for the value cells */
  font-family: 'Chakra Petch', sans-serif;
  color: green !important;
}

#<?php echo $id;?> .c3-tooltip-name-Attr {
  /* for the value cells */
  display:none;
}

#<?php echo $id;?> .c3-legend-item {
 /* for the size of legend */
    /*font-size: calc(4px + 0.5vw); !important;  */ 
	font-family: 'Chakra Petch', sans-serif!important; 
}


#<?php echo $id;?> .c3-legend-item-Attr {
 /* for the size of legend */
    /*font-size: calc(4px + 0.5vw); !important;  */ 
	display:none !important;
}

.c3 svg {
	/*annotation */
 	/*font-size: 10pt;*/
	font-family: 'Chakra Petch', sans-serif; 	
} 

 .c3 text {
/* 	fill: black !important; */
/* 	font-weight: bold; */
/*  text-shadow: -0.25px 0 black, 0 0.25px black, 0.25px 0 black, 0 -0.25px black; */
  font-size: calc(8px + 0.25vw)!important; 
  font-family: 'Chakra Petch', sans-serif;
  fill: black !important;
}

#<?php echo $id;?> g.c3-chart-text.c3-target.c3-target-Air > g > text 
{
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
/* 	fill: black !important; */
}

#<?php echo $id;?> g.c3-chart-text.c3-target.c3-target-Road > g > text 
{
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
}

#<?php echo $id;?> g.c3-chart-text.c3-target.c3-target-Water > g > text 
{
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: white !important;
}

#<?php echo $id;?> g.c3-chart-text.c3-target.c3-target-Rail > g > text 
{
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: white !important;
}


#<?php echo $id;?> .c3-circle {
/*  r: 5; */
/*     stroke-width: 2px; */
/*     stroke: #fff; */
	font-family: 'Chakra Petch', sans-serif;	
}
/* END change annotation color */

#<?php echo $id;?>  .c3-texts .c3-text text {
  transform: translate(-222px, 0);
}



</style>

<div class="container-fluid">
	<div id="<?php echo $id;?>" style="width:100%; height:100%;"></div>	
	
</div>	

<script>
var sBaseUrl = $('base').attr('href');
var allDataset = JSON.parse('<?php echo json_encode($data)?>');
//var oAllDataset = Object.values(allDataset);
var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
var aDataset = [];
for (i = 0; i < oAllDataset.length; i++) {
	aDataset.push(oAllDataset[i]);
}


var color = JSON.parse('<?php echo json_encode($config['color'])?>');

var allCategoriesNames = JSON.parse('<?php echo json_encode($categories)?>');
var tooltipName = JSON.parse('<?php echo json_encode($config['tooltip'])?>');

var group = JSON.parse('<?php echo json_encode($config['group'])?>');

var chart = c3.generate({
	bindto: '#<?php echo $id;?>',
    data: {
        columns: aDataset,
        type: 'bar',
        labels: {
      	  /*format: d3.format('.2f'),*/
			    format:function (value, ratio, id) {

    			    const txt = round(value, 2);
    		      return ratio === 'Attr' ? '' : txt;
    		    },
      	},
        groups: [
            //  ['Air' ,'Road', 'Water', 'Rail']
            group
        ],
        order:function (v, id, i, j) { 

            return v.id.indexOf(v.id) < v.id.indexOf(v.id) ? -1 : 1; 
        },
    },
    padding: { 
        // change position of legends
        // fix cut off Axis
    	  // bottom: 30,
    	  // left: 100,
    	  // right: 10,
    	},
    axis: {
    	  rotated: true,
        x: {
            type: 'category',  
            categories: allCategoriesNames,
   			    tick: {
//    				rotate: 75,
              multiline: true,
              multilineMax: 3,
              centered: true,
    			  },
   			    label: {
              text: 'คำถาม',
              position: 'outer-middle',
   			    },
   	     },
   	     y: {
//    	    	max: 100,
// //             min: 0,
            padding: {top:20, bottom:0 }, //use when min0 
            tick: {
	            values: [0,20,40,60,80,100]
            },
            label: {
   			      	text: 'คะแนน',
   	            position: 'outer-middle'
   			    },
   	   	   },  	        
    },
     color: {
    	 pattern: color,
    },
    grid: {
        y: {
            lines: [{value:0}]
        }
    },
    bar: {
        width: {
            ratio: 0.5 // this makes bar width 50% of length between ticks
        },
    },
    tooltip: {
        format: {
          title: function (d) {
            return tooltipName[d]; 
          },
          value: function (value, ratio, id) {
				    return value.toFixed(2);
          },
        }
    },
});


d3.select('#<?php echo $id;?>').selectAll('.c3-texts.c3-texts-Air text.c3-text').attr('dy', 0).attr('dy', 0);
d3.select('#<?php echo $id;?>').selectAll('.c3-texts.c3-texts-Road text.c3-text').attr('dx', 0).attr('dy', 30);
d3.select('#<?php echo $id;?>').selectAll('.c3-texts.c3-texts-Water text.c3-text').attr('dy', 0).attr('dy', 50);
d3.select('#<?php echo $id;?>').selectAll('.c3-texts.c3-texts-Rail text.c3-text').attr('dy', 0).attr('dy', 50);

function round(number, precision) {
    var pair = (number + 'e').split('e')
    var value = Math.round(pair[0] + 'e' + (+pair[1] + precision))
    pair = (value + 'e').split('e')
    return +(pair[0] + 'e' + (+pair[1] - precision))
}
 
 
</script>

