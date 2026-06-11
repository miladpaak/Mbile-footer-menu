<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class MFM_Admin {

    public static function init() {
        add_action( 'admin_menu',         [ __CLASS__, 'add_menu' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue' ] );
        add_action( 'wp_ajax_mfm_save_settings', [ __CLASS__, 'save_settings' ] );
        add_action( 'wp_ajax_mfm_upload_icon',   [ __CLASS__, 'upload_icon' ] );
        add_action( 'admin_notices',      [ __CLASS__, 'activation_notice' ] );
    }

    public static function add_menu() {
        add_menu_page(
            __( 'Mobile Footer Menu', 'mobile-footer-menu' ),
            __( 'Mobile Menu', 'mobile-footer-menu' ),
            'manage_options',
            'mobile-footer-menu',
            [ __CLASS__, 'render_page' ],
            'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="2"><rect x="2" y="16" width="20" height="6" rx="3"/><circle cx="7" cy="19" r="1" fill="black"/><circle cx="12" cy="19" r="1" fill="black"/><circle cx="17" cy="19" r="1" fill="black"/></svg>'),
            82
        );
        add_submenu_page(
            'mobile-footer-menu',
            __( 'Analytics', 'mobile-footer-menu' ),
            __( 'Analytics', 'mobile-footer-menu' ),
            'manage_options',
            'mfm-analytics',
            [ __CLASS__, 'render_analytics' ]
        );
    }

    public static function enqueue( $hook ) {
        if ( strpos($hook, 'mobile-footer-menu') === false && strpos($hook, 'mfm-analytics') === false ) return;

        wp_enqueue_media();
        wp_enqueue_style(  'mfm-admin-style',  MFM_PLUGIN_URL . 'admin/admin.css',  [], MFM_VERSION );
        wp_enqueue_script( 'mfm-admin-script', MFM_PLUGIN_URL . 'admin/admin.js', ['jquery','wp-util'], MFM_VERSION, true );

        wp_localize_script('mfm-admin-script', 'mfmAdmin', [
            'ajaxUrl'   => admin_url('admin-ajax.php'),
            'nonce'     => wp_create_nonce('mfm_admin_nonce'),
            'settings'  => MFM_Settings::get(),
            'templates' => MFM_Settings::get_templates(),
            'icons'     => ['home','calendar','payment','notifications','search','profile','settings','shop','plus'],
            'strings'   => [
                'saved'   => __('Settings saved!', 'mobile-footer-menu'),
                'saving'  => __('Saving…',         'mobile-footer-menu'),
                'error'   => __('Error saving.',   'mobile-footer-menu'),
                'addItem' => __('New Item',         'mobile-footer-menu'),
            ],
        ]);
    }

    public static function render_page() {
        if ( ! current_user_can('manage_options') ) return;
        include MFM_PLUGIN_DIR . 'admin/views/settings.php';
    }

    public static function render_analytics() {
        if ( ! current_user_can('manage_options') ) return;
        include MFM_PLUGIN_DIR . 'admin/views/analytics.php';
    }

    public static function save_settings() {
        check_ajax_referer( 'mfm_admin_nonce', 'nonce' );
        if ( ! current_user_can('manage_options') ) wp_send_json_error('Unauthorized');

        $raw = isset($_POST['settings']) ? wp_unslash($_POST['settings']) : '';
        $data = json_decode( $raw, true );
        if ( ! is_array($data) ) wp_send_json_error('Invalid data');

        // Sanitize items
        if ( isset($data['items']) && is_array($data['items']) ) {
            $clean_items = [];
            foreach ( $data['items'] as $item ) {
                $clean_items[] = [
                    'id'     => sanitize_key( $item['id'] ?? uniqid('item_') ),
                    'label'  => sanitize_text_field( $item['label'] ?? '' ),
                    'url'    => sanitize_text_field( $item['url']   ?? '/' ),
                    'icon'   => sanitize_text_field( $item['icon']  ?? 'home' ),
                    'active' => ! empty( $item['active'] ),
                    'badge'  => (int) ( $item['badge'] ?? 0 ),
                ];
            }
            $data['items'] = $clean_items;
        }

        // Sanitize scalar fields
        $data['enabled']      = ! empty( $data['enabled'] );
        $data['smart_scroll'] = ! empty( $data['smart_scroll'] );
        $data['analytics']    = ! empty( $data['analytics'] );
        $data['fab_enabled']  = ! empty( $data['fab_enabled'] );
        $data['hide_desktop'] = ! empty( $data['hide_desktop'] );
        $data['menu_height']  = max( 50, min( 100, (int) ($data['menu_height'] ?? 70) ) );
        $data['blur']         = max( 0,  min( 30,  (int) ($data['blur']        ?? 14) ) );
        $data['breakpoint']   = max(480, min(1280,  (int) ($data['breakpoint'] ?? 768)));
        $data['bg_color']     = sanitize_text_field( $data['bg_color']     ?? '' );
        $data['border_color'] = sanitize_text_field( $data['border_color'] ?? '' );
        $data['active_color'] = sanitize_hex_color( $data['active_color']  ?? '#C0604A' ) ?: '#C0604A';
        $data['text_color']   = sanitize_hex_color( $data['text_color']    ?? '#888888' ) ?: '#888888';
        $data['fab_color']    = sanitize_hex_color( $data['fab_color']     ?? '#C0604A' ) ?: '#C0604A';
        $data['fab_url']      = esc_url_raw( $data['fab_url'] ?? '' );
        $data['fab_icon']     = sanitize_text_field( $data['fab_icon'] ?? 'payment' );
        $data['template']     = sanitize_key( $data['template'] ?? 'glassmorphism' );

        MFM_Settings::save( $data );
        wp_send_json_success( __('Settings saved!', 'mobile-footer-menu') );
    }

    public static function upload_icon() {
        check_ajax_referer( 'mfm_admin_nonce', 'nonce' );
        if ( ! current_user_can('upload_files') ) wp_send_json_error('Unauthorized');

        if ( empty($_FILES['svg_file']) ) wp_send_json_error('No file');

        $file = $_FILES['svg_file'];
        $ext  = strtolower( pathinfo($file['name'], PATHINFO_EXTENSION) );
        if ( $ext !== 'svg' ) wp_send_json_error('SVG only');
        if ( $file['size'] > 100 * 1024 ) wp_send_json_error('File too large (max 100KB)');

        $icon_name = sanitize_file_name( pathinfo($file['name'], PATHINFO_FILENAME) );
        if ( ! $icon_name ) {
            wp_send_json_error('Invalid file name');
        }

        $dest_dir  = MFM_PLUGIN_DIR . 'assets/icons/';
        if ( ! is_dir($dest_dir) ) wp_mkdir_p($dest_dir);

        $raw_svg = file_get_contents( $file['tmp_name'] );
        if ( ! $raw_svg || stripos( $raw_svg, '<svg' ) === false ) {
            wp_send_json_error('Invalid SVG');
        }

        $raw_svg = preg_replace( '#<script(.*?)>(.*?)</script>#is', '', $raw_svg );
        $raw_svg = preg_replace( "/\\son[a-z]+=(\"[^\"]*\"|'[^']*'|[^\\s>]+)/i", '', $raw_svg );

        $dest = $dest_dir . $icon_name . '.svg';
        if ( false === file_put_contents( $dest, $raw_svg ) ) {
            wp_send_json_error('Upload failed');
        }

        wp_send_json_success(['icon_name' => $icon_name]);
    }

    public static function activation_notice() {
        if ( ! get_transient('mfm_activated') ) return;
        delete_transient('mfm_activated');
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e( '<strong>Mobile Footer Menu</strong> activated! <a href="admin.php?page=mobile-footer-menu">Configure your menu →</a>', 'mobile-footer-menu' ); ?></p>
        </div>
        <?php
    }
}
