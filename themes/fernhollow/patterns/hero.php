<?php
/**
 * Title: Opening section with lead photo
 * Slug: fernhollow/hero
 * Categories: fernhollow_sections
 * Description: Headline, two sentences, one button and a phone link beside a photo that runs off the right edge.
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Opening"},"align":"full","className":"fernhollow-hero","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fernhollow-hero" style="margin-top:0;margin-bottom:0"><!-- wp:group {"className":"fernhollow-split","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split"><!-- wp:group {"className":"fernhollow-hero__text fernhollow-flush is-5","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-hero__text fernhollow-flush is-5"><!-- wp:heading {"level":1,"fontSize":"display"} -->
<h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Unhurried dentistry for the whole family.', 'fernhollow' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lg"} -->
<p class="has-ink-muted-color has-text-color has-lg-font-size"><?php esc_html_e( 'We’re a family clinic in Leslieville. We explain what we see, tell you the cost before we start, and never rush you out of the chair.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><?php esc_html_e( 'Book a first visit', 'fernhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-phone"} -->
<p class="is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( 'Or call (416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"metadata":{"name":"Lead photo"},"aspectRatio":"3/2","scale":"cover","focalPoint":{"x":0.36,"y":0.5},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-hero__photo fernhollow-lead is-7 is-style-fern"} -->
<figure class="wp-block-image size-full fernhollow-hero__photo fernhollow-lead is-7 is-style-fern"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/2;object-fit:cover;object-position:36% 50%"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
