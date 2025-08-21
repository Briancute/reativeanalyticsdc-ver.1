<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CRM_Sync_Integration_Admin_Settings {
    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_settings_page() {
    add_options_page(
        'CRM Sync Integration',
        'CRM Sync Integration',
        'manage_options',
        'crm-sync-integration',
        array( $this, 'render_settings_page' )
    );
    add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
}

public function enqueue_admin_assets() {
    $screen = get_current_screen();
    if ( $screen && $screen->id === 'settings_page_crm-sync-integration' ) {
        wp_enqueue_style( 'crm-sync-admin-ui', plugin_dir_url( dirname( __FILE__ ) ) . 'includes/admin-ui.css', array(), '1.0.0' );
        wp_enqueue_script( 'crm-sync-admin-ui', plugin_dir_url( dirname( __FILE__ ) ) . 'includes/admin-ui.js', array(), '1.0.0', true );
    }
}

    public function register_settings() {
        register_setting( 'crm_sync_options', 'crm_sync_api_url' );
        register_setting( 'crm_sync_options', 'crm_sync_api_key' );
        register_setting( 'crm_sync_options', 'crm_sync_auth_type' );
        register_setting( 'crm_sync_options', 'crm_sync_custom_fields' );
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
    <form method="post" action="options.php" class="crm-sync-animated-form">
        <h1>CRM Sync Integration Settings</h1>
        <?php settings_fields( 'crm_sync_options' ); ?>
        <table class="form-table">
            <tr valign="top">
                <th scope="row">CRM API URL</th>
                <td><input type="text" name="crm_sync_api_url" value="<?php echo esc_attr( get_option('crm_sync_api_url') ); ?>" size="50" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">API Key / OAuth Token</th>
                <td><input type="text" name="crm_sync_api_key" value="<?php echo esc_attr( get_option('crm_sync_api_key') ); ?>" size="50" /></td>
            </tr>
            <tr valign="top">
                <th scope="row">Authentication Type</th>
                <td>
                    <select name="crm_sync_auth_type">
                        <option value="api_key" <?php selected( get_option('crm_sync_auth_type'), 'api_key' ); ?>>API Key</option>
                        <option value="oauth" <?php selected( get_option('crm_sync_auth_type'), 'oauth' ); ?>>OAuth 2.0</option>
                    </select>
                </td>
            </tr>
            <tr valign="top">
                <th scope="row">Custom Field Mapping (JSON)</th>
                <td><textarea name="crm_sync_custom_fields" rows="5" cols="50"><?php echo esc_textarea( get_option('crm_sync_custom_fields') ); ?></textarea><br><small>Example: {"crm_field":"wp_meta_key"}</small></td>
            </tr>
        </table>
        <?php submit_button(); ?>
    </form>
</div>
        <?php
    }
}

new CRM_Sync_Integration_Admin_Settings();
