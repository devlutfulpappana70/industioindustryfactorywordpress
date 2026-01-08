<div class="pxl-banner pxl-banner1">
	<div class="pxl-banner-inner">
		<?php if(!empty($settings['main_img']['id'])) :
			$img = pxl_get_image_by_size( array(
				'attach_id'  => $settings['main_img']['id'],
				'thumb_size' => 'full',
			));
			$thumbnail = $img['thumbnail']; ?>
			<div class="pxl-main--image">
				<?php echo pxl_print_html($thumbnail); ?>
			</div>
		<?php endif; ?>
		<?php if(!empty($settings['t_title'])) : ?>
			<div class="pxl-counter--holder">
				<div class="inner-counter bg-image" <?php if(!empty($settings['bg_counter']['id'])) { ?>style="background-image: url(<?php echo esc_url($settings['bg_counter']['url']); ?>);"<?php } ?>>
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