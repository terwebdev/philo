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
<table class="table table-bordered text-center">
	<tr class="table-header text-center">
	<?php foreach($aColumns as $sColumn) { ?>
		<th><?php echo $sColumn; ?></th>
	<?php } ?>
	</tr>
	<?php 
	foreach($aRows as $aRow) { ?>
		<tr>
		<?php foreach($aRow as $sItem) { ?>
			<td>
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
 
 

 
 