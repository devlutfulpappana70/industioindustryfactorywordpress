<?php
$widget->add_render_attribute( 'counter', [
    'class' => 'pxl-counter--value '.$settings['effect'].'',
    'data-duration' => $settings['duration'],
    'data-startnumber' => $settings['starting_number'],
    'data-endnumber' => $settings['ending_number'],
    'data-to-value' => $settings['ending_number'],
    'data-delimiter' => $settings['thousand_separator_char'],
] ); ?>
<div class="pxl-counter pxl-counter2 <?php echo esc_attr( $settings['pxl_animate'] ); ?>" data-wow-delay="<?php echo esc_attr($settings['pxl_animate_delay']); ?>ms">
    <div class="pxl-counter--holder pxl-inline-flex">
        <div class="pxl-counter--number pxl-mr-10 <?php echo esc_attr($settings['style_number']) ;?>">
            <span class="pxl-counter--prefix el-empty"><?php echo pxl_print_html($settings['prefix']); ?></span>
            <span <?php pxl_print_html($widget->get_render_attribute_string( 'counter' )); ?>><?php echo esc_html($settings['starting_number']); ?></span>
            <?php if(!empty($settings['suffix'])) : ?>
                <span class="pxl-counter--suffix"><?php echo pxl_print_html($settings['suffix']); ?></span>
            <?php endif; ?>
        </div>
        <?php if(!empty($settings['title_suffix'])) : ?>
            <span class="pxl-suffix-title"><?php echo pxl_print_html($settings['title_suffix']); ?></span>
        <?php endif; ?>
    </div>
    <?php if(!empty($settings['title'])) : ?>
        <div class="pxl-counter--title"><?php echo pxl_print_html($settings['title']); ?></div>
    <?php endif; ?>
</div>