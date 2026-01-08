<div class="pxl-icon-box pxl-icon-box3 <?php echo esc_attr( $settings['pxl_animate'] ); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-item--inner">
        <div class="pxl-item--feature">
            <div class="bg-mask">
                <?php if(!empty($settings['bg_mask']['id'])) :
                    $img = pxl_get_image_by_size( array(
                        'attach_id'  => $settings['bg_mask']['id'],
                        'thumb_size' => 'full',
                    ));
                    $thumbnail = $img['thumbnail']; ?>
                        <?php echo pxl_print_html($thumbnail); ?>
                <?php endif; ?>
            </div>
            <div class="inner-icon" <?php if(!empty($settings['bg_icon']['id'])) { ?>style="background-image: url(<?php echo esc_url($settings['bg_icon']['url']); ?>);"<?php } ?>>
            </div>
        </div>
        <div class="pxl-iconbox--content">
            <<?php echo esc_attr($settings['title_tag']); ?> class="pxl-item--title el-empty">
                <span><?php echo pxl_print_html($settings['title']); ?></span>
            </<?php echo esc_attr($settings['title_tag']); ?>>
            <?php if(!empty($settings['box_excerpt'])) : ?>
                <div class="pxl-item--excerpt">
                    <?php echo esc_attr($settings['box_excerpt']); ?>
                </div>
            <?php endif; ?>  
        </div>
    </div>
</div>