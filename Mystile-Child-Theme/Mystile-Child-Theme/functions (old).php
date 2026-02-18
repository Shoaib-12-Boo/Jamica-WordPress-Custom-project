<?php

use LicenseManagerForWooCommerce\Enums\LicenseStatus;
use LicenseManagerForWooCommerce\Repositories\Resources\License as LicenseResourceRepository;

require_once 'filter-wc-orders-by-gateway.php';
require_once 'wp-filters-extras.php';

/*
  All child theme functions go here

----------------------------------------------- */
function custom_assets() {

	wp_enqueue_script( 'jadeals-custom', get_stylesheet_directory_uri() . '/js/custom.js', array( 'jquery' ), '1.5', true );
	wp_localize_script(
		'jadeals-custom',
		'jadeals',
		array(
			'ajaxurl'    => admin_url( 'admin-ajax.php' ),
			'is_product' => is_product(),
		)
	);
	// wp_enqueue_style( 'fontawesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css' );
}
add_action( 'wp_enqueue_scripts', 'custom_assets', 1 );


/**
 * Enqueue scripts for all admin pages.
 */
function add_admin_scripts() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_enqueue_style( 'jadeals-admin', get_stylesheet_directory_uri() . '/css/admin.css' );
	}
}
add_action( 'admin_enqueue_scripts', 'add_admin_scripts' );

add_action( 'widgets_init', 'jadeals_top_widget' );
function jadeals_top_widget() {
	register_sidebar(
		array(
			'name'          => __( 'Top Menu Area', 'theme-slug' ),
			'id'            => 'jadeal_top_menu',
			'before_widget' => '<div id="%1$s" class="jadeal_top_menu_widget widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h2 class="widgettitle">',
			'after_title'   => '</h2>',
		)
	);
}

function my_login_logo_one() {
	?>
<style type="text/css">
body.login div#login h1 a {
background-image: url(https://www.jadeals.com/wp-content/uploads/JA-Deals-Logo-PNG-512px.png);  //Add your own logo image in this url
padding-bottom: 30px;
}
</style>
	<?php
} add_action( 'login_enqueue_scripts', 'my_login_logo_one' );

// Change URL of login logo link
add_filter( 'login_headerurl', 'my_custom_login_url' );
function my_custom_login_url($url) {
    return 'http://www.jadeals.com';
}

function alt_message() {
	return 'This item may take 1-2 weeks to deliver.';
}

function backorder_text( $availability ) {
	$altmessage = alt_message();
	foreach ( $availability as $i ) {
		$availability = str_replace( 'Available on backorder', $altmessage, $availability );
	}
	return $availability;
}
add_filter( 'woocommerce_get_availability', 'backorder_text' );

function woocommerce_custom_cart_item_name( $_product_title, $cart_item, $cart_item_key ) {
	$altmessage = alt_message();
	if ( $cart_item['data']->is_on_backorder( $cart_item['quantity'] ) ) {
		$_product_title .= __( ' - <strong class="custom-blue-color">' . $altmessage . '</strong>', 'woocommerce' );
	}
	return $_product_title;
}
add_filter( 'woocommerce_cart_item_name', 'woocommerce_custom_cart_item_name', 10, 3 );

function change_woo_search() {
	return do_shortcode( '[wcas-search-form]' );
}
 // add_filter( 'get_search_form', 'change_woo_search', 20 );

function bnd_register_my_menu() {
	register_nav_menu( 'top_right_menu', __( 'Top Right Menu' ) );
	register_nav_menu( 'mobile_toggle_menu', __( 'Mobile Menu' ) );
}
add_action( 'init', 'bnd_register_my_menu' );

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 45 );




add_action( 'wp_ajax_mini_cart_update', 'jadeals_mini_cart_update' );
add_action( 'wp_ajax_nopriv_mini_cart_update', 'jadeals_mini_cart_update' );

function jadeals_mini_cart_update() {

	$data = apply_filters( 'woocommerce_add_to_cart_fragments', array() );

	$response = json_encode( $data );

	echo $response;
	wp_die();
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function( $fragments ) {

		ob_start();
		woocommerce_mini_cart();
		$fragments['mini_cart']     = ob_get_clean();
		$fragments['cart_total']    = '<span class="woocommerce-Price-currencySymbol">'. get_woocommerce_currency_symbol() .'</span>' . number_format( WC()->cart->cart_contents_total );
		$fragments['cart_quantity'] = sprintf( _n( '%d item', '%d items', WC()->cart->get_cart_contents_count() ), WC()->cart->get_cart_contents_count() );

		ob_start();
		echo do_shortcode('[woocommerce_cart]');
		$fragments['cart_content'] = ob_get_clean();
		$fragments['cart_content'] = str_replace('/wp-admin/admin-ajax.php', '/cart/', $fragments['cart_content']);
			
		ob_start();
		woocommerce_order_review();
		$fragments['checkout_oder_review'] = ob_get_clean();
		return $fragments;

	},
	10000
);


add_filter( 'woocommerce_background_image_regeneration', '__return_false' );


function jadeals_change_tab_position( $tabs ) {

	$tabs['additional_information']['title'] = 'Additional info';
	$tabs['more_seller_product']['priority'] = 21;
	$tabs['reviews']['priority']             = 999;
	return $tabs;
}

add_filter( 'woocommerce_product_tabs', 'jadeals_change_tab_position' );



function set_serach_page_products( $cols ) {
	if ( is_search() ) {
		$cols = 96;
	}
	return $cols;
}
add_filter( 'loop_shop_per_page', 'set_serach_page_products', 20 );

add_filter( 'woocommerce_ship_to_different_address_checked', '__return_false' );


function woocommerce_get_catalog_ordering_args( $args ) {

	if ( $args['orderby'] == 'popularity' ) {
		$args['meta_key'] = 'pageview';

		// $args['meta_query'] =  array(
		// 'relation' => 'OR',
		// 'total_sales' => array(
		// 'key' => 'total_sales',
		// 'type'    => 'NUMERIC',
		// ),
		// 'jadeal_feature_product' => array(
		// 'key' => 'jadeal_feature_product',
		// 'type'    => 'NUMERIC',
		// ),
		// );
		//
		// $args['orderby'] = array(
		// 'jadeal_feature_product' => 'ASC',
		// 'total_sales' => 'ASC',
		// );

	}
	// unset( $args['meta_key'] );
	// var_dump($args);
	return $args;
}
add_filter( 'woocommerce_get_catalog_ordering_args', 'woocommerce_get_catalog_ordering_args' );

function woocommerce_product_query_meta_query( $meta_query, $thisa ) {
	var_dump( $meta_query );
	var_dump( $thisa );
}
// add_filter( 'woocommerce_product_query_meta_query', 'woocommerce_product_query_meta_query', 10, 2 );

add_action(
	'admin_head',
	function () {
		?>
  <style media="screen">
  .categorydiv div.tabs-panel{
	max-height: 400px
  }
  </style>
		<?php
	}
);

add_filter( 'woocommerce_thankyou_order_received_text', 'avia_thank_you' );
function avia_thank_you() {
	$added_text = '<p></p>';
	return $added_text;
}

function wpb_custom_new_menu() {
	register_nav_menu( 'my-custom-menu', __( 'Category Menu' ) );
}
add_action( 'init', 'wpb_custom_new_menu' );

// REMOVE SHIPPING ON CART PAGE
function disable_shipping_calc_on_cart( $show_shipping ) {
	if ( is_cart() ) {
		return false;
	}
	return $show_shipping;
}
add_filter(
	'woocommerce_cart_ready_to_calc_shipping',
	'disable_shipping_calc_on_cart',
	99
);

// REMOVE VARIABLE PRICE ON PRODUCT PAGE
function wc_varb_price_range( $wcv_price, $product ) {

	$prefix = sprintf( '%s: ', __( 'From', 'wcvp_range' ) );

	$wcv_reg_min_price  = $product->get_variation_regular_price( 'min', true );
	$wcv_min_sale_price = $product->get_variation_sale_price( 'min', true );
	$wcv_max_price      = $product->get_variation_price( 'max', true );
	$wcv_min_price      = $product->get_variation_price( 'min', true );

	$wcv_price = ( $wcv_min_sale_price == $wcv_reg_min_price ) ?
		wc_price( $wcv_reg_min_price ) :
		'<del>' . wc_price( $wcv_reg_min_price ) . '</del>' . '<ins>' . wc_price( $wcv_min_sale_price ) . '</ins>';

	return ( $wcv_min_price == $wcv_max_price ) ?
		$wcv_price :
		sprintf( '%s%s', $prefix, $wcv_price );
}

add_filter( 'woocommerce_variable_sale_price_html', 'wc_varb_price_range', 10, 2 );
add_filter( 'woocommerce_variable_price_html', 'wc_varb_price_range', 10, 2 );



function remove_cod_when_backorder_product( $available_gateways ) {
	global $woocommerce;
	$is_backorder_product = false;

	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
		// var_dump( $cart_item['data']->backorders_allowed() );
		// $product_object = wc_get_product( $values['product_id'] );
		// var_dump( $product_object->has_child());
		// && $product_object->managing_stock() && $product_object->get_stock_quantity() < 1
		if ( $cart_item['data']->backorders_allowed() ) {
			$is_backorder_product = true;
			break;
		}
	}

	if ( $is_backorder_product ) {
		unset( $available_gateways['cod'] );
	}
	return $available_gateways;
}
// add_filter( 'woocommerce_available_payment_gateways', 'remove_cod_when_backorder_product' );



function change_cod_payment_order_status( $order_status, $order ) {
	return 'on-hold';
}
add_filter( 'woocommerce_cod_process_payment_order_status', 'change_cod_payment_order_status', 20, 2 );




/**
 * Change wepiy title and description.
 */
function modify_payment_gateway_info( $allowed_gateways ) {

	if ( isset( $allowed_gateways['wipay_credit'] ) ) {

		$old              = $allowed_gateways['wipay_credit'];
		$old->title       = 'Pay via Credit/Debit Card';
		$old->description = 'Your card will be securely processed by First Atlantic Commerce via WiPay on the next page. The total amount will be charged in USD.';
		$old->icon        = get_stylesheet_directory_uri() . '/images/creadit-card.jpg';

		$allowed_gateways['wipay_credit'] = $old;
	}

	return $allowed_gateways;

}
add_filter( 'woocommerce_available_payment_gateways', 'modify_payment_gateway_info', 9999, 1 );

function change_wepay_order_status( $status, $order_id ) {

	$payment_method = get_post_meta( $order_id, '_payment_method', true );
	if ( 'wipay_credit' == $payment_method ) {
		return 'payment-received';
	}

	return $status;

}
add_filter( 'woocommerce_payment_complete_order_status', 'change_wepay_order_status', 99, 2 );


/**
 * Add Vendor name in the shopping area on checkout page.
 */
function jadeal_shipping_package_name( $shipping_label, $i, $package ) {

	$prodcut_id  = reset( $package['contents'] )['product_id'];
	$seller_info = dokan_get_store_info( get_post_field( 'post_author', $prodcut_id ) );

	return 'Shipping: ' . $seller_info['store_name'];

}
add_filter( 'woocommerce_shipping_package_name', 'jadeal_shipping_package_name', 10, 3 );


/**
* Move WooCommerce subcategory list items into
* their own <ul> separate from the product <ul>.
*/
add_action( 'init', 'move_subcat_lis' );
function move_subcat_lis() {
	// Remove the subcat <li>s from the old location.
	remove_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories' );
	add_action( 'woocommerce_before_shop_loop', 'msc_product_loop_start', 1 );
	add_action( 'woocommerce_before_shop_loop', 'msc_maybe_show_product_subcategories', 2 );
	add_action( 'woocommerce_before_shop_loop', 'msc_product_loop_end', 3 );
}
/**
 * Conditonally start the product loop with a <ul> contaner if subcats exist.
 */
function msc_product_loop_start() {
	$subcategories = woocommerce_maybe_show_product_subcategories();
	if ( $subcategories ) {
		wc_set_loop_prop( 'columns', 6 );
		woocommerce_product_loop_start();
	}
}
/**
 * Print the subcat <li>s in our new location.
 */
function msc_maybe_show_product_subcategories() {
	echo woocommerce_maybe_show_product_subcategories();
}
/**
 * Conditonally end the product loop with a </ul> if subcats exist.
 */
function msc_product_loop_end() {
	$subcategories = woocommerce_maybe_show_product_subcategories();
	if ( $subcategories ) {
		woocommerce_product_loop_end();
		wc_set_loop_prop( 'columns', 4 );
	}
}


// Store cart weight in the database
add_action( 'woocommerce_checkout_update_order_meta', 'woo_add_cart_weight' );
function woo_add_cart_weight( $order_id ) {
	global $woocommerce;

	$weight = $woocommerce->cart->cart_contents_weight;
	update_post_meta( $order_id, '_cart_weight', $weight );
}
// Add order new column in administration
add_filter( 'manage_edit-shop_order_columns', 'woo_order_weight_column', 20 );
function woo_order_weight_column( $columns ) {
	$offset          = 8;
	$updated_columns = array_slice( $columns, 0, $offset, true ) +
	array( 'total_weight' => esc_html__( 'Weight', 'woocommerce' ) ) +
	array_slice( $columns, $offset, null, true );
	return $updated_columns;
}
// Populate weight column
add_action( 'manage_shop_order_posts_custom_column', 'woo_custom_order_weight_column', 2 );
function woo_custom_order_weight_column( $column ) {
	global $post;

	if ( $column == 'total_weight' ) {
		$weight = get_post_meta( $post->ID, '_cart_weight', true );
		if ( $weight > 0 ) {
			print $weight . ' ' . esc_attr( get_option( 'woocommerce_weight_unit' ) );
		} else {
			print 'N/A';
		}
	}
}


// Add product new column in administration
add_filter( 'manage_edit-product_columns', 'woo_product_weight_column', 20 );
function woo_product_weight_column( $columns ) {

	$columns['total_weight'] = esc_html__( 'Weight', 'woocommerce' );
		return $columns;

}
// Populate weight column
add_action( 'manage_product_posts_custom_column', 'woo_product_weight_column_data', 2 );
function woo_product_weight_column_data( $column ) {
	global $post;

	if ( $column == 'total_weight' ) {
		$product        = wc_get_product( $post->ID );
				$weight = $product->get_weight();
		if ( $weight > 0 ) {
			print $weight . ' ' . esc_attr( get_option( 'woocommerce_weight_unit' ) );
		} else {
			print 'N/A';
		}
	}
}

// make column sortable

function my_set_sortable_columns( $columns ) {
	$columns['total_weight'] = 'total_weight';
	return $columns;
}

add_filter( 'manage_edit-product_sortable_columns', 'my_set_sortable_columns' );

// Sorting function
function my_sort_custom_column_query( $query ) {
		$orderby = $query->get( 'orderby' );

	if ( 'total_weight' == $orderby ) {

		$meta_query = array(
			'relation' => 'OR',
			array(
				'key'     => '_weight',
				'compare' => '>', // see note above
			),
			array(
				'key' => '_weight',
			),
		);

		$query->set( 'meta_query', $meta_query );
		$query->set( 'orderby', 'meta_value' );
	}
}
add_action( 'pre_get_posts', 'my_sort_custom_column_query' );


/**
 * Remove the shipping option if there any virtual product for the vendor.
 */
function remove_the_shipping_if_virtual_product( $packages ) {

	foreach ( $packages as $key => $package ) {

		$is_virtual_by_seller = false;
		foreach ( $package['contents'] as $ke => $va ) {

			$_product = wc_get_product( $va['variation_id'] );

			if ( $_product instanceof WC_Product && $_product->is_virtual() ) {
				// unset( $packages[ $key ] );
					$is_virtual_by_seller = true;
			} else {
					$is_virtual_by_seller = false;
					continue;
			}
		}

		if ( $is_virtual_by_seller ) {
				unset( $packages[ $key ] );
		}
	}
	 return $packages;
}
		 add_filter( 'woocommerce_shipping_packages', 'remove_the_shipping_if_virtual_product', 100 );


// Java codes for Buy Now button
function buy_now_submit_form() {
	?>
  <script>
	  jQuery(document).ready(function(){
		  // listen if someone clicks 'Buy Now' button
		  jQuery('#buy_now_button').click(function(){
			  // set value to 1
			  jQuery('#is_buy_now').val('1');
			  //submit the form
			  jQuery('form.cart').submit();
		  });
	  });
  </script>
	<?php
}
// add_action('woocommerce_after_add_to_cart_form', 'buy_now_submit_form');


// Redirect Buy Now button to Checkout page
add_filter( 'woocommerce_add_to_cart_redirect', 'redirect_to_checkout' );
function redirect_to_checkout( $redirect_url ) {
	if ( isset( $_REQUEST['is_buy_now'] ) && $_REQUEST['is_buy_now'] ) {
		global $woocommerce;
		$redirect_url = wc_get_checkout_url();
	}
	return $redirect_url;
}


// Remove WordPress logo from admin bar
function example_admin_bar_remove_logo() {
	global $wp_admin_bar;
	$wp_admin_bar->remove_menu( 'wp-logo' );
}
add_action( 'wp_before_admin_bar_render', 'example_admin_bar_remove_logo', 0 );


// Remove "Thank you for creating with WordPress" in backend footer
function remove_footer_admin() {
}
add_filter( 'admin_footer_text', 'remove_footer_admin' );


// Remove WordPress version number
function wpb_remove_version() {
	return '';
}
add_filter( 'the_generator', 'wpb_remove_version' );

/**
 * Update product quantity.
 */
function ja_update_cart() {

	$quantity      = sanitize_text_field( wp_unslash( $_POST['quantity'] ) );
	$cart_item_key = sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) );

	WC()->cart->set_quantity( $cart_item_key, $quantity );

	echo 'true';
	wp_die();
}


add_action( 'wp_ajax_ja_update_cart', 'ja_update_cart' );
add_action( 'wp_ajax_nopriv_ja_update_cart', 'ja_update_cart' );


function change_vendor_id_label_for_order_page( $display_key, $meta ) {

	if ( ! is_admin() ) {
		return $display_key;
	}

	$screen = get_current_screen();
	if ( $screen->id != 'shop_order' ) {
		return $display_key;

	}

	if ( $display_key == 'seller_id' ) {
		return 'Vendor';
	}

	return $display_key;
}
add_filter( 'woocommerce_order_item_display_meta_key', 'change_vendor_id_label_for_order_page', 10, 2 );

function change_vendor_id_value_for_order_page( $display_key, $meta ) {

	if ( ! is_admin() ) {
		return $display_key;
	}

	$screen = get_current_screen();
	if ( $screen->id != 'shop_order' ) {
		return $display_key;

	}
	if ( $meta->key == 'seller_id' ) {
		//$vendor = new WP_User( $display_key );
		//return $vendor->display_name;
		return preg_replace('#<a.*?>(.*?)</a>#is', '\1', $display_key);
	}

	return $display_key;

}
add_filter( 'woocommerce_order_item_display_meta_value', 'change_vendor_id_value_for_order_page', 20, 2 );


function change_product_detail_style( $product_names, $package ) {

	foreach ( $package['contents'] as $item_id => $values ) {
		$product_names[ $item_id ] = $values['quantity'] . ' &times; ' . $values['data']->get_name() . '.';
	}

	return $product_names;
}
add_filter( 'woocommerce_shipping_package_details_array', 'change_product_detail_style', 10, 2 );

/**
 * Add classes to state field on checkout.
 */
function ja_add_classes_state( $fields ) {
	$fields['billing']['billing_state']['class'] = array( 'form-row-wide', 'address-field', 'update_totals_on_change' );

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'ja_add_classes_state' );


// Change WordPress login error message.
add_filter(
	'login_errors',
	function( $errors ) {
		return 'Incorrect Username or Password';
	}
);

function schedule_cron_event() {
	if ( ! wp_next_scheduled( 'ja_change_order_status' ) ) {
		wp_schedule_event( time(), 'daily', 'ja_change_order_status' );
	}
}
add_action( 'init', 'schedule_cron_event' );

function ja_change_order_status() {
	$date   = date( 'Y-m-d', strtotime( 'last month' ) );
	$args   = array(
		'status'        => 'wc-shipped',
		'date_modified' => "<{$date}",
		'limit'         => '-1',
	);
	$orders = wc_get_orders( $args );

	foreach ( $orders as $key => $order ) {
		$order->update_status( 'completed' );
	}
}
// add_action( 'ja_change_order_status', 'ja_change_order_status' );

// Remove product data tabs
add_filter( 'woocommerce_product_tabs', 'woo_remove_product_tabs', 98 );

function woo_remove_product_tabs( $tabs ) {

	unset( $tabs['shipping'] );
		return $tabs;
}

function change_woo_mpgs_order_status( $status, $order_id ) {

	$payment_method = get_post_meta( $order_id, '_payment_method', true );
	if ( 'woo_mpgs' == $payment_method ) {
		return 'on-hold';
	}

	return $status;

}
// add_filter( 'woocommerce_payment_complete_order_status', 'change_woo_mpgs_order_status', 99, 2 );


// Change Checkout Error message
function my_woocommerce_add_error( $error ) {
	if ( 'Please read and accept the terms and conditions to proceed with your order.' == $error ) {
		$error = '* Please select the box next to "Place order" to accept the website terms and conditions.';
	}
	return $error;
}
add_filter( 'woocommerce_add_error', 'my_woocommerce_add_error' );



function jadeal_add_woo_setting_page() {

	/**
	 * Settings class
	 *
	 * @since 1.0.0
	 */
	class WC_Settings_JADeals extends WC_Settings_Page {

		/**
		 * Setup settings class
		 *
		 * @since  1.0
		 */
		public function __construct() {

			$this->id    = 'jadeals';
			$this->label = __( 'JA Deals', 'my-textdomain' );

			add_filter( 'woocommerce_settings_tabs_array', array( $this, 'add_settings_page' ), 20 );
			add_action( 'woocommerce_settings_' . $this->id, array( $this, 'output' ) );
			add_action( 'woocommerce_settings_save_' . $this->id, array( $this, 'save' ) );
			add_action( 'woocommerce_sections_' . $this->id, array( $this, 'output_sections' ) );

		}

		/**
		 * Get settings array
		 *
		 * @since 1.0.0
		 * @param string $current_section Optional. Defaults to empty string.
		 * @return array Array of settings
		 */
		public function get_settings( $current_section = '' ) {

			$_vendors = dokan()->vendor->get_vendors( array( 'number' => -1 ) );
			$vendors  = array();
			foreach ( $_vendors as $vendor ) {

				$seller_info                           = dokan_get_store_info( $vendor->data->ID );
				$vendors[ $seller_info['store_name'] ] = $seller_info['store_name'];
			}
				/**
				 * Filter Plugin Section 1 Settings
				 *
				 * @since 1.0.0
				 * @param array $settings Array of the plugin settings
				 */
				$settings = array(

					array(
						'name' => __( 'Important Stuff', 'my-textdomain' ),
						'type' => 'title',
						'desc' => '',
						'id'   => 'jadeals_woo_options',
					),

					array(
						'id'       => 'ja_woo_emails_list',
						'name'     => __( 'PayPal Verified Emails', 'my-textdomain' ),
						'type'     => 'textarea',
						'desc_tip' => __( 'Add Client Emails, to `,`comma seperator to add more then one.', 'my-textdomain' ),
					),

					array(
						'id'      => 'ja_woo_gift_wrapper_vendors',
						'type'    => 'multiselect',
						'name'    => 'Gift Wrapping Vendors',
						'options' => $vendors,
						'class'   => 'wc-enhanced-select',
						'css'     => 'min-height: 350px;',
					),

					array(
						'type' => 'sectionend',
						'id'   => 'jadeals_woo_options',
					),

				);

				/**
				 * Filter MyPlugin Settings
				 *
				 * @since 1.0.0
				 * @param array $settings Array of the plugin settings
				 */
				return apply_filters( 'woocommerce_get_settings_' . $this->id, $settings, $current_section );

		}

		/**
		 * Output the settings
		 *
		 * @since 1.0
		 */
		public function output() {

			global $current_section;

			$settings = $this->get_settings( $current_section );
			WC_Admin_Settings::output_fields( $settings );
		}

		/**
		 * Save settings
		 *
		 * @since 1.0
		 */
		public function save() {

			global $current_section;

			$settings = $this->get_settings( $current_section );
			WC_Admin_Settings::save_fields( $settings );
		}

	}

	return new WC_Settings_JADeals();

}
add_filter( 'woocommerce_get_settings_pages', 'jadeal_add_woo_setting_page', 15 );


function change_paypal_order_status_on_base_of_email( $order_id, $from, $to ) {

	$order          = wc_get_order( $order_id );
	$payment_method = $order->get_payment_method();

	if ( 'paypal' === $payment_method && $to === 'processing' ) {

		$order->add_order_note( 'Jadeal function called' );

		if ( $order->get_meta( 'ja_status_changed' ) ) {
			return;
		}

		$email_list = WC_Admin_Settings::get_option( 'ja_woo_emails_list' );
		$email_list = array_map( 'trim', explode( ',', $email_list ) );
		// $email_list = explode( ',', $email_list );
		$customer_email = $order->get_billing_email();

		$order->update_meta_data( 'ja_status_changed', true );
		if ( in_array( $customer_email, $email_list ) ) {
			$order->add_order_note( 'Jadeal function called: Email found' );

			$order->update_status( 'payment-received', 'jadeal function' );
		}

		// $status = 'on-hold';

	}

	return $status;

}
// add_action( 'woocommerce_order_status_changed', 'change_paypal_order_status_on_base_of_email', 99, 3  );


function ja_remove_cart_item() {
	$cart_item_key = sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) );
	WC()->cart->remove_cart_item( $cart_item_key );

	$data     = apply_filters( 'woocommerce_add_to_cart_fragments', array() );
	$response = json_encode( $data );
	echo $response;
	wp_die();

}
add_action( 'wp_ajax_ja_remove_cart_item', 'ja_remove_cart_item' );
add_action( 'wp_ajax_nopriv_ja_remove_cart_item', 'ja_remove_cart_item' );


function add_licence_manager_information( $item_id, $item, $product ) {

	if ( $product !== null ) {

		$count = LicenseManagerForWooCommerce\Repositories\Resources\License::instance()->countBy(
			array(
				'product_id' => $item->get_variation_id(),
				'status'     => LicenseManagerForWooCommerce\Enums\LicenseStatus::ACTIVE,
			)
		);

		if ( $count > 0 ) {
					echo sprintf(
						'<p class="form-field"><label>%s</label><span class="description">%d %s</span></p>',
						__( 'Avaliable Key(s): ', 'license-manager-for-woocommerce' ),
						LicenseManagerForWooCommerce\Repositories\Resources\License::instance()->countBy(
							array(
								'product_id' => $item->get_variation_id(),
								'status'     => LicenseManagerForWooCommerce\Enums\LicenseStatus::ACTIVE,
							)
						),
						( '' )
					);
		}
	}

}
add_action( 'woocommerce_before_order_itemmeta', 'add_licence_manager_information', 10, 3 );



function ja_woocommerce_product_data_tabs( $tabs ) {

	global $post;
	$license = LicenseManagerForWooCommerce\Repositories\Resources\License::instance()->findAllBy( array( 'product_id' => $post->ID ) );

	if ( empty( $license ) ) {
			unset( $tabs['license_manager_tab'] );
	}

	return $tabs;

}
// add_filter( 'woocommerce_product_data_tabs', 'ja_woocommerce_product_data_tabs', 100 );



// add_action( 'woocommerce_product_after_variable_attributes', function(  $loop, $variation_data, $variation ){



// $license = LicenseManagerForWooCommerce\Repositories\Resources\License::instance()->findAllBy( array( 'product_id' => $variation->ID ) );

// if ( empty( $license ) ) {
// remove_filters_for_anonymous_class( 'woocommerce_product_after_variable_attributes', 'LicenseManagerForWooCommerce\Integrations\WooCommerce\ProductData', 'variableProductLicenseManagerFields', 10 );
// }


// var_dump(  $variation );
// }, 11, 3 );

// REMOVE DOKAN REGISTRATION
remove_action( 'woocommerce_register_form', 'dokan_seller_reg_form_fields' );
// add_action( 'init', 'remove_dokan_frontend_vendor_registration' );

// REMOVE CHECKOUT STATE DEFAULT SELECTION
//add_filter( 'default_checkout_billing_state', 'change_default_checkout_state' );
//add_filter( 'default_checkout_shipping_state', 'change_default_checkout_state' );

// UNRESTICT COUPON TO VENDORS
add_filter( 'dokan_ensure_vendor_coupon', '__return_false' );

function get_cart_content() {

			ob_start();
	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
		$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
		$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

		if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
			$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
			?>
					<tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?>">

						<td class="product-remove">

						</td>

						<td class="product-thumbnail">
				<?php
				$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );

				if ( ! $product_permalink ) {
					echo $thumbnail; // PHPCS: XSS ok.
				} else {
					printf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
				}
				?>
						</td>

						<td class="product-name" data-title="<?php esc_attr_e( 'Product', 'woocommerce' ); ?>">
						<?php
						if ( ! $product_permalink ) {
							echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key ) . '&nbsp;' );
						} else {
							echo wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) );
						}

						do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );

						// Meta data.
						echo wc_get_formatted_cart_item_data( $cart_item ); // PHPCS: XSS ok.

						// Backorder notification.
						if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
							echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
						}
						?>
						</td>

						<td class="product-price" data-title="<?php esc_attr_e( 'Price', 'woocommerce' ); ?>">
					<?php
						echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
					?>
						</td>

						<td class="product-quantity" data-title="<?php esc_attr_e( 'Quantity', 'woocommerce' ); ?>">
						<?php
						if ( $_product->is_sold_individually() ) {
							$product_quantity = sprintf( '1 <input type="hidden" name="cart[%s][qty]" value="1" />', $cart_item_key );
						} else {
							$product_quantity = woocommerce_quantity_input(
								array(
									'input_name'   => "cart[{$cart_item_key}][qty]",
									'input_value'  => $cart_item['quantity'],
									'max_value'    => $_product->get_max_purchase_quantity(),
									'min_value'    => '0',
									'product_name' => $_product->get_name(),
								),
								$_product,
								false
							);
						}

						echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // PHPCS: XSS ok.
						?>

						<?php
						echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							'woocommerce_cart_item_remove_link',
							sprintf(
								'<a href="%s" class="ja-remove-cart-item" aria-label="%s" data-product_id="%s" data-product_sku="%s" data-cart_item_key="%s">Delete</a>',
								esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
								esc_html__( 'Remove this item', 'woocommerce' ),
								esc_attr( $product_id ),
								esc_attr( $_product->get_sku() ),
								$cart_item_key
							),
							$cart_item_key
						);
						?>

						</td>

						<td class="product-subtotal" data-title="<?php esc_attr_e( 'Subtotal', 'woocommerce' ); ?>">
							<?php
							echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok.
							?>
						</td>
					</tr>
					<?php

		}
	}

			$output = ob_get_contents();
			ob_end_clean();
			return $output;
}

function hide_empty_category( $args ) {

	$args['hide_empty'] = true;
	return $args;
}
add_filter( 'dokan_category_widget', 'hide_empty_category' );

// /**
// * Hack to fix the vendors issue on the cart page.
// */
// function ja_product_seller_info( $item_data, $cart_item ) {

// if( ! wp_doing_ajax() ) {
// return $item_data;
// }
// $vendor = dokan_get_vendor_by_product( $cart_item['product_id'] );

// if ( ! $vendor ) {
// return $item_data;
// }

// $item_data[] = array(
// 'name'  => __( 'Vendor', 'dokan-lite' ),
// 'value' => $vendor->get_shop_name(),
// );

// return $item_data;
// }

// add_filter( 'woocommerce_get_item_data', 'ja_product_seller_info', 100, 2 );



// add_filter('woocommerce_checkout_cart_item_quantity', 'checkout_review_order_remove_link', 1000, 3);


function checkout_review_order_remove_link( $quantity_html, $cart_item, $cart_item_key ) {
	return $quantity_html . apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		'woocommerce_cart_item_remove_link',
		sprintf(
			'<a href="%s" class="ja-remove-cart-item" aria-label="%s" data-product_id="%s" data-product_sku="%s" data-cart_item_key="%s">Delete</a>',
			esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
			esc_html__( 'Remove this item', 'woocommerce' ),
			esc_attr( $cart_item['product_id'] ),
			esc_attr( $cart_item['data']->get_sku() ),
			$cart_item_key
		),
		$cart_item_key
	);

}

/**
 * Change clear selection text.
 */
add_filter(
	'woocommerce_reset_variations_link',
	function() {
		return '<a class="reset_variations" href="#">' . esc_html__( 'Clear Selection', 'woocommerce' ) . '</a>';
	}
);

/**
 * Change sales text.
 */
add_filter(
	'woocommerce_sale_flash',
	function() {
		return '<span class="onsale"><span class="sale-text"></span> Sale!</span>';
	}
);

// PRE-TICK THE TERMS AND CONDITIONS ON THE CHECKOUT PAGE
add_filter( 'woocommerce_terms_is_checked_default', '__return_true' );


function set_order_to_complete( $order_id ) {
	$order = wc_get_order( $order_id );

	$license_check = array();

	foreach ( $order->get_items() as $order_item ) {
		$product_id = $order_item->get_type() == 'line_item' ? $order_item->get_variation_id() : $order_item->get_product_id();

		$licensed = get_post_meta( $product_id, 'lmfwc_licensed_product', true );

		if ( ! $licensed ) {
			return;
		}

		$license_count = LicenseResourceRepository::instance()->countBy(
			array(
				'product_id' => $product_id,
				'status'     => LicenseStatus::ACTIVE,
			)
		);

		$license_check[] = $license_count >= $order_item->get_quantity();
	}

	if ( in_array( false, $license_check, true ) ) {
		return;
	}

	$order->update_status( 'completed' );
}
add_action( 'woocommerce_order_status_payment-verified', 'set_order_to_complete' );


/**
 * Change Order Status base on payment gateway.
 *
 * @param [type] $status
 * @param [type] $order_id
 * @return void
 */
function change_order_status( $status, $order_id, $order ) {

	$payment_method = get_post_meta( $order_id, '_payment_method', true );

	// if coupon and total price is 0.
	if( ! empty (  $order->get_used_coupons() ) && $order->get_total() == 0 ) {
		return 'verifying-payment';
	}

	if ( 'woo_mpgs' == $payment_method || 'wcfac' == $payment_method || 'mycryptocheckout' == $payment_method ) {
		return 'verifying-payment';
	}

	return $status;

}
add_filter( 'woocommerce_payment_complete_order_status', 'change_order_status', 999, 3 );



function remove_dokan_coupon_restriction() {


	remove_filter( 'woocommerce_coupon_is_valid', array( WeDevs_Dokan::init(), 'ensure_vendor_coupon' ), 10, 3 );

}
// add_action( 'wp_footer', 'remove_dokan_coupon_restriction' );

//Change number of related products output 
function woo_related_products_limit() {
  global $product;
	
	$args['posts_per_page'] = 8;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'jk_related_products_args', 20 );
  function jk_related_products_args( $args ) {
	$args['posts_per_page'] = 8;
	$args['columns'] = 4;
	return $args;
}

//To show count on users page in wordpress dashboard
add_filter( 'wp_is_large_user_count', '__return_false' );


//Change shipping items on backend order page
function change_order_shipping_items( $display_key, $meta ) {

	if ( ! is_admin() ) {
		return $display_key;
	}

	$screen = get_current_screen();
	if ( $screen->id != 'shop_order' ) {
		return $display_key;
	}

	if ( $meta->key == 'Items' ) {
		$items = preg_split('/,/', $display_key);
		$output = '';
		foreach ($items as $item) {
			preg_match("/(.+?) &times; (\d+)/u", $item, $matches);
			$product = $matches[1];
			$quantity = $matches[2];
			if(isset($product) && isset($quantity)) {
				$formatted = $quantity . ' &times; ' . $product .'<br><br>';
				$output .= $formatted;
			}
		}
		return $output;
	}

	return $display_key;

}
add_filter( 'woocommerce_order_item_display_meta_value', 'change_order_shipping_items', 10, 2 );

// Remove default/first shipping method
add_filter( 'woocommerce_shipping_chosen_method', '__return_false', 80);

// Fix shipping methods issue due to quantity update on checkout page
add_action('woocommerce_checkout_update_order_review', 'checkout_page_shipping_packages', 10, 1);
function checkout_page_shipping_packages( $post_data ) {
    $packages = WC()->cart->get_shipping_packages();
    foreach ($packages as $package_key => $package ) {
         WC()->session->set( 'shipping_for_package_' . $package_key, false );
    }
}

//Set shipment method if there is only one available method
function reset_default_shipping_method( $method, $available_methods ) {       
	if (sizeof($available_methods) == 1) {
		$method = key($available_methods);
		return $method;
	} 
}
add_filter('woocommerce_shipping_chosen_method', 'reset_default_shipping_method', 100, 2);


// Change order status to verifying payment
add_action('woocommerce_order_status_changed', 'paypal_check_for_payment', 10, 4);
function paypal_check_for_payment($order_id, $old_status, $new_status, $order) {
    if (!$order_id) return;
    
    if ($order->get_payment_method() === 'paypal') {
		
		if($new_status === 'processing' && $old_status === 'on-hold') {
			$order->update_status('verifying-payment');
		} elseif($new_status === 'on-hold' && $old_status === 'pending') {
			$order->update_status('verifying-payment');
		}
        
    }
}

// Change order status to "Chargeback" on PayPal chargeback
add_action('woocommerce_order_status_changed', 'paypal_check_for_chargeback', 10, 4);
function paypal_check_for_chargeback($order_id, $old_status, $new_status, $order) {
    if (!$order_id) return;
    
    if ($order->get_payment_method() === 'paypal') {
		if($new_status === 'on-hold' && $old_status === 'verifying-payment') {
			$order->update_status('chargeback');
		}
		if($new_status === 'on-hold' && $old_status === 'chargeback') {
			$order->update_status('chargeback');
		}
        
		
		
		//For a bit complex checking in case the above stop working. (needs testing)
		//add_action('valid-paypal-standard-ipn-request', 'handle_paypal_ipn_response');
    }
}

function handle_paypal_ipn_response($posted) {
    // Get the order ID from the IPN response
    $order_id = sanitize_text_field($posted['custom']);

    // Get the order object
    $order = wc_get_order($order_id);

    // Check if the IPN response indicates a chargeback - or check for $posted['payment_status] === 'reversed'
    if (isset($posted['reason_code']) && $posted['reason_code'] === 'CHARGEBACK') {
        // A chargeback has occurred
        $order->update_status('chargeback');
    }
    elseif (isset($posted['payment_status']) && $posted['payment_status'] === 'reversed') {
        // A reversal has occurred which can be because of chargeback or multiple other reasons
        $order->update_status('chargeback');
    }
	
}

// To change search placeholder on vendor homepage
function change_translate_text_strings($translated_text, $text, $domain) {
    if ($text === 'Enter product name' && $domain === 'dokan-lite') {
        return __('Search this store', 'dokan-lite');
    }
    return $translated_text;
}
add_filter('gettext', 'change_translate_text_strings', 10, 3);

//Add dokan native share button on vendor homepages
function add_dokan_native_share_button() {
    echo '<button id="native-share">Share <i class="fas fa-share-alt"></i></button>';
}
add_action('dokan_after_store_tabs', 'add_dokan_native_share_button');

//Add share button on product pages
add_action('woocommerce_single_product_summary', 'add_custom_button_before_price', 11);
function add_custom_button_before_price() {
    echo '<button id="native-share">Share <i class="fas fa-share-alt"></i></button><div class="share-box"><button id="share-btn">Share <i class="fas fa-share-alt"></i></button></div>';
}

function share_modal_code() {
    echo get_template_part('product-share');
}
add_action('wp_footer', 'share_modal_code');

//Product Category share button
function product_category_share_btn() {
    if (is_product_category() || is_product_tag()) {
        echo '<div class="archive-share"><button id="native-share">Share <i class="fas fa-share-alt"></i></button><div class="share-box"><button id="share-btn">Share <i class="fas fa-share-alt"></i></button></div></div>';
    }
}
add_action('woocommerce_archive_description', 'product_category_share_btn');

// Allows Fibosearch Pro Ajax Search to Work
add_filter( 'itsec_filter_apache_server_config_modification', function ( $modification ) {
    $modification = str_replace( 'RewriteRule ^wp\-content/plugins/.*\.(?:php[1-7]?|pht|phtml?|phps)\.?$ - [NC,F]', 'RewriteRule ^wp\-content/plugins/(?!ajax\-search\-for\-woocommerce\-premium/includes/Engines/TNTSearchMySQL/Endpoints/search\.php).*\.(?:php[1-7]?|pht|phtml?|phps)\.?$ - [NC,F]', $modification );
    return $modification;
}, PHP_INT_MAX - 5 );

// Add "Out of stock" next to the price on shop page for out-of-stock products
function custom_wc_shop_out_of_stock_message() {
    global $product;

    if (!$product->is_in_stock()) {
        echo '<span class="out-of-stock-label">OUT OF STOCK</span>';
    }
}

add_action('woocommerce_after_shop_loop_item', 'custom_wc_shop_out_of_stock_message', 10);

add_filter( 'woocommerce_product_review_list_args', 'reverse_woocommerce_reviews_order' );
function reverse_woocommerce_reviews_order( $args ) {
    $args['reverse_top_level'] = true; // Reverse the order of top-level comments
    // Optionally, to change the order of all comments, not just top-level ones, you can use:
    // $args['sort_order'] = 'desc'; // This will sort all comments in descending order by date
    return $args;
}

// show the captcha on the selection of payment method
add_action('woocommerce_review_order_after_payment', 'add_skip_payment_method_captcha', 10);
function add_skip_payment_method_captcha(){
	$chosen_payment_method = WC()->session->get('chosen_payment_method');
	$selected_payment_methods = get_option('rcfwc_selected_payment_methods', array());
	if(is_array($selected_payment_methods)) {
		// Check if the chosen payment method is in the selected payment methods array
		if ( in_array( $chosen_payment_method, $selected_payment_methods, true ) ) {
			$skip = 1;
		}
	}

		?>
		<div class="hidden skip-payment-methods">
			<?php foreach( $selected_payment_methods as $skip_method){?>
			<input type="hidden" name="skip_methods[]" value="<?php echo $skip_method;?>"/>
			<?php } ?>
</div>
<script type="text/javascript">
	jQuery( document ).ready(function() {
    jQuery( document.body ).on( 'update_checkout updated_checkout applied_coupon_in_checkout removed_coupon_in_checkout checkout_error', function() {
		var selected_payment_method = jQuery('input[name="payment_method"]:checked').val();
		var skip_payment_method = jQuery('input[name="skip_methods[]"]').map(function () {
    return this.value; // $(this).val()
}).get();
		
		if(jQuery.inArray(selected_payment_method, skip_payment_method) == -1){
			console.log('skiped payment method: ',skip_payment_method);
		console.log('Selected payment method: ',selected_payment_method);
			jQuery('.g-recaptcha').show();
			jQuery('#place_order').addClass('show_captcha');
			jQuery('#order_review').addClass('show_captcha');
		}else{
			jQuery('.g-recaptcha').hide();
			jQuery('#place_order').removeClass('show_captcha');
			jQuery('#order_review').removeClass('show_captcha');
		}
    });
});

</script>
<?php
}
// show the captcha above the order button
add_action('init','remove_recaptch_after_payment_and_add_before_place_order_button');
function remove_recaptch_after_payment_and_add_before_place_order_button(){
// 	remove_action('woocommerce_review_order_after_payment', 'rcfwc_field_checkout', 10);
// 	add_action('woocommerce_review_order_before_submit', 'rcfwc_field_checkout', 10);
}

// Fix the Product Category so thatit does not show all the product categories
function ja_categories_hide_script_in_footer() {
    ?>
    <script>
        jQuery(document).ready(function($) {
	$('.dokan-category-menu .cat-drop-stack ul .children').slideToggle('fast');
});
    </script>
    <?php
}
add_action('wp_footer', 'ja_categories_hide_script_in_footer');