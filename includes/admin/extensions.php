<?php
/**
 * Extensions Page
 *
 * @package   novelist
 * @copyright Copyright (c) 2016, Nose Graze Ltd.
 * @license   GPL2+
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Extensions Page
 *
 * Renders the extensions page content.
 *
 * @since 1.0.3
 * @return void
 */
function novelist_extensions_page() {
	?>
	<div id="novelist-extensions" class="wrap">
		<h1><?php esc_html_e( 'Extensions for Novelist', 'novelist' ); ?></h1>

		<div id="novelist-extensions-feed" class="theme-browser">
			<?php foreach ( novelist_get_extensions() as $extension ) : ?>
				<div class="theme novelist-extension">
					<h3><?php echo esc_html( $extension['name'] ); ?></h3>
					<p><?php echo esc_html( $extension['description'] ); ?></p>
					<a href="<?php echo esc_url( $extension['url'] ); ?>" class="button-secondary" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'More details about %s', 'novelist' ), $extension['name'] ) ); ?>"><?php esc_html_e( 'More Details', 'novelist' ); ?></a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}

/**
 * Get Extensions
 *
 * @since 1.4.1
 * @return array[] Each extension has a `name`, `description`, and `url`.
 */
function novelist_get_extensions() {
	return array(
		array(
			'name'        => __( 'Add-On Bundle', 'novelist' ),
			'description' => __( 'Get multiple add-ons at once for a discounted price.', 'novelist' ),
			'url'         => 'https://novelistplugin.com/downloads/add-on-bundle/',
		),
		array(
			'name'        => __( 'Authors', 'novelist' ),
			'description' => __( 'Adds support for multiple authors and creates an author directory.', 'novelist' ),
			'url'         => 'https://novelistplugin.com/downloads/authors/',
		),
		array(
			'name'        => __( 'Review Excerpts', 'novelist' ),
			'description' => __( 'Display excerpts from your favourite reviews.', 'novelist' ),
			'url'         => 'https://novelistplugin.com/downloads/review-excerpts/',
		),
		array(
			'name'        => __( 'ARC Requests', 'novelist' ),
			'description' => __( 'Accept and manage ARC requests from your readers.', 'novelist' ),
			'url'         => 'https://novelistplugin.com/downloads/arc-requests/',
		),
		array(
			'name'        => __( 'Events Calendar', 'novelist' ),
			'description' => __( 'Keep track of and display upcoming events.', 'novelist' ),
			'url'         => 'https://novelistplugin.com/downloads/events-calendar/',
		),
		array(
			'name'        => __( '3D Book Covers', 'novelist' ),
			'description' => __( 'Make your book covers 3-dimensional.', 'novelist' ),
			'url'         => 'https://novelistplugin.com/downloads/3d-covers/',
		),
	);
}
