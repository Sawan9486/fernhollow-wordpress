<?php
/**
 * Title: Privacy page
 * Slug: fernhollow/page-privacy
 * Categories: fernhollow_pages
 * Description: A short, plain privacy notice for a site with a request form.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"Privacy"},"className":"fernhollow-reading","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-reading"><!-- wp:post-title {"level":1} /-->

<!-- wp:paragraph {"fontSize":"lg"} -->
<p class="has-lg-font-size"><?php esc_html_e( 'We only collect what we need to reply to your request: your name, contact details and the answers in the form. We don’t collect health information online.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'How long we keep it', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We keep requests for 30 days, then delete them.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Where we keep it', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Requests stay in this website’s own database, where only the clinic’s staff can read them. The website sends no email. To stop spam it counts requests for up to a day by a code made from your internet address. It doesn’t keep the address itself.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Your rights', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'We follow Canada’s privacy law (PIPEDA). To see or delete your data, email frontdesk@example.com.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'This is a demo', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Demo site: this is a fictional clinic. Please don’t send real health details.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
