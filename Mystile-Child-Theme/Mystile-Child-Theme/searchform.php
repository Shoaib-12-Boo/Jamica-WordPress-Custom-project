
<?php
/**
 * Search Form Template
 *
 * This template is a customised search form.
 *
 * @package WooFramework
 * @subpackage Template
 */
?>
<div class="search_main fix">
    <form method="get" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>" >
    	<label class="screen-reader-text" for="s"><?php _e('Search for:', 'woothemes'); ?></label>
        <input type="text" class="field s" name="s" placeholder="<?php esc_attr_e( 'Enter keywords', 'woothemes' ); ?>" />
        <div class="search-box-container">
          <input type="submit" id="searchsubmit" class="fa fa-search" value="<?php esc_attr_e( 'Search', 'woothemes' ); ?>">
        </div>
    </form>
</div><!--/.search_main-->
