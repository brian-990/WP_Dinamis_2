<section class="ve-newsletter-section">
    <div class="container">
        <div class="ve-newsletter-wrap">
            <div class="ve-nl-left">
                <i class="fa fa-envelope-o"></i>
                <div>
                    <h3><?php echo esc_html( ve_option( 've_nl_title' ) ); ?></h3>
                    <p><?php echo esc_html( ve_option( 've_nl_desc' ) ); ?></p>
                </div>
            </div>
            <div class="ve-nl-right">
                <form class="ve-nl-form" action="#" method="post">
                    <input type="email" placeholder="<?php echo esc_attr( ve_option( 've_nl_placeholder' ) ); ?>" required>
                    <button type="submit"><?php echo esc_html( ve_option( 've_nl_btn_text' ) ); ?></button>
                </form>
            </div>
        </div>
    </div>
</section>
