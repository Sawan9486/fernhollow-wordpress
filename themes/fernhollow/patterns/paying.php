<?php
/**
 * Title: Paying, with a large sentence and photo
 * Slug: fernhollow/paying
 * Categories: fernhollow_sections
 * Description: A short ruled list beside one large sentence and a tall photo.
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Paying"},"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:group {"className":"fernhollow-split","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split"><!-- wp:group {"className":"fernhollow-paying__list fernhollow-flush is-5","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-paying__list fernhollow-flush is-5"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Paying for your care', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-ruled"} -->
<ul class="wp-block-list is-style-ruled"><!-- wp:list-item -->
<li><?php esc_html_e( 'We accept the Canadian Dental Care Plan (CDCP).', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'We bill most insurance companies directly, so you only pay your share.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Payment plans for larger treatment, with no surprises.', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"is-style-link"} -->
<p class="is-style-link"><a href="<?php echo esc_url( home_url( '/new-patients/' ) ); ?>"><?php esc_html_e( 'How insurance and CDCP work here', 'fernhollow' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fernhollow-paying__quote is-7","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-paying__quote is-7"><!-- wp:paragraph {"textColor":"pine","fontSize":"heading","fontFamily":"display"} -->
<p class="has-pine-color has-text-color has-display-font-family has-heading-font-size"><?php echo wp_kses_post( __( 'We tell you the cost before we&nbsp;start.', 'fernhollow' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"metadata":{"name":"Tall photo"},"aspectRatio":"3/5","scale":"cover","focalPoint":{"x":0.5,"y":1},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-settle"} -->
<figure class="wp-block-image size-full fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/5;object-fit:cover;object-position:50% 100%"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
