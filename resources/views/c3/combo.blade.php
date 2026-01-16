<?php
$id = uniqid('chart');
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
  
    font-size: calc(6px + 0.5vw);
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

#<?php echo $id;?> .c3-legend-item {
 /* for the size of legend */
    /*font-size: calc(4px + 0.5vw); !important;  */ 
	font-family: 'Chakra Petch', sans-serif!important; 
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
	font-family: 'Chakra Petch', sans-serif;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-0 {
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
	
}
/* change annotation color */
#<?php echo $id;?> .c3-chart-texts .c3-text-1 {
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-2 {
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-3 {
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-4 {
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-5 {
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-chart-texts .c3-text-6 {
	font-family: 'Chakra Petch', sans-serif;
	font-size: calc(8px + 0.25vw)!important; 
	fill: black !important;
}

#<?php echo $id;?> .c3-circle {
/*  r: 5; */
/*     stroke-width: 2px; */
/*     stroke: #fff; */
	font-family: 'Chakra Petch', sans-serif;	
}
/* END change annotation color */

 
<?php 
if(empty($config['dashline']) == false){
	foreach($config['dashline'] as $key => $value){
		echo '#'.$id.' .'.$value;
		echo '{';
		echo 'stroke-dasharray: 10;';
		echo '}';
	}
}?>

</style>

<?php //dd($data, $categories, $config);?>

 
		<div class="btn-group rounded border border-dark ml-2" id="filters-label<?php echo $id;?>">
        	<button  class="btn btn-outline-light btn-sm dropdown-toggle text-dark" type="button" id="dropdown-label<?php echo $id;?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			    Label
	        	<span class="caret"></span>
			    <img alt="" src="{{ asset('/images/spin.svg') }}" class="filters-loading">
			  </button >
        	<div class="dropdown-menu" aria-labelledby="dropdown-label" id="filters-label">
        	<!-- 
 	        	<div class="checkbox dropdown-item">
					<label class="custom-control fill-checkbox fix-align">
						<input type="checkbox" class="toggle-selecetd-all fill-control-input" name="zone[]" value="all" >
						<span class="fill-control-indicator" value="all" ></span>
						<span class="fill-control-description" value="all" > เลือกทั้งหมด </span>
					</label>
				</div>
        	 -->	 
        	 <?php foreach ($categories as $oKeys => $labels){?>
					<div class="checkbox dropdown-item">
						<label class="cus2tom-control fill-checkbox fix-align">
							<input type="checkbox" class="fill-control-input" name="label[]" value="<?php echo $oKeys;?>" checked>
							<span class="fill-control-indicator" value="<?php echo $oKeys;?>" ></span>
							<span class="fill-control-description" value="<?php echo $oKeys;?>" > <?php echo $labels; ?></span>
						</label>
					</div>
			<?php }?>		
        	</div>  
        </div>	
        
        
<div id="<?php echo $id;?>" style="width: 100%;min-height:500px; "></div>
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
      data: {
//     	 labels: true,
         columns: aDataset, 
        labels: {
        	format: {
//             		government: d3.format('.2f'),              	 
                    <?php foreach($config['format'] as $key => $value){
                    	echo "'$key' : d3.format('$value'),";
                    }?>           
            }	
    
        },
//         type: 'bar',
        types: {
        	<?php 
        	foreach($config['type'] as $key => $value){
        		
        		echo "'$key' : '$value',";
        	}
        	?>
        },
    },	
    padding: { 
        // change position of legends
        // fix cut off Axis
    	  bottom: 30,
    	  left: 100,
    	  right: 10,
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
   	    	max: 5,
            min: 0,
            padding: {top:10, bottom:0 }, //use when min0 
            tick: {
	            format: d3.format('.2f'),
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
            value: d3.format('.4f') // apply this format to both y and y2
        }
    },
    color: {
        //pattern: ['#1f77b4', '#aec7e8', '#ff7f0e', '#ffbb78', '#2ca02c', '#98df8a', '#d62728', '#ff9896', '#9467bd', '#c5b0d5', '#8c564b', '#c49c94', '#e377c2', '#f7b6d2', '#7f7f7f', '#c7c7c7', '#bcbd22', '#dbdb8d', '#17becf', '#9edae5']
    	pattern:color
    },
    
 
    //Config::get('color.test')
    bar: {
        width: {
            ratio: 0.4 // this makes bar width 50% of length between ticks
        }
        // or
        //width: 100 // this makes bar width 100px
    },
    
});


//d3.select('#<?php echo $id;?>').selectAll('.c3-texts.c3-texts-overall text.c3-text').attr('dy', 0).attr('dy', 0);
//d3.select('#<?php echo $id;?>').selectAll('.c3-texts.c3-texts-'+ '<?php echo __("report.score");?>' + ' text.c3-text').attr('dy', 0).attr('dy', 50);

<?php 
foreach($config['annotation'] as $key => $value){
	echo "d3.select('#".$id."').selectAll('.c3-texts.c3-texts-$key text.c3-text').attr('dy', 0).attr('dy', ".$value.");";
}
?>

$('div#filters-label<?php echo $id;?> input').click(function(){

	var oLabelData = JSON.parse('<?php echo json_encode($data)?>');
	var oLabelCategoriesNames = JSON.parse('<?php echo json_encode($categories)?>');
	
	oLabel = [];
	oCategories = [];
	/* input[name="label[]"]:checked */
	$.each($('input[name="label[]"]:checkbox:not(:checked)'), function(){  
		oLabel.push( parseInt($(this).val())+1 );
		oCategories.push( parseInt($(this).val()) );
		entry = parseInt($(this).val())+1 ;

	});


	if(  $('input[name="label[]"]').length != $('input[name="label[]"]:checkbox:not(:checked)').length )
	{
			<?php echo $id;?>.show();
			var valuesArr = oLabelData,
		    removeValFromIndex = oLabel;    
		
		for (var i = removeValFromIndex.length -1; i >= 0; i--)
		//    valuesArr.splice(removeValFromIndex[i],1);
			valuesArr.forEach(function(value, key) {
			valuesArr[key].splice(removeValFromIndex[i],1);
		 });
		
			var valuesArr2 = oLabelCategoriesNames,
		    removeValFromIndex2 = oCategories;    
		
		for (var j = removeValFromIndex2.length -1; j >= 0; j--)
		   valuesArr2.splice(removeValFromIndex2[j],1);
		
				
			<?php echo $id;?>.load({
				columns: valuesArr, 
				categories:valuesArr2,
				
		    });
		
			<?php 
			foreach($config['annotation'] as $key => $value){
				echo "d3.select('#".$id."').selectAll('.c3-texts.c3-texts-$key text.c3-text').attr('dy', 0).attr('dy', ".$value.");";
			}
			?>   
	} else {
		<?php echo $id;?>.hide();
	}
});



//c3-chart-text c3-target c3-target-overall
//c3-chart-text c3-target c3-target-score
 //class=" c3-texts c3-texts-ทั่วประเทศ"
 
 
</script>
 
