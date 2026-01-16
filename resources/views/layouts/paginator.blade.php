<nav aria-label="" class="nav-pagination">
	<span><?php echo __('pagination.total_rows').': '.number_format($iTotalRows).' '.__('pagination.rows');?></span>
	<span><?php echo __('pagination.total_pages').': '.number_format($iTotalPages).' '.__('pagination.pages');?></span>
  <ul class="pagination">
  <?php foreach($aLinks as $aLink) { 
    		$sActive = '';
    		if($iCurrentPage == $aLink['iPage']) {
    			$sActive = 'active';
    		}	
    	?>
    <li class="page-item <?php echo $sActive; ?>">
    	<a class="page-link" href="<?php echo $aLink['sUrl']; ?>">
    		<?php echo $aLink['iPage']; ?>
    	</a>
    </li>
   <?php } ?>
  </ul>
</nav>