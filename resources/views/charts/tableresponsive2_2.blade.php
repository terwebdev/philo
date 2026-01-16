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

</head>


	<table id="fBug"  class="table-striped table-bordered display dt-responsive wrap" style="width:100%;display:none;">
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
			var fBug = $('#fBug').DataTable( {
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
			new $.fn.dataTable.FixedHeader( fBug );
		}
		$('#fBug').show();
	});

	
</script>