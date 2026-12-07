<?php
/**
 * Checkout form – Electronics-3 layout.
 *
 * Based on WooCommerce templates/checkout/form-checkout.php (v9.4.0). The
 * markup is arranged directly to match the demo: billing and payment in the
 * left column, order review with terms and submit button on the right.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}
?>
<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">
	<div class="ix-wc-page ix-checkout-page">
		<?php inergix_wc_titlebar( 'checkout' ); ?>

		<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

		<div class="ix-checkout-grid">
			<div class="ix-checkout-primary">
				<section class="ix-wc-card ix-checkout-card ix-billing-card">
					<h2 class="ix-wc-title"><?php esc_html_e( 'Détails de facturation', 'inergix' ); ?></h2>
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</section>

				<section class="ix-wc-card ix-checkout-card ix-payment-card">
					<h2 class="ix-wc-title"><?php esc_html_e( 'Informations de paiement', 'inergix' ); ?></h2>
					<?php woocommerce_checkout_payment(); ?>
				</section>
			</div>

			<aside class="ix-checkout-side">
				<section class="ix-wc-card ix-order-card">
					<h2 class="ix-wc-title"><?php esc_html_e( 'Votre commande', 'inergix' ); ?></h2>
					<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
					<div id="order_review" class="woocommerce-checkout-review-order">
						<?php woocommerce_order_review(); ?>
					</div>
					<?php inergix_wc_place_order(); ?>
					<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
				</section>
			</aside>
		</div>
	</div>
</form>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
