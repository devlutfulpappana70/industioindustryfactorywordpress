<?php
/**
 * Search Form
 */
?>
<form role="search" method="get" class="search-form pxl-search-form" action="<?php echo esc_url(home_url( '/' )); ?>">
	<div class="searchform-wrap pxl-searchform-wrap">
        <input class="search-field pxl-search-field" type="text" placeholder="<?php esc_attr_e('Search here...', 'industio'); ?>" name="s" class="search-field" />
    	<button type="submit" class="search-submit pxl-search-submit"><i class="flaticon-industio-search"></i></button>
        <div class="pxl-searchform-divider"></div>
    </div>
</form>