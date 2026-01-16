<?php 
$oUser = Auth::user();

?>
<form action="{{ Request::url() }}" method="post"
	enctype="multipart/form-data" class="mt-1" id="filters" target="_self"
	style="<?php if(5 == $oUser->class) { echo 'display: none;'; }?>">
	<?php 
		$aFiltered = [];
		if(Session::has('filtered')) {
			$aFiltered = Session::get('filtered');
// 			$aFiltered['years'] = [];
// 			$aFiltered['months'] = [];
// 			foreach($aFiltered['month'] as $aMonths) {
// 				array_push($aFiltered['years'], substr($aMonths, 0, 4));
// 				array_push($aFiltered['months'], substr($aMonths, 4, 2));
// 			}
// 			// remove duplicate
// 			$aFiltered['years'] = array_unique($aFiltered['years']);
		}
		// dd($aFiltered);
		$aFilteredLabel = [];
		if(Session::has('filtered-label')) {
			$aFilteredLabel = Session::get('filtered-label');
		}
	?>
	<input type="hidden" name="_token" value="{{ csrf_token() }}">
	<input type="hidden" name="filtered" value="<?php echo htmlentities(json_encode($aFiltered)); ?>">
<!-- 	<div class="btn-group"> -->
<!-- List Periods -->		
	<div class="btn-toolbar" role="toolbar">
		<div class="btn-group ml-1">
        	<button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" id="dropdown-period" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
	        	<?php echo __('report.period'); ?>
	        	<span class="caret"></span>
	        	<img alt="" src="{{ asset('/images/spin.svg') }}" class="filters-loading">
        	</button>
        	<div class="dropdown-menu" aria-labelledby="dropdown-period"  id="filters-period">
				<div class="checkbox dropdown-item">
        			<label>
        				<input type="checkbox" id="selectall" class="toggle-selectall align-middle mr-1" value="all"><strong>เลือก/ไม่เลือก ทั้งหมด</strong>
        			</label>
        		</div>
				<?php
					$aPeriodFiltered = [];
					if(isset($aFiltered['period'])) {
						$aPeriodFiltered = $aFiltered['period'];
					}

					foreach ($init_periods as $aItem) {
						$sChecked = '';
						if(in_array($aItem['period_id'], $aPeriodFiltered)) {
							$sChecked = 'checked';
						}
					?>
					<div class="checkbox dropdown-item" style="width: 350px; border-bottom:1px solid #ccc;">
						<label style="float: left">
						<input type="checkbox" <?php echo $sChecked; ?> class="align-middle mr-1" name="period[]" 
							value="<?php echo $aItem['period_id']; ?>">
							{{ "Q".$aItem['quarter']."/Period ".$aItem['period_id']." ".$aItem['period_name'] }}
							
						</label>

						@if ($aItem['status_id'] == 1)
							<span class="badge badge-pill badge-success" style="float: right">
								มีข้อมูล
							</span>
						@elseif($aItem['status_id'] == 2)
							<span class="badge badge-pill badge-warning" style="float: right">
								กำลังโทร
							</span>
						@elseif($aItem['status_id'] == 3)
							<span class="badge badge-pill badge-secondary" style="float: right">
								รอดำเนินการ
							</span>

						@else
							&nbsp;
						@endif
					</div>
				<?php
					}
				?>
        	</div>
		</div>	
<!-- List Periods -->
<!-- List Regions -->		
        <div class="btn-group ml-1">
        	<button  class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" id="dropdown-region" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			    <?php echo __('report.region'); ?>
	        	<span class="caret"></span>
			    <img alt="" src="{{ asset('/images/spin.svg') }}" class="filters-loading">
			  </button >
        	<div class="dropdown-menu" aria-labelledby="dropdown-region" id="filters-region">
        		<div class="checkbox dropdown-item">
        			<label>
        			<input type="checkbox" id="selectall" class="toggle-selectall align-middle mr-1" value="all"><strong>เลือก/ไม่เลือก ทั้งหมด</strong>
        			</label>
        		</div>
        		<?php 

	        		$aRegionsFiltered = [];

	        		if(isset($aFiltered['region'])) {
						$aRegionsFiltered = $aFiltered['region'];
	        		}

					foreach ($init_regions as $aItem) {
						$sChecked = '';
						// if(in_array($aItem['region_id'], $aRegionsFiltered)) {
						// 	$sChecked = 'checked';
						// }
					?>
					<div class="checkbox dropdown-item">
						<label>
						<input type="checkbox" <?php echo $sChecked; ?> class="align-middle mr-1" name="region[]" value="<?php echo $aItem['region_id']; ?>">
						<?php echo $aItem['region_name']; ?>
						</label>
					</div>
					<?php
        			}
        		?>

				@foreach ($init_regions as $aItem)

					<div class="checkbox dropdown-item">
						<label>
						<input type="checkbox" checked class="align-middle mr-1" name="region[]" value="{{ $aItem['region_id'] }}">
							{{ $aItem['region_name'] }}
						</label>
					</div>

				@endforeach

        	</div>
		</div>
<!-- List Regions -->		
<!-- List Zones -->		
        <div class="btn-group ml-1">
        	<button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" id="dropdown-zone" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
	        	<?php echo __('report.zone'); ?>
	        	<span class="caret"></span>
	        	<img alt="" src="{{ asset('/images/spin.svg') }}" class="filters-loading">
        	</button>
        	<div class="dropdown-menu" aria-labelledby="dropdown-zone" id="filters-zone">
        		<div class="checkbox">
        			<label>
        			<input type="checkbox" id="selectall" class="toggle-selectall align-middle mr-1" value="all"><strong>เลือก/ไม่เลือก ทั้งหมด</strong>
        			</label>
        		</div>
        		<?php 
	        		$aZonesFiltered = [];
	        		if(isset($aFiltered['zone'])) {
						$aZonesFiltered= $aFiltered['zone'];
					}
					foreach ($init_zones as $aItem) {
						$sChecked = '';
						// if(in_array($aItem['zone'], $aZonesFiltered)) {
						// 	$sChecked = 'checked';
						// }
					?>
					<div class="checkbox">
						<label>
						<input type="checkbox" <?php echo $sChecked; ?> class="align-middle mr-1" name="zone[]" value="<?php echo $aItem['zone']; ?>">
							<?php echo $aItem['zone_th']; ?>
						</label>
					</div>
					<?php
        			}
        		?>
        	</div>
		</div>
<!-- List Zones -->		
<!-- List Branches -->
        <div class="btn-group ml-1">
        	<button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" id="dropdown-branch" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
	        	<?php echo __('report.branch'); ?>
	        	<span class="caret"></span>
	        	<img alt="" src="{{ asset('/images/spin.svg') }}" class="filters-loading">
        	</button>
        	<div class="dropdown-menu" aria-labelledby="dropdown-branch" id="filters-branch">
        		<div class="form-group">
        			<input type="text" id="fsearch" class="form-control form-control-customize w-90"  value="" placeholder="ค้นหา.." onkeyup="filterBranchSearch()">
        		</div>
        		<div class="checkbox">
        			<label>
        			<input type="checkbox" id="selectall" class="toggle-selectall align-middle mr-1" value="all"><strong>เลือก/ไม่เลือก ทั้งหมด</strong>
        			</label>
        		</div>
				<?php 
        			$aBranchesFiltered = [];
        			if(isset($aFiltered['branch'])) {
						$aBranchesFiltered = $aFiltered['branch'];
        			}
					foreach ($init_branches as $aItem) {
						$sChecked = '';
						// if(in_array($aItem['branch_id'], $aBranchesFiltered)) {
						// 	$sChecked = 'checked';
						// }
					?>
					<div class="checkbox">
						<label>
						<input type="checkbox" <?php echo $sChecked; ?> class="align-middle mr-1" name="branch[]" value="<?php echo $aItem['branch_id']; ?>">
						<?php echo $aItem['branch_name']; ?>
						</label>
					</div>
					<?php
        			}
        		?>
        	</div>
        </div>
<!-- List Branches -->
		<div class="btn-group ml-1">
			<button type="button" onclick="submitForm('{{ Request::url() }}')" class="btn btn-sm btn-primary"><?php echo __('report.filter-btn'); ?></button>
		</div>
		<!-- 
		<div class="btn-group ml-1">
			<a type="button" href="<?php //echo url('/export'); ?>" class="btn btn-sm btn-success"><?php //echo __('report.export-btn-pdf'); ?></a>
		</div>
		 -->
	</div>
</form>
<div class="row mt-1">
	<div class="col-md-12">
		<?php 
			$aItems = $aFiltered;
// 			unset($aItems['month']);
			unset($aItems['_token']);
			$aRegionsLabel = array_pluck($init_regions, 'region_name', 'region_id');
			$aDealersLabel = array_pluck($init_dealers, 'dealer_name', 'dealer_id');
			$aBranchesLabel = array_pluck($init_branches, 'branch_name', 'branch_id');
			/*if('loyalty' == $sSubReportName) {
				unset($aItems['zone']);
				unset($aItems['branch']);
			}*/
			// sort($aItems);
			$i = 0;
			$divhide='<div id="displayfilter" style="display:none;">';
			foreach ($aItems as $sKey => $oItem) {
				$sColor = '#253031';
				if(is_array($oItem)) {
					foreach ($oItem as $oValue) {
						$i= $i+1;
						if(99 == $oValue) {
							continue;
						}
						switch ($sKey) {
							case 'region' :
								$sColor = '#235789';
								$oValue = 'BLOCK '.$aRegionsLabel[$oValue];
							break;
							case 'zone' :
								$sColor = '#018e42';
								$oValue = 'TR '.$oValue;
							break;
							case 'branch' :
								$sColor = '#a90707';
								$oValue = $aBranchesLabel[$oValue];
							break;
							case 'dealer' :
								$sColor = '#DE10EF';
								$oValue = $aDealersLabel[$oValue];
							break;
							case 'biweek' :
								$sColor = '#161925';
								$oValue = __('report.biweek'.$oValue);
							break;
							case 'month' :
								$sColor = '#161925';
								$oValue = __('month.'.$oValue);
							break;
							case 'period' :
								$sColor = '#df5e88';
								$oValue = __('report.period_'.$oValue);
							break;
							case 'year' :
								$sColor = '#161925';
							break;
							
						}
// 						$sMonth = date('F', mktime(0,0,0,$m, 1, date('Y')));
						if($i<=20){
							echo '<label class="mr-1"><span class="label" style="background-color:'.$sColor.'; font-size: 0.7rem;">'.$oValue.'</span></label>';
						}else{
							$divhide = $divhide . '<label class="mr-1"><span class="label" style="background-color:'.$sColor.'; font-size: 0.7rem;">'.$oValue.'</span></label>';
						}
					}
				} else {
// 					echo '<span class="label label-primary">'.$oItem.'</span>';
				}
			}

			if($i>20){

				$divhide = $divhide . '<button type="button" id="btnhide" onclick="hidedisplay()" class="btn btn-outline-secondary btn-sm">แสดงน้อยลง...</button>';
				$divhide = $divhide . '</div>';
				echo($divhide);
				echo '<button type="button" id="btnmore" onclick="showmore()" class="btn btn-outline-secondary btn-sm">แสดงทั้งหมด...</button>';
			}

		?>
	</div>
</div>
<script>
	function showmore(){
		var disp = $('#displayfilter');
		disp.show();
		$('#btnmore').hide();
	}

	function hidedisplay(){
		var disp = $('#displayfilter');
		disp.hide();
		$('#btnmore').show();
	}

	function submitForm(action) {
	    var form = document.getElementById('filters');
	    form.action = action;
	    form.submit();
	  }
	$(document).on('click', 'form#filters .dropdown-menu', function (e) {
	  e.stopPropagation();
	});

	function filterSearch() {
		  var input, filter, ul, li, a, i;
		  filter = $('#fsearch').val();
		  a = $('div#filters-dealer .checkbox');
		  for (i = 0; i < a.length; i++) {
		    txtValue = a[i].textContent || a[i].innerText;

		    if (txtValue.toUpperCase().indexOf(filter) > -1) {
		      a[i].style.display = "";
		    } else {
		      a[i].style.display = "none";
		    }
		  }
		} 

		function filterBranchSearch() {
		  var input, filter, ul, li, a, i;
		  filter = $('#fsearch').val();
		  a = $('div#filters-branch .checkbox');
		  for (i = 0; i < a.length; i++) {
		    txtValue = a[i].textContent || a[i].innerText;

		    if (txtValue.toUpperCase().indexOf(filter) > -1) {
		      a[i].style.display = "";
		    } else {
		      a[i].style.display = "none";
		    }
		  }
		} 		
</script>