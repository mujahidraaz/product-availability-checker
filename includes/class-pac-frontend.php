<?php
namespace PAC;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Frontend {

    public static function init() {
        add_action( 'wp_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
        add_action( 'woocommerce_before_add_to_cart_button', [ __CLASS__, 'render_zip_checker' ], 5 );
        add_action( 'wp_ajax_pac_check_zip', [ __CLASS__, 'ajax_check_zip' ] );
        add_action( 'wp_ajax_nopriv_pac_check_zip', [ __CLASS__, 'ajax_check_zip' ] );
        add_action( 'woocommerce_after_cart_item_name', [ __CLASS__, 'maybe_show_status_in_cart' ], 10, 2 );
    }

    public static function enqueue_assets() {
        wp_register_script(
            'pac-frontend',
            PAC_PLUGIN_URL . 'assets/js/frontend.js',
            array( 'jquery' ),
            PAC_VERSION,
            true
        );

        wp_localize_script( 'pac-frontend', 'PAC_Vars', array(
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'pac_check_nonce' ),
            'i18n'     => array(
                'enter_zip' => __( '<span style="color:red;">Please enter a valid ZIP code.</span>', 'product-availability-checker' ),
            ),
        ) );

        wp_enqueue_script( 'pac-frontend' );
    }

    public static function render_zip_checker() {
        ?>
        <div class="pac-wrapper" style="margin-bottom:12px;">
            <label for="pac_zip_input" class="screen-reader-text"><?php esc_html_e( 'ZIP Code', 'product-availability-checker' ); ?></label>
            <input type="text" id="pac_zip_input" class="input-text" placeholder="<?php esc_attr_e( 'Enter ZIP code', 'product-availability-checker' ); ?>" />
            <button style="padding:15px; background-color: #000; color:#fff; cursor:pointer;" type="button" class="button" id="pac_check_btn"><?php esc_html_e( 'Check Availability', 'product-availability-checker' ); ?></button>
            <div id="pac_feedback" style="margin-top:8px;"></div>
        </div>
        <?php
    }

    public static function ajax_check_zip() {
        check_ajax_referer( 'pac_check_nonce', 'nonce' );

        $zip = Helpers::sanitize_zip( $_POST['zip'] ?? '' );
        if ( ! $zip ) {
            wp_send_json_error( array( 'message' => __( 'Invalid ZIP code.', 'product-availability-checker' ) ), 400 );
        }

        $rule = Helpers::get_rule( $zip );
        $status = $rule['status'] ?? 'unavailable';
        $message = $rule['message'] ?? '';

        if ( function_exists( 'WC' ) && WC()->session ) {
            WC()->session->set( 'pac_last_check', array(
                'zip'     => $zip,
                'status'  => $status,
                'message' => $message,
            ) );
        }

        wp_send_json_success( array(
            'zip'     => $zip,
            'status'  => $status,
            'message' => $message,
        ) );
    }

    public static function maybe_show_status_in_cart( $cart_item, $cart_item_key ) {
        if ( ! function_exists( 'WC' ) || ! WC()->session ) {
            return;
        }

        $data = WC()->session->get( 'pac_last_check' );
        if ( empty( $data ) || empty( $data['zip'] ) ) {
            return;
        }

        echo '<div class="pac-cart-status">';
        echo esc_html__( 'Availability for ZIP', 'product-availability-checker' ) . ' <code>' . esc_html( $data['zip'] ) . '</code>: ';

        if ( 'available' === ( $data['status'] ?? '' ) ) {
            echo '<strong style="color:#007cba;">' . esc_html__( 'Available', 'product-availability-checker' ) . '</strong>';
        } else {
            echo '<strong style="color:#cc1818;">' . esc_html__( 'Unavailable', 'product-availability-checker' ) . '</strong>';
        }

        if ( ! empty( $data['message'] ) ) {
            echo ' — ' . esc_html( $data['message'] );
        }
        echo '</div>';
    }

}
