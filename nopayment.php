<?php
/**
 * Plugin Name: Delinquent Payment Splash Screen
 * Plugin URI: https://eliteresultsmarketing.com
 * Description: Displays a splash screen overlay when customer payments are delinquent
 * Version: 1.0.0
 * Author: Elite Results Marketing
 * License: GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class DelinquentPaymentSplash {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
    }
    
    public function init() {
        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Register settings
        add_action('admin_init', array($this, 'register_settings'));
        
        // Add splash screen to frontend if activated
        if (get_option('dps_activate_splash', false)) {
            add_action('wp_head', array($this, 'add_splash_screen'));
        }
    }
    
    public function add_admin_menu() {
        add_options_page(
            'Delinquent Payment Splash',
            'Payment Splash',
            'manage_options',
            'delinquent-payment-splash',
            array($this, 'admin_page')
        );
    }
    
    public function register_settings() {
        register_setting('dps_settings', 'dps_activate_splash');
    }
    
    public function admin_page() {
        ?>
        <div class="wrap">
            <h1>Delinquent Payment Splash Screen</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('dps_settings');
                do_settings_sections('dps_settings');
                ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Activate Splash Screen</th>
                        <td>
                            <fieldset>
                                <legend class="screen-reader-text">
                                    <span>Activate Splash Screen</span>
                                </legend>
                                <label for="dps_activate_splash">
                                    <input name="dps_activate_splash" type="checkbox" id="dps_activate_splash" value="1" <?php checked(1, get_option('dps_activate_splash', false)); ?> />
                                    Enable the delinquent payment splash screen overlay
                                </label>
                            </fieldset>
                            <p class="description">
                                When checked, a full-screen overlay will appear on your website indicating billing issues.
                            </p>
                        </td>
                    </tr>
                </table>
                
                <div style="margin-top: 20px; padding: 15px; border: 1px solid #ddd; background: #f9f9f9;">
                    <h3>Preview Message:</h3>
                    <div style="text-align: center; color: white; background: rgba(0,0,0,0.9); padding: 40px; border-radius: 10px;">
                        <h2 style="color: #ff6b6b; margin-bottom: 20px;">Website Temporarily Unavailable</h2>
                        <p style="font-size: 18px; line-height: 1.6; margin-bottom: 30px;">
                            This website is temporarily offline due to a billing issue. Service will be restored promptly once the outstanding balance has been resolved. If you are the owner of this site and believe you've received this message in error, please contact our support team or log in to your account to bring your billing up to date.
                        </p>
                        <div style="background: rgba(255,255,255,0.1); padding: 20px; border-radius: 5px; margin-top: 30px;">
                            <strong style="color: #4CAF50;">Need help?</strong><br>
                            <a href="mailto:customer@eliteresultsmarketing.com" style="color: #87CEEB;">customer@eliteresultsmarketing.com</a><br>
                            <a href="tel:4798884415" style="color: #87CEEB;">(479) 888-4415</a>
                        </div>
                        <p style="margin-top: 30px; font-style: italic; color: #ccc;">
                            We appreciate your prompt attention.
                        </p>
                    </div>
                </div>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
    
    public function add_splash_screen() {
        ?>
        <style>
        #delinquent-payment-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        
        #delinquent-payment-content {
            background: rgba(0, 0, 0, 0.95);
            color: white;
            text-align: center;
            padding: 50px 40px;
            border-radius: 15px;
            max-width: 600px;
            margin: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            border: 2px solid rgba(255, 255, 255, 0.1);
        }
        
        #delinquent-payment-content h2 {
            color: #ff6b6b;
            margin-bottom: 25px;
            font-size: 28px;
            font-weight: bold;
        }
        
        #delinquent-payment-content p {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 30px;
            color: #e8e8e8;
        }
        
        .dps-contact-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 8px;
            margin: 30px 0;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .dps-contact-info strong {
            color: #4CAF50;
            font-size: 20px;
            display: block;
            margin-bottom: 15px;
        }
        
        .dps-contact-info a {
            color: #87CEEB;
            text-decoration: none;
            font-size: 16px;
            display: block;
            margin: 8px 0;
            transition: color 0.3s ease;
        }
        
        .dps-contact-info a:hover {
            color: #B0E0E6;
        }
        
        .dps-footer-message {
            margin-top: 30px;
            font-style: italic;
            color: #ccc;
            font-size: 16px;
        }
        
        @media (max-width: 768px) {
            #delinquent-payment-content {
                padding: 30px 20px;
                margin: 10px;
            }
            
            #delinquent-payment-content h2 {
                font-size: 24px;
            }
            
            #delinquent-payment-content p {
                font-size: 16px;
            }
        }
        </style>
        
        <div id="delinquent-payment-overlay">
            <div id="delinquent-payment-content">
                <h2>Website Temporarily Unavailable</h2>
                <p>
                    This website is temporarily offline due to a billing issue. Service will be restored promptly once the outstanding balance has been resolved. If you are the owner of this site and believe you've received this message in error, please contact our support team or log in to your account to bring your billing up to date.
                </p>
                <div class="dps-contact-info">
                    <strong>Need help?</strong>
                    <a href="mailto:customer@eliteresultsmarketing.com">customer@eliteresultsmarketing.com</a>
                    <a href="tel:4798884415">(479) 888-4415</a>
                </div>
                <p class="dps-footer-message">
                    We appreciate your prompt attention.
                </p>
            </div>
        </div>
        
        <script>
        // Prevent scrolling when overlay is active
        document.body.style.overflow = 'hidden';
        
        // Hide chat widget while splash screen is active
        function hideChatWidget() {
            const chatWidget = document.querySelector('chat-widget');
            if (chatWidget && chatWidget.shadowRoot) {
                const style = document.createElement('style');
                style.id = 'dps-hide-chat';
                style.textContent = `
                    .lc_text-widget,
                    .lc_text-widget--bubble,
                    .lc_text-widget--widget {
                        display: none !important;
                    }
                `;
                chatWidget.shadowRoot.appendChild(style);
            }
        }
        
        // Try to hide chat widget immediately and keep trying for a few seconds
        hideChatWidget();
        const chatHideInterval = setInterval(() => {
            hideChatWidget();
        }, 200);
        
        // Stop trying after 10 seconds
        setTimeout(() => {
            clearInterval(chatHideInterval);
        }, 10000);
        
        // Optional: Allow admin users to bypass by pressing a key combination (Ctrl+Alt+B)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.altKey && e.key === 'b') {
                document.getElementById('delinquent-payment-overlay').style.display = 'none';
                document.body.style.overflow = 'auto';
                
                // Show chat widget again when overlay is hidden
                const chatWidget = document.querySelector('chat-widget');
                if (chatWidget && chatWidget.shadowRoot) {
                    const hideStyle = chatWidget.shadowRoot.getElementById('dps-hide-chat');
                    if (hideStyle) {
                        hideStyle.remove();
                    }
                }
            }
        });
        </script>
        <?php
    }
}

// Initialize the plugin
new DelinquentPaymentSplash();

// Activation hook
register_activation_hook(__FILE__, 'dps_activate');
function dps_activate() {
    // Set default option
    add_option('dps_activate_splash', false);
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'dps_deactivate');
function dps_deactivate() {
    // Clean up if needed
    delete_option('dps_activate_splash');
}
?>