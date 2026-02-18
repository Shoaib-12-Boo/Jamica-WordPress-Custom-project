<?php
/**
 * Mini-cart
 *
 * Contains the markup for the mini-cart, used by the cart widget.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/mini-cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.0.0
 */
defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' );
?>

<div class="widget_shopping_cart_content-2">
  <div class="jadeals-skroll">
    <div class="jadeals-scroll-content">
      <div id="custom-mini-cart-fragment">
        <?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>
          <ul class="woocommerce-mini-cart cart_list product_list_widget">
            <?php
            do_action( 'woocommerce_before_mini_cart_contents' );

            foreach ( WC()->cart->get_cart() as $item_key => $cart_item ) :
              $_product = $cart_item['data'];
              $product_id = $cart_item['product_id'];
              $quantity = $cart_item['quantity'];
			  
              if ( ! $_product || ! $_product->exists() ) {
                continue;
              }
            ?>
              <li class="woocommerce-mini-cart-item mini_cart_item">
                <a href="<?php echo esc_url( wc_get_cart_remove_url( $item_key ) ); ?>" class="remove" aria-label="Remove this item" data-product_id="<?php echo esc_attr( $product_id ); ?>" data-cart_item_key="<?php echo esc_attr( $item_key ); ?>">×</a>

                <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>" class="cart-item-image">
                  <?php echo $_product->get_image(); ?>
                </a>

                <div class="cart-info">
                  <a href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><span class="product-title"><?php echo $_product->get_title(); ?></span></a>

                  <span class="quantity">
                    <div class="quantity-nav">
					  <?php 
					 	if($quantity > 1) {
						   echo '<div class="quantity-button quantity-down"><i class="fa fa-minus" aria-hidden="true"></i></div>';
						} else {
						   echo '<div class="quantity-button quantity-down"><i class="fa fa-trash" aria-hidden="true"></i></div>';
						}
						?>
                    </div>
                    <input type="number" value="<?php echo esc_attr( $quantity ); ?>" step="1" class="jadeal-cart-product-quantity" data-cart_item_key="<?php echo esc_attr( $item_key ); ?>">
                    <div class="quantity-nav">
                      <div class="quantity-button quantity-up"><i class="fa fa-plus" aria-hidden="true"></i></div>
                    </div>
                    <span style="margin: 0px 5px;">×</span>
                    <span class="woocommerce-Price-amount amount">
                      <?php
                      if ( $_product->is_type( 'gift-card' ) ) {
                        $line_total_incl_tax = $cart_item['line_subtotal'] + $cart_item['line_subtotal_tax'];
                        echo wc_price( $line_total_incl_tax );
                      } else {
                        $unit_price_incl_tax = wc_get_price_including_tax( $_product, [ 'qty' => 1 ] );
                        echo wc_price( $unit_price_incl_tax * $quantity );
                      }
                      ?>
                    </span>
                  </span>
				  <?php
// 					if( isset( $cart_item['gtw_gift_wrapper'] )) {
// 						$gift_wrapper = $cart_item['gtw_gift_wrapper'];
// 						$rule = gtw_get_product_rule_by_id( $product_id, $gift_wrapper['rule_id'] );

// 						if ( ! empty( $rule['name'] ) ) {
// 							echo '<div class="gift-wrap-note">';
// 							echo '<p>' . esc_html( $rule['name'] ) . ' added.</p>';
// 							echo '</div>';
// 						}
// 				  	}
// 				  	
					if ( isset( $cart_item['gtw_gift_wrapper'] ) ) {
						$gift_wrapper = $cart_item['gtw_gift_wrapper'];
						$rule_id = isset( $gift_wrapper['rule_id'] ) ? intval( $gift_wrapper['rule_id'] ) : 0;

						$wrapper_name = get_the_title( $rule_id );

						echo '<div class="gift-wrap-note">';
						echo '<p>' . esc_html( $wrapper_name ?: 'Gift Wrap' ) . ' added.</p>';
						echo '</div>';
					}

                  $seller_info = dokan_get_store_info( get_post_field( 'post_author', $product_id ) );
                  $author = get_user_by( 'id', $_product->post->post_author );
                  printf( '<a class="mini-cart-vendor" href="%s"><strong>Vendor: </strong> %s</a>', dokan_get_store_url( $author->ID ), esc_html( $seller_info['store_name'] ) );
                  ?>
                </div>
              </li>
            <?php endforeach; ?>

            <?php do_action( 'woocommerce_mini_cart_contents' ); ?>
          </ul>

          <div class="shopping-cart-widget-footer">
            <p class="woocommerce-mini-cart__total total">
              <strong>Subtotal:</strong>
              <span class="woocommerce-Price-amount amount">
                <?php
                $subtotal = 0;
                foreach ( WC()->cart->get_cart() as $cart_item ) {
                  $_product = $cart_item['data'];
                  $qty = $cart_item['quantity'];

                  if ( $_product->is_type( 'gift-card' ) ) {
                    $line_total_incl_tax = $cart_item['line_subtotal'] + $cart_item['line_subtotal_tax'];
                  } else {
                    $unit_price_incl_tax = wc_get_price_including_tax( $_product, [ 'qty' => 1 ] );
                    $line_total_incl_tax = $unit_price_incl_tax * $qty;
                  }

                  $subtotal += $line_total_incl_tax;
                }
                echo wc_price( $subtotal );
                ?>
              </span>
            </p>

            <p class="woocommerce-mini-cart__buttons buttons">
              <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="button btn-cart wc-forward">View cart</a>
			  <a class="button btn-cart wc-update-mini-cart" style="display: none;">Update cart</a>
              <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="button checkout wc-forward">Checkout</a>
            </p>
          </div>
        <?php else : ?>
          <p class="woocommerce-mini-cart__empty-message empty"><?php esc_html_e( 'No products in the cart.', 'woocommerce' ); ?></p>
          <p class="return-to-shop">
            <a class="button wc-backward" href="<?php echo esc_url( get_home_url() ); ?>">Return To Shop</a>
          </p>
        <?php endif; ?>
      </div><!-- #custom-mini-cart-fragment -->
    </div>
  </div>
</div>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>