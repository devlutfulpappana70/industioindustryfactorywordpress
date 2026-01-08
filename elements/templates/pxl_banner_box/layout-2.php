<div class="pxl-banner pxl-banner2">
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
				<div class="inner-counter">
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
	    <?php if(!empty($settings['video_link'])) : ?>
	        <div class="btn-video-wrap">
	            <a class="pxl-btn-video pxl-action-popup" href="<?php echo esc_url($settings['video_link']); ?>" <?php if(!empty($settings['bg_video']['id'])) { ?>style="background-image: url(<?php echo esc_url($settings['bg_video']['url']); ?>);"<?php } ?>>
	                <?php if ( $settings['icon_type'] == 'icon' && !empty($settings['pxl_icon']['value']) ) : ?>
	                        <?php \Elementor\Icons_Manager::render_icon( $settings['pxl_icon'], [ 'aria-hidden' => 'true', 'class' => '' ], 'i' ); ?>
	                <?php endif; ?>
	                <?php if ( $settings['icon_type'] == 'image' && !empty($settings['icon_image']['id']) ) : ?>
	                        <?php $img_icon  = pxl_get_image_by_size( array(
	                                'attach_id'  => $settings['icon_image']['id'],
	                                'thumb_size' => 'full',
	                            ) );
	                            $thumbnail_icon    = $img_icon['thumbnail'];
	                        echo pxl_print_html($thumbnail_icon); ?>
	                <?php endif; ?>
	            </a>
	        </div>
	    <?php endif; ?>
	</div>
</div>