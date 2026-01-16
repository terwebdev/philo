<?php
$oUser = Auth::user();
//dd($oUser->class);

?>


<form action="{{ Request::url() }}" method="post"
	enctype="multipart/form-data" class="mt-1" id="filters" target="_self"
	style="<?php /*if(2 == $oUser->class) { echo 'display: none;'; }*/?>">
	<?php 
	 
		$aFiltered = [];
		if(Session::has('filtered')) {
			$aFiltered = Session::get('filtered');
			 
		}
		
// 		dd($aFiltered);
	?>
	 <?php  //dd($aFiltered, json_encode($aFiltered) );?> 
	<input type="hidden" name="_token" value="{{ csrf_token() }}">
	<input type="hidden" name="filtered" value="<?php echo htmlentities(json_encode($aFiltered)); ?>">
<!-- 	<div class="btn-group"> -->
	<div class="btn-toolbar" role="toolbar">
        <div class="btn-group rounded border border-dark">
        	<button  class="btn btn-outline-light btn-sm dropdown-toggle text-dark" type="button" id="dropdown-region" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			    <?php echo __('report.region'); ?>
	        	<span class="caret"></span>
			    <img alt="" src="{{ asset('/images/spin.svg') }}" class="filters-loading">
			  </button >
        	<div class="dropdown-menu" aria-labelledby="dropdown-region" id="filters-region">
	        	<div class="checkbox dropdown-item">
					<label>
					<input type="checkbox" class="toggle-selecetd-all align-middle mr-1" name="region[]" value="all" >
						เลือกทั้งหมด
					</label>
				</div>
			 	
        		<?php 
	        		$aRegionsFiltered = [];
	        		if(isset($aFiltered['region'])) {
	        			$aRegionsFiltered = $aFiltered['region'];
	        		}
	        		
	        	 
	        		foreach ($init_regions as $aItem) {
						$sChecked = '';
						 
						 if(in_array($aItem['region'], $aFiltered['region'])) {
							$sChecked = 'checked';
						} 
						 
					?>
					<div class="checkbox dropdown-item">
						<label>
						<input type="checkbox" <?php echo $sChecked; ?> class="align-middle mr-1" name="region[]" value="<?php echo $aItem['region']; ?>">
						<?php //echo 'ภูมิภาคที่ '.$aItem['region_name']."/".'Region '.$aItem['region_name']; ?>
						 <?php echo $aItem['region']; ?>
						</label>
					</div>
					<?php 
        			}
        		?>
        	</div>  
        </div>
        
         
        <div class="btn-group rounded border border-dark ml-2" >
        	<button  class="btn btn-outline-light btn-sm dropdown-toggle text-dark" type="button" id="dropdown-zone" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			    <?php echo __('report.zone'); ?>
	        	<span class="caret"></span>
			    <img alt="" src="{{ asset('/images/spin.svg') }}" class="filters-loading">
			  </button >
        	<div class="dropdown-menu" aria-labelledby="dropdown-zone" id="filters-zone">
 	        	<div class="checkbox dropdown-item">
					<label>
					<input type="checkbox" class="toggle-selecetd-all align-middle mr-1" name="zone[]" value="all" >
						เลือกทั้งหมด
					</label>
				</div>
        		<?php 
	        		$aZonesFiltered = [];
	        		if(isset($aFiltered['zone'])) {
	        			$aZonesFiltered = $aFiltered['zone'];
	        		}
	        		
	        		foreach ($init_zones as $aItem) {
						$sChecked = '';
						 
						 if(in_array($aItem['zone'], $aFiltered['zone'])) {
							$sChecked = 'checked';
						} 
					?>
					<div class="checkbox dropdown-item">
						<label>
						<input type="checkbox" <?php echo $sChecked; ?> class="align-middle mr-1" name="zone[]" value="<?php echo $aItem['zone']; ?>">
						<?php //echo 'ภูมิภาคที่ '.$aItem['zone_name']."/".'zone'.$aItem['zone_name']; ?>
						 <?php echo $aItem['zone']; ?>
						</label>
					</div>
					<?php 
        			}
        		?>
        	</div>  
        </div>	
  
        
 
        
        <div class="btn-group ml-2">
			<button type="button" onclick="submitForm('{{ Request::url() }}')" class="btn btn-sm btn-primary "><?php echo __('report.filter-btn'); ?></button>
		</div>		 
         
 
		 
	</div>
</form>

<div class="row mt-1">
	<div class="col-md-12">
		<?php 
		 
	 
// 		if($aFiltered['region'] != array() && $aFiltered['region'][0] == 'all'){
// 			unset($aFiltered['region'][0]);
// 		}
// 		if($aFiltered['zone'] != array() && $aFiltered['zone'][0] == 'all'){
// 			unset($aFiltered['zone'][0]);
// 		}
	 
		 
		
		foreach($aFiltered as $key => $value){
			if(is_array($value)) {
				foreach($value as $array){
					switch ($key) {
						/*case "month":
							$oClass = ' is-danger ';
							$word = __('report.'.$array.'_m');
							break;
						case "year":
							$oClass = ' is-primary ';
							$word = $array;
							break;*/
						case "region":
							$oClass = '#628ACB';
							$word = $array;
							break;
						case "zone":
							$oClass = '#62CB92';
							$word = $array;
							break;		
					}
					
					echo '<label class="mr-1"><span class="label" style="background-color:'.$oClass.'; font-size: 0.7rem;">'.$word.'</span></label>';
				}
			}
		}
		
		
		?>
		
	</div>
</div>


<script>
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
		  //a = $('div#filters-dealer .checkbox');
		  a = $('div#filters-dealer .checkbox');
		  console.log(a);
		  
		  for (i = 0; i < a.length; i++) {
			  
		    txtValue = a[i].textContent || a[i].innerText;
		    console.log(txtValue);
		    console.log(filter);
		    if (txtValue.toLowerCase().indexOf(filter) > -1) {
		      a[i].style.display = "";
		    } else {
		      a[i].style.display = "none";
		    }
		    
		  }
	} 


// 	  $('input[name="region[]').attr('checked', true);


$(document).ready(function () {
    $('.toggle-selecetd-all').click(function (event) {
        
        console.log( this.name); 
        
        if (this.checked) {
            $('input[name="'+this.name+'"]').each(function () { //loop through each checkbox
                $(this).prop('checked', true); //check 
            });
        } else {
            $('input[name="'+this.name+'"]').each(function () { //loop through each checkbox
                $(this).prop('checked', false); //uncheck              
            });
        }

        
    });
});
 
</script>


