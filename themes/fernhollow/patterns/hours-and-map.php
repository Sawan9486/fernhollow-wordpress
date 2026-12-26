<?php
/**
 * Title: Opening hours and map
 * Slug: fernhollow/hours-and-map
 * Categories: fernhollow_sections
 * Description: The week’s hours with today marked, a map, the address and a photo of the street.
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Hours and place"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"backgroundColor":"linen","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull has-linen-background-color has-background" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"className":"fernhollow-split fernhollow-visit","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split fernhollow-visit"><!-- wp:group {"className":"fernhollow-flush is-5","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-flush is-5"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Hours and finding us', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"fernhollow-hours fernhollow-flush","backgroundColor":"oat","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-hours fernhollow-flush has-oat-background-color has-background"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-hours"} -->
<figure class="wp-block-table is-style-hours"><table><tbody><tr><th scope="row"><?php esc_html_e( 'Monday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 5:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Tuesday', 'fernhollow' ); ?></th><td><?php esc_html_e( '10:00 am to 7:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Wednesday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 5:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Thursday', 'fernhollow' ); ?></th><td><?php esc_html_e( '10:00 am to 7:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Friday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 3:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Saturday', 'fernhollow' ); ?></th><td><?php esc_html_e( '9:00 am to 2:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Sunday', 'fernhollow' ); ?></th><td><?php esc_html_e( 'Closed', 'fernhollow' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fernhollow-place is-7","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-place is-7"><!-- wp:group {"metadata":{"name":"Map"},"className":"fernhollow-map","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-map"><!-- wp:image {"metadata":{"name":"Map"},"sizeSlug":"full","linkDestination":"custom"} -->
<figure class="wp-block-image size-full"><a href="https://www.openstreetmap.org/directions?to=43.6640%2C-79.3330"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt=""/></a><figcaption class="wp-element-caption"><?php esc_html_e( 'Approximate location', 'fernhollow' ); ?></figcaption></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"fernhollow-map__street is-queen","fontSize":"xs"} -->
<p class="fernhollow-map__street is-queen has-xs-font-size"><?php esc_html_e( 'Queen Street East', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fernhollow-map__street is-dundas","fontSize":"xs"} -->
<p class="fernhollow-map__street is-dundas has-xs-font-size"><?php esc_html_e( 'Dundas Street East', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fernhollow-map__credit","fontSize":"xs"} -->
<p class="fernhollow-map__credit has-xs-font-size"><?php esc_html_e( '© OpenStreetMap contributors', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fernhollow-address","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-address"><!-- wp:group {"className":"fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-flush"><!-- wp:paragraph {"fontSize":"lg"} -->
<p class="has-lg-font-size"><?php esc_html_e( '1182 Kittredge Avenue', 'fernhollow' ); ?><br><?php esc_html_e( 'Toronto, ON M4M 9Z9', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-link"} -->
<p class="is-style-link"><a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>"><?php esc_html_e( 'Parking, transit and access', 'fernhollow' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"metadata":{"name":"Street photo"},"aspectRatio":"5/4","scale":"cover","focalPoint":{"x":0.3,"y":0.7},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-settle"} -->
<figure class="wp-block-image size-full fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:5/4;object-fit:cover;object-position:30% 70%"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
