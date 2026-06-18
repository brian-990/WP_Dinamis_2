<?php
$services_query = new WP_Query( [
    'post_type'      => 've_service',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );
$use_cpt = $services_query->have_posts();
?>
<section class="ve-section ve-services-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <span class="ve-section-tag"><?php echo esc_html( ve_option( 've_svc_hdr_tag' ) ); ?></span>
            <h2><?php echo esc_html( ve_option( 've_svc_hdr_title' ) ); ?> <span><?php echo esc_html( ve_option( 've_svc_hdr_title_hl' ) ); ?></span></h2>
            <p><?php echo esc_html( ve_option( 've_svc_hdr_desc' ) ); ?></p>
        </div>
        <div class="ve-services-grid">

            <?php if ( $use_cpt ) : ?>
                <?php
                $delay = 100;
                while ( $services_query->have_posts() ) :
                    $services_query->the_post();
                    $icon = ve_get_field( 've_service_icon', null, 'icon-profits' );
                    $link = ve_get_field( 've_service_link', null, get_permalink() );
                    ?>
                    <div class="ve-service-card wow fadeInUp" data-wow-delay="<?php echo absint( $delay ); ?>ms">
                        <div class="ve-service-icon"><i class="<?php echo esc_attr( $icon ); ?>"></i></div>
                        <h4><?php the_title(); ?></h4>
                        <p><?php echo wp_trim_words( get_the_excerpt(), 20 ); ?></p>
                        <a href="<?php echo esc_url( $link ); ?>" class="ve-card-link">Learn more <i class="fa fa-long-arrow-right"></i></a>
                    </div>
                    <?php
                    $delay += 100;
                endwhile;
                wp_reset_postdata();
                ?>

            <?php else : ?>
                <!-- Fallback — shown until Services CPT has posts -->
                <div class="ve-service-card wow fadeInUp" data-wow-delay="100ms">
                    <div class="ve-service-icon"><i class="fa fa-line-chart"></i></div>
                    <h4>Strategic Consulting</h4>
                    <p>Expert guidance to help your business achieve sustainable growth and competitive advantage in the market.</p>
                    <a href="<?php echo esc_url( site_url( '/services' ) ); ?>" class="ve-card-link">Learn more <i class="fa fa-long-arrow-right"></i></a>
                </div>
                <div class="ve-service-card wow fadeInUp" data-wow-delay="200ms">
                    <div class="ve-service-icon"><i class="fa fa-laptop"></i></div>
                    <h4>Digital Transformation</h4>
                    <p>Modernize your operations with cutting-edge technology solutions tailored to your unique needs.</p>
                    <a href="<?php echo esc_url( site_url( '/services' ) ); ?>" class="ve-card-link">Learn more <i class="fa fa-long-arrow-right"></i></a>
                </div>
                <div class="ve-service-card wow fadeInUp" data-wow-delay="300ms">
                    <div class="ve-service-icon"><i class="fa fa-users"></i></div>
                    <h4>Team Development</h4>
                    <p>Build high-performing teams through our comprehensive training and development programs.</p>
                    <a href="<?php echo esc_url( site_url( '/services' ) ); ?>" class="ve-card-link">Learn more <i class="fa fa-long-arrow-right"></i></a>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
