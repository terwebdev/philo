<?php
	$sChartId = uniqid('line-chart-'); 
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
	    	 var aColor = aDataSet.color;
	    	 var aColumnsSetting = aDataSet.columns_setting;

	         var data = google.visualization.arrayToDataTable(aData);
	         var view = new google.visualization.DataView(data);

	         view.setColumns(aColumnsSetting);
	         /*view.setColumns([0, 1,
	                          { calc: "stringify",
	                            sourceColumn: 1,
	                            type: "string",
	                            role: "annotation" },
	                          2,{ calc: "stringify",
		                            sourceColumn: 2,
		                            type: "string",
		                            role: "annotation" },
		                      3,{ calc: "stringify",
		                            sourceColumn: 3,
		                            type: "string",
		                            role: "annotation" },]);*/
	         var options = {
	           curveType: 'function',
	           height: 500,
	           chartArea: {
		           left: '10%',
		           right: '10%'
		       },
	           legend: { 
		           position: 'top',
		           alignment: 'center',
		           maxLines: 10
			   },
			   hAxis: {
			       textStyle: {
		    		   fontSize: 12
			    	},
			    	allowContainerBoundaryTextCufoff: true
		       },
	           colors: aColor,
	           annotations: {
		           textStyle: {
		        	   fontSize: 10
		        	},
		       }
	         };
	         var chart = new google.visualization.LineChart(document.getElementById('<?php echo $sChartId; ?>'));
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