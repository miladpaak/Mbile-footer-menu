<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class MFM_Settings {

    private static $settings = null;

    public static function init() {
        self::$settings = get_option( 'mfm_settings', MFM_Database::default_settings() );
    }

    public static function get( $key = null, $default = null ) {
        if ( self::$settings === null ) self::init();
        if ( $key === null ) return self::$settings;
        return isset( self::$settings[ $key ] ) ? self::$settings[ $key ] : $default;
    }

    public static function save( $data ) {
        $current  = self::get();
        $merged   = array_merge( $current, $data );
        update_option( 'mfm_settings', $merged );
        self::$settings = $merged;
        return true;
    }

    public static function get_templates() {
        return [
            'glassmorphism' => [
                'name'         => 'Glassmorphism',
                'bg_color'     => 'rgba(255,255,255,0.75)',
                'blur'         => 14,
                'border_color' => 'rgba(255,255,255,0.6)',
                'active_color' => '#C0604A',
                'text_color'   => '#888888',
                'fab_color'    => '#C0604A',
            ],
            'dark_glass' => [
                'name'         => 'Dark Glass',
                'bg_color'     => 'rgba(20,20,30,0.80)',
                'blur'         => 18,
                'border_color' => 'rgba(255,255,255,0.12)',
                'active_color' => '#E07060',
                'text_color'   => 'rgba(255,255,255,0.6)',
                'fab_color'    => '#E07060',
            ],
            'cream' => [
                'name'         => 'Cream Classic',
                'bg_color'     => 'rgba(245,235,225,0.92)',
                'blur'         => 8,
                'border_color' => 'rgba(210,190,170,0.5)',
                'active_color' => '#B05040',
                'text_color'   => '#9C8070',
                'fab_color'    => '#B05040',
            ],
            'minimal_white' => [
                'name'         => 'Minimal White',
                'bg_color'     => 'rgba(255,255,255,0.95)',
                'blur'         => 4,
                'border_color' => 'rgba(200,200,200,0.5)',
                'active_color' => '#333333',
                'text_color'   => '#AAAAAA',
                'fab_color'    => '#333333',
            ],
        ];
    }
}
