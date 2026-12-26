<?php
/**
 * Title: One service page
 * Slug: fernhollow/page-service
 * Categories: fernhollow_pages
 * Description: What it is, what happens, afterwards and cost, with a box of facts that stays in view.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"Service"},"className":"fernhollow-split fernhollow-service","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split fernhollow-service"><!-- wp:group {"className":"fernhollow-service__top is-7","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-service__top is-7"><!-- wp:paragraph {"className":"is-style-back"} -->
<p class="is-style-back"><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'All services and fees', 'fernhollow' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lg"} -->
<p class="has-ink-muted-color has-text-color has-lg-font-size"><?php esc_html_e( 'Removes infection from inside a tooth so you can keep it.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"aside","className":"fernhollow-service__aside is-4-end","layout":{"type":"default"},"ariaLabel":"<?php esc_attr_e( 'At a glance', 'fernhollow' ); ?>"} -->
<aside aria-label="<?php esc_attr_e( 'At a glance', 'fernhollow' ); ?>" class="wp-block-group fernhollow-service__aside is-4-end"><!-- wp:group {"metadata":{"name":"At a glance"},"className":"fernhollow-glance","style":{"shadow":"var:preset|shadow|raised"},"backgroundColor":"oat","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-glance has-oat-background-color has-background" style="box-shadow:var(--wp--preset--shadow--raised)"><!-- wp:group {"metadata":{"name":"Price"},"className":"fernhollow-price","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-price"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Price from', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>$750</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:table {"hasFixedLayout":false} -->
<figure class="wp-block-table"><table><tbody><tr><th scope="row"><?php esc_html_e( 'How long', 'fernhollow' ); ?></th><td><?php esc_html_e( '60 to 90 min', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Usually insured', 'fernhollow' ); ?></th><td><?php esc_html_e( 'Partly', 'fernhollow' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><?php esc_html_e( 'Book a first visit', 'fernhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-phone"} -->
<p class="is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( 'Or call (416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></aside>
<!-- /wp:group -->

<!-- wp:group {"className":"fernhollow-service__body is-7","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-service__body is-7"><!-- wp:image {"metadata":{"name":"Service photo"},"aspectRatio":"3/2","scale":"cover","focalPoint":{"x":0.5,"y":0.64},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-lead is-7"} -->
<figure class="wp-block-image size-full fernhollow-lead is-7"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/2;object-fit:cover;object-position:50% 64%"/></figure>
<!-- /wp:image -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What it is', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Inside each tooth is soft tissue with nerves and blood vessels. If it gets infected, it hurts, and the infection can spread. A root canal cleans out the infected tissue and seals the tooth.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What happens', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"is-style-steps"} -->
<ol class="wp-block-list is-style-steps"><!-- wp:list-item -->
<li><?php esc_html_e( 'We numb the tooth and check you can’t feel it.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'We place a small rubber sheet to keep the tooth dry.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'We clean and shape the inside, then fill and seal it.', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Most people say it feels like a long filling.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Afterwards', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The tooth may be tender for a few days. Ibuprofen or acetaminophen usually helps. Most back teeth need a crown afterwards to stop them cracking.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Cost', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The starting price is for a front tooth. Back teeth have more canals and cost more. We’ll give you a written estimate first.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"aside","metadata":{"name":"Related services"},"align":"full","className":"fernhollow-related","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"backgroundColor":"linen","layout":{"type":"constrained"},"ariaLabel":"<?php esc_attr_e( 'Related services', 'fernhollow' ); ?>"} -->
<aside aria-label="<?php esc_attr_e( 'Related services', 'fernhollow' ); ?>" class="wp-block-group alignfull fernhollow-related has-linen-background-color has-background" style="margin-top:0;margin-bottom:0"><!-- wp:group {"className":"fernhollow-split","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Other ways we fix teeth', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Service rows"},"className":"fernhollow-rows","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-rows"><!-- wp:pattern {"slug":"fernhollow/service-row"} /-->

<!-- wp:pattern {"slug":"fernhollow/service-row"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></aside>
<!-- /wp:group -->
