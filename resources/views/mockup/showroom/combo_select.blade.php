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

#<?php echo $id;?> .c3-chart-texts .c3-texts-Region .c3-text-0 {
	font-size: 12pt!important; 
	fill: white !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-texts-Target .c3-text-0 {
	font-size: 12pt!important; 
/* 	fill: black !important; */
}

#<?php echo $id;?> .c3-chart-texts .c3-texts-Region .c3-text-1 {
	font-size: 12pt!important; 
	fill: white !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-texts-Target .c3-text-1 {
	font-size: 12pt!important; 
/* 	fill: black !important; */
}
 
 #<?php echo $id;?> .c3-chart-texts .c3-texts-Region .c3-text-2 {
	font-size: 12pt!important; 
	fill: white !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-texts-Target .c3-text-2 {
	font-size: 12pt!important; 
/* 	fill: black !important; */
}

#<?php echo $id;?> .c3-chart-texts .c3-texts-Region .c3-text-3 {
	font-size: 12pt!important; 
	fill: white !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-texts-Target .c3-text-3 {
	font-size: 12pt!important; 
/* 	fill: black !important; */
}
#<?php echo $id;?> .c3-chart-texts .c3-texts-Region .c3-text-4 {
	font-size: 12pt!important; 
	fill: white !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-texts-Target .c3-text-4 {
	font-size: 12pt!important; 
/* 	fill: black !important; */
}
#<?php echo $id;?> .c3-chart-texts .c3-texts-Region .c3-text-5 {
	font-size: 12pt!important; 
	fill: white !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-texts-Target .c3-text-5 {
	font-size: 12pt!important; 
/* 	fill: black !important; */
}
#<?php echo $id;?> .c3-chart-texts .c3-texts-Region .c3-text-6 {
	font-size: 12pt!important; 
	fill: white !important;
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-texts-Target .c3-text-6 {
	font-size: 12pt!important; 
/* 	fill: black !important; */
}
#<?php echo $id;?> .c3-circle {
/*  r: 5; */
/*     stroke-width: 2px; */
/*     stroke: #fff; */
}
/* END change annotation color */

#<?php echo $id;?> .c3-chart-arcs-title {
  fill: black;
   font-size: calc(10px + 3.25em);
}

</style>



<div id="<?php echo $id;?>" style="width: 100%;min-height:400px;"></div>
<h1 class="text-center"> <?php echo $data['name'];?> </h1>
 	
<script type="text/javascript">
var sBaseUrl = $('base').attr('href');
var allDataset = JSON.parse('<?php echo json_encode($data['data'])?>');

var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
var aDataset = [];
for (i = 0; i < oAllDataset.length; i++) {
	aDataset.push(oAllDataset[i]);
}
var allCategoriesNames = JSON.parse('<?php echo json_encode($data['category'])?>');
var color = JSON.parse('<?php echo json_encode($data['color'])?>');
var aType = JSON.parse('<?php echo json_encode($data['type'])?>');


var chart= c3.generate({
	bindto: '#<?php echo $id;?>',
    data: {
    	onclick: function(event) { 
        	//clickhandler(event)
        	var labelGetClikced = allCategoriesNames[event.index];
            window.location = sBaseUrl+'/service/aftersales/score/'+labelGetClikced;
    	},
    	columns: aDataset,
//         type: 'bar'
        types: aType,
        color: function (color, d) {
                    // d will be 'id' when called for legends
                    switch(d.id) {
	                    case 'Target':
						    var thisColor = '#d62828';
						    break;
	                    case 'Region':
	                    	switch(d.index) {
		                    	case 0:
								    var thisColor = '#1d65c2';
								    break;
		                    	case 1:
								    var thisColor = '#ff5f59';
								    break;
		                    	case 2:
								    var thisColor = '#4c535c';
								    break;
		                    	case 3:
								    var thisColor = '#ffdb59';
								    break;
		                    	case 4:
								    var thisColor = '#00a896';
								    break;
		                    	case 5:
								    var thisColor = '#ff9e59';
								    break;
		                    	case 6:
								    var thisColor = '#1d3557';
								    break;
							}
						    break;
					}
        	return thisColor;
       },
        labels: true,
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
        show: true,
//         position: 'bottom',
    },

    axis: {
//     	rotated: true,
        x: {
            type: 'category',  
//             categories: ['Policies & Practices', 'Digital Capabilities', 'Public services', 'Smart Back Office Practices', 'Secure and Efficient Infrastructure', 'Smart Technological Practices'],
   			   categories: allCategoriesNames,
   			 tick: {
//    				rotate: 75,
   			     multiline: true,
   			     multilineMax: 3,
   			  	 centered: true,
    			   },
   			 label: {
//    			 text: 'All your...',
//    			 position: 'outer-center',
   			   },
   	        },
   	     y: {
   	    	max: 1000,
            min: 0,
            padding: {top:10, bottom:0 }, //use when min0 
            tick: {
	            format: d3.format('.0f'),
// 	            format: function (d) { return "$" + d; },
            }
   	   	   },  	        
    },
    tooltip: {
        format: {
            title: function (d) { return 'Data ' + d; },
           /* value: function (value, ratio, id) {
                var format = id === 'data1' ? d3.format(',') : d3.format('$');
                return  id: d3.format(".4f");
            }*/
            value: d3.format('.2f') // apply this format to both y and y2
        }
    },
    /*color: {
    	pattern:color
    },*/
    bar: {
    	ratio: 40
    	}
	
});

	<?php 
	if(isset($data['annotation'])){
		foreach($data['annotation'] as $key => $value){
			echo "d3.select('#".$id."').selectAll('.c3-texts.c3-texts-$key text.c3-text').attr('dy', 0).attr('dy', ".$value.");";
		}
	}
	?>

	$(window).resize(function(){
		chart.resize();
	});

</script>

