<?php
/**
 * Show options for ordering
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/loop/orderby.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
function display_jamaica_state_filter() {
    $states = WC()->countries->get_states('JM'); // Get states for Jamaica
    $selected_state = isset($_GET['jamaica-state']) ? sanitize_text_field($_GET['jamaica-state']) : '';

    if (!empty($states)) {
        echo '<select id="jamaica-state-filter" name="jamaica-state">';
        echo '<option value="">' . __('Select Product Location', 'woocommerce') . '</option>';
        foreach ($states as $code => $name) {
            $selected = ($code === $selected_state) ? 'selected' : '';
            echo '<option value="' . esc_attr($code) . '" ' . $selected . '>' . esc_html($name) . '</option>';
        }
        echo '</select>';
    }
}

?>
<form class="woocommerce-ordering" method="get">
	<?php display_jamaica_state_filter(); ?>
	<select name="orderby" class="orderby" aria-label="<?php esc_attr_e( 'Shop order', 'woocommerce' ); ?>">
		<?php foreach ( $catalog_orderby_options as $id => $name ) : ?>
			<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $orderby, $id ); ?>><?php echo esc_html( $name ); ?></option>
		<?php endforeach; ?>
	</select>
	<input type="hidden" name="paged" value="1" />
	<?php wc_query_string_form_fields( null, array( 'orderby', 'submit', 'paged', 'product-page' ) ); ?>
</form>