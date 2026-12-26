<?php
/**
 * Title: Footer
 * Slug: fernhollow/footer
 * Inserter: no
 * Block Types: core/template-part/footer
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"className":"fernhollow-footer","backgroundColor":"pine-deep","textColor":"oat","layout":{"type":"constrained"}} -->
<div class="wp-block-group fernhollow-footer has-oat-color has-pine-deep-background-color has-text-color has-background"><!-- wp:group {"className":"fernhollow-footer__grid","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-footer__grid"><!-- wp:group {"className":"fernhollow-footer__clinic","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-footer__clinic"><!-- wp:site-title {"level":0,"isLink":false,"className":"fernhollow-footer__name"} /-->

<!-- wp:paragraph {"className":"fernhollow-footer__address"} -->
<p class="fernhollow-footer__address"><?php esc_html_e( '1182 Kittredge Avenue', 'fernhollow' ); ?><br><?php esc_html_e( 'Toronto, ON M4M 9Z9', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fernhollow-footer__phone"} -->
<p class="fernhollow-footer__phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( '(416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>frontdesk@example.com</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fernhollow-footer__hours"} -->
<p class="fernhollow-footer__hours"><?php esc_html_e( 'Mon to Sat, closed Sunday', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","ariaLabel":"<?php esc_attr_e( 'More pages', 'fernhollow' ); ?>","layout":{"type":"flex","orientation":"vertical"}} -->
<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Book a first visit', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/book/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Services and fees', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/services/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'New patients, insurance and CDCP', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/new-patients/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'The people you’ll meet', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/team/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Hours and finding us', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/visit/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Privacy', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/privacy/' ) ); ?>","kind":"custom"} /-->

<!-- wp:navigation-link {"label":"<?php esc_html_e( 'Photo credits', 'fernhollow' ); ?>","url":"<?php echo esc_url( home_url( '/credits/' ) ); ?>","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:paragraph {"className":"fernhollow-footer__note","fontSize":"xs"} -->
<p class="fernhollow-footer__note has-xs-font-size"><?php esc_html_e( 'Demo site: Fernhollow Dental is a fictional clinic.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
