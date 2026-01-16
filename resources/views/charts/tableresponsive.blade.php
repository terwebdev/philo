<?php 
$sChartId = uniqid('table-chart-'); 

$sColumn = $sData['table']['columns'];
$aRows = $sData['table']['rows'];
$aColor = $sData['color'];

if(0 >= count($sColumn)) {
	echo 'No Data';
	return;
}

?>

<head>
	<style>
	.table-responsive-mobile-swot td { 
		/* padding: 12px;  */
		border: 1px solid #ccc; 
	    text-align: left; 
		line-height: 2.5rem !important;
	}
	
	.table-responsive-mobile-swot	thead th:first-child {
		/* border-left: none; */
		width: 15em;
		min-width: 15em;
		max-width: 15em;
	}

	.paragraph-swot {
	/* 	text-indent: 2.50em;  */
		line-height: 1.50em;	
		font-size: calc(10px + 0.35vw);
		color: #3C3C3C;
		text-align: justify;
		letter-spacing: -1.00px;
		text-justify: inter-word;
	}

	.fixed-width{
		width:10% ;
	}
			
	@media 
	only screen and 
	(max-width: 700px){
		.table-responsive-mobile-swot td:nth-child(1){ 
			color: #7C7A7A;
			background-color: #FFFDF7;
		}
		
		
		.table-responsive-mobile td:nth-child(2){
/* 		 	color:coral; */
		}
		
		
		.table-responsive-mobile-swot td.detail { 
			/* make like a "row" */
/* 					border: none; */
			border-bottom: 1px solid #eee; 
			position: relative;
			padding-left: 10%;  
/* 			        background-color: #0099FF; */
			text-align: left; 
		}
		
		.table-responsive-mobile-swot td { 
			border-bottom: 1px solid #eee; 
			position: relative;
			font-weight: 300; 
			text-align: center;
		}
		
		.paragraph-swot {
		/* 	text-indent: 2.50em;  */
			line-height: 1.50em;	
			font-size: calc(10px + 0.95vw);
			color: #3C3C3C;
			text-align: justify;
			letter-spacing: -1.00px;
			text-justify: inter-word;
		}
	
	
	}

.table-responsive-stack tr {
  display: -webkit-box;
  display: -ms-flexbox;
  display: flex;
  -webkit-box-orient: horizontal;
  -webkit-box-direction: normal;
      -ms-flex-direction: row;
          flex-direction: row;
}


.table-responsive-stack td,
.table-responsive-stack th {
   display:block;
/*      
   flex-grow | flex-shrink | flex-basis   */
   -ms-flex: 1 1 auto;
    flex: 1 1 auto;
}

.table-responsive-stack .table-responsive-stack-thead {
   font-weight: bold;
}

@media screen and (max-width: 768px) {
   .table-responsive-stack tr {
      -webkit-box-orient: vertical;
      -webkit-box-direction: normal;
          -ms-flex-direction: column;
              flex-direction: column;
      border-bottom: 3px solid #ccc;
      display:block;
      
   }
   /*  IE9 FIX   */
   .table-responsive-stack td {
      float: left\9;
      width:100%;
   }
}

	</style>
</head>


<table class="table-responsive-mobile table-responsive-mobile-swot mx-auto table-bordered table-striped">
	<thead>
		<tr class="table-header text-center" style="height:50px;">
			<?php foreach($sColumn as $sKey => $column) { ?>
			<th class="text-white fixed-width" style=" background-color:<?php echo $aColor;?>" ><?php echo $column; ?></th>
			<?php } ?>
		</tr>
	</thead>
	<tbody>
	
	
	<?php foreach($aRows as $sKey => $aRows){?>
		<tr>
		<?php foreach($aRows as $sItem){;?>

			<td class="detail fixed-width" >

				<p class="paragraph-swot text-center"> <?php echo $sItem; ?> </p>

			</td>
			
		<?php }?>
		
		</tr>
		
	<?php }?>	
		
	</tbody>
</table>

<script>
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