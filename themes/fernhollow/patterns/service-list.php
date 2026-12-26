<?php
/**
 * Title: Services with prices
 * Slug: fernhollow/service-list
 * Categories: fernhollow_sections
 * Description: A heading and wide photo over a two-column list of services.
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Services"},"align":"full","className":"fernhollow-services","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fernhollow-services" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"className":"fernhollow-services__intro","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-services__intro"><!-- wp:group {"className":"fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-flush"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What we do', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"is-style-link"} -->
<p class="is-style-link"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'All services and fees', 'fernhollow' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"metadata":{"name":"Wide photo"},"aspectRatio":"16/9","scale":"cover","focalPoint":{"x":0.5,"y":0.7},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-settle"} -->
<figure class="wp-block-image size-full fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:16/9;object-fit:cover;object-position:50% 70%"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Service rows"},"className":"fernhollow-rows","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-rows"><!-- wp:pattern {"slug":"fernhollow/service-row"} /-->

<!-- wp:pattern {"slug":"fernhollow/service-row"} /-->

<!-- wp:pattern {"slug":"fernhollow/service-row"} /-->

<!-- wp:pattern {"slug":"fernhollow/service-row"} /--></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
