<?php
/**
 * Title: Visit page
 * Slug: fernhollow/page-visit
 * Categories: fernhollow_pages
 * Description: The week’s hours, the address, a map, getting here and accessibility.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"Hours and address"},"className":"fernhollow-split fernhollow-find","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split fernhollow-find"><!-- wp:post-title {"level":1} /-->

<!-- wp:group {"metadata":{"name":"Hours"},"className":"fernhollow-hours-large","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-hours-large"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-hours"} -->
<figure class="wp-block-table is-style-hours"><table><tbody><tr><th scope="row"><?php esc_html_e( 'Monday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 5:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Tuesday', 'fernhollow' ); ?></th><td><?php esc_html_e( '10:00 am to 7:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Wednesday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 5:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Thursday', 'fernhollow' ); ?></th><td><?php esc_html_e( '10:00 am to 7:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Friday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 3:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Saturday', 'fernhollow' ); ?></th><td><?php esc_html_e( '9:00 am to 2:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Sunday', 'fernhollow' ); ?></th><td><?php esc_html_e( 'Closed', 'fernhollow' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Address"},"className":"fernhollow-find__address fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-find__address fernhollow-flush"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Where we are', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"lg"} -->
<p class="has-lg-font-size"><?php esc_html_e( 'Fernhollow Dental', 'fernhollow' ); ?><br><?php esc_html_e( '1182 Kittredge Avenue', 'fernhollow' ); ?><br><?php esc_html_e( 'Toronto, ON M4M 9Z9', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-phone"} -->
<p class="is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( '(416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php echo wp_kses_post( __( 'Closed on Ontario statutory holidays. If you’re in pain when we’re closed, call <a href="tel:+14165550142">(416)&nbsp;555-0142</a> for our on-call message.', 'fernhollow' ) ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Map and directions"},"className":"fernhollow-around","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-around"><!-- wp:group {"metadata":{"name":"Map"},"className":"fernhollow-map","layout":{"type":"default"}} -->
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

<!-- wp:image {"metadata":{"name":"Side photo"},"aspectRatio":"3/5","scale":"cover","focalPoint":{"x":0.4,"y":0.6},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-settle"} -->
<figure class="wp-block-image size-full fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/5;object-fit:cover;object-position:40% 60%"/></figure>
<!-- /wp:image -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://www.openstreetmap.org/directions?to=43.6640%2C-79.3330"><?php esc_html_e( 'Get directions', 'fernhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Street and access"},"align":"full","className":"fernhollow-street","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull fernhollow-street"><!-- wp:image {"metadata":{"name":"Wide photo"},"aspectRatio":"3/2","scale":"cover","focalPoint":{"x":0.5,"y":0.6},"sizeSlug":"full","linkDestination":"none","align":"full"} -->
<figure class="wp-block-image alignfull size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/2;object-fit:cover;object-position:50% 60%"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fernhollow-street__panel","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-street__panel"><!-- wp:group {"metadata":{"name":"Getting here"},"className":"fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-flush"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Getting here', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-facts"} -->
<ul class="wp-block-list is-style-facts"><!-- wp:list-item {"className":"is-icon-train"} -->
<li class="is-icon-train"><?php esc_html_e( 'Five minutes’ walk from the Queen Street East streetcar.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-car"} -->
<li class="is-icon-car"><?php esc_html_e( 'Paid street parking on Kittredge Avenue and a municipal lot behind the clinic.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item {"className":"is-icon-bicycle"} -->
<li class="is-icon-bicycle"><?php esc_html_e( 'Bike rings outside the front window.', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Accessibility"},"className":"fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-flush"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Accessibility', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-facts"} -->
<ul class="wp-block-list is-style-facts"><!-- wp:list-item {"className":"is-icon-wheelchair"} -->
<li class="is-icon-wheelchair"><?php esc_html_e( 'Step-free entrance', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Ground-floor treatment rooms', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Accessible washroom', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Tell us if you need anything else and we’ll set it up.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
