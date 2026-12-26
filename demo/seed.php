<?php
/**
 * Fills a WordPress site with the Fernhollow demo content.
 *
 * Run it once WordPress is loaded and the Fernhollow theme is active. Running it
 * again puts the demo pages back as they were: it finds what it made before and
 * updates it, so nothing is ever doubled. Other content is left alone.
 *
 * The layouts and most of the words come from the theme's own patterns. This file
 * adds what a theme may not carry (the photos) and what repeats (the services).
 *
 * @package Fernhollow_Demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/image.php';

/** Marks everything this script makes, so it can find it again. */
const FERNHOLLOW_DEMO_KEY = '_fernhollow_demo';

/**
 * Reads the demo data once.
 *
 * @return array Services and photos.
 */
function fernhollow_demo_data() {
	static $data = null;
	if ( null === $data ) {
		$data = json_decode( file_get_contents( __DIR__ . '/content.json' ), true, 512, JSON_THROW_ON_ERROR );
		// The map isn't a photo, but it is placed like one.
		$data['photos']['map-leslieville'] = array(
			'file'         => 'map-leslieville.png',
			'alt'          => 'Map of Leslieville, with the clinic between Dundas Street East and Queen Street East. Opens directions.',
			'photographer' => 'OpenStreetMap contributors',
			'source'       => 'https://www.openstreetmap.org/copyright',
		);
	}
	return $data;
}

/**
 * Finds something this script made earlier.
 *
 * @param string $type Post type.
 * @param string $key  Its name in this script.
 * @return int Post ID, or 0.
 */
function fernhollow_demo_find( $type, $key ) {
	$found = get_posts(
		array(
			'post_type'   => $type,
			'post_status' => 'any',
			'numberposts' => 1,
			'fields'      => 'ids',
			'meta_key'    => FERNHOLLOW_DEMO_KEY,
			'meta_value'  => $key,
		)
	);
	return $found ? (int) $found[0] : 0;
}

/**
 * Makes or updates a page or synced pattern.
 *
 * @param string $key  Its name in this script.
 * @param array  $post Post fields.
 * @return int Post ID.
 */
function fernhollow_demo_save( $key, $post ) {
	$post += array(
		'ID'          => fernhollow_demo_find( $post['post_type'], $key ),
		'post_status' => 'publish',
		'meta_input'  => array(),
	);

	$post['meta_input'][ FERNHOLLOW_DEMO_KEY ] = $key;

	$id = wp_insert_post( wp_slash( $post ), true );
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( "Could not save {$key}: " . $id->get_error_message() );
	}
	return $id;
}

/**
 * Puts a picture in the media library, once.
 *
 * @param string $file File name in demo/photos.
 * @param string $alt  What is in the picture.
 * @param string $note Credit, kept in the description.
 * @return int Attachment ID.
 */
function fernhollow_demo_media( $file, $alt = '', $note = '' ) {
	$id = fernhollow_demo_find( 'attachment', $file );
	if ( $id && file_exists( (string) get_attached_file( $id ) ) ) {
		return $id;
	}

	$upload = wp_upload_bits( $file, null, file_get_contents( __DIR__ . '/photos/' . $file ) );
	if ( $upload['error'] ) {
		throw new RuntimeException( "Could not add {$file}: {$upload['error']}" );
	}

	$id = wp_insert_attachment(
		wp_slash(
			array(
				'post_title'     => ucfirst( str_replace( '-', ' ', pathinfo( $file, PATHINFO_FILENAME ) ) ),
				'post_content'   => $note,
				'post_mime_type' => $upload['type'],
				'meta_input'     => array(
					FERNHOLLOW_DEMO_KEY        => $file,
					'_wp_attachment_image_alt' => $alt,
				),
			)
		),
		$upload['file'],
		0,
		true
	);
	if ( is_wp_error( $id ) ) {
		throw new RuntimeException( "Could not add {$file}: " . $id->get_error_message() );
	}
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	return $id;
}

/**
 * Puts one of the photos in content.json in the media library, with its credit.
 *
 * @param string $photo Photo name in content.json.
 * @return int Attachment ID.
 */
function fernhollow_demo_picture( $photo ) {
	$info = fernhollow_demo_data()['photos'][ $photo ];
	return fernhollow_demo_media( $info['file'], $info['alt'], "{$info['photographer']}, {$info['source']}" );
}

/**
 * Puts a photo in an image block that holds the theme's placeholder.
 *
 * @param array      $block Parsed image block.
 * @param string     $photo Photo name in content.json.
 * @param array|null $focus Which part to keep, as [ x, y ] from 0 to 1.
 * @return array The block with the photo in it.
 */
function fernhollow_demo_photo( $block, $photo, $focus = null ) {
	$info = fernhollow_demo_data()['photos'][ $photo ];
	$id   = fernhollow_demo_picture( $photo );

	$html = $block['innerHTML'];
	if ( $focus ) {
		$block['attrs']['focalPoint'] = array(
			'x' => $focus[0],
			'y' => $focus[1],
		);

		$position = sprintf( 'object-position:%d%% %d%%', round( $focus[0] * 100 ), round( $focus[1] * 100 ) );
		$html     = preg_replace( '/object-position:[\d.]+% [\d.]+%/', $position, $html );
	}

	$tags = new WP_HTML_Tag_Processor( $html );
	$tags->next_tag( 'img' );
	$tags->set_attribute( 'src', wp_get_attachment_url( $id ) );
	$tags->set_attribute( 'alt', $info['alt'] );
	$tags->add_class( "wp-image-{$id}" );

	$block['attrs']['id']  = $id;
	$block['innerHTML']    = $tags->get_updated_html();
	$block['innerContent'] = array( $block['innerHTML'] );
	return $block;
}

/**
 * Makes the block that shows a synced pattern.
 *
 * @param int $id Pattern ID.
 * @return array Parsed block.
 */
function fernhollow_demo_synced( $id ) {
	return array(
		'blockName'    => 'core/block',
		'attrs'        => array( 'ref' => $id ),
		'innerBlocks'  => array(),
		'innerHTML'    => '',
		'innerContent' => array(),
	);
}

/**
 * Keeps the opening hours as one synced pattern.
 *
 * @param array $table Parsed table block from the theme's pattern.
 * @return int Pattern ID.
 */
function fernhollow_demo_hours( $table ) {
	static $id = 0;
	if ( ! $id ) {
		$id = fernhollow_demo_save(
			'opening-hours',
			array(
				'post_type'    => 'wp_block',
				'post_title'   => 'Opening hours',
				'post_content' => trim( serialize_block( $table ) ),
			)
		);
	}
	return $id;
}

/**
 * Turns a list of blocks into the finished ones: patterns are opened up, photos
 * replace placeholders, and sample service rows become the real, synced ones.
 *
 * @param array $blocks Parsed blocks.
 * @param array $photos Photo names, by the name of the image block they go in.
 *                      A name used twice on a page takes them in order.
 * @param array $rows   For each group of service rows, in order, the pattern IDs.
 * @param array $focus  Which part of a photo to keep, by image block name.
 * @return array Parsed blocks.
 */
function fernhollow_demo_fill( $blocks, $photos, &$rows, $focus = array() ) {
	$filled = array();
	foreach ( $blocks as $block ) {
		$name = $block['attrs']['metadata']['name'] ?? '';

		if ( 'core/pattern' === $block['blockName'] ) {
			$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $block['attrs']['slug'] );
			$inner   = parse_blocks( $pattern['content'] );
			array_push( $filled, ...fernhollow_demo_fill( $inner, $photos, $rows, $focus ) );
			continue;
		}

		// The week's hours are one synced pattern: change them once and every page follows.
		if ( 'core/table' === $block['blockName'] && str_contains( $block['attrs']['className'] ?? '', 'is-style-hours' ) ) {
			$block = fernhollow_demo_synced( fernhollow_demo_hours( $block ) );
		}

		if ( 'core/image' === $block['blockName'] && isset( $photos[ $name ] ) ) {
			$block = fernhollow_demo_photo( $block, $photos[ $name ], $focus[ $name ] ?? null );
		} elseif ( 'Service rows' === $name ) {
			$ids                   = array_shift( $rows );
			$block['innerBlocks']  = array();
			$block['innerContent'] = array( '<div class="wp-block-group fernhollow-rows">' );
			foreach ( $ids as $index => $id ) {
				if ( $index ) {
					$block['innerContent'][] = "\n\n";
				}
				$block['innerContent'][] = null;
				$block['innerBlocks'][]  = fernhollow_demo_synced( $id );
			}
			$block['innerContent'][] = '</div>';
		} elseif ( $block['innerBlocks'] ) {
			$block['innerBlocks'] = fernhollow_demo_fill( $block['innerBlocks'], $photos, $rows, $focus );
		}
		$filled[] = $block;
	}
	return $filled;
}

/**
 * Builds page content from one of the theme's patterns.
 *
 * @param string $slug   Pattern name without the theme's prefix.
 * @param array  $photos Photo names, by image block name.
 * @param array  $rows   Pattern IDs for each group of service rows.
 * @param array  $focus  Focal points, by image block name.
 * @return string Block markup.
 */
function fernhollow_demo_page( $slug, $photos, $rows, $focus = array() ) {
	$blocks = parse_blocks( '<!-- wp:pattern {"slug":"fernhollow/' . $slug . '"} /-->' );
	return trim( serialize_blocks( fernhollow_demo_fill( $blocks, $photos, $rows, $focus ) ) );
}

/**
 * Replaces one piece of text, and stops if the theme's pattern no longer has it.
 *
 * @param string $content Block markup.
 * @param string $from    Text to find.
 * @param string $to      Text to put there.
 * @return string Block markup.
 */
function fernhollow_demo_swap( $content, $from, $to ) {
	if ( 1 !== substr_count( $content, $from ) ) {
		throw new RuntimeException( "Expected this once in the pattern: {$from}" );
	}
	return str_replace( $from, $to, $content );
}

/**
 * Cuts the block that contains a piece of text.
 *
 * @param string $content Block markup.
 * @param string $block   Block name, such as "paragraph".
 * @param string $text    Text inside it.
 * @return string Block markup without that block.
 */
function fernhollow_demo_cut( $content, $block, $text ) {
	$middle = '(?:(?!<!-- \/wp:' . $block . ' ).)*?';
	$cut    = preg_replace( "/<!-- wp:{$block} (?:(?!<!-- wp:{$block} ).)*?" . preg_quote( $text, '/' ) . $middle . "<!-- \/wp:{$block} -->\s*/s", '', $content, 1, $count );
	if ( 1 !== $count ) {
		throw new RuntimeException( "Expected a {$block} with: {$text}" );
	}
	return $cut;
}

/**
 * Writes a price as people here do: $1,250.
 *
 * @param int $amount Whole dollars.
 * @return string Price.
 */
function fernhollow_demo_price( $amount ) {
	return '$' . number_format( $amount );
}

/**
 * The block that holds a service's starting price.
 *
 * @param array $service The service.
 * @return string Block markup.
 */
function fernhollow_demo_price_block( $service ) {
	return "<!-- wp:paragraph -->\n<p>" . fernhollow_demo_price( $service['from'] ) . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * The words of one service page, from the theme's pattern and its sample service.
 *
 * @param array $service The service.
 * @param array $sample  The service the pattern was written with.
 * @param array $related Pattern IDs of the other services in its group.
 * @param int   $price   Pattern ID of its price.
 * @return string Block markup.
 */
function fernhollow_demo_service( $service, $sample, $related, $price ) {
	$content = fernhollow_demo_page(
		'page-service',
		array( 'Service photo' => $service['photo'] ),
		array( $related ),
		array( 'Service photo' => $service['photoFocus'] )
	);

	foreach ( array( 'summary', 'whatItIs', 'afterwards', 'cost' ) as $field ) {
		$content = fernhollow_demo_swap( $content, esc_html( $sample[ $field ] ), esc_html( $service[ $field ] ) );
	}

	$facts = static function ( $of ) {
		return array( $of['time'], $of['insuranceCovers'] );
	};
	foreach ( array_combine( $facts( $sample ), $facts( $service ) ) as $from => $to ) {
		$content = fernhollow_demo_swap( $content, '<td>' . esc_html( $from ) . '</td>', '<td>' . esc_html( $to ) . '</td>' );
	}

	$content = fernhollow_demo_swap( $content, fernhollow_demo_price_block( $sample ), serialize_block( fernhollow_demo_synced( $price ) ) );

	$steps = static function ( $of ) {
		return implode(
			"\n\n",
			array_map(
				static function ( $step ) {
					$step = str_replace( "\u{a0}", '&nbsp;', esc_html( $step ) );
					return "<!-- wp:list-item -->\n<li>{$step}</li>\n<!-- /wp:list-item -->";
				},
				$of['whatHappens']
			)
		);
	};

	$content = fernhollow_demo_swap( $content, $steps( $sample ), $steps( $service ) );

	if ( isset( $service['whatHappensNote'] ) ) {
		$content = fernhollow_demo_swap( $content, esc_html( $sample['whatHappensNote'] ), esc_html( $service['whatHappensNote'] ) );
	} else {
		$content = fernhollow_demo_cut( $content, 'paragraph', esc_html( $sample['whatHappensNote'] ) );
	}

	// For a visit that shouldn't wait for a form, the button calls instead.
	if ( ! empty( $service['phoneFirst'] ) ) {
		$content = fernhollow_demo_cut( $content, 'paragraph', 'Or call' );
		$content = fernhollow_demo_swap(
			$content,
			'href="' . esc_url( home_url( '/book/' ) ) . '">Book a first visit',
			'href="tel:+14165550142">Call (416)&nbsp;555-0142'
		);
	}

	$titles = array(
		'Check-ups'    => 'Other check-ups',
		'Fixing teeth' => 'Other ways we fix teeth',
	);
	if ( $related ) {
		$content = fernhollow_demo_swap( $content, $titles[ $sample['group'] ], $titles[ $service['group'] ] );
	} else {
		// The related services are the last block, and there are none.
		$blocks  = array_filter( parse_blocks( $content ), static fn( $block ) => 'Related services' !== ( $block['attrs']['metadata']['name'] ?? '' ) );
		$content = trim( serialize_blocks( $blocks ) );
	}
	return $content;
}

/**
 * The photo credits page, from the list in content.json.
 *
 * @return string Block markup.
 */
function fernhollow_demo_credits() {
	$items = '';
	foreach ( fernhollow_demo_data()['photos'] as $photo => $info ) {
		if ( ! isset( $info['usedOn'] ) ) {
			continue;
		}
		$id     = fernhollow_demo_picture( $photo );
		$items .= sprintf(
			'<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:image {"id":%1$d,"sizeSlug":"thumbnail","linkDestination":"none"} -->
<figure class="wp-block-image size-thumbnail"><img src="%2$s" alt="%3$s" class="wp-image-%1$d"/></figure>
<!-- /wp:image -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-link"} -->
<p class="is-style-link"><a href="%4$s">%5$s</a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"sm"} -->
<p class="has-ink-muted-color has-text-color has-sm-font-size">Unsplash. Used on: %6$s.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

',
			$id,
			esc_url( wp_get_attachment_image_url( $id, 'thumbnail' ) ),
			esc_attr( $info['alt'] ),
			esc_url( $info['source'] ),
			esc_html( $info['photographer'] ),
			esc_html( $info['usedOn'] )
		);
	}

	return '<!-- wp:group {"metadata":{"name":"Photo credits"},"className":"fernhollow-reading","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-reading"><!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lg"} -->
<p class="has-ink-muted-color has-text-color has-lg-font-size">Every photo here is stock, used under a free licence. The clinic and its people are made up, so none of these show them.</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fernhollow-credits","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-credits">' . trim( $items ) . '</div>
<!-- /wp:group -->

<!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size">Map, type and icons</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The map of Leslieville is drawn from OpenStreetMap data, <a href="https://www.openstreetmap.org/copyright">© OpenStreetMap contributors</a>.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Young Serif and Atkinson Hyperlegible Next, both under the SIL Open Font License.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Phosphor Icons, under the MIT licence.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->';
}

/**
 * Fills the site.
 *
 * @return void
 */
function fernhollow_demo_seed() {
	if ( 'fernhollow' !== get_template() ) {
		throw new RuntimeException( 'Activate the Fernhollow theme first.' );
	}

	// Saved as an administrator, so WordPress doesn't strip the blocks' styles.
	$admins = get_users(
		array(
			'role'   => 'administrator',
			'number' => 1,
			'fields' => 'ID',
		)
	);
	wp_set_current_user( (int) $admins[0] );

	update_option( 'blogname', 'Fernhollow Dental' );
	update_option( 'blogdescription', 'Unhurried dentistry for the whole family' );
	update_option( 'timezone_string', 'America/Toronto' );
	// Pictures of people who comment would come from another site, and nobody comments here.
	update_option( 'show_avatars', 0 );

	// Canadian English. WordPress only takes a language whose translation it has, but
	// for English the page's language is all that matters, so nothing needs downloading.
	$canadian = static fn() => 'en_CA';
	add_filter( 'sanitize_option_WPLANG', $canadian );
	update_option( 'WPLANG', 'en_CA' );
	remove_filter( 'sanitize_option_WPLANG', $canadian );
	update_option( 'site_icon', fernhollow_demo_media( 'site-icon.png' ) );

	global $wp_rewrite;
	$wp_rewrite->set_permalink_structure( '/%postname%/' );

	$services = array_column( fernhollow_demo_data()['services'], null, 'slug' );
	$sample   = $services['root-canal'];

	// Each price is a synced pattern of its own, inside the service's line and on its
	// page: change it once and it is right everywhere. The line is a synced pattern too.
	$row    = WP_Block_Patterns_Registry::get_instance()->get_registered( 'fernhollow/service-row' )['content'];
	$rows   = array();
	$prices = array();
	foreach ( $services as $slug => $service ) {
		$prices[ $slug ] = fernhollow_demo_save(
			"price-{$slug}",
			array(
				'post_type'    => 'wp_block',
				'post_title'   => 'Price: ' . $service['name'],
				'post_content' => fernhollow_demo_price_block( $service ),
			)
		);

		$content = fernhollow_demo_swap( $row, fernhollow_demo_price_block( $sample ), serialize_block( fernhollow_demo_synced( $prices[ $slug ] ) ) );
		foreach (
			array(
				home_url( '/services/root-canal/' ) => home_url( "/services/{$slug}/" ),
				$sample['name']                     => $service['name'],
				$sample['summary']                  => $service['summary'],
			) as $from => $to
		) {
			$content = fernhollow_demo_swap( $content, esc_html( $from ), esc_html( $to ) );
		}
		$rows[ $slug ] = fernhollow_demo_save(
			"row-{$slug}",
			array(
				'post_type'    => 'wp_block',
				'post_title'   => 'Service row: ' . $service['name'],
				'post_content' => trim( $content ),
			)
		);
	}

	$in_group = static function ( $group, $except = '' ) use ( $services, $rows ) {
		$slugs = array_keys( array_filter( $services, static fn( $service ) => $group === $service['group'] && $except !== $service['slug'] ) );
		return array_values( array_intersect_key( $rows, array_flip( $slugs ) ) );
	};

	$designed = array(
		'post_type'      => 'page',
		'comment_status' => 'closed',
		'meta_input'     => array( '_wp_page_template' => 'page-designed' ),
	);

	$home = fernhollow_demo_save(
		'home',
		$designed + array(
			'post_title'   => 'Home',
			'post_name'    => 'home',
			'post_excerpt' => 'A family clinic in Leslieville, Toronto. We explain what we see, tell you the cost before we start, and never rush you out of the chair.',
			'post_content' => fernhollow_demo_page(
				'page-home',
				array(
					'Lead photo'   => 'sunlit-wall',
					'Tall photo'   => 'waiting-corner',
					'Wide photo'   => 'treatment-room',
					'Large photo'  => 'tea',
					'Map'          => 'map-leslieville',
					'Street photo' => 'street-in-autumn',
				),
				array( array_values( $rows ) )
			),
		)
	);
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $home );

	$list = fernhollow_demo_save(
		'services',
		$designed + array(
			'post_title'   => 'Services and fees',
			'post_name'    => 'services',
			'post_excerpt' => 'What we do and what it costs, from check-ups to crowns. Starting prices in Canadian dollars, confirmed before any treatment.',
			'post_content' => fernhollow_demo_page(
				'page-services',
				array( 'Tall photo' => 'toothbrush' ),
				array_map( $in_group, array( 'Check-ups', 'Fixing teeth', 'Cosmetic', 'Children' ) )
			),
		)
	);

	$order = 0;
	foreach ( $services as $slug => $service ) {
		$id = fernhollow_demo_save(
			"service-{$slug}",
			$designed + array(
				'post_title'   => $service['name'],
				'post_name'    => $slug,
				'post_parent'  => $list,
				'menu_order'   => ++$order,
				'post_excerpt' => $service['summary'],
				'post_content' => fernhollow_demo_service( $service, $sample, $in_group( $service['group'], $slug ), $prices[ $slug ] ),
			)
		);
		set_post_thumbnail( $id, fernhollow_demo_picture( $service['photo'] ) );
	}

	$pages = array(
		'team'         => array(
			'title'   => 'The people you’ll meet',
			'excerpt' => 'Three dentists, a hygienist and two people at the front desk. Six of us, eight languages between us.',
			'photos'  => array(
				'Wide photo' => 'treatment-room',
				'Tall photo' => 'front-counter',
				'Side photo' => 'waiting-corner',
			),
			'share'   => 'front-counter',
		),
		'new-patients' => array(
			'title'   => 'New patients, insurance and CDCP',
			'excerpt' => 'What to bring to your first visit, how direct billing and payment plans work, and how we handle the Canadian Dental Care Plan.',
			'photos'  => array(
				'Tall photo'   => 'waiting-corner',
				'Street photo' => 'school-crossing',
			),
			'share'   => 'waiting-corner',
		),
		'visit'        => array(
			'title'   => 'Hours and finding us',
			'excerpt' => 'Open Monday to Saturday, until 7 pm on Tuesdays and Thursdays. Streetcar, parking, bike rings and step-free access in Leslieville.',
			'photos'  => array(
				'Map'        => 'map-leslieville',
				'Side photo' => 'bicycle',
				'Wide photo' => 'houses',
			),
			'share'   => 'bicycle',
		),
		'book'         => array(
			'title'   => 'Book a first visit',
			'excerpt' => 'Tell us which days suit you and we’ll call or email within one working day to confirm a time.',
			'share'   => 'notebook',
		),
		'privacy'      => array(
			'title'   => 'Privacy',
			'excerpt' => 'What we keep when you send a booking request, for how long, and how to delete it.',
			'share'   => 'linen-curtain',
		),
	);
	$none  = array();
	foreach ( $pages as $slug => $page ) {
		$content = fernhollow_demo_page( "page-{$slug}", $page['photos'] ?? array(), $none );
		if ( 'book' === $slug && WP_Block_Type_Registry::get_instance()->is_registered( 'fernhollow/request-form' ) ) {
			$content = preg_replace( '/<!-- wp:group \{"metadata":\{"name":"Form"\}.*?<!-- \/wp:group -->/s', '<!-- wp:fernhollow/request-form /-->', $content, 1 );
		}
		$ids[ $slug ] = fernhollow_demo_save(
			$slug,
			$designed + array(
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_excerpt' => $page['excerpt'],
				'post_content' => $content,
			)
		);
		set_post_thumbnail( $ids[ $slug ], fernhollow_demo_picture( $page['share'] ) );
	}
	update_option( 'wp_page_for_privacy_policy', $ids['privacy'] );

	$credits = fernhollow_demo_save(
		'credits',
		$designed + array(
			'post_title'   => 'Photo credits',
			'post_name'    => 'credits',
			'post_excerpt' => 'Who took the photos on this site, and the map, fonts and icons we use.',
			'post_content' => fernhollow_demo_credits(),
		)
	);
	set_post_thumbnail( $credits, fernhollow_demo_picture( 'porcelain' ) );
	set_post_thumbnail( $home, fernhollow_demo_picture( 'sunlit-wall' ) );
	set_post_thumbnail( $list, fernhollow_demo_picture( 'toothbrush' ) );

	flush_rewrite_rules();
}

fernhollow_demo_seed();
