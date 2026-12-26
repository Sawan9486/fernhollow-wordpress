<?php
/**
 * Title: Panel over a photo
 * Slug: fernhollow/panel-over-photo
 * Categories: fernhollow_sections
 * Description: A photo off the left edge with a warm panel over its lower corner.
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Nervous patients"},"align":"full","className":"fernhollow-overlap","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fernhollow-overlap" style="margin-top:0;margin-bottom:0;padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:image {"metadata":{"name":"Large photo"},"aspectRatio":"3/2","scale":"cover","focalPoint":{"x":0.5,"y":0.6},"sizeSlug":"full","linkDestination":"none","align":"full","className":"fernhollow-settle"} -->
<figure class="wp-block-image alignfull size-full fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/2;object-fit:cover;object-position:50% 60%"/></figure>
<!-- /wp:image -->

<!-- wp:group {"className":"fernhollow-overlap__panel","style":{"border":{"radius":"12px"}},"backgroundColor":"blush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-overlap__panel has-blush-background-color has-background" style="border-radius:12px"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'If you’re nervous', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Lots of our patients are. Tell us when you book and we’ll give you a longer appointment, explain each step before we do it, and agree a hand signal so you can stop at any time. You can bring someone with you.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/?longer' ) ); ?>"><?php esc_html_e( 'Book a longer first visit', 'fernhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
