<?php
/*
Plugin Name: CRM Sync Integration
Description: Integrates WordPress with a CRM, supporting scheduled sync, real-time webhooks, and secure API authentication.
Version: 1.0.0
Author: Brian John Fajardo
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Include admin settings
require_once plugin_dir_path( __FILE__ ) . 'includes/admin-settings.php';
// Include CRM API helper
require_once plugin_dir_path( __FILE__ ) . 'includes/crm-api-helper.php';

// Main plugin class
class CRM_Sync_Integration {
    public function __construct() {
        // Schedule cron event
        add_action( 'init', array( $this, 'schedule_cron' ) );
        add_action( 'crm_sync_cron_hook', array( $this, 'sync_crm_data' ) );

        // Register REST API endpoints for webhooks
        add_action( 'rest_api_init', array( $this, 'register_webhook_endpoints' ) );
    }

    public function schedule_cron() {
        if ( ! wp_next_scheduled( 'crm_sync_cron_hook' ) ) {
            wp_schedule_event( time(), 'hourly', 'crm_sync_cron_hook' );
        }
    }

    public function sync_crm_data() {
    $api = new CRM_Sync_Integration_API_Helper();
    $result = $api->get(''); // Adjust endpoint as needed
    if (!empty($result['error'])) {
        error_log('CRM Sync Error: ' . $result['error']);
        return;
    }
    if (!empty($result['data']) && is_array($result['data'])) {
        foreach ($result['data'] as $item) {
            $this->create_or_update_post($item);
        }
    }
}

private function create_or_update_post($crm_data) {
    $field_map = json_decode(get_option('crm_sync_custom_fields', '{}'), true);
    $post_args = array(
        'post_title'   => isset($crm_data['title']) ? $crm_data['title'] : 'CRM Item',
        'post_content' => isset($crm_data['content']) ? $crm_data['content'] : '',
        'post_status'  => 'publish',
        'post_type'    => 'post', // Change to custom post type if needed
    );
    // Try to find existing post by unique field (e.g., crm_id)
    $existing = get_posts(array(
        'meta_key' => 'crm_id',
        'meta_value' => isset($crm_data['id']) ? $crm_data['id'] : '',
        'post_type' => 'post',
        'post_status' => 'any',
        'numberposts' => 1
    ));
    if ($existing) {
        $post_args['ID'] = $existing[0]->ID;
        $post_id = wp_update_post($post_args);
    } else {
        $post_id = wp_insert_post($post_args);
        if ($post_id && isset($crm_data['id'])) {
            update_post_meta($post_id, 'crm_id', $crm_data['id']);
        }
    }
    // Handle custom fields
    if (is_array($field_map)) {
        foreach ($field_map as $crm_field => $wp_meta) {
            if (isset($crm_data[$crm_field])) {
                update_post_meta($post_id, $wp_meta, $crm_data[$crm_field]);
            }
        }
    }
}

    public function register_webhook_endpoints() {
        register_rest_route( 'crm-sync/v1', '/webhook', array(
            'methods'  => 'POST',
            'callback' => array( $this, 'handle_webhook' ),
            'permission_callback' => '__return_true',
        ) );
    }

    public function handle_webhook( $request ) {
    $payload = $request->get_json_params();
    if (empty($payload)) {
        return new WP_Error('invalid_payload', 'No data received', array('status' => 400));
    }
    $this->create_or_update_post($payload);
    return rest_ensure_response( array( 'success' => true ) );
}
}

new CRM_Sync_Integration();

// Activation/deactivation hooks
register_activation_hook( __FILE__, function() {
    ( new CRM_Sync_Integration )->schedule_cron();
} );

register_deactivation_hook( __FILE__, function() {
    wp_clear_scheduled_hook( 'crm_sync_cron_hook' );
} );
