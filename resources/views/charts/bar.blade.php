<?php
	$sChartId = uniqid('bar-chart-'); 
?>
<div id="<?php echo $sChartId; ?>" class="chart"></div>

<script>
	$(document).ready(function() {
		// Load the Visualization API and the corechart package.
	     google.charts.load('46', {'packages':['corechart']});
	  // Set a callback to run when the Google Visualization API is loaded.
	     google.charts.setOnLoadCallback(drawChart);

	     function drawChart() {
	    	 var aDataSet = JSON.parse('<?php echo $sData?>');
	    	 var aData = aDataSet.data;
	    	 var aColumnsConfig = aDataSet.columns_config;
	    	 var aColors = aDataSet.color;
	         var data = google.visualization.arrayToDataTable(aData);
	         var formatter = new google.visualization.NumberFormat({pattern:'0'});
			// change number format
	         for (var i = 1; i < data.getNumberOfColumns(); i++) {
		         formatter.format(data, i);
        	 }

	         var view = new google.visualization.DataView(data);
	         /*view.setColumns([0, 1, 2, { calc: "stringify",
                 sourceColumn: 2,
                 type: "string",
                 role: "annotation" }, 3,
                 { calc: "stringify",
                     sourceColumn: 3,
                     type: "string",
                     role: "annotation" }]);*/
	         view.setColumns(aColumnsConfig);

	         var options = {
	           title: '<?php echo $sTitle?>',
	           titleTextStyle: {
	               //color: <string>,    // any HTML string color ('red', '#cc00cc')
	               //fontName: <string>, // i.e. 'Times New Roman'
	               fontSize: 16 // 12, 18 whatever you want (don't specify px)
	               //bold: <boolean>,    // true or false
	               //italic: <boolean>   // true of false
	           },
	           bars: 'horizontal',
	           colors: aColors,
	           chartArea: {
	        	   left: 180,
	        	   right: 20
	          	},
// 	           width: 1024,
				<?php 
					if(isset($iHeight)) {
						echo 'height: '.$iHeight.',';
					} else {
						echo 'height: 500,';
					}
				?>
// 	           bar: {groupWidth: "95%"},
	           legend: { 
		           position: "top",
		           textStyle: {
		        	   fontSize: 8
		        	},
		        	alignment: "center",
		        	maxLines: 20
			   },
			   <?php
				   if(isset($bStacked)) {
				   		echo 'isStacked: "'.$bStacked.'",';
				   }
			   ?>
	           vAxis: {
// 		           minValue: 0,
// 		           logScale:true,
// 					viewWindow: {
// 					              max: 'auto'
// 					            },
// 					maxValue: 5.00,
// 					format: '0'
// 					viewWindowMode: 'explicit',
	        	   	textStyle: {
		    		   fontSize: 12
			    	},
		       },
		       hAxis: {
		    	   viewWindowMode: 'explicit',
			       	textStyle: {
		    		   fontSize: 8
			    	},
			    	format: '0',
			    		textPosition: 'out'
		       },
		       tooltip: {
		    	   	textStyle: {
		    		   fontSize: 8
			    	},
			   },
	           annotations: {
		           textStyle: {
		        	   fontSize: 8,
		        	   color: '#333333',
		        	},
		        	alwaysOutside: true,
		        	numberFormats: '0.00'
		       }
	         };
	         var chart = new google.visualization.BarChart(document.getElementById('<?php echo $sChartId; ?>'));
	         chart.draw(view, options);
	     }

	     $(window).resize(function(){
	    	 drawChart();
	     });

	     $('#inner-nav').change(function () {
	    	 $('.chart-wrapper').hide();
	    	 $('.chart-wrapper#'+this.value).show();
	    	 drawChart();
		 });
});
	</script>