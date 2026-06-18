<?php
$gallery_files = [ 'gallery-1.png', 'gallery-2.png', 'gallery-3.png', 'gallery-5.png', 'gallery-6.png', 'gallery-1.png' ];
?>
<section class="tw1-gallery-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <h2><?php echo esc_html( ve_option( 've_gallery_title' ) ); ?></h2>
            <p><?php echo esc_html( ve_option( 've_gallery_desc' ) ); ?></p>
        </div>
        <div class="tw1-gallery-grid">
            <?php foreach ( $gallery_files as $i => $file ) :
                $n   = $i + 1;
                $img = ve_option( "ve_gallery{$n}_img" ) ?: get_template_directory_uri() . "/assets/img/figma/{$file}";
                ?>
                <div class="bg-img" style="background-image:url(<?php echo esc_url( $img ); ?>);"></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
