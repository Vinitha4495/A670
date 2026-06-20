<?php
/**
 * Savoy Child Theme functions.
 *
 * @package Savoy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

/**
 * Enqueue parent and child theme stylesheets.
 *
 * Savoy loads its main stylesheet with the handle "nm-core" (see the parent
 * theme's functions.php). We load the child style.css after it so child rules
 * override the parent.
 */
function savoy_child_enqueue_styles() {
	wp_enqueue_style(
		'savoy-child-style',
		get_stylesheet_uri(),
		array( 'nm-core' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'savoy_child_enqueue_styles', 20 );

/* =====================================================================
 * Add your custom PHP functions below this line.
 * ===================================================================== */

/**
 * Product variation swatches for custom (product-level) attributes.
 *
 * Savoy's "Custom Controls" feature only renders button/color/image swatches
 * for GLOBAL taxonomy attributes (pa_*). Products on this site use custom
 * product-level attributes (e.g. Strength, Package), which Savoy leaves as
 * plain dropdowns. This bridges that gap by emitting Savoy's own swatch markup
 * for custom attributes too, so the parent theme's existing swatch CSS/JS pick
 * them up automatically (matching oathresearch.com, which runs the same theme).
 */
require_once get_stylesheet_directory() . '/inc/variation-swatches.php';

/**
 * Register Custom Offline Payment Gateways (Zelle, Venmo, Cash App, ACH)
 */
if ( class_exists( 'WC_Payment_Gateway' ) ) {

    class WC_Gateway_Custom_Zelle extends WC_Payment_Gateway {
        public function __construct() {
            $this->id                 = 'custom_zelle';
            $this->icon               = '';
            $this->has_fields         = false;
            $this->method_title       = 'Zelle';
            $this->method_description = 'Take payments via Zelle.';

            $this->title       = 'Zelle';
            $this->description = 'Pay securely via Zelle. Instructions will be provided on the next page.';

            $this->init_form_fields();
            $this->init_settings();

            add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
        }
        
        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable Zelle',
                    'default' => 'yes'
                ),
                'qr_url' => array(
                    'title'       => 'QR Code Image URL',
                    'type'        => 'text',
                    'description' => 'Paste the file URL from your Media Library for the Zelle QR code.',
                    'default'     => 'https://via.placeholder.com/200?text=Zelle+QR+Code',
                    'desc_tip'    => true,
                ),
                'account_name' => array(
                    'title'       => 'Account Name',
                    'type'        => 'text',
                    'description' => 'The name displayed below the QR code.',
                    'default'     => 'Brittany Massa',
                    'desc_tip'    => true,
                ),
                'phone_number' => array(
                    'title'       => 'Phone Number',
                    'type'        => 'text',
                    'default'     => '(213) 538-3365',
                )
            );
        }
        
        public function process_payment( $order_id ) {
            $order = wc_get_order( $order_id );
            $order->update_status( 'on-hold', 'Awaiting Zelle payment.' );
            wc_reduce_stock_levels( $order_id );
            WC()->cart->empty_cart();
            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url( $order )
            );
        }
    }

    class WC_Gateway_Custom_Venmo extends WC_Payment_Gateway {
        public function __construct() {
            $this->id                 = 'custom_venmo';
            $this->icon               = '';
            $this->has_fields         = false;
            $this->method_title       = 'Venmo';
            $this->method_description = 'Take payments via Venmo.';

            $this->title       = 'Venmo';
            $this->description = 'Pay securely via Venmo. Instructions will be provided on the next page.';

            $this->init_form_fields();
            $this->init_settings();

            add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
        }
        
        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable Venmo',
                    'default' => 'yes'
                ),
                'qr_url' => array(
                    'title'       => 'QR Code Image URL',
                    'type'        => 'text',
                    'description' => 'Paste the file URL from your Media Library for the Venmo QR code.',
                    'default'     => 'https://via.placeholder.com/200?text=Venmo+QR+Code',
                    'desc_tip'    => true,
                ),
                'account_handle' => array(
                    'title'       => 'Venmo Handle',
                    'type'        => 'text',
                    'default'     => '@Brittany-Massa',
                )
            );
        }
        
        public function process_payment( $order_id ) {
            $order = wc_get_order( $order_id );
            $order->update_status( 'on-hold', 'Awaiting Venmo payment.' );
            wc_reduce_stock_levels( $order_id );
            WC()->cart->empty_cart();
            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url( $order )
            );
        }
    }

    class WC_Gateway_Custom_Cashapp extends WC_Payment_Gateway {
        public function __construct() {
            $this->id                 = 'custom_cashapp';
            $this->icon               = '';
            $this->has_fields         = false;
            $this->method_title       = 'Cash App';
            $this->method_description = 'Take payments via Cash App.';

            $this->title       = 'Cash App';
            $this->description = 'Pay securely via Cash App. Instructions will be provided on the next page.';

            $this->init_form_fields();
            $this->init_settings();

            add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
        }
        
        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable Cash App',
                    'default' => 'yes'
                ),
                'qr_url' => array(
                    'title'       => 'QR Code Image URL',
                    'type'        => 'text',
                    'description' => 'Paste the file URL from your Media Library for the Cash App QR code.',
                    'default'     => 'https://via.placeholder.com/200?text=Cash+App+QR+Code',
                    'desc_tip'    => true,
                ),
                'account_handle' => array(
                    'title'       => 'Cashtag',
                    'type'        => 'text',
                    'default'     => '$BrittanyMassa',
                )
            );
        }
        
        public function process_payment( $order_id ) {
            $order = wc_get_order( $order_id );
            $order->update_status( 'on-hold', 'Awaiting Cash App payment.' );
            wc_reduce_stock_levels( $order_id );
            WC()->cart->empty_cart();
            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url( $order )
            );
        }
    }

    class WC_Gateway_Custom_Ach extends WC_Payment_Gateway {
        public function __construct() {
            $this->id                 = 'custom_ach';
            $this->icon               = '';
            $this->has_fields         = false;
            $this->method_title       = 'ACH Bank Transfer';
            $this->method_description = 'Take payments via ACH.';

            $this->title       = 'ACH Bank Transfer';
            $this->description = 'Pay securely via ACH Bank Transfer. Instructions will be provided on the next page.';

            $this->init_form_fields();
            $this->init_settings();

            add_action( 'woocommerce_update_options_payment_gateways_' . $this->id, array( $this, 'process_admin_options' ) );
        }
        
        public function init_form_fields() {
            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Enable/Disable',
                    'type'    => 'checkbox',
                    'label'   => 'Enable ACH Bank Transfer',
                    'default' => 'yes'
                ),
                'bank_name' => array(
                    'title'       => 'Bank Name',
                    'type'        => 'text',
                    'default'     => 'Your Bank Name',
                ),
                'routing_number' => array(
                    'title'       => 'Routing Number',
                    'type'        => 'text',
                    'default'     => '123456789',
                ),
                'account_number' => array(
                    'title'       => 'Account Number',
                    'type'        => 'text',
                    'default'     => '987654321',
                )
            );
        }
        
        public function process_payment( $order_id ) {
            $order = wc_get_order( $order_id );
            $order->update_status( 'on-hold', 'Awaiting ACH payment.' );
            wc_reduce_stock_levels( $order_id );
            WC()->cart->empty_cart();
            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url( $order )
            );
        }
    }
}

add_filter( 'woocommerce_payment_gateways', 'add_custom_offline_gateways' );
function add_custom_offline_gateways( $methods ) {
    $methods[] = 'WC_Gateway_Custom_Zelle';
    $methods[] = 'WC_Gateway_Custom_Venmo';
    $methods[] = 'WC_Gateway_Custom_Cashapp';
    $methods[] = 'WC_Gateway_Custom_Ach';
    return $methods;
}

/**
 * Process Transaction ID Submission on Thank You Page
 */
add_action( 'template_redirect', 'process_offline_payment_transaction_id' );
function process_offline_payment_transaction_id() {
    if ( is_wc_endpoint_url( 'order-received' ) && isset( $_POST['offline_transaction_id'] ) && isset( $_POST['offline_transaction_nonce'] ) ) {
        if ( wp_verify_nonce( $_POST['offline_transaction_nonce'], 'submit_transaction_id' ) ) {
            $order_id = absint( get_query_var( 'order-received' ) );
            $order = wc_get_order( $order_id );
            
            // Security check: ensure order exists and user has the key
            if ( $order && isset( $_GET['key'] ) && $order->get_order_key() === $_GET['key'] ) {
                $transaction_id = sanitize_text_field( wp_unslash( $_POST['offline_transaction_id'] ) );
                $method_used = isset( $_POST['offline_payment_method_used'] ) ? sanitize_text_field( wp_unslash( $_POST['offline_payment_method_used'] ) ) : 'Offline Method';
                
                // Add note to order
                $order->add_order_note( sprintf( 'Customer submitted Payment Transaction ID via %s: %s', ucfirst($method_used), $transaction_id ) );
                
                // Save meta to prevent form reshowing
                $order->update_meta_data( '_offline_transaction_submitted', $transaction_id );
                $order->save();
                
                // Redirect back to the same page to prevent double post
                wp_safe_redirect( $order->get_checkout_order_received_url() );
                exit;
            }
        }
    }
}

/**
 * Custom Offline Payment Gateway Instructions Display
 */
add_action( 'woocommerce_thankyou', 'custom_offline_payment_instructions', 10, 1 );
function custom_offline_payment_instructions( $order_id ) {
    if ( ! $order_id ) {
        return;
    }

    $order = wc_get_order( $order_id );
    $payment_method = $order->get_payment_method();

    // Show all options if any of these methods are used (including the built-in bacs)
    if ( in_array( $payment_method, array( 'bacs', 'cheque', 'custom_zelle', 'custom_venmo', 'custom_cashapp', 'custom_ach' ) ) ) {
        ?>
        <div class="custom-payment-instructions">
            <h2>Payment Instructions</h2>
            <p>Please select a payment method below to view the QR code and instructions.</p>
            
            <?php
            $available_gateways = WC()->payment_gateways->get_available_payment_gateways();
            $tabs = array();
            if (isset($available_gateways['custom_zelle'])) $tabs['zelle'] = 'Zelle';
            if (isset($available_gateways['custom_venmo'])) $tabs['venmo'] = 'Venmo';
            if (isset($available_gateways['custom_cashapp'])) $tabs['cashapp'] = 'Cash App';
            if (isset($available_gateways['custom_ach'])) $tabs['ach'] = 'ACH Transfer';

            if ( empty($tabs) ) {
                echo '<p>No offline payment instructions available.</p></div>';
                return;
            }
            ?>
            <div class="payment-tabs-nav" style="margin-bottom: 20px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                <?php
                $first = true;
                foreach ( $tabs as $id => $label ) {
                    $checked_attr = $first ? 'checked' : '';
                    echo '<label class="payment-tab-option" style="cursor: pointer; padding: 10px 20px; border: 1px solid #ccc; border-radius: 4px; background: #fff;">';
                    echo '<input type="radio" name="offline_payment_choice" value="' . esc_attr($id) . '" ' . $checked_attr . ' onchange="togglePaymentTabs()"> <strong>' . esc_html($label) . '</strong>';
                    echo '</label>';
                    $first = false;
                }
                ?>
            </div>

            <div class="payment-methods-grid" style="display: block;">
                <?php
                // Get dynamic gateway settings
                $zelle_settings   = get_option('woocommerce_custom_zelle_settings');
                $venmo_settings   = get_option('woocommerce_custom_venmo_settings');
                $cashapp_settings = get_option('woocommerce_custom_cashapp_settings');
                $ach_settings     = get_option('woocommerce_custom_ach_settings');

                $zelle_qr    = !empty($zelle_settings['qr_url']) ? $zelle_settings['qr_url'] : 'https://via.placeholder.com/200?text=Zelle+QR+Code';
                $zelle_name  = !empty($zelle_settings['account_name']) ? $zelle_settings['account_name'] : 'Brittany Massa';
                $zelle_phone = !empty($zelle_settings['phone_number']) ? $zelle_settings['phone_number'] : '(213) 538-3365';

                $venmo_qr     = !empty($venmo_settings['qr_url']) ? $venmo_settings['qr_url'] : 'https://via.placeholder.com/200?text=Venmo+QR+Code';
                $venmo_handle = !empty($venmo_settings['account_handle']) ? $venmo_settings['account_handle'] : '@Brittany-Massa';

                $cashapp_qr     = !empty($cashapp_settings['qr_url']) ? $cashapp_settings['qr_url'] : 'https://via.placeholder.com/200?text=Cash+App+QR+Code';
                $cashapp_handle = !empty($cashapp_settings['account_handle']) ? $cashapp_settings['account_handle'] : '$BrittanyMassa';

                $ach_bank    = !empty($ach_settings['bank_name']) ? $ach_settings['bank_name'] : '[Your Bank Name]';
                $ach_routing = !empty($ach_settings['routing_number']) ? $ach_settings['routing_number'] : '[Your Routing Number]';
                $ach_account = !empty($ach_settings['account_number']) ? $ach_settings['account_number'] : '[Your Account Number]';
                ?>

                <?php if ( isset($tabs['zelle']) ) : ?>
                <!-- Zelle -->
                <div class="payment-method-card zelle-card" id="tab-zelle" style="display: none;">
                    <h3>Send Money with Zelle&reg;</h3>
                    <p>Scan in your banking app to pay</p>
                    <div class="qr-placeholder">
                        <img src="<?php echo esc_url($zelle_qr); ?>" alt="Zelle QR Code" />
                    </div>
                    <p><strong><?php echo esc_html($zelle_name); ?></strong><br><?php echo esc_html($zelle_phone); ?></p>
                </div>
                <?php endif; ?>

                <?php if ( isset($tabs['venmo']) ) : ?>
                <!-- Venmo -->
                <div class="payment-method-card venmo-card" id="tab-venmo" style="display: none;">
                    <h3>Venmo - Scan QR</h3>
                    <p class="warning-text">Please DO NOT put your order number in the Venmo note. Do not list product names, 'peptides' or anything else.</p>
                    <p>After sending, Please email us with Venmo payment confirmation. Your order will be processed after payment is verified.</p>
                    <p><strong><?php echo esc_html($venmo_handle); ?></strong></p>
                    <div class="qr-placeholder">
                        <img src="<?php echo esc_url($venmo_qr); ?>" alt="Venmo QR Code" />
                    </div>
                </div>
                <?php endif; ?>

                <?php if ( isset($tabs['cashapp']) ) : ?>
                <!-- Cash App -->
                <div class="payment-method-card cashapp-card" id="tab-cashapp" style="display: none;">
                    <h3>Cash App - Scan QR</h3>
                    <p class="warning-text">Please DO NOT put your order number in the Cash App note. Do not list product names, 'peptides' or anything else.</p>
                    <p>After sending, Please email us with Cash App payment confirmation. Your order will be processed after payment is verified.</p>
                    <p><strong><?php echo esc_html($cashapp_handle); ?></strong></p>
                    <div class="qr-placeholder">
                        <img src="<?php echo esc_url($cashapp_qr); ?>" alt="Cash App QR Code" />
                    </div>
                </div>
                <?php endif; ?>

                <?php if ( isset($tabs['ach']) ) : ?>
                <!-- ACH -->
                <div class="payment-method-card ach-card" id="tab-ach" style="display: none;">
                    <h3>ACH Bank Transfer</h3>
                    <p>Please initiate an ACH transfer to the following account:</p>
                    <div style="background:#f4f4f4; padding:15px; border-radius:4px; margin-bottom:15px; text-align:left;">
                        <strong>Bank Name:</strong> <?php echo esc_html($ach_bank); ?><br>
                        <strong>Routing Number:</strong> <?php echo esc_html($ach_routing); ?><br>
                        <strong>Account Number:</strong> <?php echo esc_html($ach_account); ?>
                    </div>
                    <p class="warning-text">Please DO NOT put your order number in the transfer note. Do not list product names, 'peptides' or anything else.</p>
                    <p>After initiating the transfer, enter your transaction ID below.</p>
                </div>
                <?php endif; ?>
            </div>
            
            <?php
            $submitted_tx = $order->get_meta( '_offline_transaction_submitted' );
            if ( $submitted_tx ) {
                echo '<div class="tx-success-msg" style="margin-top:20px; padding:15px; background:#e8f5e9; border-left:4px solid #2e7d32; color:#1b5e20;"><strong>Thank you!</strong> Your payment transaction ID (<strong>' . esc_html($submitted_tx) . '</strong>) has been successfully saved. We will process your order shortly.</div>';
            } else {
                ?>
                <div class="transaction-form-container" style="margin-top:30px; padding-top:20px; border-top:1px solid #eee;">
                    <h3>Confirm Your Payment</h3>
                    <p>After you have sent the payment using your preferred app, please enter your transaction ID below so we can verify it.</p>
                    <form method="post" action="">
                        <?php wp_nonce_field( 'submit_transaction_id', 'offline_transaction_nonce' ); ?>
                        <div style="margin-bottom:15px;">
                            <label for="offline_transaction_id" style="display:block; font-weight:bold; margin-bottom:5px;">Payment Transaction ID <span style="color:red;">*</span></label>
                            <input type="hidden" name="offline_payment_method_used" id="offline_payment_method_used" value="">
                            <input type="text" name="offline_transaction_id" id="offline_transaction_id" required style="width:100%; max-width:400px; padding:10px; border:1px solid #ccc; border-radius:4px;" placeholder="Enter Transaction ID here">
                        </div>
                        <button type="submit" class="button alt" style="background-color:var(--ink); color:#fff; border:none; padding:12px 24px; font-weight:bold; border-radius:4px; cursor:pointer;">Submit Payment Confirmation</button>
                    </form>
                </div>
                <?php
            }
            ?>

            <script>
            function togglePaymentTabs() {
                var selected = document.querySelector('input[name="offline_payment_choice"]:checked');
                if(!selected) return;
                selected = selected.value;
                
                var methodInput = document.getElementById('offline_payment_method_used');
                if (methodInput) { methodInput.value = selected; }
                
                var tabZelle = document.getElementById('tab-zelle');
                var tabVenmo = document.getElementById('tab-venmo');
                var tabCashapp = document.getElementById('tab-cashapp');
                var tabAch = document.getElementById('tab-ach');
                
                if (tabZelle) tabZelle.style.display = selected === 'zelle' ? 'block' : 'none';
                if (tabVenmo) tabVenmo.style.display = selected === 'venmo' ? 'block' : 'none';
                if (tabCashapp) tabCashapp.style.display = selected === 'cashapp' ? 'block' : 'none';
                if (tabAch) tabAch.style.display = selected === 'ach' ? 'block' : 'none';
                
                // Highlight active tab
                var labels = document.querySelectorAll('.payment-tab-option');
                labels.forEach(function(label) {
                    if(label.querySelector('input').checked) {
                        label.style.borderColor = '#141414';
                        label.style.backgroundColor = '#f9f9f9';
                    } else {
                        label.style.borderColor = '#ccc';
                        label.style.backgroundColor = '#fff';
                    }
                });
            }
            // Trigger initially
            if(typeof document !== 'undefined') {
                document.addEventListener("DOMContentLoaded", togglePaymentTabs);
                togglePaymentTabs();
            }
            </script>
        </div>
        <?php
    }
}

// Optional: Add to emails as well
add_action( 'woocommerce_email_before_order_table', 'custom_offline_payment_instructions_email', 10, 4 );
function custom_offline_payment_instructions_email( $order, $sent_to_admin, $plain_text, $email ) {
    if ( $sent_to_admin || $plain_text ) {
        return;
    }

    $payment_method = $order->get_payment_method();

    if ( in_array( $payment_method, array( 'bacs', 'cheque', 'custom_zelle', 'custom_venmo', 'custom_cashapp', 'custom_ach' ) ) ) {
        echo '<div style="margin-bottom: 30px;">';
        custom_offline_payment_instructions( $order->get_id() );
        echo '</div>';
    }
}

/**
 * Change the "Order Received" text for our custom offline payment methods.
 */
add_filter( 'woocommerce_thankyou_order_received_text', 'custom_offline_order_received_text', 10, 2 );
function custom_offline_order_received_text( $text, $order ) {
    if ( ! $order ) {
        return $text;
    }

    $payment_method = $order->get_payment_method();
    
    // Check if it's one of our offline methods
    if ( in_array( $payment_method, array( 'bacs', 'cheque', 'custom_zelle', 'custom_venmo', 'custom_cashapp', 'custom_ach' ) ) ) {
        $submitted_tx = $order->get_meta( '_offline_transaction_submitted' );
        if ( $submitted_tx ) {
            return 'Thank you! We have received your payment confirmation and your order is now being processed.';
        } else {
            return 'Your order is almost complete! Please follow the instructions below to submit your payment and confirm your transaction.';
        }
    }

    return $text;
}
