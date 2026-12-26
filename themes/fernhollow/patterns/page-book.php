<?php
/**
 * Title: Booking page
 * Slug: fernhollow/page-book
 * Categories: fernhollow_pages
 * Description: A place for a request form beside what happens next and the week’s hours.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"Booking"},"className":"fernhollow-split fernhollow-book","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split fernhollow-book"><!-- wp:group {"metadata":{"name":"Request"},"className":"fernhollow-book__form fernhollow-flush is-7","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-book__form fernhollow-flush is-7"><!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lg"} -->
<p class="has-ink-muted-color has-text-color has-lg-font-size"><?php esc_html_e( 'Tell us when suits you and we’ll call or email within one working day to confirm a time. This form is a request, not a confirmed appointment.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"sm"} -->
<p class="has-ink-muted-color has-text-color has-sm-font-size"><?php esc_html_e( 'Please answer everything not marked optional.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Form"},"className":"fernhollow-callout","backgroundColor":"blush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-callout has-blush-background-color has-background"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Put your request form here. Until then, people can call:', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-phone"} -->
<p class="is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( '(416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"tagName":"aside","className":"fernhollow-book__aside","layout":{"type":"default"},"ariaLabel":"<?php esc_attr_e( 'What happens next', 'fernhollow' ); ?>"} -->
<aside aria-label="<?php esc_attr_e( 'What happens next', 'fernhollow' ); ?>" class="wp-block-group fernhollow-book__aside"><!-- wp:group {"metadata":{"name":"What happens next"},"className":"fernhollow-next","backgroundColor":"linen","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-next has-linen-background-color has-background"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'What happens next', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-plain-links"} -->
<ul class="wp-block-list is-style-plain-links"><!-- wp:list-item -->
<li><?php esc_html_e( 'We read every request during opening hours.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'We’ll call or email within one working day with a time.', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"fernhollow-next__today"} -->
<p class="fernhollow-next__today"><?php esc_html_e( 'Need help today?', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-phone"} -->
<p class="is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( '(416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'When we’re open', 'fernhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:group {"metadata":{"name":"Hours"},"className":"fernhollow-hours-small","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-hours-small"><!-- wp:table {"hasFixedLayout":false,"className":"is-style-hours"} -->
<figure class="wp-block-table is-style-hours"><table><tbody><tr><th scope="row"><?php esc_html_e( 'Monday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 5:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Tuesday', 'fernhollow' ); ?></th><td><?php esc_html_e( '10:00 am to 7:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Wednesday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 5:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Thursday', 'fernhollow' ); ?></th><td><?php esc_html_e( '10:00 am to 7:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Friday', 'fernhollow' ); ?></th><td><?php esc_html_e( '8:00 am to 3:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Saturday', 'fernhollow' ); ?></th><td><?php esc_html_e( '9:00 am to 2:00 pm', 'fernhollow' ); ?></td></tr><tr><th scope="row"><?php esc_html_e( 'Sunday', 'fernhollow' ); ?></th><td><?php esc_html_e( 'Closed', 'fernhollow' ); ?></td></tr></tbody></table></figure>
<!-- /wp:table --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></aside>
<!-- /wp:group --></div>
<!-- /wp:group -->
