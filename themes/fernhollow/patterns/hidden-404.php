<?php
/**
 * Title: Page not found
 * Slug: fernhollow/hidden-404
 * Inserter: no
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"className":"fernhollow-lost","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-lost"><!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'We can’t find that page.', 'fernhollow' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lg"} -->
<p class="has-ink-muted-color has-text-color has-lg-font-size"><?php esc_html_e( 'It may have moved. These are the pages people look for most:', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"fontSize":"lg","className":"is-style-plain-links"} -->
<ul class="wp-block-list has-lg-font-size is-style-plain-links"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><?php esc_html_e( 'Book a first visit', 'fernhollow' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services and fees', 'fernhollow' ); ?></a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="<?php echo esc_url( home_url( '/visit/' ) ); ?>"><?php esc_html_e( 'Hours and finding us', 'fernhollow' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
