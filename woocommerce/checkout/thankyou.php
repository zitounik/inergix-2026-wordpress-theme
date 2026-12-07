<?php
/**
 * Order received – INERGIX confirmation screen.
 *
 * Based on WooCommerce templates/checkout/thankyou.php (v11.2.0), but the
 * generic "Thank you. Your order has been received." notice is replaced with
 * a custom confirmation hero and a receipt-style summary. Order details,
 * payment instructions and all WooCommerce hooks are kept intact.
 *
 * @package Inergix
 *
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/boutique/' );
$account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/mon-compte/' );
?>
<div class="ix-wc-page ix-success-page">
	<?php inergix_wc_titlebar( 'complete' ); ?>

	<div class="woocommerce-order ix-success-order">
		<?php if ( ! $order ) : ?>

			<section class="ix-success-hero ix-success-hero--empty">
				<h2 class="ix-success-title"><?php esc_html_e( 'Commande introuvable', 'inergix' ); ?></h2>
				<p class="ix-success-lead"><?php esc_html_e( 'Ce lien de suivi n’est plus valide. Consultez votre compte ou contactez-nous pour retrouver votre commande.', 'inergix' ); ?></p>
				<div class="ix-success-actions">
					<a class="ix-success-btn ix-success-btn--primary" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Retour à la boutique', 'inergix' ); ?></a>
				</div>
			</section>

		<?php else :

			do_action( 'woocommerce_before_thankyou', $order->get_id() );

			if ( $order->has_status( 'failed' ) ) :
				$default_failed_text = __( 'Votre paiement n’a pas pu être traité. Veuillez réessayer.', 'inergix' );
				$failed_text         = apply_filters( 'woocommerce_thankyou_order_failed_text', $default_failed_text, $order );
				$failed_text         = is_string( $failed_text ) ? $failed_text : $default_failed_text;
				?>
				<section class="ix-success-hero ix-success-hero--failed">
					<h2 class="ix-success-title"><?php esc_html_e( 'Paiement non abouti', 'inergix' ); ?></h2>
					<p class="ix-success-lead"><?php echo wp_kses_post( $failed_text ); ?></p>
					<div class="ix-success-actions">
						<a class="ix-success-btn ix-success-btn--primary" href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>"><?php esc_html_e( 'Réessayer le paiement', 'inergix' ); ?></a>
					</div>
				</section>
				<?php
			else :

				$order_id = $order->get_id();
				$number   = $order->get_order_number();
				$name     = trim( $order->get_billing_first_name() );
				$date     = wc_format_datetime( $order->get_date_created() );
				$total    = $order->get_formatted_order_total();
				$method   = $order->get_payment_method_title();
				?>

				<section class="ix-success-hero">
					<div class="ix-success-icon" aria-hidden="true">
						<svg viewBox="0 0 52 52" focusable="false"><path d="M14 27.5l8 8L39 18" /></svg>
					</div>
					<p class="ix-success-eyebrow"><?php esc_html_e( 'Commande confirmée', 'inergix' ); ?></p>
					<h2 class="ix-success-title">
						<?php
						if ( '' !== $name ) {
							/* translators: %s: customer first name. */
							printf( esc_html__( 'Tout est prêt, %s !', 'inergix' ), esc_html( $name ) );
						} else {
							esc_html_e( 'Tout est prêt !', 'inergix' );
						}
						?>
					</h2>
					<p class="ix-success-lead">
						<?php
						printf(
							/* translators: %s: order number. */
							esc_html__( 'Merci pour votre confiance. Votre commande n° %s est bien enregistrée. Nous vous contacterons par téléphone pour convenir des détails.', 'inergix' ),
							'<strong>' . esc_html( $number ) . '</strong>'
						);
						?>
					</p>
					<div class="ix-success-actions">
						<a class="ix-success-btn ix-success-btn--primary" href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'Continuer mes achats', 'inergix' ); ?></a>
						<a class="ix-success-btn ix-success-btn--ghost" href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Suivre ma commande', 'inergix' ); ?></a>
					</div>
				</section>

				<section class="ix-success-receipt" aria-label="<?php esc_attr_e( 'Récapitulatif de la commande', 'inergix' ); ?>">
					<div class="ix-success-receipt__head">
						<span class="ix-success-receipt__brand">INERGIX<span>2026</span></span>
						<span class="ix-success-receipt__tag"><?php esc_html_e( 'Récapitulatif', 'inergix' ); ?></span>
					</div>
					<dl class="ix-success-receipt__meta">
						<div class="ix-success-meta">
							<dt><?php esc_html_e( 'Numéro', 'inergix' ); ?></dt>
							<dd>#<?php echo esc_html( $number ); ?></dd>
						</div>
						<div class="ix-success-meta">
							<dt><?php esc_html_e( 'Date', 'inergix' ); ?></dt>
							<dd><?php echo esc_html( $date ); ?></dd>
						</div>
						<div class="ix-success-meta">
							<dt><?php esc_html_e( 'Total', 'inergix' ); ?></dt>
							<dd><?php echo wp_kses_post( $total ); ?></dd>
						</div>
						<div class="ix-success-meta">
							<dt><?php esc_html_e( 'Paiement', 'inergix' ); ?></dt>
							<dd><?php echo esc_html( $method ); ?></dd>
						</div>
					</dl>
					<p class="ix-success-receipt__hint"><?php esc_html_e( 'Conservez ce récapitulatif pour votre suivi.', 'inergix' ); ?></p>
				</section>

				<?php
				// Payment instructions (e.g. cash on delivery note) stay hooked.
				do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order_id );
				?>

				<div class="ix-success-details">
					<?php
					// Hooked renderers: order table and customer details.
					do_action( 'woocommerce_thankyou', $order_id );
					?>
				</div>

				<?php
			endif;
		endif;
		?>
	</div>
</div>
