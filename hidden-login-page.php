<?php
/**
 * Plugin Name:       Hidden Login Page
 * Plugin URI:        https://famaserver.com/hidden-login-page
 * Description:       Hide your WordPress login page by changing the wp-login.php URL to prevent brute force attacks and improve security.
 * Version:           1.0.1
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            FamaServer
 * Author URI:        https://famaserver.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       hidden-login-page
 * Domain Path:       /languages
 * Tested up to:      6.8
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define plugin constants
define( 'CLU_V2_VERSION', '1.0.1' );
define( 'CLU_V2_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CLU_V2_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CLU_V2_PLUGIN_FILE', __FILE__ );

/**
 * Main plugin class
 */
class Custom_Login_URL_V2 {

    private $option_name = 'clu_custom_login_slug';
    private $default_slug = 'my-login';
    private static $instance = null;
    private $new_login_slug = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->new_login_slug = $this->get_custom_slug();
        $this->init_hooks();
    }

    private function init_hooks() {
        // Main hook to intercept requests
        add_action( 'parse_request', array( $this, 'intercept_login_requests' ), 1 );
        
        // Block default wp-login.php and wp-admin access
        add_action( 'init', array( $this, 'block_default_access' ), 1 );
        
        // URL filters
        add_filter( 'site_url', array( $this, 'filter_site_url' ), 10, 4 );
        add_filter( 'network_site_url', array( $this, 'filter_site_url' ), 10, 4 );
        add_filter( 'wp_redirect', array( $this, 'filter_wp_redirect' ), 10, 2 );
        add_filter( 'login_url', array( $this, 'filter_login_url' ), 10, 3 );
        
        // Settings page
        add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
        
        // Settings link on plugins page
        add_filter( 'plugin_action_links_' . plugin_basename( CLU_V2_PLUGIN_FILE ), array( $this, 'add_action_links' ) );
    }

    private function get_custom_slug() {
        $slug = get_option( $this->option_name, $this->default_slug );
        return sanitize_title( $slug );
    }

    /**
     * Intercept login requests
     */
    public function intercept_login_requests( $wp ) {
        // Get path without trailing slash
        $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
        $path = trim( wp_parse_url( $request_uri, PHP_URL_PATH ), '/' );
        
        // Remove base path if WordPress is installed in subdirectory
        $home_path = trim( wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
        if ( ! empty( $home_path ) && strpos( $path, $home_path ) === 0 ) {
            $path = substr( $path, strlen( $home_path ) );
            $path = ltrim( $path, '/' );
        }
        
        // Check if request is for our custom login slug
        if ( $path === $this->new_login_slug ) {
            $this->load_login_page();
        }
    }

    /**
     * Load WordPress login page
     */
    private function load_login_page() {
        // Redirect if already logged in
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This parameter comes from WordPress wp-login.php
        $action = isset( $_GET['action'] ) ? sanitize_text_field( wp_unslash( $_GET['action'] ) ) : '';
        if ( is_user_logged_in() && empty( $action ) ) {
            wp_safe_redirect( admin_url() );
            exit;
        }
        
        // Set server variables
        $_SERVER['SCRIPT_NAME'] = '/wp-login.php';
        
        // Load wp-login.php
        require_once ABSPATH . 'wp-login.php';
        exit;
    }

    /**
     * Block default access to wp-login.php and wp-admin
     */
    public function block_default_access() {
        global $pagenow;
        
        // Exceptions
        if ( is_user_logged_in() ) {
            return;
        }
        
        if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
            return;
        }
        
        if ( defined( 'DOING_CRON' ) && DOING_CRON ) {
            return;
        }
        
        if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
            return;
        }
        
        if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
            return;
        }
        
        // Block wp-login.php
        if ( $pagenow === 'wp-login.php' ) {
            // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- This parameter comes from WordPress wp-login.php
            $action = isset( $_GET['action'] ) ? sanitize_text_field( wp_unslash( $_GET['action'] ) ) : '';
            $allowed_actions = array( 'logout', 'lostpassword', 'rp', 'resetpass', 'postpass' );
            
            if ( ! in_array( $action, $allowed_actions, true ) ) {
                $this->show_404();
            }
        }
        
        // Block wp-admin
        if ( is_admin() && ! ( defined( 'DOING_AJAX' ) && DOING_AJAX ) ) {
            $this->show_404();
        }
    }

    /**
     * Show 404 error page
     */
    private function show_404() {
        status_header( 404 );
        nocache_headers();
        
        if ( file_exists( get_template_directory() . '/404.php' ) ) {
            include get_template_directory() . '/404.php';
        } else {
            wp_die( 'Not Found', '404 - Not Found', array( 'response' => 404 ) );
        }
        exit;
    }

    /**
     * Filter site_url to replace wp-login.php with custom slug
     */
    public function filter_site_url( $url, $path, $scheme, $blog_id ) {
        if ( strpos( $url, 'wp-login.php' ) !== false && strpos( $url, 'action=postpass' ) === false ) {
            return $this->get_new_login_url( $url );
        }
        return $url;
    }

    /**
     * Filter wp_redirect to replace wp-login.php with custom slug
     */
    public function filter_wp_redirect( $location, $status ) {
        if ( strpos( $location, 'wp-login.php' ) !== false && strpos( $location, 'action=postpass' ) === false ) {
            return $this->get_new_login_url( $location );
        }
        return $location;
    }

    /**
     * Filter login_url to replace wp-login.php with custom slug
     */
    public function filter_login_url( $login_url, $redirect, $force_reauth ) {
        if ( strpos( $login_url, 'wp-login.php' ) !== false && strpos( $login_url, 'action=postpass' ) === false ) {
            return $this->get_new_login_url( $login_url );
        }
        return $login_url;
    }

    /**
     * Convert URL to new login URL
     */
    private function get_new_login_url( $url ) {
        // Get query string
        $query_string = wp_parse_url( $url, PHP_URL_QUERY );
        
        // Build new URL
        $new_url = home_url( $this->new_login_slug );
        
        if ( ! empty( $query_string ) ) {
            $new_url .= '?' . $query_string;
        }
        
        return $new_url;
    }

    /**
     * Add settings page to WordPress admin
     */
    public function add_settings_page() {
        add_options_page(
            'Hidden Login Page Settings',
            'Hidden Login Page',
            'manage_options',
            'custom-login-url-v2',
            array( $this, 'render_settings_page' )
        );
    }

    public function register_settings() {
        register_setting(
            'clu_v2_settings',
            $this->option_name,
            array(
                'type' => 'string',
                'sanitize_callback' => array( $this, 'sanitize_slug' ),
                'default' => $this->default_slug,
            )
        );
    }

    public function sanitize_slug( $value ) {
        $value = sanitize_title( $value );
        
        if ( empty( $value ) ) {
            $value = $this->default_slug;
        }
        
        $reserved = array( 'wp-admin', 'wp-login', 'admin', 'login', 'dashboard', 'wp-includes', 'wp-content' );
        if ( in_array( $value, $reserved, true ) ) {
            add_settings_error( $this->option_name, 'reserved', 'This URL is reserved. Please choose another one.' );
            return get_option( $this->option_name, $this->default_slug );
        }
        
        return $value;
    }

    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        
        $slug = $this->get_custom_slug();
        $login_url = home_url( $slug );
        
        // Save settings
        if ( isset( $_POST['clu_save'] ) && check_admin_referer( 'clu_v2_save' ) ) {
            $new_slug = isset( $_POST[ $this->option_name ] ) ? sanitize_text_field( wp_unslash( $_POST[ $this->option_name ] ) ) : '';
            $new_slug = $this->sanitize_slug( $new_slug );
            update_option( $this->option_name, $new_slug );
            $this->new_login_slug = $new_slug;
            $slug = $new_slug;
            $login_url = home_url( $slug );
            echo '<div class="notice notice-success"><p>✅ Settings saved successfully!</p></div>';
        }
        ?>
        <div class="wrap">
            <h1>Hidden Login Page Settings</h1>
            
            <div class="notice notice-info">
                <p>
                    <strong>Your current login URL:</strong>
                    <a href="<?php echo esc_url( $login_url ); ?>" target="_blank">
                        <?php echo esc_html( $login_url ); ?>
                    </a>
                </p>
            </div>
            
            <form method="post">
                <?php wp_nonce_field( 'clu_v2_save' ); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">Custom Login URL</th>
                        <td>
                            <input type="text" 
                                   name="<?php echo esc_attr( $this->option_name ); ?>" 
                                   value="<?php echo esc_attr( $slug ); ?>" 
                                   class="regular-text" 
                                   dir="ltr" 
                                   style="text-align:left;">
                            <p class="description">
                                Use only lowercase letters, numbers, and hyphens. Example: my-secret-login
                            </p>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="clu_save" class="button button-primary" value="Save Settings">
                </p>
            </form>
            
            <div class="card" style="max-width:800px;">
                <h2>⚠️ Important Warning</h2>
                <p style="color: #d63638; font-weight: bold;">
                    Make sure to write down your new login URL! If you forget it, you'll need to disable the plugin via FTP.
                </p>
                
                <h3>📝 How to Test:</h3>
                <ol>
                    <li>Completely logout from WordPress</li>
                    <li>Close your browser and open it again</li>
                    <li>Test these URLs:
                        <ul>
                            <li><code><?php echo esc_html( home_url( 'wp-login.php' ) ); ?></code> → Should show 404</li>
                            <li><code><?php echo esc_html( home_url( 'wp-admin' ) ); ?></code> → Should show 404</li>
                            <li><code><?php echo esc_html( $login_url ); ?></code> → Should show login page</li>
                        </ul>
                    </li>
                </ol>
                
                <h3>🔧 If You Get Locked Out:</h3>
                <p>Rename the plugin folder via FTP or cPanel:</p>
                <code>wp-content/plugins/hidden-login-page</code> to <code>hidden-login-page-disabled</code>
            </div>
        </div>
        <?php
    }

    public function add_action_links( $links ) {
        $settings_link = sprintf(
            '<a href="%s">Settings</a>',
            admin_url( 'options-general.php?page=custom-login-url-v2' )
        );
        array_unshift( $links, $settings_link );
        return $links;
    }
}

// Initialize plugin
function custom_login_url_v2_init() {
    // Check for conflicts with similar plugins
    if ( function_exists( 'whl_get_option' ) || // WPS Hide Login
         class_exists( 'iThemes_Security' ) || // iThemes Security
         defined( 'WORDFENCE_VERSION' ) // Wordfence
    ) {
        add_action( 'admin_notices', 'custom_login_url_conflict_notice' );
    }
    
    Custom_Login_URL_V2::get_instance();
}
add_action( 'plugins_loaded', 'custom_login_url_v2_init', 1 );

/**
 * Show conflict notice
 */
function custom_login_url_conflict_notice() {
    $screen = get_current_screen();
    if ( $screen && $screen->id === 'plugins' ) {
        ?>
        <div class="notice notice-warning">
            <p>
                <strong>Hidden Login Page:</strong> 
                <?php esc_html_e( 'Another security plugin detected that may conflict with this plugin. Please disable "Hide Login" settings in the other plugin.', 'hidden-login-page' ); ?>
            </p>
        </div>
        <?php
    }
}

// Activation
function custom_login_url_v2_activate() {
    if ( ! get_option( 'clu_custom_login_slug' ) ) {
        add_option( 'clu_custom_login_slug', 'my-login' );
    }
}
register_activation_hook( CLU_V2_PLUGIN_FILE, 'custom_login_url_v2_activate' );

// Deactivation
function custom_login_url_v2_deactivate() {
    // Do nothing - keep settings for reactivation
}
register_deactivation_hook( CLU_V2_PLUGIN_FILE, 'custom_login_url_v2_deactivate' );
