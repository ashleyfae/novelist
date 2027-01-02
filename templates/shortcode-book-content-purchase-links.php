<?php
/**
 * Displays the book's purchase links.
 *
 * Uses the link templates and separator from the Purchase Links settings.
 *
 * @package   novelist
 * @copyright Copyright (c) 2027, Ashley Gibson
 * @license   GPL2+
 */

$book           = new Novelist_Book( get_the_ID() );
$purchase_links = $book->get_formatted_purchase_links();

if ( empty( $purchase_links ) ) {
	return;
}

?>
<div class="novelist-book-purchase-links"><?php echo $purchase_links; ?></div>
