<?php
/**
 * Prestige Dental Theme Functions
 */

// ── Theme Setup ──────────────────────────────────────────────
function prestige_dental_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 250,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));

    register_nav_menus(array(
        'primary' => 'Primary Navigation',
        'footer'  => 'Footer Navigation',
    ));
}
add_action('after_setup_theme', 'prestige_dental_setup');

// ── Enqueue Scripts & Styles ─────────────────────────────────
function prestige_dental_scripts() {
    // Compiled Tailwind CSS
    wp_enqueue_style('prestige-tailwind', get_template_directory_uri() . '/app.css', array(), '1.0');

    // Alpine.js (local)
    wp_enqueue_script('alpine-js', get_template_directory_uri() . '/js/alpine.min.js', array(), '3.0', true);

    // Lucide Icons (local)
    wp_enqueue_script('lucide-icons', get_template_directory_uri() . '/js/lucide.min.js', array(), '1.0', true);

    // Theme stylesheet
    wp_enqueue_style('prestige-dental-style', get_stylesheet_uri(), array('prestige-tailwind'), '1.0');
}
add_action('wp_enqueue_scripts', 'prestige_dental_scripts');

// ── Custom Page Slugs for Services ───────────────────────────
function prestige_dental_page_templates($template) {
    if (is_page()) {
        $slug = get_page_uri();
        $custom_templates = array(
            'about'                        => 'page-about.php',
            'team'                         => 'page-team.php',
            'contact'                      => 'page-contact.php',
            'patient-resources'            => 'page-patient-resources.php',
            'services/general-dentistry'   => 'page-services-general.php',
            'services/cosmetic-dentistry'  => 'page-services-cosmetic.php',
            'services/restorative-dentistry' => 'page-services-restorative.php',
            'services/emergency-dental'    => 'page-services-emergency.php',
            'services/invisalign'          => 'page-services-invisalign.php',
            'services/dental-implants'     => 'page-services-implants.php',
        );

        if (isset($custom_templates[$slug])) {
            $new_template = get_template_directory() . '/' . $custom_templates[$slug];
            if (file_exists($new_template)) {
                return $new_template;
            }
        }
    }
    return $template;
}
add_filter('template_include', 'prestige_dental_page_templates');

// ── Contact Form Handler ─────────────────────────────────────
function prestige_dental_register_contact_cpt() {
    register_post_type('contact_submission', array(
        'labels' => array(
            'name'          => 'Contact Submissions',
            'singular_name' => 'Contact Submission',
            'menu_name'     => 'Contact Forms',
            'all_items'     => 'All Submissions',
        ),
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-email-alt',
        'supports'     => array('title', 'custom-fields'),
        'capability_type' => 'post',
    ));
}
add_action('init', 'prestige_dental_register_contact_cpt');

function prestige_dental_handle_contact_form() {
    if (!isset($_POST['prestige_contact_nonce']) || !wp_verify_nonce($_POST['prestige_contact_nonce'], 'prestige_contact_submit')) {
        return;
    }

    $name    = sanitize_text_field($_POST['contact_name'] ?? '');
    $email   = sanitize_email($_POST['contact_email'] ?? '');
    $phone   = sanitize_text_field($_POST['contact_phone'] ?? '');
    $service = sanitize_text_field($_POST['contact_service'] ?? '');
    $message = sanitize_textarea_field($_POST['contact_message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        set_transient('prestige_contact_error', 'Please fill in all required fields.', 30);
        wp_safe_redirect(wp_get_referer() . '#contact-form');
        exit;
    }

    $post_id = wp_insert_post(array(
        'post_type'   => 'contact_submission',
        'post_title'  => $name . ' — ' . $service,
        'post_status' => 'publish',
    ));

    if ($post_id) {
        update_post_meta($post_id, '_contact_name', $name);
        update_post_meta($post_id, '_contact_email', $email);
        update_post_meta($post_id, '_contact_phone', $phone);
        update_post_meta($post_id, '_contact_service', $service);
        update_post_meta($post_id, '_contact_message', $message);

        set_transient('prestige_contact_success', 'Thank you, ' . $name . '! We\'ve received your message and will get back to you within one business day.', 30);
    }

    wp_safe_redirect(get_permalink(get_page_by_path('contact')) . '#contact-form');
    exit;
}
add_action('admin_post_prestige_contact', 'prestige_dental_handle_contact_form');
add_action('admin_post_nopriv_prestige_contact', 'prestige_dental_handle_contact_form');

// ── Contact Submission Admin Columns ─────────────────────────
function prestige_dental_contact_columns($columns) {
    return array(
        'cb'       => '<input type="checkbox" />',
        'title'    => 'Name & Service',
        'email'    => 'Email',
        'phone'    => 'Phone',
        'message'  => 'Message',
        'date'     => 'Date',
    );
}
add_filter('manage_contact_submission_posts_columns', 'prestige_dental_contact_columns');

function prestige_dental_contact_column_data($column, $post_id) {
    switch ($column) {
        case 'email':
            echo esc_html(get_post_meta($post_id, '_contact_email', true));
            break;
        case 'phone':
            echo esc_html(get_post_meta($post_id, '_contact_phone', true));
            break;
        case 'message':
            echo esc_html(wp_trim_words(get_post_meta($post_id, '_contact_message', true), 15));
            break;
    }
}
add_action('manage_contact_submission_posts_custom_column', 'prestige_dental_contact_column_data', 10, 2);

// ── Helper: Get Booking URL ──────────────────────────────────
function prestige_booking_url() {
    return 'https://booking.example.com';
}

// ── Disable WordPress emoji scripts (performance) ────────────
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// ── Add defer to Alpine.js ───────────────────────────────────
function prestige_dental_defer_alpine($tag, $handle) {
    if ($handle === 'alpine-js') {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}
add_filter('script_loader_tag', 'prestige_dental_defer_alpine', 10, 2);
