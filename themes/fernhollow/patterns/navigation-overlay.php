<?php
/**
 * Title: Menu on small screens
 * Slug: fernhollow/navigation-overlay
 * Inserter: no
 * Block Types: core/template-part/navigation-overlay
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"className":"fernhollow-overlay","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-overlay"><!-- wp:navigation-overlay-close {"displayMode":"text","text":"<?php esc_attr_e( 'Close', 'fernhollow' ); ?>"} /-->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php esc_attr_e( 'Pages', 'fernhollow' ); ?>","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Services and fees', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/services/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'New patients', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/new-patients/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'The people you’ll meet', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/team/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Hours and finding us', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/visit/' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><?php esc_html_e( 'Book a first visit', 'fernhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-phone"} -->
<p class="is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( '(416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
