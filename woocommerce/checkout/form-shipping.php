<?php
/**
 * Additional order fields – Electronics-3 layout.
 *
 * No shipping address is collected (delivery is confirmed by phone), so the
 * ship-to-different-address block and shipping fields are intentionally
 * omitted. Only the demo's "Additional information" section is kept.
 *
 * @package Inergix
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="woocommerce-additional-fields">
	<?php do_action( 'woocommerce_before_order_notes', $checkout ); ?>

	<?php $order_fields = $checkout->get_checkout_fields( 'order' ); ?>

	<?php if ( ! empty( $order_fields ) ) : ?>
		<h3 class="ix-subtitle"><?php esc_html_e( 'Informations complémentaires', 'inergix' ); ?></h3>

		<div class="woocommerce-additional-fields__field-wrapper">
			<?php foreach ( $order_fields as $key => $field ) : ?>
				<?php woocommerce_form_field( $key, $field, $checkout->get_value( $key ) ); ?>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_order_notes', $checkout ); ?>
</div>
