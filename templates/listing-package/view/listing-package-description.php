<?php
// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

if ( $listing_package->get_description() ) :
	?>
	<div class="hp-listing-package__description"><?php echo $listing_package->display_description(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized on save (packages are edited in the back-end, where HTML is filtered by WordPress), then formatted by the_content filter like post content. ?></div>
	<?php
endif;
