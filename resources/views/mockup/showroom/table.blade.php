<h4 class="ml-3">Score By Dealer</h4>

<table class="table table-bordered table-plain">
	<thead>
									                			
		<tr>
			<th class="bg-header-region" >Region</th>
			<th class="bg-header-region" >Dealer Name</th>
			<th class="bg-header-region" colspan="2"><?php echo $topic;?> Score</th>
			<th class="bg-header-region" >Service Initiation</th>
			<th class="bg-header-region" >Service Advisor</th>
			<th class="bg-header-region" >Service Facility</th>
			<th class="bg-header-region" >Vehicle Pickup</th>
			<th class="bg-header-region" >Service Quality</th>
			<th class="bg-header-region">Rank</th>
		</tr>
											
	</thead>
	<tbody>
		<tr>
			<td> <?php echo $region;?> </td>	
			<td> <a href="{{ route('csi-dealer',['topic' => $topic] ) }}">Dealer Name 1 </a></td>	
			<td> <?php echo rand(950,980);?> </td>
			<td> <i class="fas fa-chevron-up fa-2x text-success"></i> </td>
			<td> <?php echo rand(800,980);?> </td>	
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			
			<td> 1 </td>
		</tr>
		
		<tr>
			<td> <?php echo $region;?> </td>	
			<td> <a href="{{ route('csi-dealer',['topic' => $topic] ) }}">Dealer Name 2 </td>	
			<td> <?php echo rand(900,949);?> </td>
			<td> <i class="fas fa-chevron-up fa-2x text-success"></i> </td>
			<td> <?php echo rand(800,980);?> </td>	
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			
			<td> 2 </td>
		</tr>

		<tr>
			<td> <?php echo $region;?> </td>	
			<td> <a href="{{ route('csi-dealer',['topic' => $topic] ) }}">Dealer Name 3 </td>	
			<td> <?php echo rand(900,949);?> </td>
			<td> <i class="fas fa-chevron-up fa-2x text-success"></i> </td>
			<td> <?php echo rand(800,980);?> </td>	
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			<td> <?php echo rand(800,980);?> </td>
			
			<td> 3 </td>
		</tr>
	</tbody>
</table>


