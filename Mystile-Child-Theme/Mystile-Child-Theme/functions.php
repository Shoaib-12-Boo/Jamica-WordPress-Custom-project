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
	// Enqueue Slick Slider CSS
    wp_enqueue_style('slick-slider-css', get_stylesheet_directory_uri() . '/css/slick.css');
    wp_enqueue_style('slick-slider-theme-css', get_stylesheet_directory_uri() . '/css/slick-theme.css');
    // Enqueue Zoomer CSS
    wp_enqueue_style('zoomer-css', get_stylesheet_directory_uri(). '/css/zoomer.css');
    // Enqueue Slick Slider JS
    wp_enqueue_script('slick-slider-js', get_stylesheet_directory_uri() . '/js/slick.min.js', array('jquery'), null, true);
	wp_enqueue_script('zoomer-js', get_stylesheet_directory_uri() . '/js/zoomer.min.js', array('jquery'), null, true);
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
		$_product_title .= __( '<strong class="custom-blue-color"><i class="fa fa-clock-o" aria-hidden="true"></i>
' . $altmessage . '</strong>', 'woocommerce' );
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

// add_filter(
// 	'woocommerce_add_to_cart_fragments',
// 	function( $fragments ) {

// 		ob_start();
// 		woocommerce_mini_cart();
// 		$fragments['mini_cart']     = ob_get_clean();
// 		$fragments['cart_total']    = '<span class="woocommerce-Price-currencySymbol">'. get_woocommerce_currency_symbol() .'</span>' . number_format( WC()->cart->cart_contents_total );

// 		$fragments['cart_quantity'] = sprintf( _n( '%d item', '%d items', WC()->cart->get_cart_contents_count() ), WC()->cart->get_cart_contents_count() );

// 		ob_start();
// 		echo do_shortcode('[woocommerce_cart]');
// 		$fragments['cart_content'] = ob_get_clean();
// 		$fragments['cart_content'] = str_replace('/wp-admin/admin-ajax.php', '/cart/', $fragments['cart_content']);
			
// 		ob_start();
// 		woocommerce_order_review();
// 		$fragments['checkout_oder_review'] = ob_get_clean();
// 		return $fragments;

// 	},
// 	10000
// );

add_filter('woocommerce_add_to_cart_fragments', function( $fragments ) {
		ob_start();
		woocommerce_mini_cart();
		$fragments['mini_cart']     = ob_get_clean();
		
		// Get the cart total including taxes
		$subtotal_including_tax = WC()->cart->get_subtotal() + WC()->cart->get_cart_contents_tax() + WC()->cart->get_discount_tax();
		// Format the total based on WooCommerce settings (number of decimals, thousand separator, etc.)
		$formatted_total = wc_price($subtotal_including_tax);
		
		$fragments['cart_total']    = $formatted_total;
		$fragments['cart_quantity'] = sprintf( _n( '%d item', '%d items', WC()->cart->get_cart_contents_count() ), WC()->cart->get_cart_contents_count() );
			
		ob_start();
		woocommerce_order_review();
		$fragments['checkout_order_review'] = ob_get_clean();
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
	
	global $woocommerce_loop;
	
	if( $product->is_type('variable')){
      $percentages = array();
      // Get all variation prices
      $prices = $product->get_variation_prices();

      // Loop through variation prices
      foreach( $prices['price'] as $key => $price ){
          // Only on sale variations
          if( $prices['regular_price'][$key] !== $price ){
              // Calculate and set in the array the percentage for each variation on sale
              $percentages[] = round( 100 - ( floatval($prices['sale_price'][$key]) / floatval($prices['regular_price'][$key]) * 100 ) );
          }
      }
      // We keep the highest value
      if($percentages){
      $percentage = max($percentages) . '%';
	  }

    }

	$prefix = sprintf( '%s: ', __( 'From', 'wcvp_range' ) );

	$wcv_reg_min_price  = $product->get_variation_regular_price( 'min', true );
	$wcv_min_sale_price = $product->get_variation_sale_price( 'min', true );
	$wcv_max_price      = $product->get_variation_price( 'max', true );
	$wcv_min_price      = $product->get_variation_price( 'min', true );
$add_lbreak = '';
    if($product->is_on_sale()){
		$percent_off = $add_lbreak.'<span class="percentage-off"><span class="minus-off">-</span>'.$percentage.' <span class="text-off">off</span></span>';
	}
	else {
		$percent_off = '';
	}

	$wcv_price = ( $wcv_min_sale_price == $wcv_reg_min_price ) ?
		wc_price( $wcv_reg_min_price ) :
		'<del>' . wc_price( $wcv_reg_min_price ) . '</del>' . '<ins>' . wc_price( $wcv_min_sale_price ) . '</ins>';

	return ( $wcv_min_price == $wcv_max_price ) ?
		$wcv_price :
		sprintf( '%s%s', $prefix, $wcv_price ).$percent_off;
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
        // Determine whether to use the variation ID or product ID
        $variation_id = $item->get_variation_id();
        $product_id   = $item->get_product_id();

        $id_to_check = $variation_id ? $variation_id : $product_id;

        // Fetch the count of active licenses for the product
        $count = LicenseManagerForWooCommerce\Repositories\Resources\License::instance()->countBy(
            array(
                'product_id' => $id_to_check,
                'status'     => LicenseManagerForWooCommerce\Enums\LicenseStatus::ACTIVE,
            )
        );

        if ( $count > 0 ) {
            echo sprintf(
                '<p class="form-field"><label>%s</label><span class="description">%d %s</span></p>',
                __( 'Available Key(s): ', 'license-manager-for-woocommerce' ),
                $count,
                '' // No additional suffix needed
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

    if ( ! $order ) {
        return;
    }

    $license_check = array();

    foreach ( $order->get_items() as $order_item ) {
        $product_id = $order_item->get_product_id(); // Always get the product ID
        $variation_id = $order_item->get_variation_id();

        // Use variation ID if available; otherwise, use product ID
        $id_to_check = $variation_id ? $variation_id : $product_id;

        $licensed = get_post_meta( $id_to_check, 'lmfwc_licensed_product', true );

        if ( ! $licensed ) {
            return; // if the product isn't a licensed product
        }

        $license_count = LicenseResourceRepository::instance()->countBy(
            array(
                'product_id' => $id_to_check,
                'status'     => LicenseStatus::ACTIVE,
            )
        );

        $license_check[] = $license_count >= $order_item->get_quantity();
    }

    // Ensure all licensed products have enough licenses before completing the order
    if ( in_array( false, $license_check, true ) ) {
        return;
    }

    // Update the order status to completed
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
// function woo_related_products_limit() {
//   global $product;
	
// 	$args['posts_per_page'] = 28;
// 	return $args;
// }
add_filter( 'woocommerce_output_related_products_args', 'jk_related_products_args', 20 );
  function jk_related_products_args( $args ) {
	$args['posts_per_page'] = 40;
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
add_action('woocommerce_single_product_summary', 'add_custom_button_before_price', 30);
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

/*
     * Removing default "Coupon form" from the top of the checkout page
     */
    remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );

    /*
     * Hooking "Coupon form" after order total in checkout page with custom function
     */
    add_action( 'woocommerce_review_order_after_order_total', 'woocommerce_checkout_coupon_form_custom' );

    /*
     * Rendering html for "Coupon form" with custom function
     */
    function woocommerce_checkout_coupon_form_custom() {
        echo '<tr class="coupon-form"><td colspan="3">';
        wc_get_template(
            'checkout/form-coupon.php',
            array(
                'checkout' => WC()->checkout(),
            )
        );
        echo '</td></tr>';
    }

function display_cross_sells_in_checkout($posts_per_page = 4) {
    ?>
    <div id="cross-sell-products-section">
        <?php render_cross_sells($posts_per_page); ?>
    </div>
    <?php
}

function render_cross_sells($posts_per_page = 4) {
    if ( is_cart() || is_checkout() ) {
        $cross_sells = WC()->cart->get_cross_sells();
    } elseif ( is_product() ) {
        global $product;
        $cross_sells = $product->get_cross_sell_ids();
    } else {
        return; // No cross-sells to display on other pages
    }
    if ( ! empty( $cross_sells ) ) {
        $args = array(
            'post_type'      => 'product',
            'posts_per_page' => $posts_per_page,
            'post__in'       => $cross_sells,
			'meta_key' => 'total_sales',
			'orderby' => 'meta_value_num',
			'order' => 'DESC',
        );

        $cross_sell_query = new WP_Query( $args );

        if ( $cross_sell_query->have_posts() ) {
            ?>
            <div class="cross-sells">
                <h2 class="after-cart-heading"><?php esc_html_e( 'Frequently Bought Together', 'woocommerce' ); ?></h2>
				<?php if(!is_checkout() && !is_cart()) { ?>
                <ul class="products">
					<div class="related-slider product-slick-slider">
                    <?php while ( $cross_sell_query->have_posts() ) : $cross_sell_query->the_post(); ?>
                        <li class="product cross-sell-product-<?php echo get_the_ID(); ?>" data-product_id="<?php echo get_the_ID(); ?>">
                            <a href="<?php the_permalink(); ?>">
                                <?php woocommerce_show_product_loop_sale_flash(); ?>
                                <?php woocommerce_template_loop_product_thumbnail(); ?>
                                <h2 class="woocommerce-loop-product__title"><?php the_title(); ?></h2>
                                <?php woocommerce_template_loop_price(); ?>
                            </a>
							<p style="margin-bottom: 20px;">
								<?php woocommerce_template_loop_add_to_cart(); ?>
							</p>
                        </li>
                    <?php endwhile; ?>
					</div>
                </ul>
			<?php } else {?>
				<ul class="products">
                    <?php while ( $cross_sell_query->have_posts() ) : $cross_sell_query->the_post(); ?>
                        <li class="product cross-sell-product-<?php echo get_the_ID(); ?>" data-product_id="<?php echo get_the_ID(); ?>">
                            <a href="<?php the_permalink(); ?>">
                                <?php woocommerce_show_product_loop_sale_flash(); ?>
                                <?php woocommerce_template_loop_product_thumbnail(); ?>
                                <h2 class="woocommerce-loop-product__title"><?php the_title(); ?></h2>
                                <?php woocommerce_template_loop_price(); ?>
                            </a>
							<p style="margin-bottom: 20px;">
								<?php woocommerce_template_loop_add_to_cart(); ?>
							</p>
                        </li>
                    <?php endwhile; ?>
                </ul>
				<?php } ?>
				
            </div>
            <?php
        }

        wp_reset_postdata();
    } else {
        echo '<p></p>';
    }
}


function ajax_refresh_cross_sells() {
    // Ensure child theme styles are enqueued
    ob_start();
    render_cross_sells();
    $output = ob_get_clean();
    echo $output;

    wp_die();
}


add_action( 'wp_ajax_refresh_cross_sells', 'ajax_refresh_cross_sells' );
add_action( 'wp_ajax_nopriv_refresh_cross_sells', 'ajax_refresh_cross_sells' );


// Related Products
function ja_get_related_products_from_cart() {
    // Initialize an array to store category and tag IDs
    $category_ids = array();
    $tag_ids = array();

    // Loop through each cart item
    foreach (WC()->cart->get_cart() as $cart_item) {
        $product_id = $cart_item['product_id'];

        // Get categories for the current product
        $categories = wp_get_post_terms($product_id, 'product_cat');
        foreach ($categories as $category) {
            $category_ids[] = $category->term_id;
        }

        // Get tags for the current product
        $tags = wp_get_post_terms($product_id, 'product_tag');
        foreach ($tags as $tag) {
            $tag_ids[] = $tag->term_id;
        }
    }

    // Remove duplicates from the arrays
    $category_ids = array_unique($category_ids);
    $tag_ids = array_unique($tag_ids);

    // Build the query arguments
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => 12,
        'post_status'    => 'publish',
		'meta_key' => 'total_sales',
		'orderby' => 'meta_value_num',
		'order' => 'DESC',
        'tax_query'      => array(
            'relation' => 'OR',
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'term_id',
                'terms'    => $category_ids,
            ),
            array(
                'taxonomy' => 'product_tag',
                'field'    => 'term_id',
                'terms'    => $tag_ids,
            ),
        ),
        'post__not_in'   => array_column(WC()->cart->get_cart(), 'product_id'), // Exclude products already in the cart
    );

    // Execute the query
    $related_products = new WP_Query($args);

    // Output the products with matching classes and IDs
    if ($related_products->have_posts()) {
        echo '<div id="interested-products" class="cross-sells">';
        echo '<h2 class="related-products-heading">' . esc_html__('Related Products...', 'woocommerce') . '</h2>';
        echo '<ul class="products">';

        while ($related_products->have_posts()) : $related_products->the_post();
            echo '<li class="product cross-sell-product-' . get_the_ID() . '" data-product_id="' . get_the_ID() . '">';
            echo '<a href="' . get_the_permalink() . '">';
            woocommerce_show_product_loop_sale_flash();
            woocommerce_template_loop_product_thumbnail();
            echo '<h2 class="woocommerce-loop-product__title">' . get_the_title() . '</h2>';
            woocommerce_template_loop_price();
            echo '</a>';
            echo '<p style="margin-bottom: 20px;">';
            woocommerce_template_loop_add_to_cart();
            echo '</p>';
            echo '</li>';
        endwhile;

        echo '</ul>';
        echo '</div>';
    } else {
        echo '<p>No related products found.</p>';
    }

    // Reset post data
    wp_reset_postdata();
}

// Remove Tabs from single product
add_filter('woocommerce_product_tabs', 'zee_remove_few_product_tabs', 99);
function zee_remove_few_product_tabs($tabs) {
	$unneeded_tabs = ['description', 'tab-product-video', 'more_seller_product'];
	
	foreach($tabs as $key => $tab) {
		if(in_array($key, $unneeded_tabs)) {
		unset($tabs[$key]);
		}
	}
	return $tabs;
}

// Re-order the tabs
add_filter('woocommerce_product_tabs', 'zee_reorder_product_tabs', 98);
function zee_reorder_product_tabs($tabs) {
	$tabs['seller']['priority'] = isset($tabs['seller']['priority']) ? 3 : $tabs['seller']['priority'];
	$tabs['additional_information']['priority'] = isset($tabs['additional_information']['priority']) ? 2 : $tabs['seller']['priority'];
	$tabs['reviews']['priority'] = isset($tabs['reviews']['priority']) ? 1 : $tabs['seller']['priority'];
	$tabs['additional_information']['title'] = "More Info";
	return $tabs;
}

add_filter('woocommerce_product_additional_information_heading', 'zee_change_heading_more_info');
function zee_change_heading_more_info() {
	return 'Additional Information';
}

add_action('woocommerce_after_single_product_summary', 'zee_display_description_after_summary', 15);
function zee_display_description_after_summary() {
	global $product;
	$product_id = $product->get_id();
	
	// Printing Product Description
	$description = $product->get_description();
	if($description) {
		// Display Heading
		echo '<h2 class="custom-heading desciption-custom_heading">Product Description</h2>';
		// Display Content
		echo '<div class="product-description">';
		echo wpautop($description);
		echo '</div>';
	}
	
	if (class_exists('WooCommerce_Video_Product_Tab')) {
        // Instantiate the class or get the instance if it's a singleton
        $plugin_instance = new WooCommerce_Video_Product_Tab(); // Or use a singleton method if available
		echo '<div class="product-video_section">';
        $plugin_instance->video_product_tabs_panel_content();
		echo '</div>';		
    } else {
        echo '<p>Error: Video content could not be loaded.</p>';
    }
	
	display_cross_sells_in_checkout(26);
	// You may also like
	echo '<div class="upsell-products">';
	woocommerce_upsell_display(-1, 7);
	echo '</div>';

}

add_filter('woocommerce_product_tabs', 'zee_modify_vendor_info_tab');
function zee_modify_vendor_info_tab($tabs) {
	if (isset($tabs['seller'])) {
		$original_callback = $tabs['seller']['callback'];
		$tabs['seller']['callback'] = function() use ($original_callback) {
			global $product;
			// Original Content
			if(is_callable($original_callback)) {
				echo '<div class="seller-content-left">';
				call_user_func($original_callback, $product);
				echo '</div>';
			}
			// Custom Content
			echo '<div class="seller-content-right">';
			products_from_same_vendor($product);
			echo '</div>';
		};
	}
	return $tabs;
}

// Remove the default related products section
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

add_action('woocommerce_after_single_product_summary', 'zee_add_recently_reviewed', 25);
function zee_add_recently_reviewed(){
	global $product;
	$product_id = $product->get_id();
	// Display products from the same category
	display_same_category_products_slider( $product_id, 28 ); // Replace '28' with the number of products you want to show

	// Display products from the same tag
	display_same_tag_products_slider( $product_id, 28 ); // Replace '28' with the number of products you want to show

	// Display products from the same tag
	same_brand_products_slider( $product_id, $number_of_products = 28 );
	
	display_on_sale_products_slider(28);
	display_featured_products_slider(28);
	
	echo do_shortcode('[recently_viewed_products]');
}

add_action('wp_footer', 'zee_responsive_gallery_code');
function zee_responsive_gallery_code() {
	?>
	<script>
		jQuery(document).ready(function($) {
    function adjustHeightAndImageSize() {
        // Get the height and width of the .woocommerce-product-gallery__image
        var galleryHeight = $('.zoomer-container>img').outerHeight();
        var galleryWidth = $('.zoomer-container>img').outerWidth();

        // Set the height of the slick slider list to match the gallery height
        $('.woocommerce-product-gallery__wrapper .slick-slider .slick-list').css('height', galleryHeight + 'px');

        // Calculate the size for each image (1/4 of the gallery height and width, minus 10px)
        var imageSize = (Math.min(galleryHeight, galleryWidth) / 4.58 );
		$('.slick-slider, .product-thumbnails .slick-slide').css('width', imageSize + 'px' );
        // Apply the size to each image in the slick slider
        $('.woocommerce-product-gallery__wrapper .slick-slide img').each(function() {
            $(this).css({
                'width': imageSize + 'px',
                'height': imageSize + 'px'
            });
        });
    }

    // Run the function when the document is ready
   if ($(window).width() > 768) {
		adjustHeightAndImageSize();
    
    	// Adjust the heights and image sizes on window resize
    	$(window).resize(function() {
        adjustHeightAndImageSize();  // Call the function again on resize
    });
	}
    		
});
	</script>
<?php
}

add_filter( 'woocommerce_product_tabs', 'remove_reviews_tab_if_no_reviews', 999 );
function remove_reviews_tab_if_no_reviews( $tabs ) {
    global $product;

    // Check if the product has any reviews
    $reviews_count = $product->get_review_count();

    // If no reviews, remove the Reviews tab
    if ( $reviews_count == 0 ) {
        unset( $tabs['reviews'] );
    }

    return $tabs;
}

// Change the upsell products heading
add_filter('woocommerce_product_upsells_products_heading', 'custom_upsell_products_heading');
function custom_upsell_products_heading() {
    return 'Updrade Your Choice'; // Customize this text
}

// Change the reviews title on the single product page
add_filter('woocommerce_reviews_title', 'custom_reviews_title', 10, 2);
function custom_reviews_title($title, $count) {
    $custom_title = 'Item Reviews'; // Customize this text
    return $custom_title . ' (' . $count . ')';
}

// Remove related products from single product page
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

// Increase the number of product attribute terms shown in search dropdown, in the backend 
function filter_page_size() {
return 100;
}
add_filter('woocommerce_admin_terms_metabox_datalimit', 'filter_page_size');

// Increase the data table for Fibbo Searh
add_filter( 'dgwt/wcas/troubleshooting/analytics/record_limit', function () {
    return 500000;
} );

// Filter the message of gift plugin "No email in the box"
add_filter('ywgc_empty_recipient_note', 'change_no_email_message_gift_plugin');
function change_no_email_message_gift_plugin($text) {
	$text = "If empty, will be sent to your email address.";
	return $text;
}
add_action('add_to_cart_redirect', 'resolve_dupes_add_to_cart_redirect');
 
function resolve_dupes_add_to_cart_redirect($url = false) {
	
     if(!empty($url)) { 
		 return $url;
	 }
 	return get_bloginfo('wpurl').add_query_arg(array(), remove_query_arg('add-to-cart'));
 
}

// Changing license keys table heading
add_filter('lmfwc_license_keys_table_heading', function($text) {
    $default = __('Your gift card(s)', 'license-manager-for-woocommerce');

    if (!$text) {
       return $default;
    }

     return sanitize_text_field($text);
    }, 10, 1);

// Arrange orders by the orders ID
add_action( 'pre_get_posts', 'fix_woocommerce_admin_order_sorting' );
function fix_woocommerce_admin_order_sorting( $query ) {
	if ( is_admin() && isset( $query->query_vars['post_type'] ) && 'shop_order' === $query->query_vars['post_type'] ) {
		if ( ! isset( $_GET['orderby'] ) ) {
			$query->set( 'orderby', 'ID' ); // Use 'date' for post_date
			$query->set( 'order', 'DESC' );   // Newest first
		}
	}
}


// Adding "Order Status Rules" tab to WP Factory Menu
add_action( 'admin_menu', function() {
    // Check if WP Factory menu exists (added by other Alg/WPFactory plugins)
    $parent_slug = 'wpfactory';
    $submenu_slug = 'admin.php?page=wc-settings&tab=alg_wc_order_status_rules';
    $menu_title  = __( 'Order Status Rules', 'order-status-rules-for-woocommerce' );

    // Add submenu under WP Factory
    add_submenu_page(
        $parent_slug,
        __( 'Order Status Rules', 'order-status-rules-for-woocommerce' ),
        $menu_title,
        'manage_options',
        $submenu_slug
    );
});

/**
 * Merge product quantity when Buy Now is clicked. Fix to duplicated products in cart due to buy now button.
 */
add_action( 'woocommerce_add_to_cart', 'zw_merge_buy_now_quantity', 10, 6 );
function zw_merge_buy_now_quantity( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) {

//     if ( ! isset($_REQUEST['is_buy_now']) || $_REQUEST['is_buy_now'] != 1 ) {
//         return;
//     }

    // Loop through cart, find existing same product
    foreach ( WC()->cart->get_cart() as $key => $item ) {

        // Skip the current newly-added line
        if ( $key === $cart_item_key ) {
            continue;
        }

        // If same product or same variation
        if ( $item['product_id'] == $product_id && $item['variation_id'] == $variation_id ) {

            // Increase existing quantity
            WC()->cart->set_quantity( $key, $item['quantity'] + $quantity );

            // Remove the new duplicate line
            WC()->cart->remove_cart_item( $cart_item_key );
        }
    }
}

// add_action('admin_menu', function() {
//     add_menu_page(
//         'Export Perfect Brands',
//         'Export Perfect Brands',
//         'manage_options',
//         'export-pwb-brands',
//         'export_pwb_brands_page'
//     );
// });

// function export_pwb_brands_page() {

//     if (isset($_GET['export']) && $_GET['export'] === '1') {

//         header('Content-Type: text/csv; charset=utf-8');
//         header('Content-Disposition: attachment; filename="perfect-brands-export.csv"');
//         header('Pragma: no-cache');
//         header('Expires: 0');

//         $output = fopen('php://output', 'w');

//         // Add UTF-8 BOM for Excel to recognize UTF-8
//         fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

//         // CSV header
//         fputcsv($output, [
//             'term_id',
//             'term_taxonomy_id',
//             'name',
//             'slug',
//             'description',
//             'thumbnail_id',
//             'thumbnail_url'
//         ]);

//         // Get all Perfect Brands
//         $terms = get_terms([
//             'taxonomy'   => 'pwb-brand',
//             'hide_empty' => false,
//         ]);

//         if (!empty($terms) && !is_wp_error($terms)) {
//             foreach ($terms as $term) {

//                 $thumb_id = get_term_meta($term->term_id, 'pwb_brand_image', true);
//                 $thumb_url = $thumb_id ? wp_get_attachment_url($thumb_id) : '';

//                 // Make sure description does not break CSV (remove newlines)
//                 $description = str_replace(["\r","\n"], ['',' '], $term->description);

//                 fputcsv($output, [
//                     $term->term_id,
//                     $term->term_taxonomy_id,
//                     $term->name,
//                     $term->slug,
//                     $description,
//                     $thumb_id,
//                     $thumb_url
//                 ]);
//             }
//         }

//         fclose($output);
//         exit;
//     }

//     // Show Export Button
//     echo '<h1>Export Perfect Brands to CSV</h1>';
//     echo '<p><a href="' . admin_url('admin.php?page=export-pwb-brands&export=1') . '" class="button button-primary">Download CSV</a></p>';
// }
// add_action('admin_menu', function() {
//     add_menu_page(
//         'Import Brands CSV',
//         'Import Brands CSV',
//         'manage_options',
//         'import-brands-csv',
//         'import_brands_csv_page'
//     );
// });

// function import_brands_csv_page() {

//     echo '<h1>Import Brands from CSV</h1>';

//     // Check if form submitted
//     if (isset($_POST['import_csv']) && !empty($_FILES['brands_csv']['tmp_name'])) {

//         $file = $_FILES['brands_csv']['tmp_name'];

//         if (($handle = fopen($file, "r")) !== false) {

//             $row = 0;
//             $slug_mapping = []; // old slug -> new term_id

//             while (($data = fgetcsv($handle, 1000, ",")) !== false) {

//                 // Skip header row
//                 if ($row === 0) {
//                     $row++;
//                     continue;
//                 }

//                 $row++;

//                 list($old_term_id, $old_term_taxonomy_id, $name, $slug, $thumb_id, $thumb_url) = $data;

//                 // Skip empty slug or name
//                 if (empty($slug) || empty($name)) continue;

//                 // Check if term already exists
//                 $existing = term_exists($slug, 'product_brand');

//                 if ($existing) {
//                     $new_term_id = $existing['term_id'];
//                 } else {
//                     $new_term = wp_insert_term(
//                         $name,
//                         'product_brand',
//                         [
//                             'slug' => $slug
//                         ]
//                     );

//                     if (is_wp_error($new_term)) continue;

//                     $new_term_id = $new_term['term_id'];
//                 }

//                 // Set logo if available
//                 if (!empty($thumb_id)) {
//                     update_term_meta($new_term_id, 'thumbnail_id', $thumb_id);
//                 }

//                 // Save mapping
//                 $slug_mapping[$slug] = $new_term_id;
//             }

//             fclose($handle);

//             echo '<p>Import finished! Brands created: ' . count($slug_mapping) . '</p>';
//             echo '<pre>';
//             print_r($slug_mapping);
//             echo '</pre>';

//             // Save mapping in transient for later product assignment
//             set_transient('brand_slug_mapping', $slug_mapping, 12 * HOUR_IN_SECONDS);

//         } else {
//             echo '<p>Could not open CSV file.</p>';
//         }

//     } else {
//         // Show upload form
//         echo '<form method="post" enctype="multipart/form-data">';
//         echo '<input type="file" name="brands_csv" accept=".csv" required />';
//         echo '<input type="submit" name="import_csv" class="button button-primary" value="Import Brands" />';
//         echo '</form>';
//     }

// }



// add_action('admin_menu', function() {
//     add_menu_page(
//         'Assign Products to Brands',
//         'Assign Products to Brands',
//         'manage_options',
//         'assign-products-brands',
//         'assign_products_brands_page'
//     );
// });

// function assign_products_brands_page() {

//     // Get the mapping from transient
//     $slug_mapping = get_transient('brand_slug_mapping');

//     if (!$slug_mapping || empty($slug_mapping)) {
//         echo '<p>Brand mapping not found. Please import brands first.</p>';
//         return;
//     }

//     echo '<h1>Assign Products to WooCommerce Brands</h1>';

//     // Query all products
//     $args = [
//         'post_type'      => 'product',
//         'posts_per_page' => -1,
//         'post_status'    => 'publish',
//         'fields'         => 'ids', // only IDs for performance
//     ];

//     $products = get_posts($args);

//     $assigned_count = 0;

//     foreach ($products as $product_id) {

//         // Get old Perfect Brands assigned
//         $old_terms = wp_get_post_terms($product_id, 'pwb-brand', ['fields' => 'slugs']);

//         if (!empty($old_terms) && !is_wp_error($old_terms)) {

//             $new_term_ids = [];

//             foreach ($old_terms as $old_slug) {
//                 if (isset($slug_mapping[$old_slug])) {
//                     $new_term_ids[] = $slug_mapping[$old_slug];
//                 }
//             }

//             if (!empty($new_term_ids)) {
//                 // Assign new WooCommerce brands
//                 wp_set_object_terms($product_id, $new_term_ids, 'product_brand', true);
//                 $assigned_count++;
//             }
//         }
//     }

//     echo '<p>Products processed: ' . count($products) . '</p>';
//     echo '<p>Products assigned to new brands: ' . $assigned_count . '</p>';
// }
// 
add_action( 'woocommerce_single_product_summary', 'show_brand_logos_after_short_desc', 50 );
function show_brand_logos_after_short_desc() {

    if ( ! is_product() ) return;

    global $product;
    if ( ! $product instanceof WC_Product ) return;

    // Get WooCommerce brands
    $brands = wp_get_post_terms( $product->get_id(), 'product_brand', [
        'hide_empty' => false,
    ]);

    if ( empty( $brands ) || is_wp_error( $brands ) ) return;

    echo '<div class="product-brand-logos" style="margin-top:15px;">';
    echo '<div style="display:flex; gap:15px; flex-wrap:wrap; align-items:center;">';

    foreach ( $brands as $brand ) {

        $brand_id  = absint( $brand->term_id );
        $brand_url = get_term_link( $brand_id, 'product_brand' );
        if ( is_wp_error( $brand_url ) ) $brand_url = '';

        $thumb_id = absint( get_term_meta( $brand_id, 'thumbnail_id', true ) );

        echo '<div class="brand-logo-wrapper">';

        $brand_title = esc_attr( $brand->name );

        if ( $thumb_id ) {

            $img_html = wp_get_attachment_image(
                $thumb_id,
                'thumbnail',
                false,
                [
                    'class' => 'brand-logo-img',
                    'alt'   => $brand_title,
                ]
            );

            if ( $img_html ) {
                echo '<a href="' . esc_url( $brand_url ) . '" title="' . $brand_title . '" class="brand-logo-link">' 
                        . $img_html . 
                     '</a>';
            }

        } else {

            echo '<a href="' . esc_url( $brand_url ) . '" title="' . $brand_title . '" class="brand-logo-no-img" style="font-weight:600;">' 
                    . esc_html( $brand->name ) . 
                 '</a>';
        }

        echo '</div>'; // wrapper
    }

    echo '</div></div>';
}

add_action( 'woocommerce_checkout_order_processed', 'add_place_order_note_after_order', 10, 3 );
function add_place_order_note_after_order( $order_id, $posted_data, $order ) {

    // Ensure we have a valid order
    if ( ! $order instanceof WC_Order ) {
        $order = wc_get_order( $order_id );
    }
    if ( ! $order ) return;

    // Prevent duplicate notes
    if ( $order->get_meta( '_place_order_note_added' ) ) return;

    // Capture time when customer clicked Place Order
    $time = current_time( 'Y-m-d H:i:s' );

    // Add admin note
    $order->add_order_note( "Customer Placed Order at – $time", false );

    // Save meta so we don’t duplicate note
    $order->update_meta_data( '_place_order_note_added', 'yes' );
    $order->save();
}

add_action( 'woocommerce_single_product_summary', 'add_featured_product_badge_before_price', 10 );
function add_featured_product_badge_before_price() {
    global $product;

    if ( ! is_product() || ! $product ) {
        return;
    }

    if ( ! $product->is_featured() ) {
        return;
    }

    echo '
    <div class="featured-product-wrapper">
        <a href="https://jadeals.com/featured-products/" 
           class="featured-product-badge" 
           target="_blank">
            Featured Product
        </a>

        <span class="featured-info-icon js-featured-info">
            <i class="fa-solid fa-circle-info"></i>
            <span class="featured-tooltip">
                Top-rated deals, ready to ship.
            </span>
        </span>
    </div>';
}


/**
 * Force Full Width Layout on All Pages
 * (Except selected ones)
 */
add_filter( 'template_include', function ( $template ) {

    // Only affect PAGES
    if ( ! is_page() ) {
        return $template;
    }

    // Excluded pages
    if (
        is_front_page() || is_page( 170174 ) || is_page( 186330 )
    ) {
        return $template;
    }

    // force parent full-width template
    $fullwidth = get_parent_theme_file_path( 'template-fullwidth.php' );

    if ( file_exists( $fullwidth ) ) {
        return $fullwidth;
    }

    return $template;

}, 999 );