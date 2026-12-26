<?php
/**
 * Title: New patients page
 * Slug: fernhollow/page-new-patients
 * Categories: fernhollow_pages
 * Description: What to bring, insurance, payment plans, and questions that open.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"New patients"},"className":"fernhollow-split fernhollow-new","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split fernhollow-new"><!-- wp:post-title {"level":1} /-->

<!-- wp:group {"metadata":{"name":"What to bring"},"className":"fernhollow-new__bring fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-new__bring fernhollow-flush"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'What to bring', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"is-style-steps"} -->
<ol class="wp-block-list is-style-steps"><!-- wp:list-item -->
<li><?php esc_html_e( 'Your insurance card or the details of your plan.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Your CDCP member ID, if you have one.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Photo ID and a list of any medicines you take.', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list -->

<!-- wp:group {"metadata":{"name":"Note about the plan"},"className":"fernhollow-callout","backgroundColor":"blush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-callout has-blush-background-color has-background"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'On the Canadian Dental Care Plan?', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We accept the Canadian Dental Care Plan. Bring your member ID and we’ll check what your plan covers before treatment. If something isn’t covered, we’ll tell you the cost first.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"metadata":{"name":"Tall photo"},"aspectRatio":"4/5","scale":"cover","focalPoint":{"x":0.5,"y":1},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-new__corner fernhollow-settle is-4-end"} -->
<figure class="wp-block-image size-full fernhollow-new__corner fernhollow-settle is-4-end"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:4/5;object-fit:cover;object-position:50% 100%"/></figure>
<!-- /wp:image -->

<!-- wp:image {"metadata":{"name":"Street photo"},"aspectRatio":"5/4","scale":"cover","focalPoint":{"x":0.5,"y":0.62},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-new__street fernhollow-settle"} -->
<figure class="wp-block-image size-full fernhollow-new__street fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:5/4;object-fit:cover;object-position:50% 62%"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"Insurance and payment"},"className":"fernhollow-new__money fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-new__money fernhollow-flush"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Insurance', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We bill most insurers directly. On the day, you pay only the part your plan doesn’t cover.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'If your insurer doesn’t allow direct billing, we’ll give you a receipt to claim.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Payment plans', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'For treatment over $1,000 you can spread the cost over 6 or 12 monthly payments through a financing partner.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Jun can walk you through it before you decide. Nothing is signed on the day of your exam.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Questions"},"className":"fernhollow-new__questions fernhollow-flush","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-new__questions fernhollow-flush"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Questions people ask', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Do you take new patients?', 'fernhollow' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Most new patients get a first visit within two weeks.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Do you accept the Canadian Dental Care Plan?', 'fernhollow' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Bring your member ID to your first visit.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Will my insurance cover my visit?', 'fernhollow' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Most plans cover check-ups and cleanings. We’ll check your plan before any other treatment.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'Can I book for my whole family at once?', 'fernhollow' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Yes. Choose the number of people on the booking form and we’ll try to book you back to back.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:details -->
<details class="wp-block-details"><summary><?php esc_html_e( 'What if I need to cancel?', 'fernhollow' ); ?></summary><!-- wp:paragraph -->
<p><?php esc_html_e( 'Please give us 24 hours’ notice so we can offer the time to someone else. We don’t charge for the first late cancellation.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->

<!-- wp:group {"className":"fernhollow-new__book","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-new__book"><!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>"><?php esc_html_e( 'Book a first visit', 'fernhollow' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"is-style-phone"} -->
<p class="is-style-phone"><a href="tel:+14165550142"><?php echo wp_kses_post( __( 'Or call (416)&nbsp;555-0142', 'fernhollow' ) ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
