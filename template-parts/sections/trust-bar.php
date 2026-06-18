<?php
$trust_items = [
    [ 'fa fa-shield',       've_trust_1' ],
    [ 'fa fa-check-circle', 've_trust_2' ],
    [ 'fa fa-users',        've_trust_3' ],
    [ 'fa fa-lock',         've_trust_4' ],
    [ 'fa fa-trophy',       've_trust_5' ],
    [ 'fa fa-globe',        've_trust_6' ],
];
?>
<div class="ve-trust-bar">
    <div class="ve-trust-inner">
        <?php foreach ( $trust_items as [ $icon, $key ] ) : ?>
            <span><i class="<?php echo esc_attr( $icon ); ?>"></i> <?php echo esc_html( ve_option( $key ) ); ?></span>
        <?php endforeach; ?>
        <?php foreach ( $trust_items as [ $icon, $key ] ) : ?>
            <span><i class="<?php echo esc_attr( $icon ); ?>"></i> <?php echo esc_html( ve_option( $key ) ); ?></span>
        <?php endforeach; ?>
    </div>
</div>
