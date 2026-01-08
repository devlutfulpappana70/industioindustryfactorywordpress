<?php if(isset($settings['lists_lv3']) && !empty($settings['lists_lv3']) && count($settings['lists_lv3'])):
?>
    <div class="pxl-list-meta pxl-list-meta3">
    	<div class="pxl-meta-inner">
    		<?php foreach ($settings['lists_lv3'] as $key => $value):
    		 	?>
	            <div class="pxl-item <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
	            	 <div class="pxl-item--title">
		                <?php echo pxl_print_html($value['title_lv3'])?>
	                </div>
	            </div>
	        <?php endforeach; ?>
    	</div>
    </div>
<?php endif; ?>