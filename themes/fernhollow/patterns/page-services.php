<?php
/**
 * Title: Services list page
 * Slug: fernhollow/page-services
 * Categories: fernhollow_pages
 * Description: Every service with its starting price, in groups, beside a tall photo.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"Services list"},"className":"fernhollow-split fernhollow-list-page","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split fernhollow-list-page"><!-- wp:group {"className":"fernhollow-flush is-7","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-flush is-7"><!-- wp:post-title {"level":1} /-->

<!-- wp:group {"metadata":{"name":"Note about prices"},"className":"fernhollow-callout","backgroundColor":"blush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-callout has-blush-background-color has-background"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Our fees follow the current Ontario Dental Association suggested fee guide. The prices below are starting points. We’ll confirm the exact cost after your exam, before any treatment.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Check-ups', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Service rows"},"className":"fernhollow-rows","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-rows"><!-- wp:pattern {"slug":"fernhollow/service-row"} /--></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Fixing teeth', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Service rows"},"className":"fernhollow-rows","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-rows"><!-- wp:pattern {"slug":"fernhollow/service-row"} /--></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cosmetic', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Service rows"},"className":"fernhollow-rows","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-rows"><!-- wp:pattern {"slug":"fernhollow/service-row"} /--></div>
<!-- /wp:group -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Children', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Service rows"},"className":"fernhollow-rows","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-rows"><!-- wp:pattern {"slug":"fernhollow/service-row"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fernhollow-list-page__photo is-4-end","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-list-page__photo is-4-end"><!-- wp:image {"metadata":{"name":"Tall photo"},"aspectRatio":"3/5","scale":"cover","focalPoint":{"x":0.5,"y":0.5},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-settle"} -->
<figure class="wp-block-image size-full fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/5;object-fit:cover;object-position:50% 50%"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
