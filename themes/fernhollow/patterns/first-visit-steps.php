<?php
/**
 * Title: First visit, step by step
 * Slug: fernhollow/first-visit-steps
 * Categories: fernhollow_sections
 * Description: Four numbered steps in a row on a linen band.
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"tagName":"section","metadata":{"name":"First visit"},"align":"full","className":"fernhollow-steps","style":{"spacing":{"margin":{"top":"var:preset|spacing|section","bottom":"0"},"padding":{"top":"var:preset|spacing|section","bottom":"var:preset|spacing|section"}}},"backgroundColor":"linen","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull fernhollow-steps has-linen-background-color has-background" style="margin-top:var(--wp--preset--spacing--section);margin-bottom:0;padding-top:var(--wp--preset--spacing--section);padding-bottom:var(--wp--preset--spacing--section)"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Your first visit, step by step', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"ordered":true,"className":"is-style-steps-across"} -->
<ol class="wp-block-list is-style-steps-across"><!-- wp:list-item -->
<li><strong><?php echo wp_kses_post( __( 'Tell us when suits you.', 'fernhollow' ) ); ?></strong> <?php esc_html_e( 'Use the form or call. We reply within one working day.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo wp_kses_post( __( 'Fill in one short form.', 'fernhollow' ) ); ?></strong> <?php esc_html_e( 'Your health history is done in the clinic, in private, not online.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo wp_kses_post( __( 'Meet your&nbsp;dentist.', 'fernhollow' ) ); ?></strong> <?php esc_html_e( 'A full check, X-rays if you need them, and time for your questions.', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php echo wp_kses_post( __( 'Get a written plan.', 'fernhollow' ) ); ?></strong> <?php esc_html_e( 'What needs doing, what can wait, and what each step costs.', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ol>
<!-- /wp:list --></section>
<!-- /wp:group -->
