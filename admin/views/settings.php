<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$settings  = MFM_Settings::get();
$templates = MFM_Settings::get_templates();
?>
<div class="wrap mfm-admin-wrap">
    <h1><?php esc_html_e( 'Mobile Footer Menu', 'mobile-footer-menu' ); ?></h1>
    <p class="description"><?php esc_html_e( 'Build and customize a mobile bottom navigation menu with a floating action button, effects, and analytics.', 'mobile-footer-menu' ); ?></p>

    <div id="mfm-save-notice" class="notice is-dismissible" style="display:none;"><p></p></div>

    <form id="mfm-settings-form">
        <div class="mfm-admin-grid">
            <section class="mfm-card">
                <h2><?php esc_html_e( 'General Settings', 'mobile-footer-menu' ); ?></h2>

                <label class="mfm-switch-row">
                    <input type="checkbox" name="enabled" <?php checked( ! empty( $settings['enabled'] ) ); ?>>
                    <span><?php esc_html_e( 'Enable mobile footer menu', 'mobile-footer-menu' ); ?></span>
                </label>

                <label class="mfm-switch-row">
                    <input type="checkbox" name="hide_desktop" <?php checked( ! empty( $settings['hide_desktop'] ) ); ?>>
                    <span><?php esc_html_e( 'Hide on desktop', 'mobile-footer-menu' ); ?></span>
                </label>

                <label class="mfm-switch-row">
                    <input type="checkbox" name="smart_scroll" <?php checked( ! empty( $settings['smart_scroll'] ) ); ?>>
                    <span><?php esc_html_e( 'Smart hide/show while scrolling', 'mobile-footer-menu' ); ?></span>
                </label>

                <label class="mfm-switch-row">
                    <input type="checkbox" name="analytics" <?php checked( ! empty( $settings['analytics'] ) ); ?>>
                    <span><?php esc_html_e( 'Track click analytics', 'mobile-footer-menu' ); ?></span>
                </label>

                <label>
                    <?php esc_html_e( 'Template', 'mobile-footer-menu' ); ?>
                    <select name="template" id="mfm-template">
                        <?php foreach ( $templates as $key => $template ) : ?>
                            <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['template'], $key ); ?>><?php echo esc_html( $template['name'] ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <div class="mfm-two-cols">
                    <label><?php esc_html_e( 'Menu height', 'mobile-footer-menu' ); ?><input type="number" name="menu_height" min="50" max="100" value="<?php echo esc_attr( $settings['menu_height'] ); ?>"></label>
                    <label><?php esc_html_e( 'Breakpoint', 'mobile-footer-menu' ); ?><input type="number" name="breakpoint" min="480" max="1280" value="<?php echo esc_attr( $settings['breakpoint'] ); ?>"></label>
                    <label><?php esc_html_e( 'Blur', 'mobile-footer-menu' ); ?><input type="number" name="blur" min="0" max="30" value="<?php echo esc_attr( $settings['blur'] ); ?>"></label>
                </div>
            </section>

            <section class="mfm-card">
                <h2><?php esc_html_e( 'Colors', 'mobile-footer-menu' ); ?></h2>
                <label><?php esc_html_e( 'Background', 'mobile-footer-menu' ); ?><input type="text" name="bg_color" value="<?php echo esc_attr( $settings['bg_color'] ); ?>" placeholder="rgba(255,255,255,0.75)"></label>
                <label><?php esc_html_e( 'Border', 'mobile-footer-menu' ); ?><input type="text" name="border_color" value="<?php echo esc_attr( $settings['border_color'] ); ?>" placeholder="rgba(255,255,255,0.6)"></label>
                <label><?php esc_html_e( 'Active color', 'mobile-footer-menu' ); ?><input type="color" name="active_color" value="<?php echo esc_attr( $settings['active_color'] ); ?>"></label>
                <label><?php esc_html_e( 'Text color', 'mobile-footer-menu' ); ?><input type="color" name="text_color" value="<?php echo esc_attr( $settings['text_color'] ); ?>"></label>
                <label><?php esc_html_e( 'FAB color', 'mobile-footer-menu' ); ?><input type="color" name="fab_color" value="<?php echo esc_attr( $settings['fab_color'] ); ?>"></label>
            </section>

            <section class="mfm-card mfm-wide">
                <h2><?php esc_html_e( 'Menu Items', 'mobile-footer-menu' ); ?></h2>
                <div id="mfm-items"></div>
                <button type="button" class="button" id="mfm-add-item"><?php esc_html_e( 'Add item', 'mobile-footer-menu' ); ?></button>
            </section>

            <section class="mfm-card">
                <h2><?php esc_html_e( 'Floating Action Button', 'mobile-footer-menu' ); ?></h2>
                <label class="mfm-switch-row">
                    <input type="checkbox" name="fab_enabled" <?php checked( ! empty( $settings['fab_enabled'] ) ); ?>>
                    <span><?php esc_html_e( 'Show FAB', 'mobile-footer-menu' ); ?></span>
                </label>
                <label><?php esc_html_e( 'FAB URL', 'mobile-footer-menu' ); ?><input type="text" name="fab_url" value="<?php echo esc_attr( $settings['fab_url'] ); ?>" placeholder="/checkout"></label>
                <label><?php esc_html_e( 'FAB icon', 'mobile-footer-menu' ); ?><select name="fab_icon" class="mfm-icon-select"></select></label>
                <div class="mfm-upload-row">
                    <label><?php esc_html_e( 'Upload custom SVG icon', 'mobile-footer-menu' ); ?><input type="file" id="mfm-svg-file" accept="image/svg+xml,.svg"></label>
                    <button type="button" class="button" id="mfm-upload-icon"><?php esc_html_e( 'Upload icon', 'mobile-footer-menu' ); ?></button>
                </div>
                <p class="description"><?php esc_html_e( 'Uploaded icons are stored in assets/icons and become available after saving.', 'mobile-footer-menu' ); ?></p>
            </section>
        </div>

        <p class="submit"><button type="submit" class="button button-primary button-hero" id="mfm-save-settings"><?php esc_html_e( 'Save Settings', 'mobile-footer-menu' ); ?></button></p>
    </form>
</div>
