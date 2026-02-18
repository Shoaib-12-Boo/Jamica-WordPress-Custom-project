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
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' ); ?>
<div class="widget_shopping_cart_content-2">
	<div class="jadeals-skroll">
		<div class="jadeals-scroll-content">
			<?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>

				<ul class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr( $args['list_class'] ); ?>">
					<?php
					do_action( 'woocommerce_before_mini_cart_contents' );

				global $woocommerce;
				$items = $woocommerce->cart->get_cart();

				foreach($items as $item => $values) {
					$_product =  wc_get_product( $values['data']->get_id());

					 ?>
					<!-- $_product =  wc_get_product( $values['data']->get_id());
					echo "<b>".$_product->get_title().'</b>  <br> Quantity: '.$values['quantity'].'<br>';
					$price = get_post_meta($values['product_id'] , '_price', true);
					echo "  Price: ".$price."<br>"; -->
					<!-- remove_from_cart_button -->
					<li class="woocommerce-mini-cart-item mini_cart_item">
						<a href="<?php echo  WC()->cart->get_remove_url( $item ) ?>" class="remove" aria-label="Remove this item" data-product_id="<?php echo $values['data']->get_id() ?>" data-cart_item_key="<?php echo $item ?>" data-product_sku=""> × </a>																	<a href="<?php echo get_permalink($values['data']->get_id()) ?>" class="cart-item-image">
							<!-- <img width="430" height="491" src="<?php // echo get_the_post_thumbnail_url( $values['data']->get_id() ) ?>" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail wp-post-image" alt=""> -->
							<?php echo $values['data']->get_image() ?>
						</a>

							<div class="cart-info">
								<a href="<?php echo get_permalink($values['data']->get_id()) ?>"><span class="product-title"><?php echo $_product->get_title(); ?></span></a>
								
								<span class="quantity"><div class="quantity-nav"><div class="quantity-button quantity-down"><i class="fa fa-minus" aria-hidden="true"></i></div></div><input data-product-id="<?php echo $_product->get_id() ?>" type="number" value="<?php echo $values['quantity'] ?>" min="1" step="1" data-cart_item_key="<?php echo $item ?>"  ><div class="quantity-nav"><div class="quantity-button quantity-up"><i class="fa fa-plus" aria-hidden="true"></i></div></div> <span style="margin: 0px 5px;">×</span>
<!-- 									<span class="woocommerce-Price-amount amount">
										<span class="woocommerce-Price-currencySymbol"></span><?php //echo number_format( get_post_meta($values['product_id'] , '_price', true) ) ?> <?php echo WC()->cart->get_product_subtotal( $values['data'], $values['quantity'] ) ?>
									</span> -->
								<span class="woocommerce-Price-amount amount">
									<span class="woocommerce-Price-currencySymbol"></span>
									<?php 
									$price_including_tax = wc_get_price_including_tax($_product);
									$subtotal_including_tax = $price_including_tax * $values['quantity'];
									echo wc_price($subtotal_including_tax);
									?>
									</span>
								</span>
								<?php

							  $seller_info = dokan_get_store_info( get_post_field( 'post_author', $values['product_id']) );
								$author = get_user_by( 'id', $_product->post->post_author );
								 printf( '<a class="mini-cart-vendor" href="%s"><strong>Vendor: </strong> %s</a>', dokan_get_store_url( $author->ID ), $seller_info['store_name'] );
								 ?>
							</div>
						</li>

				<?php }
					do_action( 'woocommerce_mini_cart_contents' );
					?>
				</ul>
		</div>
	</div>
				<!-- <p class="woocommerce-mini-cart__total total">
					<?php
					/**
					 * Hook: woocommerce_widget_shopping_cart_total.
					 *
					 * @hooked woocommerce_widget_shopping_cart_subtotal - 10
					 */
					//do_action( 'woocommerce_widget_shopping_cart_total' );
					?>
				</p> -->

				<?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

				<!-- <p class="woocommerce-mini-cart__buttons buttons">
					<?php //do_action( 'woocommerce_widget_shopping_cart_buttons' ); ?>
				</p> -->
				<div class="shopping-cart-widget-footer">
<!-- 					<p class="woocommerce-mini-cart__total total"><strong>Subtotal:</strong> <span class="woocommerce-Price-amount amount"><span class="woocommerce-Price-currencySymbol"><?php /* echo get_woocommerce_currency_symbol(); ?></span><?php echo number_format( WC()->cart->cart_contents_total ) */?></span></p> -->
					<p class="woocommerce-mini-cart__total total">
    <strong>Subtotal:</strong> 
    <span class="woocommerce-Price-amount amount">
        
        <?php 
        $cart_contents_total = WC()->cart->cart_contents_total;
        $tax_total = WC()->cart->get_taxes_total();
        $subtotal_including_tax = $cart_contents_total + $tax_total;
        echo '<span class="minitotal">$' . number_format($subtotal_including_tax, 0) . '</span>';
        ?>
    </span>
</p>


					<p class="woocommerce-mini-cart__buttons buttons"><a href="<?php echo WC()->cart->get_cart_url() ?>" class="button btn-cart wc-forward">View cart</a><a href="<?php echo WC()->cart->get_checkout_url() ?>" class="button checkout wc-forward">Checkout</a></p>
				</div>

				<?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>

			<?php else : ?>

				<p class="woocommerce-mini-cart__empty-message empty"><?php esc_html_e( 'No products in the cart.', 'woocommerce' ); ?></p>
				<p class="return-to-shop">
					<a class="button wc-backward" href="<?php echo get_home_url() ?>">Return To Shop</a>
				</p>
			<?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>