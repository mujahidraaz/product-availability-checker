<?php
namespace PAC;

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Admin {

    const TAB_ID = 'pac_availability';

    // Init all hooks for admin
    public static function init() {
        add_filter( 'woocommerce_settings_tabs_array', [ __CLASS__, 'add_settings_tab' ], 50 );
        add_action( 'woocommerce_settings_tabs_' . self::TAB_ID, [ __CLASS__, 'render_settings_tab' ] );
        add_action( 'admin_init', [ __CLASS__, 'handle_actions' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
    }

    public static function enqueue_assets( $hook ) {
    }

    public static function add_settings_tab( $tabs ) {
        $tabs[ self::TAB_ID ] = __( 'Availability', 'product-availability-checker' );
        return $tabs;
    }

    public static function handle_actions() {
        if ( empty( $_REQUEST['page'] ) || 'wc-settings' !== $_REQUEST['page'] ) return;
        if ( empty( $_REQUEST['tab'] ) || self::TAB_ID !== $_REQUEST['tab'] ) return;
        if ( ! current_user_can( 'manage_woocommerce' ) ) return;

        $rules = Helpers::get_rules();

		//Save or update a rule
        if ( isset( $_POST['pac_action'] ) && 'save' === $_POST['pac_action'] ) {
            check_admin_referer( 'pac_settings_save', 'pac_nonce' );

            $zip     = Helpers::sanitize_zip( $_POST['pac_zip'] ?? '' );
            $status  = Helpers::sanitize_status( $_POST['pac_status'] ?? '' );
            $message = sanitize_text_field( wp_unslash( $_POST['pac_message'] ?? '' ) );

            if ( empty( $zip ) ) {
                $error_msg = ! empty( $message ) ? $message : __( 'Invalid ZIP code.', 'product-availability-checker' );
                add_settings_error( 'pac_messages', 'pac_invalid_zip', $error_msg, 'error' );
            } else {
                $rules[ $zip ] = [
                    'status'  => $status,
                    'message' => $message,
                ];
                Helpers::save_rules( $rules );
                add_settings_error( 'pac_messages', 'pac_saved', __( 'Availability rule saved.', 'product-availability-checker' ), 'updated' );

                if ( isset( $_GET['pac_edit'] ) ) {
                    wp_safe_redirect( remove_query_arg( 'pac_edit' ) );
                    exit;
                }
            }
        }

        // Delete a rule
        if ( isset( $_POST['pac_action'] ) && 'delete' === $_POST['pac_action'] ) {
            check_admin_referer( 'pac_settings_delete', 'pac_nonce' );
            $zip = Helpers::sanitize_zip( $_POST['pac_zip'] ?? '' );
            if ( $zip && isset( $rules[ $zip ] ) ) {
                unset( $rules[ $zip ] );
                Helpers::save_rules( $rules );
                add_settings_error( 'pac_messages', 'pac_deleted', __( 'Availability rule deleted.', 'product-availability-checker' ), 'updated' );
            }
        }
    }

    public static function render_settings_tab() {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'product-availability-checker' ) );
        }

        $rules = Helpers::get_rules();
        settings_errors( 'pac_messages' );

        $edit_zip     = $_GET['pac_edit'] ?? '';
        $edit_rule    = $edit_zip && isset( $rules[ $edit_zip ] ) ? $rules[ $edit_zip ] : null;
        $edit_status  = $edit_rule['status'] ?? 'available';
        $edit_message = $edit_rule['message'] ?? '';

        ?>
        <div class="wrap">
            <h2><?php echo esc_html__( 'ZIP Availability Rules', 'product-availability-checker' ); ?></h2>

            <h3><?php echo esc_html__( 'Add or Update Entry', 'product-availability-checker' ); ?></h3>
            <form method="post">
                <?php wp_nonce_field( 'pac_settings_save', 'pac_nonce' ); ?>
                <input type="hidden" name="pac_action" value="save" />

                <table class="form-table" role="presentation">
                    <tbody>
                        <tr>
                            <th scope="row"><label for="pac_zip"><?php esc_html_e( 'ZIP Code', 'product-availability-checker' ); ?></label></th>
                            <td><input name="pac_zip" id="pac_zip" type="text" class="regular-text" required placeholder="e.g. 90210" value="<?php echo esc_attr( $edit_zip ); ?>" <?php echo $edit_zip ? 'readonly' : ''; ?> /></td>
                        </tr>

                        <tr>
                            <th scope="row"><label for="pac_status"><?php esc_html_e( 'Status', 'product-availability-checker' ); ?></label></th>
                            <td>
                                <select name="pac_status" id="pac_status">
                                    <option value="available" <?php selected( $edit_status, 'available' ); ?>><?php esc_html_e( 'Available', 'product-availability-checker' ); ?></option>
                                    <option value="unavailable" <?php selected( $edit_status, 'unavailable' ); ?>><?php esc_html_e( 'Unavailable', 'product-availability-checker' ); ?></option>
                                </select>
                            </td>
                        </tr>

                        <tr>
                            <th scope="row"><label for="pac_message"><?php esc_html_e( 'Custom Message (optional)', 'product-availability-checker' ); ?></label></th>
                            <td><input name="pac_message" id="pac_message" type="text" class="regular-text" placeholder="<?php esc_attr_e( 'Any note to show users…', 'product-availability-checker' ); ?>" value="<?php echo esc_attr( $edit_message ); ?>" /></td>
                        </tr>
                    </tbody>
                </table>

                <?php 
                submit_button( $edit_zip ? __( 'Update Rule', 'product-availability-checker' ) : __( 'Save Rule', 'product-availability-checker' ) ); 
                ?>
            </form>

            <h3 style="margin-top:2em;"><?php echo esc_html__( 'Existing Rules', 'product-availability-checker' ); ?></h3>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'ZIP Code', 'product-availability-checker' ); ?></th>
                        <th><?php esc_html_e( 'Status', 'product-availability-checker' ); ?></th>
                        <th><?php esc_html_e( 'Message', 'product-availability-checker' ); ?></th>
                        <th><?php esc_html_e( 'Actions', 'product-availability-checker' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $rules ) ) : ?>
                        <tr><td colspan="4"><?php esc_html_e( 'No rules yet.', 'product-availability-checker' ); ?></td></tr>
                    <?php else : ?>
                        <?php foreach ( $rules as $zip => $data ) : ?>
                            <tr>
                                <td><code><?php echo esc_html( $zip ); ?></code></td>
                                <td><?php echo 'available' === ( $data['status'] ?? '' ) ? esc_html__( 'Available', 'product-availability-checker' ) : esc_html__( 'Unavailable', 'product-availability-checker' ); ?></td>
                                <td><?php echo esc_html( $data['message'] ?? '' ); ?></td>
                                <td>
                                    <a class="button" href="<?php echo esc_url( add_query_arg( [ 'page' => 'wc-settings', 'tab' => self::TAB_ID, 'pac_edit' => $zip ] ) ); ?>"><?php esc_html_e( 'Edit', 'product-availability-checker' ); ?></a>

                                    <form method="post" style="display:inline;">
                                        <?php wp_nonce_field( 'pac_settings_delete', 'pac_nonce' ); ?>
                                        <input type="hidden" name="pac_action" value="delete" />
                                        <input type="hidden" name="pac_zip" value="<?php echo esc_attr( $zip ); ?>" />
                                        <?php submit_button( __( 'Delete', 'product-availability-checker' ), 'delete', 'submit', false, array( 'onclick' => "return confirm('" . esc_js( __( 'Delete this rule?', 'product-availability-checker' ) ) . "');" ) ); ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
        <?php
    }
}
