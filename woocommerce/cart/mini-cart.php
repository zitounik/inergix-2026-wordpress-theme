<?php
/**
 * Mini-cart — INERGIX shopping-cart drawer.
 *
 * Based on WooCommerce's cart/mini-cart.php but reduced to the Electronics-3
 * slide-in panel vocabulary: thumbnail, name, variation, quantity, line price,
 * subtotal and two clear actions. No delivery wording, no notices, no coupons.
 *
 * @package Inergix
 */

defined( 'ABSPATH' ) || exit;

$ix_cart = function_exists( 'WC' ) ? WC()->cart : null;

do_action( 'woocommerce_before_mini_cart' );

if ( $ix_cart && ! $ix_cart->is_empty() ) :
	?>
	<ul class="ix-minicart-items">
		<?php
		do_action( 'woocommerce_before_mini_cart_contents' );

		foreach ( $ix_cart->get_cart() as $cart_item_key => $cart_item ) {
			$_product = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
			$visible  = apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key );

			if ( ! ( $_product instanceof WC_Product ) || ! $_product->exists() || $cart_item['quantity'] <= 0 || ! $visible ) {
				continue;
			}

			$cart_item_name    = method_exists( $ix_cart, 'get_item_product_name' ) ? $ix_cart->get_item_product_name( $cart_item, $_product ) : $_product->get_name();
			$product_name      = apply_filters( 'woocommerce_cart_item_name', $cart_item_name, $cart_item, $cart_item_key );
			$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
			$product_price     = apply_filters( 'woocommerce_cart_item_price', $ix_cart->get_product_price( $_product ), $cart_item, $cart_item_key );
			$line_total        = apply_filters( 'woocommerce_cart_item_subtotal', isset( $cart_item['line_subtotal'] ) ? $cart_item['line_subtotal'] : ( (float) $_product->get_price() * $cart_item['quantity'] ), $cart_item, $cart_item_key );
			$variation_data    = wc_get_formatted_cart_item_data( $cart_item, false, $cart_item_name );
			?>
			<li class="woocommerce-mini-cart-item mini_cart_item ix-minicart-item">
				<?php if ( $product_permalink ) : ?>
					<a class="ix-minicart-thumb" href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $_product->get_image() ); ?></a>
				<?php else : ?>
					<span class="ix-minicart-thumb"><?php echo wp_kses_post( $_product->get_image() ); ?></span>
				<?php endif; ?>

				<div class="ix-minicart-info">
					<?php if ( $product_permalink ) : ?>
						<a class="ix-minicart-name" href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $product_name ); ?></a>
					<?php else : ?>
						<span class="ix-minicart-name"><?php echo wp_kses_post( $product_name ); ?></span>
					<?php endif; ?>

					<div class="ix-minicart-meta">
						<?php if ( $variation_data ) : ?>
							<?php echo wp_kses_post( $variation_data ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span class="ix-minicart-qty"><?php echo esc_html( sprintf( '%d × %s', $cart_item['quantity'], wp_strip_all_tags( $product_price ) ) ); ?></span>
					</div>
				</div>

				<div class="ix-minicart-side">
					<?php
					echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						'woocommerce_cart_item_remove_link',
						sprintf(
							'<a role="button" href="%s" class="ix-minicart-remove remove remove_from_cart_button" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s" data-success_message="%s" aria-label="%s">&times;</a>',
							esc_url( function_exists( 'wc_get_cart_remove_url' ) ? wc_get_cart_remove_url( $cart_item_key ) : '#' ),
							esc_attr( $cart_item['product_id'] ),
							esc_attr( $cart_item_key ),
							esc_attr( $_product->get_sku() ),
							esc_attr( sprintf( /* translators: %s: product name */ __( '&ldquo;%s&rdquo; a été retiré du panier', 'inergix' ), wp_strip_all_tags( $product_name ) ) ),
							esc_attr( sprintf( /* translators: %s: product name */ __( 'Retirer %s du panier', 'inergix' ), wp_strip_all_tags( $product_name ) ) )
						),
						$cart_item_key
					);
					?>
					<span class="ix-minicart-price"><?php echo wp_kses_post( wc_price( $line_total ) ); ?></span>
				</div>
			</li>
			<?php
		}

		do_action( 'woocommerce_mini_cart_contents' );
		?>
	</ul>

	<div class="ix-cart-drawer-foot">
		<p class="ix-minicart-subtotal">
			<span><?php esc_html_e( 'Sous-total', 'inergix' ); ?></span>
			<span class="ix-minicart-subtotal-amount"><?php echo wp_kses_post( wc_price( $ix_cart->get_subtotal() ) ); ?></span>
		</p>
		<a class="ix-minicart-view" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/panier/' ) ); ?>"><?php esc_html_e( 'Voir le panier', 'inergix' ); ?></a>
		<a class="ix-minicart-checkout" href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/commande/' ) ); ?>"><?php esc_html_e( 'Commander', 'inergix' ); ?></a>
	</div>
	<?php
else :
	?>
	<div class="ix-minicart-empty">
		<p class="ix-minicart-empty-title woocommerce-mini-cart__empty-message empty title"><?php esc_html_e( 'Votre panier est vide', 'inergix' ); ?></p>
		<a class="ix-minicart-shop wc-backward" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/boutique/' ) ); ?>"><?php esc_html_e( 'Voir la boutique', 'inergix' ); ?></a>
	</div>
	<?php
endif;

do_action( 'woocommerce_after_mini_cart' );
