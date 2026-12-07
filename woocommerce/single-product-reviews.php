<?php
/**
 * Product reviews: two-column layout (list left, form right).
 *
 * Adapted from WooCommerce 11.2.0 single-product-reviews.php with French
 * copy and the Electronics-3 design classes.
 *
 * @package Inergix
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

$review_count = (int) $product->get_review_count();

if ( ! comments_open() ) {
	?>
	<div id="reviews" class="woocommerce-Reviews is-single">
		<div id="comments" class="ix-reviews-list">
			<div class="ix-reviews-heading">
				<h2 class="woocommerce-Reviews-title"><?php esc_html_e( 'Avis clients', 'inergix' ); ?></h2>
			</div>
			<p class="woocommerce-noreviews"><?php esc_html_e( 'Aucun avis pour le moment. Soyez le premier à partager votre expérience.', 'inergix' ); ?></p>
		</div>
	</div>
	<?php
	return;
}
?>
<div id="reviews" class="woocommerce-Reviews">
	<div id="comments" class="ix-reviews-list">
		<div class="ix-reviews-heading">
			<h2 class="woocommerce-Reviews-title">
				<?php
				if ( $review_count > 0 ) {
					printf(
						/* translators: 1: review count, 2: product name. */
						esc_html( _n( '%1$s avis pour %2$s', '%1$s avis pour %2$s', $review_count, 'inergix' ) ),
						esc_html( number_format_i18n( $review_count ) ),
						'<span>' . esc_html( $product->get_name() ) . '</span>'
					);
				} else {
					esc_html_e( 'Avis clients', 'inergix' );
				}
				?>
			</h2>
		</div>

		<?php if ( have_comments() ) : ?>
			<ol class="commentlist">
				<?php wp_list_comments( apply_filters( 'woocommerce_product_review_list_args', array( 'callback' => 'woocommerce_comments' ) ) ); ?>
			</ol>

			<?php
			if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
				echo '<nav class="woocommerce-pagination">';
				paginate_comments_links(
					apply_filters(
						'woocommerce_comment_pagination_args',
						array(
							'prev_text' => is_rtl() ? '&rarr;' : '&larr;',
							'next_text' => is_rtl() ? '&larr;' : '&rarr;',
							'type'      => 'list',
						)
					)
				);
				echo '</nav>';
			endif;
			?>
		<?php else : ?>
			<p class="woocommerce-noreviews"><?php esc_html_e( 'Aucun avis pour le moment. Soyez le premier à partager votre expérience.', 'inergix' ); ?></p>
		<?php endif; ?>
	</div>

	<?php if ( get_option( 'woocommerce_review_rating_verification_required' ) === 'no' || wc_customer_bought_product( '', get_current_user_id(), $product->get_id() ) ) : ?>
		<div id="review_form_wrapper" class="ix-review-form-wrap">
			<div id="review_form">
				<?php
				$commenter    = wp_get_current_commenter();
				$comment_form = array(
					/* translators: %s: product title. */
					'title_reply'         => have_comments() ? esc_html__( 'Ajouter un avis', 'inergix' ) : sprintf( esc_html__( 'Soyez le premier à donner votre avis sur « %s »', 'inergix' ), $product->get_name() ),
					/* translators: %s: author name. */
					'title_reply_to'      => esc_html__( 'Répondre à %s', 'inergix' ),
					'title_reply_before'  => '<span id="reply-title" class="comment-reply-title" role="heading" aria-level="3">',
					'title_reply_after'   => '</span>',
					'comment_notes_after' => '',
					'label_submit'        => esc_html__( 'Envoyer', 'inergix' ),
					'logged_in_as'        => '',
					'comment_field'       => '',
					'class_submit'        => 'submit',
				);

				$name_email_required = (bool) get_option( 'require_name_email', 1 );
				$fields              = array(
					'author' => array(
						'label'        => __( 'Nom', 'inergix' ),
						'type'         => 'text',
						'value'        => $commenter['comment_author'],
						'required'     => $name_email_required,
						'autocomplete' => 'name',
					),
					'email'  => array(
						'label'        => __( 'E-mail', 'inergix' ),
						'type'         => 'email',
						'value'        => $commenter['comment_author_email'],
						'required'     => $name_email_required,
						'autocomplete' => 'email',
					),
				);

				$comment_form['fields'] = array();

				foreach ( $fields as $key => $field ) {
					$field_html  = '<p class="comment-form-' . esc_attr( $key ) . '">';
					$field_html .= '<label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] );

					if ( $field['required'] ) {
						$field_html .= '&nbsp;<span class="required">*</span>';
					}

					$field_html .= '</label><input id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" type="' . esc_attr( $field['type'] ) . '" autocomplete="' . esc_attr( $field['autocomplete'] ) . '" value="' . esc_attr( $field['value'] ) . '" size="30" ' . ( $field['required'] ? 'required' : '' ) . ' /></p>';

					$comment_form['fields'][ $key ] = $field_html;
				}

				$account_page_url = wc_get_page_permalink( 'myaccount' );
				if ( $account_page_url ) {
					/* translators: 1: opening link tag, 2: closing link tag. */
					$comment_form['must_log_in'] = '<p class="must-log-in">' . sprintf( esc_html__( 'Vous devez être %1$sconnecté%2$s pour publier un avis.', 'inergix' ), '<a href="' . esc_url( $account_page_url ) . '">', '</a>' ) . '</p>';
				}

				if ( wc_review_ratings_enabled() ) {
					$comment_form['comment_field'] = '<div class="comment-form-rating"><label for="rating" id="comment-form-rating-label">' . esc_html__( 'Votre note', 'inergix' ) . ( wc_review_ratings_required() ? '&nbsp;<span class="required">*</span>' : '' ) . '</label><select name="rating" id="rating" required>
						<option value="">' . esc_html__( 'Choisir une note&hellip;', 'inergix' ) . '</option>
						<option value="5">' . esc_html__( 'Parfait', 'inergix' ) . '</option>
						<option value="4">' . esc_html__( 'Bon', 'inergix' ) . '</option>
						<option value="3">' . esc_html__( 'Moyen', 'inergix' ) . '</option>
						<option value="2">' . esc_html__( 'Pas mal', 'inergix' ) . '</option>
						<option value="1">' . esc_html__( 'Très faible', 'inergix' ) . '</option>
					</select></div>';
				}

				$comment_form['comment_field'] .= '<p class="comment-form-comment"><label for="comment">' . esc_html__( 'Votre avis', 'inergix' ) . '&nbsp;<span class="required">*</span></label><textarea id="comment" name="comment" cols="45" rows="6" required></textarea></p>';

				comment_form( apply_filters( 'woocommerce_product_review_comment_form_args', $comment_form ) );
				?>
			</div>
		</div>
	<?php else : ?>
		<p class="woocommerce-verification-required"><?php esc_html_e( 'Seuls les clients connectés ayant acheté ce produit peuvent laisser un avis.', 'inergix' ); ?></p>
	<?php endif; ?>

	<div class="clear"></div>
</div>
