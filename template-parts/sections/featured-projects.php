<?php
$projects = [];
for ( $i = 1; $i <= 3; $i++ ) {
    $projects[] = [
        'title'    => ve_option( "ve_project{$i}_title" ),
        'subtitle' => ve_option( "ve_project{$i}_subtitle" ),
        'tag'      => ve_option( "ve_project{$i}_tag" ),
        'img'      => ve_option( "ve_project{$i}_img" ) ?: get_template_directory_uri() . "/assets/img/figma/project-{$i}.png",
    ];
}
?>
<section class="tw1-projects-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <h2><?php echo esc_html( ve_option( 've_projects_title' ) ); ?></h2>
            <p><?php echo esc_html( ve_option( 've_projects_desc' ) ); ?></p>
        </div>
        <div class="tw1-projects-grid">
            <?php foreach ( $projects as $i => $p ) : ?>
                <div class="tw1-project-card wow fadeInUp" data-wow-delay="<?php echo esc_attr( ( $i + 1 ) * 100 ); ?>ms">
                    <div class="tw1-project-thumb bg-img" style="background-image:url(<?php echo esc_url( $p['img'] ); ?>);">
                        <span class="tw1-project-tag"><?php echo esc_html( $p['tag'] ); ?></span>
                    </div>
                    <h3><?php echo esc_html( $p['title'] ); ?></h3>
                    <span><?php echo esc_html( $p['subtitle'] ); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
