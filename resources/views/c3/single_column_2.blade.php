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
#<?php echo $id;?> .c3-chart-texts .c3-text-7 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-8 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-9 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-10 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-11 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-12 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-13 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-14 {
	font-size: 8pt!important; 
	fill: black !important;
}
#<?php echo $id;?> .c3-chart-texts .c3-text-15 {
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
   font-size: calc(10px + 3.25em);
}
</style>


<div class="align-self-end" id="<?php echo $id;?>" style="width: 100%; height: 100%;"></div>

<!-- 
<div class="container-fluid">
	<div class="row">
		<div class="col-md-4 mb-3">
			<div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input month-selected" id="quarter-1-01" value="มกราคม" alt="0" name="month-selected[]" checked>
			  <label class="custom-control-label" for="quarter-1-01">มกราคม</label>
			</div>
		</div>
		
		<div class="col-md-4 mb-3">
			<div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input month-selected" id="quarter-1-02" value="กุมภาพันธ์" alt="1" name="month-selected[]" checked>
			  <label class="custom-control-label" for="quarter-1-02">กุมภาพันธ์</label>
			</div>
		</div>
		
		<div class="col-md-4 mb-3">
			<div class="custom-control custom-checkbox">
			  <input type="checkbox" class="custom-control-input month-selected" id="quarter-1-03" value="มีนาคม" alt="2" name="month-selected[]" checked>
			  <label class="custom-control-label" for="quarter-1-03">มีนาคม</label>
			</div>
		</div>
	</div>
</div>
 -->

 	
<script type="text/javascript">
var allDataset = JSON.parse('<?php echo json_encode($data)?>');

var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
var aDataset = [];
for (i = 0; i < oAllDataset.length; i++) {
	aDataset.push(oAllDataset[i]);
}
var allCategoriesNames = JSON.parse('<?php echo json_encode($categories)?>');
var tooltipName = JSON.parse('<?php echo json_encode($categories)?>')
var color = JSON.parse('<?php echo json_encode($config['color'])?>');
var aType = JSON.parse('<?php echo json_encode($config['type'])?>');

var chart= c3.generate({
	bindto: '#<?php echo $id;?>',
    data: {
    	onclick: function(event) { 
        	//clickhandler(event)
        	// console.log(event); 
    	},
    	columns: aDataset,
        type: 'bar',
//         types: aType,
		// labels: true,
		labels: {
			format: function (v, id, i, j) { return v.toFixed(2); }
		}
    },
    padding: { 
        // change position of legends
    	  bottom: 50,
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
    color: {
//      pattern:['#ebebeb', '#1f77b4']
		pattern:color
    },
    axis: {
//     	rotated: true,
        x: {
            type: 'category',  
   			   categories: allCategoriesNames,
   			 tick: {
//    				rotate: 75,
   			     multiline: false,
   			    //  multilineMax: 3,
   			  	 centered: true,
    			   },
   			 label: {
//    			 text: 'All your...',
//    			 position: 'outer-center',
   			   },
   	        },
   	     y: {
   	    	 show:true,
   	    	max: 100,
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
			// title: function (d) { 
			// 	// console.log(d);
			// 	// return 'Score ';
			// },
			name: function(name, ratio, id, index){
				// return tooltipName[index];
				return 'คะแนนเฉลี่ย ';
			},
            value: function (value, ratio, id) {
                return  value.toFixed(2);
            }
        }
    },
    color: {
    	pattern:color
    },

    bar: {
    	ratio: 40
    	}
    
});

	loadAxis<?php echo $id;?>();
			  
	$(window).resize(function(){
		chart.resize();
	});



	$('#nav-tab').click(function(){
		setTimeout(function () {
			chart.resize();
		}, 500);
	});


	function loadAxis<?php echo $id;?>(){	
		var svg  = document.querySelector('#<?php echo $id;?> svg');
		
		//get our tspans element
		var tspans = svg.querySelectorAll('tspan');
		//transform it to an array so the clones don't add to the list
		// console.log(tspans.length);
		var ts = Array.prototype.slice.call(tspans);
		
		for(var i = 0; i<ts.length; i++){
			// get the content
			var cont = ts[i].textContent.split('<br>');
			if(cont.length<2) continue;
			// create a clone
			var cloneList = [];

			cont.forEach(function(item, index){
				if(index>0){
					var clone = ts[i].cloneNode(1);
					// set the text to the new line 
					clone.textContent = item;
					// space it a litlle bit more
					clone.setAttribute('dy', '1.1em')
					cloneList.push(clone);
				}
			})

			ts[i].textContent = cont[0];			
			cloneList.slice().reverse().forEach(item => {
				ts[i].parentNode.insertBefore(  item, ts[i].nextSibling);
			});
			
		};
	}

	window.addEventListener("resize", myFunction);
	function myFunction() {
		loadAxis<?php echo $id;?>();
	}

</script>