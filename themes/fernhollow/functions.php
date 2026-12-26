<?php
/**
 * Fernhollow functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

if ( ! function_exists( 'fernhollow_setup' ) ) :
	/**
	 * Makes the editors show pages as visitors see them.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @return void
	 */
	function fernhollow_setup() {
		add_editor_style( 'style.css' );

		// Pages open in the editor as visitors see them, with the header and footer
		// around the page. Otherwise WordPress adds a title that isn't on the page.
		add_post_type_support( 'page', 'editor', array( 'default-mode' => 'template-locked' ) );
	}
endif;
add_action( 'init', 'fernhollow_setup' );

if ( ! function_exists( 'fernhollow_enqueue_assets' ) ) :
	/**
	 * Enqueues the stylesheet and the one small script.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @return void
	 */
	function fernhollow_enqueue_assets() {
		$version = wp_get_theme( get_template() )->get( 'Version' );

		wp_enqueue_style( 'fernhollow-style', get_parent_theme_file_uri( 'style.css' ), array(), $version );

		wp_enqueue_script(
			'fernhollow-view',
			get_parent_theme_file_uri( 'assets/js/view.js' ),
			array(),
			$version,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
		wp_add_inline_script(
			'fernhollow-view',
			'window.fernhollowView = ' . wp_json_encode(
				array(
					'timeZone' => wp_timezone_string(),
					'today'    => __( 'Today', 'fernhollow' ),
				)
			) . ';',
			'before'
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'fernhollow_enqueue_assets' );

if ( ! function_exists( 'fernhollow_preload_fonts' ) ) :
	/**
	 * Preloads the two Latin font files. Body text uses `font-display: optional`,
	 * so without this a first visit would often keep the stand-in font.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @param array $resources Resources to preload.
	 * @return array Resources with the fonts added.
	 */
	function fernhollow_preload_fonts( $resources ) {
		foreach ( array( 'young-serif-latin', 'atkinson-hyperlegible-next-latin' ) as $file ) {
			$resources[] = array(
				'href'        => get_parent_theme_file_uri( "assets/fonts/{$file}.woff2" ),
				'as'          => 'font',
				'type'        => 'font/woff2',
				'crossorigin' => 'anonymous',
			);
		}
		return $resources;
	}
endif;
add_filter( 'wp_preload_resources', 'fernhollow_preload_fonts' );

if ( ! function_exists( 'fernhollow_register_block_styles' ) ) :
	/**
	 * Registers the looks an editor can pick in a block's Styles panel.
	 * Their CSS is in style.css.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @return void
	 */
	function fernhollow_register_block_styles() {
		$styles = array(
			'core/paragraph' => array(
				'link'     => __( 'Link on its own line', 'fernhollow' ),
				'phone'    => __( 'Phone link', 'fernhollow' ),
				'back'     => __( 'Back link', 'fernhollow' ),
				'monogram' => __( 'Initials in a circle', 'fernhollow' ),
			),
			'core/list'      => array(
				'steps'        => __( 'Numbered steps', 'fernhollow' ),
				'steps-across' => __( 'Numbered steps, in a row', 'fernhollow' ),
				'ruled'        => __( 'Lines between', 'fernhollow' ),
				'plain-links'  => __( 'Links without bullets', 'fernhollow' ),
				'facts'        => __( 'Facts with icons', 'fernhollow' ),
				'tags'         => __( 'Small labels', 'fernhollow' ),
			),
			'core/table'     => array(
				'hours' => __( 'Opening hours, today marked', 'fernhollow' ),
			),
			'core/image'     => array(
				'fern' => __( 'With a drawn fern', 'fernhollow' ),
			),
			'core/group'     => array(
				'service-row' => __( 'Service row', 'fernhollow' ),
			),
		);

		foreach ( $styles as $block => $block_styles ) {
			foreach ( $block_styles as $name => $label ) {
				register_block_style(
					$block,
					array(
						'name'  => $name,
						'label' => $label,
					)
				);
			}
		}
	}
endif;
add_action( 'init', 'fernhollow_register_block_styles' );

if ( ! function_exists( 'fernhollow_register_pattern_categories' ) ) :
	/**
	 * Registers the pattern categories.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @return void
	 */
	function fernhollow_register_pattern_categories() {
		register_block_pattern_category( 'fernhollow_sections', array( 'label' => __( 'Fernhollow: sections', 'fernhollow' ) ) );
		register_block_pattern_category( 'fernhollow_pages', array( 'label' => __( 'Fernhollow: whole pages', 'fernhollow' ) ) );
	}
endif;
add_action( 'init', 'fernhollow_register_pattern_categories' );

if ( ! function_exists( 'fernhollow_mark_current_link' ) ) :
	/**
	 * Marks the menu link of the page being viewed, and of the section it is in.
	 *
	 * WordPress marks links chosen from its page list, but not links typed as an
	 * address, which is what a theme's menu has to start with.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @param string $content The rendered link.
	 * @param array  $block   The parsed block.
	 * @return string The link, with `aria-current` where it applies.
	 */
	function fernhollow_mark_current_link( $content, $block ) {
		if ( empty( $block['attrs']['url'] ) || ! is_page() || is_front_page() ) {
			return $content;
		}

		$link    = untrailingslashit( (string) strtok( $block['attrs']['url'], '?#' ) );
		$page_id = get_queried_object_id();
		$current = null;

		if ( untrailingslashit( get_permalink( $page_id ) ) === $link ) {
			$current = 'page';
		} else {
			foreach ( get_post_ancestors( $page_id ) as $ancestor ) {
				if ( untrailingslashit( get_permalink( $ancestor ) ) === $link ) {
					$current = 'true';
				}
			}
		}

		if ( null === $current ) {
			return $content;
		}

		$tags = new WP_HTML_Tag_Processor( $content );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'aria-current', $current );
		}
		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/navigation-link', 'fernhollow_mark_current_link', 10, 2 );

if ( ! function_exists( 'fernhollow_photo_loading' ) ) :
	/**
	 * Says which photos to load at once and how large.
	 *
	 * WordPress loads the first three pictures of a page at once, whether or not a
	 * phone shows them, and takes each to be as wide as the window. Here only a page's
	 * lead photo loads at once. The others wait until they are near, and browsers then
	 * pick the size that fits their place.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @param string $content The rendered image block.
	 * @param array  $block   The parsed block.
	 * @return string The image block.
	 */
	function fernhollow_photo_loading( $content, $block ) {
		$tags = new WP_HTML_Tag_Processor( $content );
		if ( ! $tags->next_tag( 'img' ) ) {
			return $content;
		}

		$classes = explode( ' ', $block['attrs']['className'] ?? '' );
		if ( in_array( 'fernhollow-lead', $classes, true ) ) {
			$tags->set_attribute( 'loading', 'eager' );
			$tags->set_attribute( 'fetchpriority', 'high' );
			$tags->set_attribute( 'sizes', in_array( 'is-7', $classes, true ) ? '(min-width: 1024px) 60vw, 100vw' : '(min-width: 1200px) 1152px, 100vw' );
		} else {
			$tags->set_attribute( 'loading', 'lazy' );
		}
		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/image', 'fernhollow_photo_loading', 10, 2 );

if ( ! function_exists( 'fernhollow_text_width' ) ) :
	/**
	 * Estimates how wide a piece of heading type is, a little on the wide side.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @param string $text Text.
	 * @return float Width in ems of the heading font.
	 */
	function fernhollow_text_width( $text ) {
		$narrow = preg_match_all( '/[iljtfrI.,\'’:;!()-]/u', $text );
		$wide   = preg_match_all( '/[mwMW&]/u', $text );
		$tall   = preg_match_all( '/[A-HJ-LN-VX-Z0-9]/u', $text );
		$spaces = preg_match_all( '/\s/u', $text );
		$rest   = mb_strlen( $text ) - $narrow - $wide - $tall - $spaces;

		return round( 1.08 * ( 0.36 * $narrow + 0.95 * $wide + 0.72 * $tall + 0.28 * $spaces + 0.62 * $rest ), 2 );
	}
endif;

if ( ! function_exists( 'fernhollow_keep_last_words' ) ) :
	/**
	 * Stops a heading from ending on one lone word, whatever the owner types.
	 *
	 * `text-wrap: balance` shares words out evenly, but still leaves short headings
	 * with one word on the last line. This ties the last two words together, and tells
	 * the stylesheet how wide they are, so it can make the type a little smaller on a
	 * phone too narrow for them.
	 *
	 * @since Fernhollow 0.1.0
	 *
	 * @param string $content The rendered heading.
	 * @return string The heading.
	 */
	function fernhollow_keep_last_words( $content ) {
		$text  = trim( html_entity_decode( wp_strip_all_tags( $content ), ENT_QUOTES, 'UTF-8' ) );
		$words = preg_split( '/\s+/u', $text );
		if ( ! is_array( $words ) || count( $words ) < 2 ) {
			return $content;
		}

		// Two very long words may part: on a phone the type would get too small.
		$width = fernhollow_text_width( implode( ' ', array_slice( $words, -2 ) ) );

		// A short heading stays whole. Broken, it would leave one word on the first line.
		$whole = fernhollow_text_width( $text );
		if ( $whole <= 9.5 ) {
			$width = $whole;
		}
		if ( $width > 14 ) {
			return $content;
		}

		$content = (string) preg_replace( '/\s+(?=[^\s<>]+\s*(?:<\/[a-z0-9]+>\s*)+$)/i', '&nbsp;', $content, 1 );

		$tags = new WP_HTML_Tag_Processor( $content );
		if ( $tags->next_tag() ) {
			$style = $tags->get_attribute( 'style' );
			$tags->set_attribute( 'style', ( is_string( $style ) && '' !== $style ? rtrim( $style, '; ' ) . ';' : '' ) . "--fernhollow-ems:{$width}" );
		}
		return $tags->get_updated_html();
	}
endif;
add_filter( 'render_block_core/heading', 'fernhollow_keep_last_words' );
add_filter( 'render_block_core/post-title', 'fernhollow_keep_last_words' );
