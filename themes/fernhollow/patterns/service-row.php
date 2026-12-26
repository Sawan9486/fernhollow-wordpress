<?php
/**
 * Title: Service row
 * Slug: fernhollow/service-row
 * Categories: fernhollow_sections
 * Description: One service: its name, starting price and a line about it. Links to the service’s page.
 * Viewport Width: 700
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"Service row"},"className":"is-style-service-row","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-service-row"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><a href="<?php echo esc_url( home_url( '/services/root-canal/' ) ); ?>"><?php esc_html_e( 'Root canal treatment', 'fernhollow' ); ?></a></h3>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Price"},"className":"fernhollow-price","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-price"><!-- wp:paragraph -->
<p><?php esc_html_e( 'from', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>$750</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Removes infection from inside a tooth so you can keep it.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
