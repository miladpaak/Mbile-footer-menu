<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$totals = MFM_Database::get_total_stats();
$daily  = MFM_Database::get_stats( 30 );
?>
<div class="wrap mfm-admin-wrap">
    <h1><?php esc_html_e( 'Mobile Footer Menu Analytics', 'mobile-footer-menu' ); ?></h1>
    <section class="mfm-card mfm-wide">
        <h2><?php esc_html_e( 'Total clicks by item', 'mobile-footer-menu' ); ?></h2>
        <table class="widefat striped">
            <thead><tr><th><?php esc_html_e( 'Item', 'mobile-footer-menu' ); ?></th><th><?php esc_html_e( 'ID', 'mobile-footer-menu' ); ?></th><th><?php esc_html_e( 'Clicks', 'mobile-footer-menu' ); ?></th><th><?php esc_html_e( 'Last click', 'mobile-footer-menu' ); ?></th></tr></thead>
            <tbody>
            <?php if ( $totals ) : foreach ( $totals as $row ) : ?>
                <tr><td><?php echo esc_html( $row->item_label ); ?></td><td><?php echo esc_html( $row->item_id ); ?></td><td><?php echo esc_html( number_format_i18n( $row->total_clicks ) ); ?></td><td><?php echo esc_html( $row->last_click ); ?></td></tr>
            <?php endforeach; else : ?>
                <tr><td colspan="4"><?php esc_html_e( 'No clicks recorded yet.', 'mobile-footer-menu' ); ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>

    <section class="mfm-card mfm-wide">
        <h2><?php esc_html_e( 'Recent daily clicks', 'mobile-footer-menu' ); ?></h2>
        <table class="widefat striped">
            <thead><tr><th><?php esc_html_e( 'Date', 'mobile-footer-menu' ); ?></th><th><?php esc_html_e( 'Item', 'mobile-footer-menu' ); ?></th><th><?php esc_html_e( 'Clicks', 'mobile-footer-menu' ); ?></th></tr></thead>
            <tbody>
            <?php if ( $daily ) : foreach ( $daily as $row ) : ?>
                <tr><td><?php echo esc_html( $row->day ); ?></td><td><?php echo esc_html( $row->item_label ); ?></td><td><?php echo esc_html( number_format_i18n( $row->clicks ) ); ?></td></tr>
            <?php endforeach; else : ?>
                <tr><td colspan="3"><?php esc_html_e( 'No daily data yet.', 'mobile-footer-menu' ); ?></td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</div>
