<?php 
$sChartId = uniqid('table_chart_'); 

$sColumn = $sData['table']['columns'];
$aRows = $sData['table']['rows'];
$aColor = $sData['color'];

if(0 >= count($aRows)) {
	echo 'No Data';
	return;
}

?>

<head>
	<style>
	#<?php echo $sChartId;?> .table-header {
		font-size: calc(10px + 0.35vw) !important;
	}

	#<?php echo $sChartId;?> thead th:first-child,
							 tbody td:first-child {
		/* border-left: none; */
		width: 10em;
		min-width: 10em;
		max-width: 10em;

	}


	#<?php echo $sChartId;?> .paragraph-swot {
	/* 	text-indent: 2.50em;  */	
		font-size: calc(10px + 0.35vw);
		color: #3C3C3C;
		text-align: justify;
		letter-spacing: -0.50px;
		text-justify: inter-word;
	}

	#<?php echo $sChartId;?> .fixed-width{
		/* width:10%; */
		width:5% !important;
	}

	#<?php echo $sChartId;?> .dtr-title {
		font-size: calc(10px + 0.35vw) !important;
	}

	#<?php echo $sChartId;?>_wrapper ul.pagination {
		font-size: calc(10px + 0.35vw) !important;
	}

	#<?php echo $sChartId;?>_wrapper li.page-item.active .page-link{
		background-color:<?php echo $aColor;?> !important;
		border-color: <?php echo $aColor;?> !important;
	}

	</style>
</head>


	<table id="<?php echo $sChartId;?>"  class="table-striped table-bordered display dt-responsive wrap" style="width:100%;display:none;">
		<thead>
			<tr class="table-header text-center" style="height:50px;">
				<?php foreach($sColumn as $sKey => $column) { ?>
					<?php if($sKey != __('report.branch')){ ?>
						<th class="text-white fixed-width" style=" background-color:<?php echo $aColor;?>" ><?php echo __('report.'.$prefix.$column); ?></th>
					<?php }else{ ?>
						<th class="text-white text-center" style="background-color:<?php echo $aColor;?>" ><?php echo $column; ?></th>
					<?php } ?>
				<?php } ?>
				
			</tr>
		</thead>

		<tbody>

			@foreach($aRows as $sKey => $aRows)
				<tr>
					@foreach($aRows as $sItem)
						<td class="detail" >
							<p class="paragraph-swot text-center"> {{ $sItem }} </p>
						</td>
					@endforeach
				</tr>
			@endforeach
			
		</tbody>
	</table>

<script>

	$(document).ready(function(){
		var booleanDT = JSON.parse('<?php echo (empty($datatable)? "false" : $datatable);?>');

		// console.log(booleanDT)
		
		if(booleanDT){
			var <?php echo $sChartId;?> = $('#<?php echo $sChartId;?>').DataTable( {
				rowReorder: {
					selector: 'td:nth-child(1)'
				},
				colReorder: true,
				language: {
					"lengthMenu": "แสดงข้อมูล _MENU_ รายการต่อหน้า",
					"info": "แสดงหน้า _PAGE_ จาก _PAGES_",
					"search": "ค้นหาข้อมูล:",
					"paginate": {
						"first":      "หน้าแรก",
						"last":       "หน้าสุดท้าย",
						"next":       "ถัดไป",
						"previous":   "ก่อนหน้า"
					},
				},
				processing: true,
			});
			new $.fn.dataTable.FixedHeader( <?php echo $sChartId;?> );
		}
		$('#<?php echo $sChartId;?>').show();
	});

	// $(document).ready(function() {

   
	// 	// inspired by http://jsfiddle.net/arunpjohny/564Lxosz/1/
	// 	$('.table-responsive-stack').find("th").each(function (i) {
		
	// 		$('.table-responsive-stack td:nth-child(' + (i + 1) + ')').prepend('<span class="table-responsive-stack-thead">'+ $(this).text() + ':</span> ');
	// 		$('.table-responsive-stack-thead').hide();
	// 	});





	// 	$( '.table-responsive-stack' ).each(function() {
	// 		var thCount = $(this).find("th").length; 
	// 		var rowGrow = 100 / thCount + '%';
	// 		//console.log(rowGrow);
	// 		$(this).find("th, td").css('flex-basis', rowGrow);   
	// 	});




	// 	function flexTable(){
	// 		if ($(window).width() < 768) {
			
	// 		$(".table-responsive-stack").each(function (i) {
	// 		$(this).find(".table-responsive-stack-thead").show();
	// 		$(this).find('thead').hide();
	// 		});
			
			
	// 		// window is less than 768px   
	// 		} else {
			
			
	// 		$(".table-responsive-stack").each(function (i) {
	// 		$(this).find(".table-responsive-stack-thead").hide();
	// 		$(this).find('thead').show();
	// 		});
			
			

	// 		}
	// 		// flextable   
	// 	}      

	// 	flexTable();

	// 	window.onresize = function(event) {
	// 		flexTable();
	// 	};
	// });
</script>