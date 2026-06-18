<?php
$img = ve_option( 've_whyus_img' ) ?: get_template_directory_uri() . '/assets/img/figma/about-office.png';
?>
<section class="ve-section ve-whyus-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-lg-5">
                <div class="ve-whyus-img-wrap wow fadeInLeft" data-wow-delay="100ms">
                    <div class="ve-whyus-img-main bg-img"
                        style="background-image:url(<?php echo esc_url( $img ); ?>);"></div>
                </div>
            </div>
            <div class="col-12 col-lg-7 wow fadeInRight" data-wow-delay="200ms">
                <div class="ve-whyus-content">
                    <span class="ve-section-tag"><?php echo esc_html( ve_option( 've_whyus_tag' ) ); ?></span>
                    <h2><?php echo esc_html( ve_option( 've_whyus_title' ) ); ?> <span><?php echo esc_html( ve_option( 've_whyus_title_hl' ) ); ?></span></h2>
                    <p><?php echo esc_html( ve_option( 've_whyus_desc' ) ); ?></p>
                    <p><?php echo esc_html( ve_option( 've_whyus_desc2' ) ); ?></p>
                    <div class="ve-checklist">
                        <?php
                        $checks = [
                            [ 've_whyus_chk1_title', 've_whyus_chk1_desc', 'fa fa-bullseye' ],
                            [ 've_whyus_chk2_title', 've_whyus_chk2_desc', 'fa fa-lightbulb-o' ],
                            [ 've_whyus_chk3_title', 've_whyus_chk3_desc', 'fa fa-trophy' ],
                        ];
                        foreach ( $checks as [ $title_key, $desc_key, $icon ] ) :
                        ?>
                        <div class="ve-check-item">
                            <i class="<?php echo esc_attr( $icon ); ?> ve-feat-icon"></i>
                            <div>
                                <strong><?php echo esc_html( ve_option( $title_key ) ); ?></strong>
                                <p><?php echo esc_html( ve_option( $desc_key ) ); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
