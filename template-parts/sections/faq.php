<section class="tw1-faq-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <h2><?php echo esc_html( ve_option( 've_faq_home_title' ) ); ?></h2>
            <p><?php echo esc_html( ve_option( 've_faq_home_desc' ) ); ?></p>
        </div>
        <div class="ve-faq-list">
            <?php for ( $i = 1; $i <= 5; $i++ ) : ?>
                <div class="ve-faq-item">
                    <div class="ve-faq-q">
                        <span><?php echo esc_html( ve_option( "ve_faq_home{$i}_q" ) ); ?></span>
                        <i class="fa fa-chevron-down"></i>
                    </div>
                    <div class="ve-faq-a"><?php echo esc_html( ve_option( "ve_faq_home{$i}_a" ) ); ?></div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
