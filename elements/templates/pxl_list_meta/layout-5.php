<?php if(isset($settings['lists_lv3']) && !empty($settings['lists_lv3']) && count($settings['lists_lv3'])):
?>
    <div class="pxl-list-meta pxl-list-meta5">
    	<div class="pxl-meta-inner">
    		<?php foreach ($settings['lists_lv3'] as $key => $value):
    		 	?>
	            <div class="pxl-item <?php echo esc_attr($settings['pxl_animate']); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
	            	 <div class="pxl-item--title">
	            	 	<span class="pxl-item-svg">
	            	 		<svg width="27" height="22" viewBox="0 0 27 22" xmlns="http://www.w3.org/2000/svg">
							<path fill-rule="evenodd" clip-rule="evenodd" d="M8.12531 21.5768C7.95942 21.5768 7.82115 21.4662 7.76585 21.3279C7.73824 21.2726 5.36 15.1336 1.68213 12.8107C0.963139 12.3683 0.410188 11.8982 0.631368 10.8473C0.852549 9.82418 1.54393 9.24346 2.78827 8.96691C5.00047 8.49678 7.37863 11.9258 8.26358 13.3362C11.3607 8.82871 17.555 1.74944 26.5699 0.919854C27.0048 0.868873 27.1656 1.51351 26.7635 1.69414C26.6252 1.74944 13.7387 7.63967 8.51237 21.3556C8.42947 21.4938 8.29119 21.5768 8.12531 21.5768Z" fill="#FB8A0A"/>
							</svg>
	            	 	</span>
		                <?php echo pxl_print_html($value['title_lv3'])?>
	                </div>
	            </div>
	        <?php endforeach; ?>
    	</div>
    </div>
<?php endif; ?>