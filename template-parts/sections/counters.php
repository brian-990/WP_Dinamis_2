<?php
$counters = [
    [
        'count'  => absint( ve_option( 've_counter_clients' ) ),
        'suffix' => ve_option( 've_counter_clients_suffix' ),
        'label'  => ve_option( 've_counter_clients_label' ),
        'delay'  => 100,
    ],
    [
        'count'  => absint( ve_option( 've_counter_assets' ) ),
        'suffix' => ve_option( 've_counter_assets_suffix' ),
        'label'  => ve_option( 've_counter_assets_label' ),
        'delay'  => 200,
    ],
    [
        'count'  => absint( ve_option( 've_counter_countries' ) ),
        'suffix' => ve_option( 've_counter_countries_suffix' ),
        'label'  => ve_option( 've_counter_countries_label' ),
        'delay'  => 300,
    ],
    [
        'count'  => absint( ve_option( 've_counter_awards' ) ),
        'suffix' => ve_option( 've_counter_awards_suffix' ),
        'label'  => ve_option( 've_counter_awards_label' ),
        'delay'  => 400,
    ],
];
?>
<section class="ve-counter-section">
    <div class="container">
        <div class="ve-counter-grid">
            <?php foreach ( $counters as $c ) : ?>
            <div class="ve-counter-item wow fadeInUp" data-wow-delay="<?php echo absint( $c['delay'] ); ?>ms">
                <strong class="counter" data-count="<?php echo absint( $c['count'] ); ?>">0</strong><span><?php echo esc_html( $c['suffix'] ); ?></span>
                <p><?php echo esc_html( $c['label'] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
