<?php
	$sChartId = uniqid('pie-chart-'); 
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
	         var data = google.visualization.arrayToDataTable(aData);
	         var view = new google.visualization.DataView(data);

	         var options = {
	           title: '<?php echo $sTitle?>',
	           colors: aColor,
// 	           height: 200,
	           annotations: {
		           textStyle: {
		        	   fontSize: 10
		        	},
		       }
	         };
	         var chart = new google.visualization.PieChart(document.getElementById('<?php echo $sChartId; ?>'));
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