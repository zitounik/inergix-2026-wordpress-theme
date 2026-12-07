<?php
/**
 * Product card inside the archive loop.
 *
 * @package Inergix
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product instanceof WC_Product ) {
	$product = wc_get_product( get_the_ID() );
}

inergix_shop_card( $product );
