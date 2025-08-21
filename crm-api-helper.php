<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class CRM_Sync_Integration_API_Helper {
    private $api_url;
    private $api_key;
    private $auth_type;

    public function __construct() {
        $this->api_url = get_option('crm_sync_api_url');
        $this->api_key = get_option('crm_sync_api_key');
        $this->auth_type = get_option('crm_sync_auth_type');
    }

    public function get($endpoint = '', $args = array()) {
        $url = trailingslashit($this->api_url) . ltrim($endpoint, '/');
        $headers = $this->get_auth_headers();
        $response = wp_remote_get($url, array('headers' => $headers, 'timeout' => 20));
        return $this->process_response($response);
    }

    public function post($endpoint = '', $body = array()) {
        $url = trailingslashit($this->api_url) . ltrim($endpoint, '/');
        $headers = $this->get_auth_headers();
        $response = wp_remote_post($url, array('headers' => $headers, 'body' => json_encode($body), 'timeout' => 20));
        return $this->process_response($response);
    }

    private function get_auth_headers() {
        $headers = array('Content-Type' => 'application/json');
        if ($this->auth_type === 'api_key') {
            $headers['Authorization'] = 'Bearer ' . $this->api_key;
        } elseif ($this->auth_type === 'oauth') {
            $headers['Authorization'] = 'Bearer ' . $this->api_key;
        }
        return $headers;
    }

    private function process_response($response) {
        if (is_wp_error($response)) {
            return array('error' => $response->get_error_message());
        }
        $code = wp_remote_retrieve_response_code($response);
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        return array('code' => $code, 'data' => $data, 'raw' => $body);
    }
}
