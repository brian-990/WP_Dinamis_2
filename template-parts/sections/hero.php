<?php
$img_main   = ve_option( 've_hero_img_main' )   ?: get_template_directory_uri() . '/assets/img/figma/hero-team.png';
$btn1_url   = ve_option( 've_hero_btn1_url' )   ?: site_url( '/services' );
$btn2_url   = ve_option( 've_hero_btn2_url' )   ?: site_url( '/about' );
?>
<section class="ve-hero">
    <!-- Left Panel -->
    <div class="ve-hero-left">
        <span class="ve-hero-badge"><?php echo wp_kses_post( ve_option( 've_hero_badge' ) ); ?></span>
        <h1><?php echo esc_html( ve_option( 've_hero_title' ) ); ?> <span class="ve-highlight"><?php echo esc_html( ve_option( 've_hero_title_hl' ) ); ?></span><br><?php echo esc_html( ve_option( 've_hero_title_end' ) ); ?></h1>
        <p><?php echo esc_html( ve_option( 've_hero_desc' ) ); ?></p>
        <div class="ve-hero-btns">
            <a href="<?php echo esc_url( $btn1_url ); ?>" class="ve-btn-primary"><?php echo esc_html( ve_option( 've_hero_btn1_text' ) ); ?> <i class="fa fa-arrow-right"></i></a>
            <a href="<?php echo esc_url( $btn2_url ); ?>" class="ve-btn-ghost"><?php echo esc_html( ve_option( 've_hero_btn2_text' ) ); ?></a>
        </div>
    </div>
    <!-- Right Panel -->
    <div class="ve-hero-right">
        <div class="ve-hero-img-main bg-img"
            style="background-image:url(<?php echo esc_url( $img_main ); ?>);"></div>
        <div class="ve-hero-badge-2">
            <strong><?php echo esc_html( ve_option( 've_hero_badge2_num' ) ); ?></strong>
            <span><?php echo esc_html( ve_option( 've_hero_badge2_label' ) ); ?></span>
        </div>
        <div class="ve-float-card">
            <i class="fa fa-line-chart"></i>
            <div>
                <strong><?php echo esc_html( ve_option( 've_hero_float_num' ) ); ?></strong>
                <span><?php echo esc_html( ve_option( 've_hero_float_label' ) ); ?></span>
            </div>
        </div>
    </div>
</section>
