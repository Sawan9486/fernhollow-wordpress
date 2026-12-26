<?php
/**
 * What search engines and shared links show: a page's description and picture.
 *
 * The description is the page's excerpt and the picture its featured image. Both are
 * in the editor's Page panel.
 *
 * @package Fernhollow_Clinic
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	static function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);

/**
 * Prints the details in the head of a page.
 *
 * @return void
 */
function fernhollow_clinic_page_details() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_queried_object();
	$text = has_excerpt( $post ) ? wp_strip_all_tags( $post->post_excerpt ) : '';
	if ( '' !== $text ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $text ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $text ) );
	}
	printf( '<meta property="og:type" content="website">' . "\n" );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( get_permalink( $post ) ) );

	$image = wp_get_attachment_image_src( (int) get_post_thumbnail_id( $post ), 'large' );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image[0] ) );
		printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $image[1] );
		printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $image[2] );
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}
add_action( 'wp_head', 'fernhollow_clinic_page_details', 5 );
