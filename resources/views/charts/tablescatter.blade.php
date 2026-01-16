<?php
	$sChartId = uniqid('table-chart-'); 
?>
<?php 
	$aColumns = $sData['columns'];
	$aRows = $sData['rows'];
	 
	if(0 >= count($aColumns)) {
		echo 'No Data';
		return;
	}
?>
<!-- 
<small>
<table class="table table-bordered text-center table-sm" >
	<tr class="table-header text-center">
	<?php foreach($aColumns as $sColumn) { ?>
		<th><?php echo $sColumn; ?></th>
	<?php } ?>
	</tr>
 
 	<?php
	foreach($aRows as $aRow) { ?>
		<tr>
		<?php foreach($aRow as $sItem) { ?>
			<td	>
			<?php 
			//echo number_format((float)$sItem, 2, '.', ''); 
			echo $sItem;
// 			echo strtoupper($sItem);
			
			?>
			</td>
		<?php } ?>
		</tr>
	<?php } ?>
 
</table>
</small>
 -->  
 
 
 <table class="table table-bordered text-center table-sm" >
	<tr class="table-header text-center">
	<?php foreach($aColumns as $sColumn) { ?>
		<th><?php echo $sColumn; ?></th>
	<?php } ?>
	</tr>
 
 	<?php
	foreach($aRows as $aRow) { ?>
		<tr>
		<?php foreach($aRow as $sItem) { ?>
			 <?php 
			 switch ($sItem) {
			 	case 'แก้ไขด่วน':
			 		$oColorText = 'class="bg-danger text-white"';
			 		break;
			 	case 'แก้ไข':
			 		$oColorText = 'class="bg-warning text-white"';
			 		break;
			 	case 'รักษาและประชาสัมพันธ์':
			 		$oColorText = 'class="bg-info text-white"';
			 		break;
			 	case 'รักษาไว้':
			 		$oColorText = 'class="bg-success text-white"';
			 		break;
			 	default:
			 		$oColorText = ' ';
			 }
			 ?>
			<td <?php echo $oColorText;?>>
				<?php 
				//echo number_format((float)$sItem, 2, '.', ''); 
				echo $sItem;
	// 			echo strtoupper($sItem);
				
				?>
			</td>
		<?php } ?>
		</tr>
	<?php } ?>
 
</table>

 