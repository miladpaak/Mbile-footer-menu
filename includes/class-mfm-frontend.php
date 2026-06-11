<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class MFM_Frontend {

    public static function init() {
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue' ] );
        add_action( 'wp_footer',          [ __CLASS__, 'render' ] );
    }

    public static function enqueue() {
        if ( ! MFM_Settings::get('enabled') ) return;

        wp_enqueue_style(
            'mfm-style',
            MFM_PLUGIN_URL . 'public/css/mfm-frontend.css',
            [],
            MFM_VERSION
        );

        wp_enqueue_script(
            'mfm-script',
            MFM_PLUGIN_URL . 'public/js/mfm-frontend.js',
            [],
            MFM_VERSION,
            true
        );

        $s = MFM_Settings::get();
        wp_localize_script('mfm-script', 'mfmConfig', [
            'ajaxUrl'      => admin_url('admin-ajax.php'),
            'nonce'        => wp_create_nonce('mfm_nonce'),
            'smartScroll'  => (bool) $s['smart_scroll'],
            'analytics'    => (bool) $s['analytics'],
            'currentUrl'   => esc_url( home_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/' ) ),
        ]);
    }

    public static function render() {
        if ( ! MFM_Settings::get('enabled') ) return;

        $s           = MFM_Settings::get();
        $items       = array_filter( (array) $s['items'], function( $item ) { return ! empty( $item['active'] ); } );
        $fab_enabled = ! empty( $s['fab_enabled'] );
        $bp          = (int) ( $s['breakpoint'] ?? 768 );
        $height      = (int) ( $s['menu_height'] ?? 70 );
        $blur        = (int) ( $s['blur'] ?? 14 );
        $current_url = home_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '/' );

        $css_vars = sprintf(
            '--mfm-bg:%1$s;--mfm-blur:%2$dpx;--mfm-border:%3$s;--mfm-active:%4$s;--mfm-text:%5$s;--mfm-fab:%6$s;--mfm-height:%7$dpx;--mfm-breakpoint:%8$dpx;',
            esc_attr( $s['bg_color'] ),
            $blur,
            esc_attr( $s['border_color'] ),
            esc_attr( $s['active_color'] ),
            esc_attr( $s['text_color'] ),
            esc_attr( $s['fab_color'] ),
            $height,
            $bp
        );
        ?>
        <style>:root{<?php echo $css_vars; ?>}@media (min-width: <?php echo (int) ( $bp + 1 ); ?>px){#mfm-nav.mfm-hide-desktop{display:none!important;}}</style>

        <nav id="mfm-nav" class="mfm-nav mfm-template-<?php echo esc_attr($s['template']); ?><?php echo ! empty( $s['hide_desktop'] ) ? ' mfm-hide-desktop' : ''; ?>" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'mobile-footer-menu' ); ?>">
            <div class="mfm-inner">
                <?php
                $items = array_values( $items );
                $mid   = $fab_enabled ? floor( count($items) / 2 ) : -1;

                foreach ( $items as $idx => $item ) :
                    if ( $fab_enabled && $idx === $mid ) :
                        $fab_url = self::normalize_url( $s['fab_url'] ?: '#' );
                ?>
                <a href="<?php echo esc_url( $fab_url ); ?>"
                   class="mfm-fab"
                   aria-label="<?php echo esc_attr( $s['fab_icon'] ?: 'Action' ); ?>"
                   data-mfm-id="fab"
                   data-mfm-label="FAB">
                    <div class="mfm-fab-inner">
                        <?php echo self::get_svg_icon( $s['fab_icon'] ?: 'payment', 'fab' ); ?>
                    </div>
                    <div class="mfm-fab-ripple"></div>
                </a>
                <?php endif;

                $item_url  = self::normalize_url( $item['url'] ?? '/' );
                $is_active = trailingslashit( $item_url ) === trailingslashit( $current_url );
                $badge     = isset( $item['badge'] ) && (int) $item['badge'] > 0;
                ?>

                <a href="<?php echo esc_url( $item_url ); ?>"
                   class="mfm-item<?php echo $is_active ? ' mfm-active' : ''; ?>"
                   data-mfm-id="<?php echo esc_attr( $item['id'] ); ?>"
                   data-mfm-label="<?php echo esc_attr( $item['label'] ); ?>">
                    <div class="mfm-icon-wrap">
                        <?php echo self::get_svg_icon( $item['icon'] ); ?>
                        <?php if ( $badge ) : ?>
                        <span class="mfm-badge"><?php echo (int) $item['badge']; ?></span>
                        <?php endif; ?>
                    </div>
                    <span class="mfm-label"><?php echo esc_html( $item['label'] ); ?></span>
                    <div class="mfm-ripple"></div>
                </a>
                <?php endforeach; ?>
            </div>
        </nav>
        <?php
    }

    private static function normalize_url( $url ) {
        $url = trim( (string) $url );
        if ( $url === '' || $url === '#' ) {
            return '#';
        }

        if ( preg_match( '#^(https?:)?//#i', $url ) || strpos( $url, 'mailto:' ) === 0 || strpos( $url, 'tel:' ) === 0 ) {
            return $url;
        }

        return home_url( '/' . ltrim( $url, '/' ) );
    }

    // Built-in SVG icons (inline, styleable)
    public static function get_svg_icon( $name, $context = 'item' ) {
        $size = $context === 'fab' ? '28' : '22';

        $icons = [
            'home' => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',

            'calendar' => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',

            'payment' => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>',

            'notifications' => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>',

            'search' => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',

            'profile' => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',

            'settings' => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',

            'shop'  => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>',

            'plus'  => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
        ];

        $svg_path = MFM_PLUGIN_DIR . 'assets/icons/' . sanitize_file_name($name) . '.svg';
        if ( file_exists($svg_path) ) {
            $svg = file_get_contents($svg_path);
            $svg = preg_replace('/width="[^"]*"/', 'width="'.$size.'"', $svg);
            $svg = preg_replace('/height="[^"]*"/', 'height="'.$size.'"', $svg);
            return $svg;
        }

        return $icons[$name] ?? $icons['home'];
    }
}
