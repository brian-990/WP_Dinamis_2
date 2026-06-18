<?php
$client_files = [
    1 => 'client-bumn.png',
    2 => 'client-bri.png',
    3 => 'client-mandiri.png',
    4 => 'client-bca.png',
    5 => 'client-syailendra.png',
    6 => 'client-astra.png',
];
?>
<section class="tw1-clients-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <h2><?php echo esc_html( ve_option( 've_clients_title' ) ); ?></h2>
            <p><?php echo esc_html( ve_option( 've_clients_desc' ) ); ?></p>
        </div>
        <div class="tw1-clients-grid">
            <?php foreach ( $client_files as $i => $file ) :
                $name = ve_option( "ve_client{$i}_name" );
                $img  = ve_option( "ve_client{$i}_img" ) ?: get_template_directory_uri() . "/assets/img/figma/{$file}";
                ?>
                <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy">
            <?php endforeach; ?>
        </div>
    </div>
</section>
