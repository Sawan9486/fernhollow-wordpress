<?php
/**
 * Title: Header
 * Slug: fernhollow/header
 * Inserter: no
 * Block Types: core/template-part/header
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"fernhollow-header__row","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group fernhollow-header__row"><!-- wp:site-title {"level":0} /-->

<!-- wp:paragraph {"className":"fernhollow-phone-icon fernhollow-only-narrow","metadata":{"name":"Phone, small screens"}} -->
<p class="fernhollow-phone-icon fernhollow-only-narrow"><a href="tel:+14165550142"><?php echo wp_kses_post( __( 'Call (416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:navigation {"hasIcon":false,"overlay":"navigation-overlay","className":"fernhollow-menu","ariaLabel":"<?php esc_attr_e( 'Main', 'fernhollow' ); ?>","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Services', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/services/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'New patients', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/new-patients/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Team', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/team/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Visit', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/visit/' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:paragraph {"className":"fernhollow-only-wide is-style-phone"} -->
<p class="fernhollow-only-wide is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( '(416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"fernhollow-only-wide"} -->
<div class="wp-block-buttons fernhollow-only-wide"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><?php esc_html_e( 'Book a first visit', 'fernhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
