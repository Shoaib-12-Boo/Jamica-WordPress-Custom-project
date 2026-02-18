<?php
/**
 * Header Template
 *
 * Here we setup all logic and XHTML that is required for the header section of all screens.
 *
 * @package WooFramework
 * @subpackage Template
 */
global $woo_options, $woocommerce;
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="<?php if ( $woo_options['woo_boxed_layout'] == 'true' ) echo 'boxed'; ?> <?php if (!class_exists('woocommerce')) echo 'woocommerce-deactivated'; ?>">
<head>



<meta charset="<?php bloginfo( 'charset' ); ?>" />

<title><?php woo_title(''); ?></title>
<?php woo_meta(); ?>
<link rel="stylesheet" type="text/css" href="<?php bloginfo( 'stylesheet_url' ); ?>" media="screen" />
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
<?php
	wp_head();
	woo_head();
?>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-56316212-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-56316212-1');
</script>

	

</head>

<body <?php body_class(); ?>>
<?php woo_top(); ?>
<div class="menu-overlay"></div>
<div id="wrapper">



	<div id="top">
		<nav class="col-full" role="navigation">

      <?php if ( is_active_sidebar( 'jadeal_top_menu' ) ) : ?>
          <?php dynamic_sidebar( 'jadeal_top_menu' ); ?>
      <?php endif; ?>

			<?php if ( function_exists( 'has_nav_menu' ) && has_nav_menu( 'top-menu' ) ) { ?>
			<?php wp_nav_menu( array( 'depth' => 6, 'sort_column' => 'menu_order', 'container' => 'ul', 'menu_id' => 'top-nav', 'menu_class' => 'nav fl', 'theme_location' => 'top-menu' ) ); ?>
			<?php } ?>



			<?php
				if ( class_exists( 'woocommerce' ) ) {
					// echo '<ul class="nav wc-nav">';

          //   echo '<li><a href="'. get_home_url() .'/wishlist">Wishlists</a></li>';
          //   echo '<li><a href="'. get_permalink( get_option('woocommerce_myaccount_page_id') ) .'/wishlist">My Acount</a></li>';
					// // echo get_search_form();
					// echo '</ul>';

          wp_nav_menu( array( 'theme_location' => 'top_right_menu', 'menu_class' => 'nav wc-nav' ) );

          // woocommerce_cart_link();
          // echo '<li class="checkout"><a href="'.esc_url($woocommerce->cart->get_checkout_url()).'">'.__('Checkout','woothemes').'</a></li>';

				}
			?>
		</nav>
	</div><!-- /#top -->



    <?php woo_header_before(); ?>

	<header id="header" class="col-full">



	    <hgroup>

	    	 <?php
			    $logo = esc_url( get_template_directory_uri() . '/images/logo.png' );
				if ( isset( $woo_options['woo_logo'] ) && $woo_options['woo_logo'] != '' ) { $logo = $woo_options['woo_logo']; }
				if ( isset( $woo_options['woo_logo'] ) && $woo_options['woo_logo'] != '' && is_ssl() ) { $logo = preg_replace("/^http:/", "https:", $woo_options['woo_logo']); }
			?>
			<?php if ( ! isset( $woo_options['woo_texttitle'] ) || $woo_options['woo_texttitle'] != 'true' ) { ?>
			    <a id="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php esc_attr( get_bloginfo( 'description' ) ); ?>">
			    	<img src="<?php echo $logo; ?>" alt="<?php esc_attr( get_bloginfo( 'name' ) ); ?>" />
			    </a>
		    <?php } ?>

			<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
			<h2 class="site-description"><?php bloginfo( 'description' ); ?></h2>
			<h3 class="nav-toggle-2"><a href="#navigation"><span class="line"></span></a><div class="mobile-fox">
			   <?php 
					// Ensure the function is available and WooCommerce Currency Switcher is active.
					if (function_exists('do_shortcode') && !is_checkout()) {
						echo do_shortcode('[woocs]');
		// 				echo do_shortcode( '[yith_currency_shortcode slug="list-select"]');
					}
			   ?>
			</div>
			</h3>

		</hgroup>

        <?php woo_nav_before(); ?>

      <?php echo '<div class="custom-search-form"> ';
       //get_search_form() ;
       echo do_shortcode('[fibosearch]');
       ?>
		<div class="desktop-fox">
	   <?php 
			// Ensure the function is available and WooCommerce Currency Switcher is active.
			if (function_exists('do_shortcode') && !is_checkout()) {
    			echo do_shortcode('[woocs]');
			}

	   ?>
		</div>
      <?php
      global $woocommerce;
        ?>
        <span class="cart bnd-checkout-total">
        <a href="<?php echo $woocommerce->cart->get_cart_url(); ?>" title="<?php _e('View your shopping cart', 'woothemes'); ?>" class="cart-parent">
        <div>
        <?php
        echo '<span class="contents">' . sprintf(_n('%d item', '%d items', $woocommerce->cart->get_cart_contents_count(), 'woothemes'), $woocommerce->cart->get_cart_contents_count()) . '</span>';
//         echo $woocommerce->cart->get_cart_total();
		$currency_symbol = get_woocommerce_currency_symbol();
        $cart_contents_total = WC()->cart->cart_contents_total;
        $tax_total = WC()->cart->get_taxes_total();
        $subtotal_including_tax = $cart_contents_total + $tax_total;
		echo '<br><span class="minitotal"> ' .  $currency_symbol .number_format($subtotal_including_tax, 0) . '</span>';
        ?>
      </div>
        </a>
      </span>
      <?php echo ' </div>'; ?>


		<nav id="navigation" class="col-full" role="navigation">

			<?php
			if ( function_exists( 'has_nav_menu' ) && has_nav_menu( 'primary-menu' ) ) {
				wp_nav_menu( array( 'depth' => 6, 'sort_column' => 'menu_order', 'container' => 'ul', 'menu_id' => 'main-nav', 'menu_class' => 'nav fr', 'theme_location' => 'primary-menu' ) );
			} else {
			?>
	        <ul id="main-nav" class="nav fl">
				<?php if ( is_page() ) $highlight = 'page_item'; else $highlight = 'page_item current_page_item'; ?>
				<li class="<?php echo $highlight; ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php _e( 'Home', 'woothemes' ); ?></a></li>
				<?php wp_list_pages( 'sort_column=menu_order&depth=6&title_li=&exclude=' ); ?>
			</ul><!-- /#nav -->
	        <?php } ?>

		</nav><!-- /#navigation -->
		<div class="mobile-nav-section">
			<ul class="mobile-menu-tabs">
				<li class="active" data-toggle="categries">Categories</li>
				<li data-toggle="main-mobile">Menu</li>
			</ul>
			<div class="mobile-nav-inner">
				<nav id="categries" class="col-full" role="navigation">

				<?php

                $args = array(
                  'taxonomy' => 'product_cat',
                  'hide_empty' => false,
                  'parent'   => 0
              );
          $product_cat = get_terms( $args );

          foreach ($product_cat as $parent_product_cat)
          {

          echo '
              <ul class="nav fr parent">
                <li><a href="'.get_term_link($parent_product_cat->term_id).'">'.$parent_product_cat->name.'</a>

                  ';
          $child_args = array(
                      'taxonomy' => 'product_cat',
                      'hide_empty' => false,
                      'parent'   => $parent_product_cat->term_id
                  );
          $child_product_cats = get_terms( $child_args );

          if ( $child_product_cats ) {
            echo '<ul>';
          }
          foreach ($child_product_cats as $child_product_cat)
          {
            echo '<li><a href="'.get_term_link($child_product_cat->term_id).'">'.$child_product_cat->name.'</a>';

            $child_args_ = array(
              'taxonomy' => 'product_cat',
              'hide_empty' => false,
              'parent'   => $child_product_cat->term_id
            );
            $child_product_cats_2 = get_terms( $child_args_ );
            if ( $child_product_cats_2 ) {
              echo '<ul class="fucl">';
            }

            foreach ($child_product_cats_2 as $child_product_cat_2)
            {
              echo '<li><a href="'.get_term_link($child_product_cat_2->term_id).'">'.$child_product_cat_2->name.'</a>';

              $child_args_1 = array(
                'taxonomy' => 'product_cat',
                'hide_empty' => false,
                'parent'   => $child_product_cat_2->term_id
              );
              $child_product_cats_3 = get_terms( $child_args_1 );
              if ( $child_product_cats_3 ) {
                echo '<ul class="fucl">';
              }

              foreach ($child_product_cats_3 as $child_product_cat_3)
              {
                echo '<li><a href="'.get_term_link($child_product_cat_3->term_id).'">'.$child_product_cat_3->name.'</a></li>';
              }
              if ( $child_product_cats_3 ) {
                echo '</ul>
                <span class="down-arrow"><i class="fa fa-chevron-right"></i></span>';
              }
              echo '</li>';


            }
            if ( $child_product_cats_2 ) {
              echo '</ul>
              <span class="down-arrow"><i class="fa fa-chevron-right"></i></span>';
            }
            echo '</li>';
          }

          if ( $child_product_cats ) {
            echo '</ul>
            <span class="down-arrow"><i class="fa fa-chevron-right"></i></span>';
          }
          echo '
              </li>
            </ul>';
          }
				if ( function_exists( 'has_nav_menu' ) && has_nav_menu( 'primary-menu' ) ) {
					// wp_nav_menu( array( 'depth' => 6, 'sort_column' => 'menu_order', 'container' => 'ul', 'menu_id' => 'main-nav', 'menu_class' => 'nav fr', 'theme_location' => 'primary-menu' ) );
				}
				?>


				</nav><!-- /#navigation -->
				<nav id="main-mobile" class="col-full" role="navigation">


				<?php

        $orderby = 'name';
        $order = 'asc';
        $hide_empty = false ;
        $cat_args = array(
          'orderby'    => $orderby,
          'order'      => $order,
          'hide_empty' => $hide_empty,
        );

        $product_categories = get_terms( 'product_cat', $cat_args );

				if ( function_exists( 'has_nav_menu' ) && has_nav_menu( 'mobile_toggle_menu' ) ) {
					wp_nav_menu( array( 'depth' => 6, 'sort_column' => 'menu_order', 'container' => 'ul', 'menu_id' => 'main-nav', 'menu_class' => 'nav fr', 'theme_location' => 'mobile_toggle_menu' ) );
				}
				?>

				</nav><!-- /#navigation -->


			</div>
		</div>

    <div class="cart-side-panel-2">
      <div class="widget-heading">
        <h3 class="widget-title">Shopping cart</h3>
        <a href="#/" class="close-side-widget">close</a>
      </div>
      <div class="widget_shopping_cart ">
        <?php  woocommerce_mini_cart() ?>
      </div>
    </div>
    <?php woo_nav_after(); ?>


	</header><!-- /#header -->
  <div class="header_placeholder" style=''></div>
	<?php woo_content_before(); ?>