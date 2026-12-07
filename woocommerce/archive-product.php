<?php
/**
 * Product archive (shop + all 61 product categories).
 *
 * One template renders every archive so the design is identical everywhere.
 * The markup is bespoke; CSS lives in assets/css/shop.css.
 *
 * @package Inergix
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$per_page = inergix_shop_per_page();
$columns  = inergix_shop_columns();

// The custom toolbar relies on the loop properties WooCommerce normally sets
// in WC_Template_Loader::setup_loop().
wc_setup_loop(
	array(
		'columns'      => $columns,
		'is_paginated' => true,
		'total'        => (int) $wp_query->found_posts,
		'total_pages'  => (int) $wp_query->max_num_pages,
		'per_page'     => $per_page,
		'current_page' => max( 1, (int) get_query_var( 'paged' ) ),
	)
);

$title = woocommerce_page_title( false );
?>
<div class="ix-shop-shell">
	<h1 class="ix-sr-only"><?php echo esc_html( $title ? $title : __( 'Boutique', 'inergix' ) ); ?></h1>

	<div class="ix-shop-crumbs">
		<?php inergix_store_breadcrumb_html(); ?>
	</div>

	<div class="ix-shop-row">
		<?php inergix_shop_sidebar(); ?>

		<div class="ix-shop-main">
			<?php inergix_shop_toolbar(); ?>

			<div class="ix-shop-grid-wrap">
				<?php if ( woocommerce_product_loop() ) : ?>
					<ul class="ix-shop-grid ix-shop-cols-<?php echo esc_attr( $columns ); ?>">
						<?php
						while ( have_posts() ) {
							the_post();
							wc_get_template_part( 'content', 'product' );
						}
						?>
					</ul>

					<?php inergix_shop_pagination(); ?>
				<?php else : ?>
					<div class="ix-shop-empty">
						<?php do_action( 'woocommerce_no_products_found' ); ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>
