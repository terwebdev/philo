<?php
$id = uniqid('chart');
?>
<style>
#<?php echo $id;?> .c3-axis-y text 
{
  font-size: 12px  !important; //change the size of the fonts
}

#<?php echo $id;?> .c3-axis-x text 
{
  font-size: 12px  !important; //change the size of the fonts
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
	font-size: 12px !important;  
}

.c3 svg {
	/*annotation */
 	/*font-size: 10pt;*/
} 

#<?php echo $id;?> .c3-line {
    stroke-width:  4px;
}

#<?php echo $id;?> .c3-circle {
     r: 5;
}

#<?php echo $id;?> circle {
  /*stroke: black;*/
  stroke-width: 1px;
  /*fill: white !important;*/
}

<?php 
if(empty($config['dashline']) == false){
	foreach($config['dashline'] as $key => $value){
		echo '#'.$id.' .'.$value;
		echo '{';
		echo 'stroke-dasharray: 6;';
		echo '}';
	}
}?>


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
/* END change annotation color */
</style>

 

 <?php // dd($data, $categories, $config);?>
 
 

<div id="<?php echo $id;?>"></div>
<script>
var allDataset = JSON.parse('<?php echo json_encode($data)?>');
var oAllDataset = Object.values(allDataset);
var aDataset = [];
for (i = 0; i < oAllDataset.length; i++) {
	aDataset.push(oAllDataset[i]);
}


var color = JSON.parse('<?php echo json_encode($config['color'])?>');

var allCategoriesNames = JSON.parse('<?php echo json_encode($categories)?>');

var <?php echo $id;?> = c3.generate({
	bindto: '#<?php echo $id;?>',
      data: {
//     	 labels: true,
         columns: aDataset, 
        labels: {
        	format: {
//             		government: d3.format('.2f'),              	 
                    <?php foreach($config['format'] as $key => $value){
                    	echo "$key : d3.format('$value'),";
                    }?>           
            }	
    
        },
        types: {
        	<?php 
        	foreach($config['type'] as $key => $value){
        		
        		echo "$key : '$value',";
        	}
        	?>
        }
    },	
    padding: { 
        // change position of legends
    	  bottom: 30,
    	  //left: 20,
    	},
    legend: {
//     	position: 'inset',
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
     
    grid: {
    	x: {
    	    //show: true
    	},
    	y: {
      	   show: true,
      	 }
    	},
    axis: {
//     	rotated: true,

        x: {
            type: 'category',
//             categories: ['Policies & Practices', 'Digital Capabilities', 'Public services', 'Smart Back Office Practices', 'Secure and Efficient Infrastructure', 'Smart Technological Practices'],
   			   categories:allCategoriesNames,
   			 tick: {
   			     multiline: true,
   			     multilineMax: 2,
//    			  	 rotate: 90,
   			   },
   			 label: {
//    			 text: 'All your...',
//    			 position: 'outer-center',
   			   },
   	        },
   	     y: {
   	    	max: 100,
            min: 0,
            padding: {top:0, bottom:0}, //use when min0 
   	   	   },  	        
    },
    
    color: {
        //pattern: ['#1f77b4', '#aec7e8', '#ff7f0e', '#ffbb78', '#2ca02c', '#98df8a', '#d62728', '#ff9896', '#9467bd', '#c5b0d5', '#8c564b', '#c49c94', '#e377c2', '#f7b6d2', '#7f7f7f', '#c7c7c7', '#bcbd22', '#dbdb8d', '#17becf', '#9edae5']
    	pattern:color
    },
    
 
    //Config::get('color.test')
    bar: {
        width: {
            ratio: 0.7 // this makes bar width 50% of length between ticks
        }
        // or
        //width: 100 // this makes bar width 100px
    }
});

/* annotation inside */
//text.c3-text.c3-text-0
//d3.select('#<?php echo $id;?>').select('text.c3-text.c3-text-0').attr('dy', 0).attr('dy', 20);
//d3.select('#<?php echo $id;?> g.c3-chart-text.c3-target.c3-target-government > g > text.c3-text.c3-text-0').attr('dy', 0).attr('dy', 20);
 
</script>
 

