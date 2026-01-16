<?php
$sChartId = uniqid('column-chart-');
?>
 
<div id="<?php echo $sChartId; ?>" class="chart"></div>
<div id="legends"></div>
<script>
	$(document).ready(function() {
		// Load the Visualization API and the corechart package.
	     google.charts.load('46', {'packages':['corechart']});
	  // Set a callback to run when the Google Visualization API is loaded.
	     google.charts.setOnLoadCallback(drawChart);

	     function drawChart() {
	    	 var aDataSet = JSON.parse('<?php echo $sData?>');
	    	 //console.log(aDataSet);
	    	 var aData = aDataSet.data;
	    	 var aColumnsConfig = aDataSet.columns_config;
	    	 var aColors = aDataSet.color;
	         var data = google.visualization.arrayToDataTable(aData);
	         var formatter = new google.visualization.NumberFormat({pattern:'0.0'});
			 
	          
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
             data = view.toDataTable();   /* important */
        
	         var options = { 
	        		 
	        		 seriesType: 'bars',
	        	       series: {
			         0 : {
		     			type: 'line' ,/* important */
		     			lineWidth :5,
		     			//lineDashStyle: [10,8]
		     	      },
				     1 : {
				     	type: 'line' ,/* important */
				     	lineWidth :5,
				     	//lineDashStyle: [10,8]
				     }		     	      
	        	    },
	        	    curveType: 'function',
	           title: '<?php //echo $sTitle?>',
	           titlePosition: 'out',
	           titleTextStyle: {
	               //color: <string>,    // any HTML string color ('red', '#cc00cc')
	               //fontName: <string>, // i.e. 'Times New Roman'
	               fontSize: 20 // 12, 18 whatever you want (don't specify px)
	               //bold: <boolean>,    // true or false
	               //italic: <boolean>   // true of false
	           },
	           chartArea: {
		    	   top: 50,
		    	   height: '50%' ,
		    	    
		    	},
	           colors: aColors,
 	          // width: 1024,
				<?php 
					if(isset($iHeight)) {
						echo 'height: '.$iHeight.',';
					} else {
						echo 'height: 500,';
					}
				?>
 	          // bar: {groupWidth: "60%"},
				 
	           legend:{
			           position: 'bottom',
			           textStyle: 
				           {
				           //color: 'blue', 
				           fontSize: 16
				           }
			           }
	           ,
	           
			   <?php
				   if(isset($bStacked)) {
				   		echo 'isStacked: "'.$bStacked.'",';
				   }
			   ?>
			    
	           vAxis: {
// 		           minValue: 0,
// 		           logScale:true,
					viewWindow: {
					            //  max:100
					            },
					 textStyle: {
						 fontSize: 16,  
						 
							    },
					//maxValue: 100.0,
					
					format: '0.0',
					
		       }, 
		       hAxis: {   
			       	textStyle: {
		    		   fontSize: 12,
		    		    
		    		   
			    	},
			    	format: '0.00',
			    		 slantedText:true,
			             slantedTextAngle:45,
				    	
		       },
		       tooltip: {
		    	   	textStyle: {
		    		   fontSize: 16
			    	},
			   },
	           annotations: {
		           textStyle: {
		        	   fontSize: 12,
		        	   color: '#333333',
		        	},
		        	alwaysOutside: true,
		        	numberFormats: '0.00'
		       },
		       
    	      
	         };
	         var chart = new google.visualization.ColumnChart(document.getElementById('<?php echo $sChartId; ?>')); 
	         chart.draw(view, options);
	         
	        var columns = [];
	 		var series = {}; 
	 		for (var i = 0; i < data.getNumberOfColumns(); i++) { 
	 			columns.push(i);
	 			if (i > 0) {
	 				series[i - 1] = {};
	 			}
	 		}
	 		google.visualization.events.addListener(chart, 'select', function () {
	 			 var aData = aDataSet.data;
		    	 var aColumnsConfig = aDataSet.columns_config;
		    	  
// 	 			console.log(aColumnsConfig);   
	 			var sel = chart.getSelection(); 
	 			// if selection length is 0, we deselected an element	 
	 			if (sel.length > 0) {
	 				// if row is undefined, we clicked on the legend
	 				if (sel[0].row === null) {
	 					var col = sel[0].column; 
	 					if (columns[col] == col) {
	 						 
	 						// hide the data series
	 						columns[col] = {
	 							label: data.getColumnLabel(col),
	 							type: data.getColumnType(col),
	 							calc: function () {
	 								return null;
	 							}, 
	 						 
	 						}; 
	 					
	 						// grey out the legend entry
	 						series[col - 1].color = '#CCCCCC';
	 						
	 					}
	 					else {
	 					 
	 						// show the data series		
 	 						columns[col] = col;
							console.log(columns);
 	 					 	 					 
 	 						series[col - 1].color = null;
 	 						 
 	 						
	 					}
	 					var view = new google.visualization.DataView(data);
	 					
	 					view.setColumns(columns);
	 					
	 					chart.draw(view, options); 
	 										 
		 			}
	 			}
		 	});
		 	
	 		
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