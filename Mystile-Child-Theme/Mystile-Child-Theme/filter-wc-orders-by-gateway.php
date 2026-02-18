<?php


class WC_Filter_Orders_By_Payment {


const VERSION = '1.0.0';

/** @var WC_Filter_Orders_By_Payment single instance of this plugin */
protected static $instance;

/**
 * Main plugin class constructor
 *
 * @since 1.0.0
 */
public function __construct() {


  if ( is_admin() ) {

    // add bulk order filter for exported / non-exported orders
    add_action( 'restrict_manage_posts', array( $this, 'filter_orders_by_payment_method') , 20 );
    add_filter( 'request',               array( $this, 'filter_orders_by_payment_method_query' ) );
  }
}


/** Plugin methods ***************************************/


/**
 * Add bulk filter for orders by payment method
 *
 * @since 1.0.0
 */
public function filter_orders_by_payment_method() {
  global $typenow;

  if ( 'shop_order' === $typenow ) {

    // get all payment methods, even inactive ones
    $gateways = WC()->payment_gateways->get_available_payment_gateways();

    ?>
    <select name="_shop_order_payment_method" id="dropdown_shop_order_payment_method">
      <option value="">
        <?php esc_html_e( 'All Payment Methods', 'wc-filter-orders-by-payment' ); ?>
      </option>

      <option value="cod"  <?php echo esc_attr( isset( $_GET['_shop_order_payment_method'] ) ? selected( 'cod', $_GET['_shop_order_payment_method'], false ) : '' ); ?> >Cash On Delivery</option>
      <?php foreach ( $gateways as $id => $gateway ) : ?>
      <option value="<?php echo esc_attr( $id ); ?>" <?php echo esc_attr( isset( $_GET['_shop_order_payment_method'] ) ? selected( $id, $_GET['_shop_order_payment_method'], false ) : '' ); ?>>
        <?php echo esc_html( $gateway->get_title() ); ?>
      </option>
      <?php endforeach; ?>
    </select>
    <?php
  }
}


/**
 * Process bulk filter order payment method
 *
 * @since 1.0.0
 *
 * @param array $vars query vars without filtering
 * @return array $vars query vars with (maybe) filtering
 */
public function filter_orders_by_payment_method_query( $vars ) {
  global $typenow;

  if ( 'shop_order' === $typenow && isset( $_GET['_shop_order_payment_method'] ) && ! empty( $_GET['_shop_order_payment_method'] ) ) {

    $vars['meta_key']   = '_payment_method';
    $vars['meta_value'] = wc_clean( $_GET['_shop_order_payment_method'] );
  }

  return $vars;
}


/** Helper methods ***************************************/


/**
 * Main WC_Filter_Orders_By_Payment Instance, ensures only one instance is/can be loaded
 *
 * @since 1.0.0
 * @see wc_filter_orders_by_payment()
 * @return WC_Filter_Orders_By_Payment
 */
public static function instance() {

  if ( is_null( self::$instance ) ) {
    self::$instance = new self();
  }

  return self::$instance;
}


}


/**
* Returns the One True Instance of WC_Filter_Orders_By_Payment
*
* @since 1.0.0
* @return WC_Filter_Orders_By_Payment
*/
function wc_filter_orders_by_payment() {
  return WC_Filter_Orders_By_Payment::instance();
}

wc_filter_orders_by_payment();