<?php
/**
 * Single product page.
 *
 * Replicates the Electronics-3 product layout: breadcrumb + product nav,
 * pill section navigation, hero card (gallery + summary), description,
 * specifications, reviews and a related-products carousel.
 *
 * @package Inergix
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	$product = wc_get_product( get_the_ID() );
}

if ( ! $product ) {
	return;
}

$product_id  = $product->get_id();
$gallery_ids = inergix_product_gallery_ids( $product );
$quote       = inergix_is_quote_product( $product );
$sections    = inergix_product_sections( $product );
$nav         = inergix_product_nav();
$rating      = (float) $product->get_average_rating();
$review_count = (int) $product->get_review_count();
$related     = inergix_related_products( $product, 8 );
$contact_url = ix_page_url( 'contact', home_url( '/contact/' ) );
$contact_url = add_query_arg( 'produit', rawurlencode( $product->get_name() ), $contact_url );
?>
<div class="ix-single-shell" id="Information">

	<div class="ix-single-top">
		<?php inergix_store_breadcrumb_html(); ?>

		<nav class="ix-single-nav" aria-label="Navigation entre les produits">
			<?php if ( $nav['previous'] ) : ?>
				<a class="ix-single-nav-btn" href="<?php echo esc_url( $nav['previous'] ); ?>" aria-label="Produit précédent"><?php echo ix_icon( 'arrow-left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php else : ?>
				<span class="ix-single-nav-btn is-disabled" aria-hidden="true"><?php echo ix_icon( 'arrow-left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>

			<a class="ix-single-nav-btn" href="<?php echo esc_url( $nav['back'] ); ?>" aria-label="Retour à la boutique"><?php echo ix_icon( 'categories', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>

			<?php if ( $nav['next'] ) : ?>
				<a class="ix-single-nav-btn" href="<?php echo esc_url( $nav['next'] ); ?>" aria-label="Produit suivant"><?php echo ix_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php else : ?>
				<span class="ix-single-nav-btn is-disabled" aria-hidden="true"><?php echo ix_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php endif; ?>
		</nav>
	</div>

	<nav class="ix-pill-nav" aria-label="Sections du produit">
		<ul>
			<?php foreach ( $sections as $index => $section ) : ?>
				<li>
					<a class="ix-pill-link<?php echo 0 === $index ? ' is-active' : ''; ?>" href="#<?php echo esc_attr( $section['id'] ); ?>"><?php echo esc_html( $section['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>

	<div class="ix-product-hero">
		<div class="ix-product-gallery">
			<div class="ix-gallery">
				<div class="ix-gallery-main">
					<?php if ( $gallery_ids ) : ?>
						<a class="ix-gallery-link" href="<?php echo esc_url( wp_get_attachment_image_url( $gallery_ids[0], 'full' ) ); ?>" data-ix-gallery-link data-ix-gallery-open aria-label="<?php echo esc_attr( 'Agrandir la photo — ' . $product->get_name() ); ?>">
							<?php
							echo wp_get_attachment_image(
								$gallery_ids[0],
								'woocommerce_single',
								false,
								array(
									'class'   => 'ix-gallery-img',
									'loading' => 'lazy',
									'alt'     => $product->get_name(),
								)
							);
							?>
							<span class="ix-gallery-zoom" aria-hidden="true"><?php echo ix_icon( 'search', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						</a>
					<?php else : ?>
						<span class="ix-gallery-link">
							<img class="ix-gallery-img" src="<?php echo esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy" decoding="async">
						</span>
					<?php endif; ?>
				</div>

				<?php if ( count( $gallery_ids ) > 1 ) : ?>
					<div class="ix-gallery-thumbs" role="group" aria-label="Photos du produit">
						<?php foreach ( $gallery_ids as $index => $image_id ) : ?>
							<button
								type="button"
								class="ix-gallery-thumb<?php echo 0 === $index ? ' is-active' : ''; ?>"
								data-ix-thumb
								data-large="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'woocommerce_single' ) ); ?>"
								data-full="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'full' ) ); ?>"
								aria-label="<?php echo esc_attr( sprintf( 'Afficher la photo %d sur %d', $index + 1, count( $gallery_ids ) ) ); ?>"
								<?php echo 0 === $index ? 'aria-current="true"' : ''; ?>
							>
								<?php
								echo wp_get_attachment_image(
									$image_id,
									'woocommerce_gallery_thumbnail',
									false,
									array(
										'alt'      => esc_attr( sprintf( 'Photo %1$d sur %2$d — %3$s', $index + 1, count( $gallery_ids ), $product->get_name() ) ),
										'loading'  => 'lazy',
										'decoding' => 'async',
									)
								);
								?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<div class="ix-product-summary">
			<h1 class="ix-product-title"><?php echo esc_html( $product->get_name() ); ?></h1>

			<div class="ix-product-meta">
				<?php if ( $product->get_sku() ) : ?>
					<span class="ix-meta-item"><span class="ix-meta-label">Référence :</span> <span class="ix-meta-value"><?php echo esc_html( $product->get_sku() ); ?></span></span>
				<?php else : ?>
					<?php $primary_cat = inergix_product_primary_category( $product_id ); ?>
					<?php if ( $primary_cat ) : ?>
						<span class="ix-meta-item"><span class="ix-meta-label">Catégorie :</span> <a class="ix-meta-value" href="<?php echo esc_url( get_term_link( $primary_cat ) ); ?>"><?php echo esc_html( $primary_cat->name ); ?></a></span>
					<?php endif; ?>
				<?php endif; ?>
			</div>

			<div class="ix-product-rating-row">
				<span class="ix-stars" role="img" aria-label="<?php echo esc_attr( sprintf( 'Note : %.1f sur 5', $rating ) ); ?>">
					<?php inergix_stars( $rating, 16 ); ?>
				</span>
				<a class="ix-review-link" href="#Reviews">
					<?php
					if ( $review_count > 0 ) {
						echo esc_html( sprintf( _n( '%s avis client', '%s avis clients', $review_count, 'inergix' ), number_format_i18n( $review_count ) ) );
					} else {
						esc_html_e( 'Aucun avis — donner le vôtre', 'inergix' );
					}
					?>
				</a>
			</div>

			<div class="ix-product-price price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

			<?php if ( $quote ) : ?>
				<a class="ix-single-cta" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Demander un devis', 'inergix' ); ?></a>
			<?php else : ?>
				<form class="cart ix-cart-form" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype="multipart/form-data">
					<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>">

					<div class="ix-cart-form-row">
						<div class="ix-qty quantity">
							<button type="button" class="ix-qty-btn ix-qty-minus" aria-label="Diminuer la quantité"><?php echo ix_icon( 'minus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
							<input type="number" class="input-text qty text" id="ix-quantity" name="quantity" value="1" min="1" step="1" inputmode="numeric" aria-label="Quantité">
							<button type="button" class="ix-qty-btn ix-qty-plus" aria-label="Augmenter la quantité"><?php echo ix_icon( 'plus', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
						</div>

						<button type="submit" class="single_add_to_cart_button button alt" aria-label="<?php esc_attr_e( 'Ajouter au panier', 'inergix' ); ?>"><?php esc_html_e( 'Ajouter au panier', 'inergix' ); ?></button>
					</div>

					<button type="submit" class="ix-buy-now" name="ix_buy_now" value="1" aria-label="<?php esc_attr_e( 'Commander maintenant', 'inergix' ); ?>"><?php esc_html_e( 'Commander maintenant', 'inergix' ); ?></button>
				</form>
			<?php endif; ?>

			<div class="ix-product-links">
				<a href="<?php echo esc_url( $contact_url ); ?>"><span class="ix-link-icon"><?php echo ix_icon( 'chat', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( 'Demander un devis', 'inergix' ); ?></a>
				<button type="button" class="ix-share" data-ix-share data-title="<?php echo esc_attr( $product->get_name() ); ?>"><span class="ix-link-icon"><?php echo ix_icon( 'share', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span><?php esc_html_e( 'Partager', 'inergix' ); ?></button>
			</div>
		</div>
	</div>

	<?php $description = inergix_product_description_data( $product ); ?>
	<div class="ix-product-section" id="Description">
		<h2 class="ix-section-title">Description</h2>
		<div class="ix-product-desc">
			<div class="ix-desc-layout<?php echo empty( $description['toc'] ) ? ' is-single' : ''; ?>">
				<?php if ( ! empty( $description['toc'] ) ) : ?>
					<nav class="ix-desc-toc" aria-label="<?php esc_attr_e( 'Sommaire de la description', 'inergix' ); ?>">
						<p class="ix-desc-toc-title"><?php esc_html_e( 'Sommaire', 'inergix' ); ?></p>
						<ol class="ix-desc-toc-list">
							<?php foreach ( $description['toc'] as $item ) : ?>
								<li><a href="#<?php echo esc_attr( $item['id'] ); ?>"><?php echo esc_html( $item['text'] ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>
				<div class="ix-desc-main">
					<?php echo $description['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitised in inergix_desc_normalize(). ?>
				</div>
			</div>
		</div>
	</div>

	<?php $spec_groups = inergix_product_spec_groups( $product ); ?>
	<?php if ( $spec_groups ) : ?>
		<div class="ix-product-section" id="Specifications">
			<h2 class="ix-section-title">Spécifications</h2>
			<div class="ix-product-specs">
				<?php foreach ( $spec_groups as $group ) : ?>
					<div class="ix-spec-group">
						<h3 class="ix-spec-title">
							<span class="ix-spec-icon"><?php echo ix_icon( $group['icon'], 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $group['title'] ); ?></span>
						</h3>
						<div class="ix-spec-table">
							<?php foreach ( $group['rows'] as $row ) : ?>
								<div class="ix-spec-row">
									<span class="ix-spec-label"><?php echo esc_html( $row['label'] ); ?></span>
									<span class="ix-spec-value"><?php echo esc_html( $row['value'] ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<div class="ix-product-section" id="Reviews">
		<h2 class="ix-section-title">Avis clients</h2>
		<div class="ix-product-reviews">
			<?php comments_template(); ?>
		</div>
	</div>

	<?php if ( $related ) : ?>
		<div class="ix-related">
			<div class="ix-related-head">
				<h2 class="ix-section-title">Vous aimerez aussi</h2>
				<div class="ix-related-arrows">
					<button type="button" class="ix-related-arrow" data-ix-related="prev" aria-label="Produits précédents"><?php echo ix_icon( 'arrow-left', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
					<button type="button" class="ix-related-arrow" data-ix-related="next" aria-label="Produits suivants"><?php echo ix_icon( 'arrow-right', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></button>
				</div>
			</div>
			<div class="ix-related-viewport">
				<ul class="ix-related-track" data-ix-related-track>
					<?php foreach ( $related as $related_product ) : ?>
						<?php inergix_shop_card( $related_product, 'ix-related-card' ); ?>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	<?php endif; ?>
</div>
