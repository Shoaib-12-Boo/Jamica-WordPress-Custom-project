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
<link rel="preload" href="https://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/JA-Deals-AC-Main-Banner.webp" as="image" fetchpriority="high" />
<title><?php echo wp_get_document_title(); ?></title>
<?php woo_meta(); ?>
<link rel="stylesheet" type="text/css" href="<?php bloginfo( 'stylesheet_url' ); ?>" media="screen" />
<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />	
<?php
	wp_head();
	woo_head();
?>
</head>
	
<body <?php body_class(); ?>>
<?php woo_top(); ?>
<div class="super-wrapper">
		<div id="wrapper">	
			<div id="top">
				<nav class="col-full" role="navigation">

				    <?php if ( is_active_sidebar( 'jadeal_top_menu' ) ) : ?>
					  <?php dynamic_sidebar( 'jadeal_top_menu' ); ?>
				    <?php endif; ?>			
					<div class="custom-slider top-banner">
						  <div class="slider-wrapper">
						<img src="https://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/Welcome-to-Jamaicas-1-Online-Store-top-banner.webp" class="slide-img" alt="" fetchpriority="high" />
							<a class="slide" href="">
							  <img src="https://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/Welcome-to-Jamaicas-1-Online-Store-top-banner.webp" 
								   alt="" 
								   class="slide-img">
							</a>
							<a class="slide" href="https://wordpress-520239-5538362.cloudwaysapps.com/product-category/gift-cards/">
							  <img src="http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/JAD-Buy-Gift-Cards-top-banner-625x45-1.webp" 
								   class="slide-img"
								   alt="Buy Gift Cards Banner - JA Deals">
							</a>
							<a class="slide" href="https://wordpress-520239-5538362.cloudwaysapps.com/product-category/electronics/computers-parts-accessories/laptop-computers/">
							  <img src="https://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/JAD-Laptop-top-banner-2-625x45-1.webp" 
								   class="slide-img"
								   alt="Buy Laptops Banner - JA Deals">
							</a>
							<a class="slide" href="https://wordpress-520239-5538362.cloudwaysapps.com/product-category/electronics/tablets-parts-accessories/tablets/">
							  <img src="https://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/Tablets-top-bannet-625x45-1.webp" 
								   class="slide-img"
								   alt="Buy Tablets Banner - JA Deals">
							</a>
							<a class="slide" href="https://wordpress-520239-5538362.cloudwaysapps.com/product-category/smartwatches/">
							  <img src="http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/JAD-Free-Fire-Top-Banner-625x45-1.webp" 
								   class="slide-img"
								   alt="Free Fire Top Banner - JA Deals">
							</a>
						</div>
						
						<!-- === Icons & Button Section === -->
						<div class="top-icons-actions">
							<?php
							$is_logged_in = is_user_logged_in();

							if ( $is_logged_in ) {
								$current_user = wp_get_current_user();
								$user_name = $current_user->first_name ? $current_user->first_name : $current_user->display_name;
								$icon = 'fa-user-check';
								$text = 'Hi, ' . esc_html( $user_name );
								$link = wc_get_page_permalink( 'myaccount' );
								$title = 'My Account';
							} else {
								$icon = 'fa-user';
								$text = 'Register | Login';
								$link = wc_get_page_permalink( 'myaccount' );
								$title = 'Sign in to your account.';
							}
							?>
							<a href="<?php echo esc_url( site_url( '/special-order-request/' ) ); ?>" class="top-btn">
								Special Order Request
							</a>
							
							<a href="/wishlist" class="top-icon wishlist-icon" title="My Wishlist">
								<i class="fas fa-heart"></i>
							</a>
							
							<a href="<?php echo esc_url( $link ); ?>" class="top-icon top-icon-with-text" title="<?php echo esc_attr( $title ); ?>">
								<span class="top-icon-text"><?php echo esc_html( $text ); ?></span>
								<i class="fas <?php echo esc_attr( $icon ); ?>"></i>
							</a>

						</div>
					</nav>
				</div><!-- /#top -->
			</div> <!-- top bar end -->
			
	<header id="header" class="col-full">
			<div class="menu-overlay"></div>
	    <hgroup>
	    	 <?php
			    $logo = esc_url( get_template_directory_uri() . '/images/logo.png' );
				if ( isset( $woo_options['woo_logo'] ) && $woo_options['woo_logo'] != '' ) { $logo = $woo_options['woo_logo']; }
				if ( isset( $woo_options['woo_logo'] ) && $woo_options['woo_logo'] != '' && is_ssl() ) { $logo = preg_replace("/^http:/", "https:", $woo_options['woo_logo']); }
			?>
			<?php if ( ! isset( $woo_options['woo_texttitle'] ) || $woo_options['woo_texttitle'] != 'true' ) { ?>
			   <a id="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php esc_attr( get_bloginfo( 'description' ) ); ?>">
			  <img 
				fetchpriority="high"
				decoding="async"
				width="50px" 
				height="50px" 
				src="<?php echo $logo; ?>" 
				alt="<?php esc_attr( get_bloginfo( 'name' ) ); ?>" 
			  />
			</a>

		    <?php } ?>

			<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></h1>
			<h2 class="site-description"><?php bloginfo( 'description' ); ?></h2>
			
			<h3 class="nav-toggle-2"><a href="#navigation"><i class="fa fa-bars" aria-hidden="true"></i></a></h3>
		</hgroup>

        <?php woo_nav_before();
		 
		global $woocommerce;
        ?>
        <span class="cart bnd-checkout-total mobile">
        <a href="<?php echo $woocommerce->cart->get_cart_url(); ?>" title="<?php _e('View your shopping cart', 'woothemes'); ?>" class="cart-parent">
        <div id="header-cart-contents" style="margin-top: 5px;">
           <span class="contents" id="header-cart-count"></span><br>
           <span class="minitotal"></span>
        </div>
        </a>
      </span>
      <?php 
	   echo '<div class="custom-search-form"> ';
       //get_search_form() ;

//        global $woocommerce;
        ?>
        <span class="cart bnd-checkout-total">
        <a href="<?php echo $woocommerce->cart->get_cart_url(); ?>" title="<?php _e('View your shopping cart', 'woothemes'); ?>" class="cart-parent">
        <div id="header-cart-contents" style="margin-top: 5px;">
           <span class="contents" id="header-cart-count"></span><br>
           <span class="minitotal"></span>
        </div>
        </a>
      </span>
	  <?php echo do_shortcode('[fibosearch]'); ?>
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
	<div class="mobile-nav-section" style="padding: 10px 13px 10px 10px;">
			<div class="mobile-nav-inner">

					<div class="imp-links-menu special">
						<div class="menu-item">
							<a href="/special-order-request">
							<div class="icon"><i class="fa fa-clipboard"></i></div>
							<div class="text">Special Order Request</div>
							<div class="arrow"><i class="fa fa-chevron-right"></i></div>
							</a>
						</div>
					</div>
					<hr style="margin: 20px 0px 10px 0px;">
				<!-- Featured Categories -->
				<h2 class="mobile-nav-title">Featured Links</h2>

				<nav class="categories col-full" role="navigation">
					<?php 
					$featured_menu_items = wp_get_nav_menu_items('woocommerce-mega-menu');

					if ( $featured_menu_items ) :
						foreach ( $featured_menu_items as $item ) {

							// Skip "All Categories"
							if ( $item->title === 'All Categories' ) {
								continue;
							}

							// Product category item
							if ( $item->type === 'taxonomy' && $item->object === 'product_cat' ) {

								$featured_cat_id  = $item->object_id;
								$featured_img     = wp_get_attachment_url( get_term_meta( $featured_cat_id, 'thumbnail_id', true ) );
								$featured_img     = $featured_img ? $featured_img : wc_placeholder_img_src();

								$featured_children = get_terms([
									'taxonomy'   => 'product_cat',
									'hide_empty' => true,
									'parent'     => $featured_cat_id
								]);

								// Parent with children
								if ( $featured_children ) {

									echo '<ul class="nav fr parent has-child-cats">';
									echo '<li class="parent-li">';
									echo '<img src="' . esc_url( $featured_img ) . '">';
									echo '<a href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
									echo '<span class="down-arrow"><i class="fa fa-chevron-down"></i></span></li>';
									echo '<li class="child-cats-wrapper">';
									echo '<ul>';

									foreach ( $featured_children as $child ) {
										$child_img = wp_get_attachment_url( get_term_meta( $child->term_id, 'thumbnail_id', true ) );
										$child_img = $child_img ? $child_img : wc_placeholder_img_src();

										echo '<li>';
										echo '<img src="' . esc_url( $child_img ) . '">';
										echo '<a href="' . esc_url( get_term_link( $child->term_id ) ) . '">' . esc_html( $child->name ) . '</a>';
										echo '</li>';
									}

									echo '</ul>'; // child wrapper
									echo '</li>';
									echo '</ul>'; // parent

								} else {
									// Parent without children
									echo '<ul class="nav fr parent">';
									echo '<li class="parent-li">';
									echo '<img src="' . esc_url( $featured_img ) . '">';
									echo '<a href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
									echo '</li>';
									echo '</ul>';
								}

							} else {
								$menu_img_id = get_post_meta( $item->ID, '_menu_item_image_id', true );

								if ( $menu_img_id ) {
									// Use 300x300 cropped size like product categories
									$menu_img_html = wp_get_attachment_url( $menu_img_id, 'menu_thumb' );
								} else {
									// Placeholder fallback
									$menu_img_html = wc_placeholder_img_src();
								}

								echo '<ul class="nav fr parent">';
								echo '<li>';
								echo '<img src="' . esc_url( $menu_img_html ) . '">';
								echo '<a href="' . esc_url( $item->url ) . '">' . esc_html( $item->title ) . '</a>';
								echo '</li>';
								echo '</ul>';
							}
						}
					endif;
					?>
				</nav>

				<!-- All Categories -->
				<h2 class="mobile-nav-title">Product Categories</h2>

				<nav class="categories col-full" role="navigation">
					<?php
					$product_cat = get_terms([
						'taxonomy'   => 'product_cat',
						'hide_empty' => false,
						'parent'     => 0
					]);

					if ( $product_cat ) :
						foreach ( $product_cat as $parent_cat ) {

							$parent_img_id = get_term_meta( $parent_cat->term_id, 'thumbnail_id', true );
							$parent_img    = $parent_img_id ? wp_get_attachment_url( $parent_img_id ) : wc_placeholder_img_src();

							$children = get_terms([
								'taxonomy'   => 'product_cat',
								'hide_empty' => true,
								'parent'     => $parent_cat->term_id
							]);

							// Parent with children
							if ( $children ) {

								echo '<ul class="nav fr parent has-child-cats">';
								echo '<li class="parent-li">';
								echo '<img src="' . esc_url( $parent_img ) . '">';
								echo '<a href="' . esc_url( get_term_link( $parent_cat->term_id ) ) . '">' . esc_html( $parent_cat->name ) . '</a>';
								echo '<span class="down-arrow"><i class="fa fa-chevron-down"></i></span></li>';
								echo '<li  class="child-cats-wrapper">';
								echo '<ul>';

								foreach ( $children as $child ) {
									$child_img_id = get_term_meta( $child->term_id, 'thumbnail_id', true );
									$child_img    = $child_img_id ? wp_get_attachment_url( $child_img_id ) : wc_placeholder_img_src();

									echo '<li>';
									echo '<img src="' . esc_url( $child_img ) . '">';
									echo '<a href="' . esc_url( get_term_link( $child->term_id ) ) . '">' . esc_html( $child->name ) . '</a>';
									echo '</li>';
								}

								echo '</ul>';
								echo '</li>';
								echo '</ul>';

							} else {
								// Parent without children
								echo '<ul class="nav fr parent">';
								echo '<li>';
								echo '<img src="' . esc_url( $parent_img ) . '">';
								echo '<a href="' . esc_url( get_term_link( $parent_cat->term_id ) ) . '">' . esc_html( $parent_cat->name ) . '</a>';
								echo '</li>';
								echo '</ul>';
							}
						}
					endif;
					?>
				</nav>

				<hr style="margin: 10px 0 20px">
				
				<!-- Extra Menu Items -->
				<nav class="categories">
					<div class="imp-links-menu">

						<?php
						// Get user info
						$current_user = wp_get_current_user();
						$is_logged_in = is_user_logged_in();

						// ----------------------------
						// If NOT logged in
						// ----------------------------
						if ( !$is_logged_in ) {

							echo '<div class="menu-item">';
								echo '<a href="/my-account">';
									echo '<div class="icon"><i class="fa fa-sign-in-alt"></i></div>';
									echo '<div class="text">Login / Register</div>';
									echo '<div class="arrow"><i class="fa fa-chevron-right"></i></div>';
								echo '</a>';
							echo '</div>';

						} else {
							
							// ----------------------------
							// My Account (with username)
							// ----------------------------
							echo '<div class="menu-item">';
								echo '<a href="/my-account">';
									echo '<div class="icon"><i class="fa fa-user-circle"></i></div>';
									echo '<div class="text">Hello ' . esc_html( $current_user->display_name ) . ' (My Account)</div>';
									echo '<div class="arrow"><i class="fa fa-chevron-right"></i></div>';
								echo '</a>';
							echo '</div>';

							// ----------------------------
							// My Orders
							// ----------------------------
							echo '<div class="menu-item">';
								echo '<a href="' . esc_url( wc_get_account_endpoint_url("orders") ) . '">';
									echo '<div class="icon"><i class="fa fa-shopping-bag"></i></div>';
									echo '<div class="text">My Orders</div>';
									echo '<div class="arrow"><i class="fa fa-chevron-right"></i></div>';
								echo '</a>';
							echo '</div>';

						}
						
						// ----------------------------
						// Wishlist
						// ----------------------------
						echo '<div class="menu-item">';
							echo '<a href="/wishlist">';
								echo '<div class="icon"><i class="fa fa-heart"></i></div>';
								echo '<div class="text">My Wishlist</div>';
								echo '<div class="arrow"><i class="fa fa-chevron-right"></i></div>';
							echo '</a>';
						echo '</div>';

						?>

					</div>
				</nav>
	
			</div>
		</div>


	<!-- Mobile Menu ended -->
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
	
	<div class="header_placeholder" style="height: 5px; background-color: #fff;"><hr></div>
	<nav class="jad-mega-menu-container">
	  <?php
	  wp_nav_menu([
		'theme_location' => 'jad_mega_menu',
		'menu_class'     => 'jad-main-menu',
		'container'      => false,
	  ]);
	  ?>
	</nav>

	<?php if ( is_front_page() || is_home() ) : ?>
		<?php
			// All slider images
			$slider_images = [
				[
					'src' => 'http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/JAD-iPhone-17-Series-banner.webp',
					'alt' => 'Air Conditioners & Heaters - JA Deals',
					'href' => 'https://jadeals.com/product-category/cell-phones/'
				],
				[
					'src' => 'http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/Laptop-Charger-banner-1.webp',
					'alt' => 'Laptop Chargers & Adaptors - JA Deals',
					'href' => 'https://jadeals.com/product-category/laptop-chargers-adaptors/'
				],
				[
					'src' => 'http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/JA-Deals-AC-Main-Banner-2.webp',
					'alt' => 'Home Air Conditioners & Heaters - JA Deals',
					'href' => 'https://jadeals.com/product-category/home-air-conditioners-heaters/'
				],
				[
					'src' => 'http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/BlackPoint-Elite-banner-1.webp',
					'alt' => 'BlackPoint Professional Brand - JA Deals',
					'href' => 'https://jadeals.com/brand/blackpoint-professional'
				],
				[
					'src' => 'http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/JAdeals.com-Grocery-main-banner-1.webp',
					'alt' => 'JAdeals.com Grocery Main Banner',
					'href' => 'https://jadeals.com/product-category/food-beverages/'
				],
				[
					'src' => 'http://wordpress-520239-5538362.cloudwaysapps.com/wp-content/uploads/Power-Bank-Main-Banner.webp',
					'alt' => 'JAdeals.com Powerbanks Main Banner',
					'href' => 'https://jadeals.com/product-category/cell-phone-portable-power-banks'
				]
			];

			// Shuffle slides
			shuffle($slider_images);

			// Take first slide for spacer
			$first_slide = $slider_images[0];
			?>

			<!-- Slider wrapper -->
			<div class="custom-slider slide-effect hero">
			  <div class="slider-wrapper">
				  	<!-- Spacer (first slide image) -->
			<img width="2000px" height="1000px" src="<?php echo esc_url($first_slide['src']); ?>" 
				 class="spacer" 
				 alt="<?php echo esc_attr($first_slide['alt']); ?>" 
				 fetchpriority="high" />

				<?php foreach ($slider_images as $index => $slide): ?>
					<a class="slide <?php echo $index === 0 ? 'active' : ''; ?>" href="<?php echo esc_url($slide['href']); ?>">
						<img width="2000px" height="1000px" src="<?php echo esc_url($slide['src']); ?>" 
							 alt="<?php echo esc_attr($slide['alt']); ?>" 
							 fetchpriority="high" class="slide-img">
					</a>
				<?php endforeach; ?>
			  </div>

			  <i class="fa-solid fa-arrow-left slider-arrow prev"></i>	 
			  <i class="fa-solid fa-arrow-right slider-arrow next"></i>	 
			  <div class="slider-dots"></div>
			</div>
	<?php endif; ?>
	<div class="woocommerce-notices-wrapper"></div>
	<?php woo_content_before(); ?>