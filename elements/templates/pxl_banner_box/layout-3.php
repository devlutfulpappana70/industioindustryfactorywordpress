<div class="pxl-banner pxl-banner3">
	<div class="pxl-banner-inner">
		<?php if(!empty($settings['main_img']['id'])) :
			$img = pxl_get_image_by_size( array(
				'attach_id'  => $settings['main_img']['id'],
				'thumb_size' => '580x710',
			));
			$thumbnail = $img['thumbnail']; ?>
			<div class="pxl-main--image">
				<?php echo pxl_print_html($thumbnail); ?>
			</div>
		<?php endif; ?>
		<?php if(!empty($settings['img_holder']['id'])) :
			$img = pxl_get_image_by_size( array(
				'attach_id'  => $settings['img_holder']['id'],
				'thumb_size' => 'full',
			));
			$thumbnail = $img['thumbnail']; ?>
			<div class="pxl-img--holder">
				<?php echo pxl_print_html($thumbnail); ?>
			</div>
		<?php endif; ?>
	</div>
</div>