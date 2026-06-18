<?php

/**
 * Theme Customizer settings — site-wide editable options.
 * Accessible at: Appearance → Customize
 */
function vaultedge_customizer_register( $wp_customize ) {

    // ── CONTACT INFORMATION ──────────────────────────────────────
    $wp_customize->add_section( 've_contact_info', [
        'title'    => 'Contact Information',
        'priority' => 30,
    ] );

    $contact_fields = [
        've_address'      => [ 'Address',                      '42 Harbor View, San Francisco, CA 94105' ],
        've_phone'        => [ 'Phone Number',                 '+1 800 555 0199' ],
        've_email'        => [ 'Email Address',                'hello@vaultedge.com' ],
        've_hours'        => [ 'Business Hours (short)',       'Mon–Fri, 9am – 6pm' ],
        've_hours_monfri' => [ 'Office Hours — Mon–Fri',      '9:00 AM – 6:00 PM' ],
        've_hours_sat'    => [ 'Office Hours — Saturday',     '10:00 AM – 2:00 PM' ],
        've_hours_sun'    => [ 'Office Hours — Sunday',       'Closed' ],
    ];

    foreach ( $contact_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_contact_info',
            'type'    => 'text',
        ] );
    }

    // ── SOCIAL MEDIA ─────────────────────────────────────────────
    $wp_customize->add_section( 've_social_media', [
        'title'    => 'Social Media Links',
        'priority' => 31,
    ] );

    $social_fields = [
        've_facebook'  => 'Facebook URL',
        've_twitter'   => 'Twitter URL',
        've_linkedin'  => 'LinkedIn URL',
        've_instagram' => 'Instagram URL',
    ];

    foreach ( $social_fields as $key => $label ) {
        $wp_customize->add_setting( $key, [
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_social_media',
            'type'    => 'url',
        ] );
    }

    // ── FOOTER ───────────────────────────────────────────────────
    $wp_customize->add_section( 've_footer', [
        'title'    => 'Footer Settings',
        'priority' => 32,
    ] );

    $wp_customize->add_setting( 've_footer_desc', [
        'default'           => 'Empowering individuals and businesses with intelligent financial strategies since 2012.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 've_footer_desc', [
        'label'   => 'Footer Brand Description',
        'section' => 've_footer',
        'type'    => 'textarea',
    ] );

    $wp_customize->add_setting( 've_copyright_text', [
        'default'           => 'VaultEdge. All Rights Reserved.',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 've_copyright_text', [
        'label'   => 'Copyright Text',
        'section' => 've_footer',
        'type'    => 'text',
    ] );

    $footer_col_fields = [
        've_footer_col_links_title'    => [ 'Column title: Quick Links',    'Quick Links' ],
        've_footer_col_services_title' => [ 'Column title: Our Services',   'Our Services' ],
        've_footer_col_contact_title'  => [ 'Column title: Get In Touch',   'Get In Touch' ],
    ];

    foreach ( $footer_col_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_footer',
            'type'    => 'text',
        ] );
    }

    $footer_legal_fields = [
        've_footer_privacy_url' => [ 'Privacy Policy URL',  '' ],
        've_footer_terms_url'   => [ 'Terms of Use URL',    '' ],
        've_footer_cookie_url'  => [ 'Cookie Policy URL',   '' ],
    ];

    foreach ( $footer_legal_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [
            'default'           => $default,
            'sanitize_callback' => 'esc_url_raw',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_footer',
            'type'    => 'url',
        ] );
    }

    // ── HOMEPAGE COUNTERS ────────────────────────────────────────
    $wp_customize->add_section( 've_counters', [
        'title'    => 'Homepage Counters',
        'priority' => 33,
    ] );

    $counter_fields = [
        've_counter_clients'   => [ 'Happy Clients (number)',       '50000' ],
        've_counter_assets'    => [ 'Assets Managed (number)',      '4200' ],
        've_counter_countries' => [ 'Countries Served (number)',    '30' ],
        've_counter_awards'    => [ 'Industry Awards (number)',     '18' ],
    ];

    foreach ( $counter_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [
            'default'           => $default,
            'sanitize_callback' => 'absint',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_counters',
            'type'    => 'number',
        ] );
    }

    $counter_text_fields = [
        've_counter_clients_label'    => [ 'Happy Clients — label',          'Happy Clients' ],
        've_counter_clients_suffix'   => [ 'Happy Clients — suffix (e.g. +)', '+' ],
        've_counter_assets_label'     => [ 'Assets Managed — label',         'Assets Managed' ],
        've_counter_assets_suffix'    => [ 'Assets Managed — suffix (e.g. M+)', 'M+' ],
        've_counter_countries_label'  => [ 'Countries Served — label',       'Countries Served' ],
        've_counter_countries_suffix' => [ 'Countries Served — suffix',      '+' ],
        've_counter_awards_label'     => [ 'Industry Awards — label',        'Industry Awards' ],
        've_counter_awards_suffix'    => [ 'Industry Awards — suffix',       '' ],
    ];

    foreach ( $counter_text_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_counters',
            'type'    => 'text',
        ] );
    }

    // ── HEADER NAVIGATION ────────────────────────────────────────
    $wp_customize->add_section( 've_header_nav', [
        'title'    => 'Header Navigation',
        'priority' => 19,
    ] );

    $wp_customize->add_setting( 've_nav_cta_text', [
        'default'           => 'Get Started',
        'sanitize_callback' => 'sanitize_text_field',
    ] );
    $wp_customize->add_control( 've_nav_cta_text', [
        'label'   => 'CTA button text',
        'section' => 've_header_nav',
        'type'    => 'text',
    ] );

    $wp_customize->add_setting( 've_nav_cta_url', [
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ] );
    $wp_customize->add_control( 've_nav_cta_url', [
        'label'   => 'CTA button URL (leave blank to use /contact)',
        'section' => 've_header_nav',
        'type'    => 'url',
    ] );

    // ── HERO SECTION ─────────────────────────────────────────────
    $wp_customize->add_section( 've_hero', [
        'title'    => 'Hero Section',
        'priority' => 20,
    ] );

    $hero_text_fields = [
        've_hero_badge'       => [ 'Badge text (above title)',        'Trusted Since 2012 &nbsp;·&nbsp; 50,000+ Clients' ],
        've_hero_title'       => [ 'Title — plain part',              'Grow Your' ],
        've_hero_title_hl'    => [ 'Title — highlighted word (gold)', 'Wealth' ],
        've_hero_title_end'   => [ 'Title — ending part',             'With Confidence' ],
        've_hero_desc'        => [ 'Paragraph text',                  'VaultEdge delivers intelligent, data-driven investment strategies and personalised financial guidance to help you reach every milestone.' ],
        've_hero_btn1_text'   => [ 'Primary button text',             'Explore Services' ],
        've_hero_btn1_url'    => [ 'Primary button URL',              '' ],
        've_hero_btn2_text'   => [ 'Ghost button text',               'Learn More' ],
        've_hero_btn2_url'    => [ 'Ghost button URL',                '' ],
        've_hero_stat1_num'   => [ 'Stat 1 — number (e.g. $4.2B+)',   '$4.2B+' ],
        've_hero_stat1_label' => [ 'Stat 1 — label',                  'Assets Managed' ],
        've_hero_stat2_num'   => [ 'Stat 2 — number (e.g. 97%)',      '97%' ],
        've_hero_stat2_label' => [ 'Stat 2 — label',                  'Client Satisfaction' ],
        've_hero_stat3_num'   => [ 'Stat 3 — number (e.g. 12+)',      '12+' ],
        've_hero_stat3_label' => [ 'Stat 3 — label',                  'Years Experience' ],
        've_hero_float_num'   => [ 'Float card — number (e.g. +18.4%)', '+18.4%' ],
        've_hero_float_label' => [ 'Float card — label',              'Annual Returns' ],
    ];

    foreach ( $hero_text_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_hero',
            'type'    => 'text',
        ] );
    }

    foreach ( [ 've_hero_img_main' => 'Main hero image (right panel, large)', 've_hero_img_accent' => 'Accent hero image (right panel, small overlay)' ] as $key => $label ) {
        $wp_customize->add_setting( $key, [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $key, [
            'label'   => $label,
            'section' => 've_hero',
        ] ) );
    }

    // ── TRUST BAR ────────────────────────────────────────────────
    $wp_customize->add_section( 've_trustbar', [
        'title'    => 'Trust Bar (scrolling strip)',
        'priority' => 21,
    ] );

    $trust_defaults = [
        've_trust_1' => 'Bank-Grade Security',
        've_trust_2' => 'SEC Registered',
        've_trust_3' => '50,000+ Clients Worldwide',
        've_trust_4' => '256-bit Encryption',
        've_trust_5' => 'Award Winning Advisory',
        've_trust_6' => '30+ Countries Served',
    ];

    foreach ( $trust_defaults as $key => $default ) {
        $num = substr( $key, -1 );
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => "Trust item {$num}", 'section' => 've_trustbar', 'type' => 'text' ] );
    }

    // ── WHY US SECTION ───────────────────────────────────────────
    $wp_customize->add_section( 've_whyus', [
        'title'    => 'Why Us Section',
        'priority' => 22,
    ] );

    $whyus_text = [
        've_whyus_tag'        => [ 'Section tag',                    'Why VaultEdge' ],
        've_whyus_title'      => [ 'Heading — plain part',           'A Smarter Way to Manage' ],
        've_whyus_title_hl'   => [ 'Heading — highlighted (gold)',   'Your Money' ],
        've_whyus_desc'       => [ 'Body paragraph',                 'We combine deep financial expertise with cutting-edge technology to deliver outcomes that consistently outperform the market — all while keeping your interests first.' ],
        've_whyus_badge_num'  => [ 'Badge number (e.g. 12+)',        '12+' ],
        've_whyus_badge_label'=> [ 'Badge label',                    'Years of Financial Excellence' ],
        've_whyus_chk1_title' => [ 'Check item 1 — title',          'Personalised Strategy' ],
        've_whyus_chk1_desc'  => [ 'Check item 1 — description',    'Every plan is crafted specifically for your unique financial situation.' ],
        've_whyus_chk2_title' => [ 'Check item 2 — title',          'Transparent Pricing' ],
        've_whyus_chk2_desc'  => [ 'Check item 2 — description',    'No hidden fees. Clear, upfront pricing on every product and service.' ],
        've_whyus_chk3_title' => [ 'Check item 3 — title',          '24/7 Expert Support' ],
        've_whyus_chk3_desc'  => [ 'Check item 3 — description',    'Our advisors are always available when you need guidance the most.' ],
        've_whyus_cta_text'   => [ 'CTA button text',               'Discover Our Story' ],
        've_whyus_cta_url'    => [ 'CTA button URL',                '' ],
    ];

    foreach ( $whyus_text as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_whyus', 'type' => 'text' ] );
    }

    $wp_customize->add_setting( 've_whyus_img', [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 've_whyus_img', [
        'label'   => 'Section image',
        'section' => 've_whyus',
    ] ) );

    // ── SERVICES SECTION HEADER ───────────────────────────────────
    $wp_customize->add_section( 've_svc_hdr', [
        'title'    => 'Services Section Header',
        'priority' => 23,
    ] );

    $svc_hdr = [
        've_svc_hdr_tag'      => [ 'Section tag',              'What We Offer' ],
        've_svc_hdr_title'    => [ 'Heading — plain part',     'Comprehensive Financial' ],
        've_svc_hdr_title_hl' => [ 'Heading — highlighted',   'Solutions' ],
        've_svc_hdr_desc'     => [ 'Subtext',                  'From wealth building to retirement security — we cover every stage of your financial journey.' ],
    ];

    foreach ( $svc_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_svc_hdr', 'type' => 'text' ] );
    }

    // ── TESTIMONIALS SECTION HEADER ───────────────────────────────
    $wp_customize->add_section( 've_testi_hdr', [
        'title'    => 'Testimonials Section Header',
        'priority' => 24,
    ] );

    $testi_hdr = [
        've_testi_tag'      => [ 'Section tag',            'Client Stories' ],
        've_testi_title'    => [ 'Heading — plain part',   'What Our Clients' ],
        've_testi_title_hl' => [ 'Heading — highlighted',  'Say' ],
    ];

    foreach ( $testi_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_testi_hdr', 'type' => 'text' ] );
    }

    // ── INSIGHTS SECTION HEADER ───────────────────────────────────
    $wp_customize->add_section( 've_insights_hdr', [
        'title'    => 'Insights / Blog Section Header',
        'priority' => 25,
    ] );

    $insights_hdr = [
        've_insights_tag'      => [ 'Section tag',            'Blog &amp; News' ],
        've_insights_title'    => [ 'Heading — plain part',   'Latest Financial' ],
        've_insights_title_hl' => [ 'Heading — highlighted',  'Insights' ],
        've_insights_desc'     => [ 'Subtext',                'Stay ahead with expert commentary, market analysis, and actionable financial tips.' ],
    ];

    foreach ( $insights_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_insights_hdr', 'type' => 'text' ] );
    }

    // ── CTA BANNER ───────────────────────────────────────────────
    $wp_customize->add_section( 've_cta', [
        'title'    => 'CTA Banner',
        'priority' => 26,
    ] );

    $cta_text = [
        've_cta_title'    => [ 'Heading — plain part',    'Ready to Take Control of Your' ],
        've_cta_title_hl' => [ 'Heading — highlighted',   'Financial Future?' ],
        've_cta_desc'     => [ 'Subtext',                 'Book a free 30-minute consultation with one of our certified financial advisors today.' ],
        've_cta_btn_text' => [ 'Button text',             'Book Free Consultation' ],
        've_cta_btn_url'  => [ 'Button URL',              '' ],
    ];

    foreach ( $cta_text as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_cta', 'type' => 'text' ] );
    }

    $wp_customize->add_setting( 've_cta_bg', [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 've_cta_bg', [
        'label'   => 'Background image',
        'section' => 've_cta',
    ] ) );

    // ── TEAM SECTION (About page) ─────────────────────────────────
    $wp_customize->add_section( 've_team_hdr', [
        'title'    => 'Team Section Header (About page)',
        'priority' => 28,
    ] );

    $team_hdr_fields = [
        've_team_tag'      => [ 'Section tag',           'Meet the Experts' ],
        've_team_title'    => [ 'Heading — plain part',  'Our Leadership' ],
        've_team_title_hl' => [ 'Heading — highlighted', 'Team' ],
        've_team_desc'     => [ 'Subtext',               'Seasoned professionals with decades of combined experience across global financial markets.' ],
    ];

    foreach ( $team_hdr_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( $key, [
            'label'   => $label,
            'section' => 've_team_hdr',
            'type'    => 'text',
        ] );
    }

    // ── NEWSLETTER SECTION ────────────────────────────────────────
    $wp_customize->add_section( 've_newsletter', [
        'title'    => 'Newsletter Section',
        'priority' => 27,
    ] );

    $nl_fields = [
        've_nl_title'       => [ 'Heading',             'Stay Ahead of the Markets' ],
        've_nl_desc'        => [ 'Subtext',             'Weekly insights, tips, and exclusive offers — straight to your inbox.' ],
        've_nl_placeholder' => [ 'Input placeholder',  'Enter your email address' ],
        've_nl_btn_text'    => [ 'Button text',         'Subscribe' ],
    ];

    foreach ( $nl_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_newsletter', 'type' => 'text' ] );
    }

    // ── HERO — SECONDARY FLOATING BADGE (top-right "Clients" card) ─
    $hero_badge2_fields = [
        've_hero_badge2_num'   => [ 'Badge 2 — number (e.g. 1500+)', '1500+' ],
        've_hero_badge2_label' => [ 'Badge 2 — label',               'Clients' ],
    ];
    foreach ( $hero_badge2_fields as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_hero', 'type' => 'text' ] );
    }

    // ── WHY US — SECOND BODY PARAGRAPH ──────────────────────────────
    $wp_customize->add_setting( 've_whyus_desc2', [
        'default'           => 'We combine deep industry expertise with cutting-edge methodologies to deliver solutions that create lasting value.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ] );
    $wp_customize->add_control( 've_whyus_desc2', [
        'label'   => 'Second body paragraph',
        'section' => 've_whyus',
        'type'    => 'textarea',
    ] );

    // ── FEATURED PROJECTS (Homepage) ────────────────────────────────
    $wp_customize->add_section( 've_projects', [
        'title'    => 'Featured Projects (Homepage)',
        'priority' => 34,
    ] );

    $proj_hdr = [
        've_projects_title' => [ 'Heading',  'Featured Projects' ],
        've_projects_desc'  => [ 'Subtext',  'Explore some of our recent success stories and transformative partnerships' ],
    ];
    foreach ( $proj_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_projects', 'type' => 'text' ] );
    }

    $project_defaults = [
        1 => [ 'Global Expansion Strategy',     'Fortune 500 Company', 'Strategy',    'project-1.png' ],
        2 => [ 'Digital Platform Development',  'Tech Startup',        'Technology',  'project-2.png' ],
        3 => [ 'Organizational Restructuring',  'Healthcare Provider', 'Consulting',  'project-3.png' ],
    ];
    foreach ( $project_defaults as $i => [ $title, $subtitle, $tag, $img ] ) {
        $wp_customize->add_setting( "ve_project{$i}_title", [ 'default' => $title, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "ve_project{$i}_title", [ 'label' => "Project {$i} — Title", 'section' => 've_projects', 'type' => 'text' ] );

        $wp_customize->add_setting( "ve_project{$i}_subtitle", [ 'default' => $subtitle, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "ve_project{$i}_subtitle", [ 'label' => "Project {$i} — Client/Subtitle", 'section' => 've_projects', 'type' => 'text' ] );

        $wp_customize->add_setting( "ve_project{$i}_tag", [ 'default' => $tag, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "ve_project{$i}_tag", [ 'label' => "Project {$i} — Tag label", 'section' => 've_projects', 'type' => 'text' ] );

        $wp_customize->add_setting( "ve_project{$i}_img", [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "ve_project{$i}_img", [
            'label'   => "Project {$i} — Image",
            'section' => 've_projects',
        ] ) );
    }

    // ── CLIENT LOGOS (Homepage) ──────────────────────────────────────
    $wp_customize->add_section( 've_clients', [
        'title'    => 'Client Logos (Homepage)',
        'priority' => 35,
    ] );

    $clients_hdr = [
        've_clients_title' => [ 'Heading', 'Our Clients' ],
        've_clients_desc'  => [ 'Subtext', 'Trusted by businesses of all sizes, we collaborate with clients globally to turn their vision into reality.' ],
    ];
    foreach ( $clients_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_clients', 'type' => 'text' ] );
    }

    $client_logo_files = [
        1 => [ 'BUMN',       'client-bumn.png' ],
        2 => [ 'BRI',        'client-bri.png' ],
        3 => [ 'Mandiri',    'client-mandiri.png' ],
        4 => [ 'BCA',        'client-bca.png' ],
        5 => [ 'Syailendra', 'client-syailendra.png' ],
        6 => [ 'Astra',      'client-astra.png' ],
    ];
    foreach ( $client_logo_files as $i => [ $name, $img ] ) {
        $wp_customize->add_setting( "ve_client{$i}_name", [ 'default' => $name, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "ve_client{$i}_name", [ 'label' => "Client {$i} — Name (alt text)", 'section' => 've_clients', 'type' => 'text' ] );

        $wp_customize->add_setting( "ve_client{$i}_img", [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "ve_client{$i}_img", [
            'label'   => "Client {$i} — Logo",
            'section' => 've_clients',
        ] ) );
    }

    // ── LEADERSHIP TEAM HEADER (Homepage — members come from Team Members CPT) ─
    $wp_customize->add_section( 've_team_home_hdr', [
        'title'    => 'Leadership Team Header (Homepage)',
        'priority' => 36,
    ] );

    $team_home_hdr = [
        've_team_home_title' => [ 'Heading', 'Leadership Team' ],
        've_team_home_desc'  => [ 'Subtext', 'Meet the experienced professionals driving our vision forward' ],
    ];
    foreach ( $team_home_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_team_home_hdr', 'type' => 'text' ] );
    }

    // ── GALLERY (Homepage) ────────────────────────────────────────────
    $wp_customize->add_section( 've_gallery', [
        'title'    => 'Gallery (Homepage)',
        'priority' => 37,
    ] );

    $gallery_hdr = [
        've_gallery_title' => [ 'Heading', 'Gallery' ],
        've_gallery_desc'  => [ 'Subtext', 'A glimpse into our vibrant workplace culture and team moments' ],
    ];
    foreach ( $gallery_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_gallery', 'type' => 'text' ] );
    }

    $gallery_files = [ 'gallery-1.png', 'gallery-2.png', 'gallery-3.png', 'gallery-5.png', 'gallery-6.png', 'gallery-1.png' ];
    foreach ( $gallery_files as $i => $file ) {
        $n = $i + 1;
        $wp_customize->add_setting( "ve_gallery{$n}_img", [ 'default' => '', 'sanitize_callback' => 'esc_url_raw' ] );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "ve_gallery{$n}_img", [
            'label'   => "Gallery Image {$n}",
            'section' => 've_gallery',
        ] ) );
    }

    // ── FAQ (Homepage) ────────────────────────────────────────────────
    $wp_customize->add_section( 've_faq_home', [
        'title'    => 'FAQ (Homepage)',
        'priority' => 38,
    ] );

    $faq_home_hdr = [
        've_faq_home_title' => [ 'Heading', 'Frequently Asked Questions' ],
        've_faq_home_desc'  => [ 'Subtext', 'Find answers to common questions about our services and approach' ],
    ];
    foreach ( $faq_home_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_faq_home', 'type' => 'text' ] );
    }

    $faq_home_items = [
        1 => [ 'What industries do you serve?', 'We work across a wide range of industries including finance, healthcare, technology, and manufacturing — tailoring our approach to each sector\'s unique challenges.' ],
        2 => [ 'How long does a typical project take?', 'Project timelines vary by scope, but most engagements range from 4 to 12 weeks, with clear milestones agreed upfront.' ],
        3 => [ 'What is your approach to client collaboration?', 'We work as an extension of your team, with regular check-ins, transparent reporting, and shared dashboards throughout the engagement.' ],
        4 => [ 'Do you offer ongoing support after project completion?', 'Yes. We offer flexible post-launch support and retainer packages to help you sustain and build on the results we deliver.' ],
        5 => [ 'How do you measure project success?', 'We define clear, measurable KPIs with you at the start of every project and report on progress against them throughout.' ],
    ];
    foreach ( $faq_home_items as $i => [ $q, $a ] ) {
        $wp_customize->add_setting( "ve_faq_home{$i}_q", [ 'default' => $q, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( "ve_faq_home{$i}_q", [ 'label' => "FAQ {$i} — Question", 'section' => 've_faq_home', 'type' => 'text' ] );

        $wp_customize->add_setting( "ve_faq_home{$i}_a", [ 'default' => $a, 'sanitize_callback' => 'sanitize_textarea_field' ] );
        $wp_customize->add_control( "ve_faq_home{$i}_a", [ 'label' => "FAQ {$i} — Answer", 'section' => 've_faq_home', 'type' => 'textarea' ] );
    }

    // ── CONTACT SECTION HEADER (Homepage) ─────────────────────────────
    $wp_customize->add_section( 've_contact_home', [
        'title'    => 'Contact Section Header (Homepage)',
        'priority' => 39,
    ] );

    $contact_home_hdr = [
        've_contact_home_title' => [ 'Heading', 'Get In Touch' ],
        've_contact_home_desc'  => [ 'Subtext', "Ready to transform your business? Let's start a conversation" ],
    ];
    foreach ( $contact_home_hdr as $key => [ $label, $default ] ) {
        $wp_customize->add_setting( $key, [ 'default' => $default, 'sanitize_callback' => 'sanitize_text_field' ] );
        $wp_customize->add_control( $key, [ 'label' => $label, 'section' => 've_contact_home', 'type' => 'text' ] );
    }
}
add_action( 'customize_register', 'vaultedge_customizer_register' );


/**
 * Helper: returns a customizer value with its registered default as fallback.
 */
function ve_option( $key ) {
    global $wp_customize;

    $defaults = [
        // Contact
        've_address'           => '42 Harbor View, San Francisco, CA 94105',
        've_phone'             => '+1 800 555 0199',
        've_email'             => 'hello@vaultedge.com',
        've_hours'             => 'Mon–Fri, 9am – 6pm',
        've_hours_monfri'      => '9:00 AM – 6:00 PM',
        've_hours_sat'         => '10:00 AM – 2:00 PM',
        've_hours_sun'         => 'Closed',
        // Social
        've_facebook'          => '',
        've_twitter'           => '',
        've_linkedin'          => '',
        've_instagram'         => '',
        // Footer
        've_footer_desc'                => 'Transforming businesses through innovation and strategic excellence since 2009.',
        've_copyright_text'             => 'Excellence Co. All rights reserved.',
        've_footer_col_links_title'     => 'Quick Links',
        've_footer_col_services_title'  => 'Our Services',
        've_footer_col_contact_title'   => 'Get In Touch',
        've_footer_privacy_url'         => '',
        've_footer_terms_url'           => '',
        've_footer_cookie_url'          => '',
        // Header nav
        've_nav_cta_text'              => 'Get Started',
        've_nav_cta_url'               => '',
        // Counters
        've_counter_clients'           => '500',
        've_counter_assets'            => '98',
        've_counter_countries'         => '15',
        've_counter_awards'            => '200',
        've_counter_clients_label'     => 'Projects Completed',
        've_counter_clients_suffix'    => '+',
        've_counter_assets_label'      => 'Client Satisfaction',
        've_counter_assets_suffix'     => '%',
        've_counter_countries_label'   => 'Years Experience',
        've_counter_countries_suffix'  => '+',
        've_counter_awards_label'      => 'Team Members',
        've_counter_awards_suffix'     => '+',
        // Hero
        've_hero_badge'        => 'Your Success Partner',
        've_hero_title'        => 'Transforming',
        've_hero_title_hl'     => 'Businesses',
        've_hero_title_end'    => 'for the Digital Age',
        've_hero_desc'         => "We deliver innovative solutions and strategic insights that drive measurable growth. Partner with us to unlock your organization's full potential.",
        've_hero_btn1_text'    => 'Get Started',
        've_hero_btn1_url'     => '',
        've_hero_btn2_text'    => 'Learn More',
        've_hero_btn2_url'     => '',
        've_hero_stat1_num'    => '$4.2B+',
        've_hero_stat1_label'  => 'Assets Managed',
        've_hero_stat2_num'    => '97%',
        've_hero_stat2_label'  => 'Client Satisfaction',
        've_hero_stat3_num'    => '12+',
        've_hero_stat3_label'  => 'Years Experience',
        've_hero_float_num'    => '15+',
        've_hero_float_label'  => 'Years Excellence',
        've_hero_img_main'     => '',
        've_hero_img_accent'   => '',
        've_hero_badge2_num'   => '1500+',
        've_hero_badge2_label' => 'Clients',
        // Trust bar
        've_trust_1'           => 'Bank-Grade Security',
        've_trust_2'           => 'SEC Registered',
        've_trust_3'           => '50,000+ Clients Worldwide',
        've_trust_4'           => '256-bit Encryption',
        've_trust_5'           => 'Award Winning Advisory',
        've_trust_6'           => '30+ Countries Served',
        // Why Us (Homepage "About Our Company" section)
        've_whyus_tag'         => 'Who We Are',
        've_whyus_title'       => 'About Our',
        've_whyus_title_hl'    => 'Company',
        've_whyus_desc'        => "Founded in 2009, we've grown from a small consulting firm into a global leader in business transformation and strategic innovation. Our mission is to empower organizations to thrive in an ever-changing landscape.",
        've_whyus_desc2'       => 'We combine deep industry expertise with cutting-edge methodologies to deliver solutions that create lasting value. Our team of 200+ professionals brings diverse perspectives and proven track records across multiple sectors.',
        've_whyus_badge_num'   => '12+',
        've_whyus_badge_label' => 'Years of Financial Excellence',
        've_whyus_chk1_title'  => 'Client-Centric Approach',
        've_whyus_chk1_desc'   => 'Your success is our priority. We tailor every solution to your unique needs.',
        've_whyus_chk2_title'  => 'Innovation at Core',
        've_whyus_chk2_desc'   => "We stay ahead of industry trends to bring you tomorrow's solutions today.",
        've_whyus_chk3_title'  => 'Proven Results',
        've_whyus_chk3_desc'   => 'Our track record speaks for itself with 500+ successful projects delivered.',
        've_whyus_cta_text'    => 'Discover Our Story',
        've_whyus_cta_url'     => '',
        've_whyus_img'         => '',
        // Services header
        've_svc_hdr_tag'       => 'What We Offer',
        've_svc_hdr_title'     => 'Our',
        've_svc_hdr_title_hl'  => 'Services',
        've_svc_hdr_desc'      => 'Comprehensive solutions designed to address your most complex business challenges',
        // Testimonials header
        've_testi_tag'         => 'Client Stories',
        've_testi_title'       => 'Client',
        've_testi_title_hl'    => 'Testimonials',
        // Insights header
        've_insights_tag'      => 'Blog &amp; News',
        've_insights_title'    => 'Latest Financial',
        've_insights_title_hl' => 'Insights',
        've_insights_desc'     => 'Stay ahead with expert commentary, market analysis, and actionable financial tips.',
        // CTA Banner
        've_cta_title'         => 'Ready to Take Control of Your',
        've_cta_title_hl'      => 'Financial Future?',
        've_cta_desc'          => 'Book a free 30-minute consultation with one of our certified financial advisors today.',
        've_cta_btn_text'      => 'Book Free Consultation',
        've_cta_btn_url'       => '',
        've_cta_bg'            => '',
        // Team section header
        've_team_tag'          => 'Meet the Experts',
        've_team_title'        => 'Our Leadership',
        've_team_title_hl'     => 'Team',
        've_team_desc'         => 'Seasoned professionals with decades of combined experience across global financial markets.',
        // Newsletter
        've_nl_title'          => 'Stay Ahead of the Markets',
        've_nl_desc'           => 'Weekly insights, tips, and exclusive offers — straight to your inbox.',
        've_nl_placeholder'    => 'Enter your email address',
        've_nl_btn_text'       => 'Subscribe',
    ];

    return get_theme_mod( $key, $defaults[ $key ] ?? '' );
}
