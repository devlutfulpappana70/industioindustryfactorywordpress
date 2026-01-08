<div class="pxl-cliptext <?php echo esc_attr( $settings['pxl_animate'] ); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-item--inner">
        <div class="number-text">
            <?php if(!empty($settings['number_text'])) : ?>
                <span class="pxl-item--number"><?php echo esc_html($settings['number_text']); ?></span>
            <?php endif; ?>
            <?php if(!empty($settings['suffix'])) : ?>
                <span class="pxl-item--suffix"><?php echo esc_html($settings['suffix']); ?></span>
            <?php endif; ?>
        </div>
        <?php if(!empty($settings['title'])) : ?>
            <h3 class="pxl-item--title"><?php echo esc_html($settings['title']); ?></h3>
        <?php endif; ?>
    </div>
</div>