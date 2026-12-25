<?php
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
?>
<div class="hp-listing-package__price"><?php echo $listing_package->display_product__price(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Price HTML, escaped by WooCommerce. ?></div>
