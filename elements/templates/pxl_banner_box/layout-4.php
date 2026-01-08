<div class="pxl-banner pxl-banner4">
	<div class="pxl-banner-inner">
		<?php if(!empty($settings['main_img']['id'])) :
			$img = pxl_get_image_by_size( array(
				'attach_id'  => $settings['main_img']['id'],
				'thumb_size' => '366x540',
			));
			$thumbnail = $img['thumbnail']; ?>
			<div class="pxl-main--image">
				<?php echo pxl_print_html($thumbnail); ?>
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
		<?php endif; ?>
		<?php if(!empty($settings['t_title'])) : ?>
			<div class="pxl-counter--holder">
				<div class="inner-counter ">
					<div class="pxl-counter--number">
			            <span class="pxl-counter--value effect-default" data-duration="2000" data-startnumber="1" data-endnumber="<?php echo esc_attr($settings['t_number']); ?>" data-to-value="<?php echo esc_attr($settings['t_number']); ?>">1</span>
			            <?php if(!empty($settings['t_suffix'])) : ?>
			                <span class="pxl-counter--bsuffix"><?php echo pxl_print_html($settings['t_suffix']); ?></span>
			            <?php endif; ?>
			        </div>
			        <div class="pxl-counter--title"><?php echo esc_html($settings['t_title']); ?></div>
				</div>
		    </div>
		<?php endif; ?>
	</div>
</div>