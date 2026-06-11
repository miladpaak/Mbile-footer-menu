<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class MFM_Database {

    public static function install() {
        global $wpdb;
        $charset = $wpdb->get_charset_collate();
        $table   = $wpdb->prefix . 'mfm_analytics';

        $sql = "CREATE TABLE IF NOT EXISTS {$table} (
            id          BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            item_id     VARCHAR(100) NOT NULL,
            item_label  VARCHAR(255) NOT NULL,
            event_type  VARCHAR(50)  NOT NULL DEFAULT 'click',
            page_url    TEXT,
            user_agent  TEXT,
            ip_hash     VARCHAR(64),
            created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY item_id    (item_id),
            KEY created_at (created_at)
        ) {$charset};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta( $sql );

        update_option( 'mfm_version', MFM_VERSION );
        set_transient( 'mfm_activated', true, 60 );
        if ( ! get_option('mfm_settings') ) {
            add_option( 'mfm_settings', self::default_settings() );
        }
    }

    public static function deactivate() {}

    public static function default_settings() {
        return [
            'enabled'          => true,
            'template'         => 'glassmorphism',
            'menu_height'      => 70,
            'fab_enabled'      => true,
            'fab_url'          => '',
            'fab_icon'         => '',
            'fab_color'        => '#C0604A',
            'bg_color'         => 'rgba(255,255,255,0.75)',
            'blur'             => 14,
            'border_color'     => 'rgba(255,255,255,0.6)',
            'active_color'     => '#C0604A',
            'text_color'       => '#888888',
            'smart_scroll'     => true,
            'analytics'        => true,
            'hide_desktop'     => true,
            'breakpoint'       => 768,
            'items'            => self::default_items(),
        ];
    }

    public static function default_items() {
        return [
            [ 'id'=>'home',          'label'=>'Home',          'url'=>'/',             'icon'=>'home',          'active'=>true  ],
            [ 'id'=>'calendar',      'label'=>'Calendar',      'url'=>'/calendar',     'icon'=>'calendar',      'active'=>true  ],
            [ 'id'=>'payment',       'label'=>'Payment',       'url'=>'/payment',      'icon'=>'payment',       'active'=>true  ],
            [ 'id'=>'notifications', 'label'=>'Notifications', 'url'=>'/notifications','icon'=>'notifications', 'active'=>true, 'badge'=>0 ],
        ];
    }

    public static function log_click( $item_id, $item_label, $event_type = 'click' ) {
        global $wpdb;
        $table = $wpdb->prefix . 'mfm_analytics';
        $wpdb->insert( $table, [
            'item_id'    => sanitize_key( $item_id ),
            'item_label' => sanitize_text_field( $item_label ),
            'event_type' => sanitize_key( $event_type ),
            'page_url'   => isset($_SERVER['HTTP_REFERER']) ? esc_url_raw( $_SERVER['HTTP_REFERER'] ) : '',
            'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ) : '',
            'ip_hash'    => hash( 'sha256', $_SERVER['REMOTE_ADDR'] ?? '' ),
            'created_at' => current_time('mysql'),
        ]);
    }

    public static function get_stats( $days = 30 ) {
        global $wpdb;
        $table = $wpdb->prefix . 'mfm_analytics';
        return $wpdb->get_results( $wpdb->prepare(
            "SELECT item_id, item_label, COUNT(*) as clicks,
                    DATE(created_at) as day
             FROM {$table}
             WHERE created_at >= DATE_SUB(NOW(), INTERVAL %d DAY)
             GROUP BY item_id, item_label, DATE(created_at)
             ORDER BY clicks DESC",
            $days
        ) );
    }

    public static function get_total_stats() {
        global $wpdb;
        $table = $wpdb->prefix . 'mfm_analytics';
        return $wpdb->get_results(
            "SELECT item_id, item_label, COUNT(*) as total_clicks,
                    MAX(created_at) as last_click
             FROM {$table}
             GROUP BY item_id, item_label
             ORDER BY total_clicks DESC"
        );
    }
}
