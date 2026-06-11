<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class MFM_Ajax {

    public static function init() {
        add_action( 'wp_ajax_mfm_track',        [ __CLASS__, 'track' ] );
        add_action( 'wp_ajax_nopriv_mfm_track', [ __CLASS__, 'track' ] );
    }

    public static function track() {
        check_ajax_referer( 'mfm_nonce', 'nonce' );

        if ( ! MFM_Settings::get('analytics') ) {
            wp_send_json_success();
        }

        $item_id    = isset($_POST['item_id'])    ? sanitize_key($_POST['item_id'])           : '';
        $item_label = isset($_POST['item_label']) ? sanitize_text_field($_POST['item_label']) : '';
        $event      = isset($_POST['event'])      ? sanitize_key($_POST['event'])             : 'click';

        if ( $item_id ) {
            MFM_Database::log_click( $item_id, $item_label, $event );
        }

        wp_send_json_success();
    }
}
