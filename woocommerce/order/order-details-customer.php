<?php
/**
 * Order customer details – billing information only.
 *
 * Delivery is arranged by phone after the order, so no shipping address is
 * ever collected. The core template's "Shipping address" column would show an
 * empty "N/A" block on the confirmation screen; it is intentionally omitted.
 *
 * Based on WooCommerce templates/order/order-details-customer.php (v8.7.0).
 *
 * @package Inergix
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="woocommerce-customer-details ix-success-billing">
	<h2 class="woocommerce-column__title"><?php esc_html_e( 'Vos coordonnées', 'inergix' ); ?></h2>

	<address>
		<?php echo wp_kses_post( $order->get_formatted_billing_address( esc_html__( 'N/A', 'woocommerce' ) ) ); ?>

		<?php if ( $order->get_billing_phone() ) : ?>
			<p class="woocommerce-customer-details--phone"><?php echo esc_html( $order->get_billing_phone() ); ?></p>
		<?php endif; ?>

		<?php if ( $order->get_billing_email() ) : ?>
			<p class="woocommerce-customer-details--email"><?php echo esc_html( $order->get_billing_email() ); ?></p>
		<?php endif; ?>

		<?php do_action( 'woocommerce_order_details_after_customer_address', 'billing', $order ); ?>
	</address>

	<?php do_action( 'woocommerce_order_details_after_customer_details', $order ); ?>
</section>
