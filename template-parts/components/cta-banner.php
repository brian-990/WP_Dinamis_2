<?php
$bg      = ve_option( 've_cta_bg' ) ?: get_template_directory_uri() . '/assets/img/bg-img/6.jpg';
$btn_url = ve_option( 've_cta_btn_url' ) ?: site_url( '/contact' );
?>
<section class="ve-cta-banner bg-img" style="background-image:url(<?php echo esc_url( $bg ); ?>);">
    <div class="ve-cta-overlay"></div>
    <div class="container ve-cta-content">
        <div class="row align-items-center">
            <div class="col-12 col-lg-8">
                <h2><?php echo esc_html( ve_option( 've_cta_title' ) ); ?> <span><?php echo esc_html( ve_option( 've_cta_title_hl' ) ); ?></span></h2>
                <p><?php echo esc_html( ve_option( 've_cta_desc' ) ); ?></p>
            </div>
            <div class="col-12 col-lg-4 text-lg-right">
                <a href="<?php echo esc_url( $btn_url ); ?>" class="ve-btn-white"><?php echo esc_html( ve_option( 've_cta_btn_text' ) ); ?></a>
            </div>
        </div>
    </div>
</section>
