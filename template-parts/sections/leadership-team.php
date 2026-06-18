<?php
$team_query = new WP_Query( [
    'post_type'      => 've_team',
    'posts_per_page' => 4,
    'post_status'    => 'publish',
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
] );
$use_cpt = $team_query->have_posts();

$fallback_team = [
    [ 'David Thompson',   'Chief Executive Officer', 'team-1.png' ],
    [ 'Jennifer Lee',     'Chief Strategy Officer',  'team-2.png' ],
    [ 'Marcus Williams',  'Head of Operations',      'team-3.png' ],
    [ 'Rachel Kumar',     'Director of Innovation',  'team-4.png' ],
];
?>
<section class="tw1-team-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <h2><?php echo esc_html( ve_option( 've_team_home_title' ) ); ?></h2>
            <p><?php echo esc_html( ve_option( 've_team_home_desc' ) ); ?></p>
        </div>
        <div class="tw1-team-grid">
            <?php if ( $use_cpt ) : ?>
                <?php while ( $team_query->have_posts() ) : $team_query->the_post();
                    $role  = ve_get_field( 've_team_role', null, '' );
                    $photo = get_the_post_thumbnail_url( null, 've-card' ) ?: get_template_directory_uri() . '/assets/img/figma/team-1.png';
                    ?>
                    <div class="tw1-team-card wow fadeInUp">
                        <div class="tw1-team-photo bg-img" style="background-image:url(<?php echo esc_url( $photo ); ?>);"></div>
                        <h3><?php the_title(); ?></h3>
                        <span><?php echo esc_html( $role ); ?></span>
                    </div>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <?php foreach ( $fallback_team as [ $name, $role, $img ] ) : ?>
                    <div class="tw1-team-card wow fadeInUp">
                        <div class="tw1-team-photo bg-img" style="background-image:url(<?php echo esc_url( get_template_directory_uri() . '/assets/img/figma/' . $img ); ?>);"></div>
                        <h3><?php echo esc_html( $name ); ?></h3>
                        <span><?php echo esc_html( $role ); ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
