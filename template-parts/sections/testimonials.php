<?php
$testi_query = new WP_Query( [
    'post_type'      => 've_testimonial',
    'posts_per_page' => 3,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );
$use_cpt = $testi_query->have_posts();
?>
<section class="ve-section ve-testimonials-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <span class="ve-section-tag"><?php echo esc_html( ve_option( 've_testi_tag' ) ); ?></span>
            <h2><?php echo esc_html( ve_option( 've_testi_title' ) ); ?> <span><?php echo esc_html( ve_option( 've_testi_title_hl' ) ); ?></span></h2>
        </div>
        <div class="ve-testi-grid">

            <?php if ( $use_cpt ) : ?>
                <?php
                $delays = [ 100, 250, 400 ];
                $i = 0;
                while ( $testi_query->have_posts() ) :
                    $testi_query->the_post();
                    $name   = ve_get_field( 've_client_name', null, get_the_title() );
                    $role   = ve_get_field( 've_client_role', null, '' );
                    $avatar = ve_get_field( 've_client_avatar', null, get_the_post_thumbnail_url( null, 've-square' ) );
                    $rating = (int) ve_get_field( 've_rating', null, 5 );
                    $stars  = str_repeat( '&#9733;', $rating ) . str_repeat( '&#9734;', 5 - $rating );
                    ?>
                    <div class="ve-testi-card wow fadeInUp" data-wow-delay="<?php echo absint( $delays[ $i ] ?? 100 ); ?>ms">
                        <i class="fa fa-quote-left ve-testi-quote"></i>
                        <div class="ve-testi-stars"><?php echo $stars; ?></div>
                        <p><?php echo wp_kses_post( get_the_content() ); ?></p>
                        <div class="ve-testi-author">
                            <?php if ( $avatar ) : ?>
                                <div class="ve-testi-avatar bg-img"
                                    style="background-image:url(<?php echo esc_url( $avatar ); ?>);"></div>
                            <?php endif; ?>
                            <div>
                                <strong><?php echo esc_html( $name ); ?></strong>
                                <span><?php echo esc_html( $role ); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php
                    $i++;
                endwhile;
                wp_reset_postdata();
                ?>

            <?php else : ?>
                <!-- Fallback — shown until Testimonials CPT has posts -->
                <div class="ve-testi-card wow fadeInUp" data-wow-delay="100ms">
                    <i class="fa fa-quote-left ve-testi-quote"></i>
                    <div class="ve-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p>Working with this team has been transformative for our business. Their strategic insights and professional approach delivered results beyond our expectations.</p>
                    <div class="ve-testi-author">
                        <div class="ve-testi-avatar bg-img"
                            style="background-image:url(<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/figma/testimonial-1.png);"></div>
                        <div><strong>Sarah Johnson</strong><span>CEO, TechCorp</span></div>
                    </div>
                </div>
                <div class="ve-testi-card wow fadeInUp" data-wow-delay="250ms">
                    <i class="fa fa-quote-left ve-testi-quote"></i>
                    <div class="ve-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p>The expertise and dedication of this team helped us navigate complex challenges and achieve remarkable growth in a competitive market.</p>
                    <div class="ve-testi-author">
                        <div class="ve-testi-avatar bg-img"
                            style="background-image:url(<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/figma/testimonial-2.png);"></div>
                        <div><strong>Michael Chen</strong><span>Director of Operations, GlobalCo</span></div>
                    </div>
                </div>
                <div class="ve-testi-card wow fadeInUp" data-wow-delay="400ms">
                    <i class="fa fa-quote-left ve-testi-quote"></i>
                    <div class="ve-testi-stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                    <p>Their innovative solutions and collaborative approach made all the difference. We achieved our digital transformation goals ahead of schedule.</p>
                    <div class="ve-testi-author">
                        <div class="ve-testi-avatar bg-img"
                            style="background-image:url(<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/figma/testimonial-3.png);"></div>
                        <div><strong>Emily Rodriguez</strong><span>VP Innovation, Future Systems</span></div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
