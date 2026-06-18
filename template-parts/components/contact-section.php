<?php
$map_img = get_template_directory_uri() . '/assets/img/figma/contact-map.png';
?>
<section class="tw1-contact-section">
    <div class="container">
        <div class="ve-section-header text-center">
            <h2><?php echo esc_html( ve_option( 've_contact_home_title' ) ); ?></h2>
            <p><?php echo esc_html( ve_option( 've_contact_home_desc' ) ); ?></p>
        </div>
        <div class="tw1-contact-grid">
            <div class="tw1-contact-info">
                <div class="tw1-contact-info-item">
                    <div class="tw1-contact-info-icon"><i class="fa fa-envelope"></i></div>
                    <div>
                        <h4>Email</h4>
                        <p><?php echo esc_html( ve_option( 've_email' ) ); ?></p>
                    </div>
                </div>
                <div class="tw1-contact-info-item">
                    <div class="tw1-contact-info-icon"><i class="fa fa-phone"></i></div>
                    <div>
                        <h4>Phone</h4>
                        <p><?php echo esc_html( ve_option( 've_phone' ) ); ?></p>
                    </div>
                </div>
                <div class="tw1-contact-info-item">
                    <div class="tw1-contact-info-icon"><i class="fa fa-map-marker"></i></div>
                    <div>
                        <h4>Office</h4>
                        <p><?php echo esc_html( ve_option( 've_address' ) ); ?></p>
                    </div>
                </div>
                <div class="tw1-contact-map bg-img" style="background-image:url(<?php echo esc_url( $map_img ); ?>);"></div>
            </div>
            <div class="tw1-contact-form-card">
                <form class="ve-contact-form" id="ve-contact-form" novalidate>
                    <?php wp_nonce_field( 've_contact_nonce', 've_nonce' ); ?>
                    <div id="ve-form-message" style="display:none; padding:14px 18px; border-radius:8px; margin-bottom:20px; font-weight:600;"></div>
                    <div class="ve-form-group">
                        <label for="ve_name_home">Full Name</label>
                        <input type="text" id="ve_name_home" name="ve_name" placeholder="John Doe" required>
                    </div>
                    <div class="ve-form-group">
                        <label for="ve_email_home">Email Address</label>
                        <input type="email" id="ve_email_home" name="ve_email" placeholder="john@example.com" required>
                    </div>
                    <div class="ve-form-group">
                        <label for="ve_service_home">Subject</label>
                        <input type="text" id="ve_service_home" name="ve_service" placeholder="How can we help?">
                    </div>
                    <div class="ve-form-group">
                        <label for="ve_message_home">Message</label>
                        <textarea id="ve_message_home" name="ve_message" rows="5" placeholder="Tell us about your project..." required></textarea>
                    </div>
                    <button type="submit" class="ve-btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>
