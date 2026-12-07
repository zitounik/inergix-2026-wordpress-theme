<?php
/**
 * Empty cart – Electronics-3 layout.
 *
 * @package Inergix
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ix-wc-page ix-cart-page">
	<?php inergix_wc_titlebar( 'cart' ); ?>
	<div class="ix-wc-card ix-empty-cart-card">
		<?php
		if ( wc_get_page_id( 'shop' ) > 0 ) :
			?>
			<p class="return-to-shop">
				<a class="button wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
					<?php echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Return to shop', 'woocommerce' ) ) ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</div>
