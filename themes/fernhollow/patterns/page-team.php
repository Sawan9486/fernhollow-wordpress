<?php
/**
 * Title: Team page
 * Slug: fernhollow/page-team
 * Categories: fernhollow_pages
 * Description: A wide photo, the founder and their story, then everyone else.
 * Block Types: core/post-content
 * Post Types: page
 * Viewport Width: 1400
 *
 * @package Fernhollow
 * @since Fernhollow 0.1.0
 */

?>
<!-- wp:group {"metadata":{"name":"Title and photo"},"align":"full","className":"fernhollow-team__top","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull fernhollow-team__top"><!-- wp:group {"className":"fernhollow-split","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split"><!-- wp:group {"className":"is-7","layout":{"type":"default"}} -->
<div class="wp-block-group is-7"><!-- wp:post-title {"level":1} /--></div>
<!-- /wp:group -->

<!-- wp:group {"className":"fernhollow-flush is-4-end","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-flush is-4-end"><!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lg"} -->
<p class="has-ink-muted-color has-text-color has-lg-font-size"><?php esc_html_e( 'Six of us, eight languages between us.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:image {"metadata":{"name":"Wide photo"},"aspectRatio":"3/2","scale":"cover","focalPoint":{"x":0.5,"y":0.72},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-lead"} -->
<figure class="wp-block-image size-full fernhollow-lead"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/2;object-fit:cover;object-position:50% 72%"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Founder"},"align":"full","className":"fernhollow-team__founder","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull fernhollow-team__founder"><!-- wp:group {"className":"fernhollow-split","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split"><!-- wp:group {"metadata":{"name":"Founder"},"className":"fernhollow-founder fernhollow-flush is-7","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-founder fernhollow-flush is-7"><!-- wp:group {"className":"fernhollow-person","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person"><!-- wp:paragraph {"className":"is-style-monogram"} -->
<p class="is-style-monogram">HA</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fernhollow-person__name","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person__name"><!-- wp:heading {"fontSize":"xl"} -->
<h2 class="wp-block-heading has-xl-font-size"><?php esc_html_e( 'Dr. Helen Achterberg, DDS', 'fernhollow' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted","fontSize":"lg"} -->
<p class="has-ink-muted-color has-text-color has-lg-font-size"><?php esc_html_e( 'Founder, general dentist', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Languages"},"className":"fernhollow-speaks","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-speaks"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Speaks', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-tags"} -->
<ul class="wp-block-list is-style-tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'English', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Dutch', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph {"fontSize":"lg"} -->
<p class="has-lg-font-size"><?php esc_html_e( 'Helen opened Fernhollow in 2011 after nine years in community clinics. She does most of our root canals and still sees some of her first patients’ grandchildren.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Why we opened', 'fernhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dr. Helen Achterberg opened Fernhollow in 2011 in a converted bakery on Kittredge Avenue. She wanted a clinic where nobody gets rushed, prices are explained before treatment starts, and kids come in for a ride in the chair before they ever need a filling.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The bakery’s big front windows stayed. So did the habit of offering tea.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:image {"metadata":{"name":"Tall photo"},"aspectRatio":"4/5","scale":"cover","focalPoint":{"x":0.5,"y":1},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-team__counter fernhollow-settle is-4-end"} -->
<figure class="wp-block-image size-full fernhollow-team__counter fernhollow-settle is-4-end"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:4/5;object-fit:cover;object-position:50% 100%"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Everyone else"},"align":"full","className":"fernhollow-team__others","backgroundColor":"linen","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull fernhollow-team__others has-linen-background-color has-background"><!-- wp:group {"className":"fernhollow-split","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-split"><!-- wp:image {"metadata":{"name":"Side photo"},"aspectRatio":"3/5","scale":"cover","focalPoint":{"x":0.5,"y":0.8},"sizeSlug":"full","linkDestination":"none","className":"fernhollow-settle"} -->
<figure class="wp-block-image size-full fernhollow-settle"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/placeholder.svg' ) ); ?>" alt="" style="aspect-ratio:3/5;object-fit:cover;object-position:50% 80%"/></figure>
<!-- /wp:image -->

<!-- wp:group {"metadata":{"name":"People"},"className":"fernhollow-people","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-people"><!-- wp:group {"metadata":{"name":"Person"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"fernhollow-person","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person"><!-- wp:paragraph {"className":"is-style-monogram"} -->
<p class="is-style-monogram">SO</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fernhollow-person__name","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person__name"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Dr. Samuel Osei-Mensah, DDS', 'fernhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted"} -->
<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'General and children’s dentist', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Sam joined in 2016. He’s the one kids ask for. He explains every step with a mirror so you can see what he sees.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Languages"},"className":"fernhollow-speaks","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-speaks"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Speaks', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-tags"} -->
<ul class="wp-block-list is-style-tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'English', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'French', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Twi', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Person"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"fernhollow-person","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person"><!-- wp:paragraph {"className":"is-style-monogram"} -->
<p class="is-style-monogram">LH</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fernhollow-person__name","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person__name"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Dr. Leila Haddadi, DMD', 'fernhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted"} -->
<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Restorative and cosmetic dentist', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Leila does our crowns, bridges and whitening. She’ll tell you when you don’t need something.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Languages"},"className":"fernhollow-speaks","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-speaks"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Speaks', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-tags"} -->
<ul class="wp-block-list is-style-tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'English', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Persian', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Person"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"fernhollow-person","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person"><!-- wp:paragraph {"className":"is-style-monogram"} -->
<p class="is-style-monogram">MD</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fernhollow-person__name","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person__name"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Marisol Duarte, RDH', 'fernhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted"} -->
<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Dental hygienist', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Marisol has cleaned teeth for 14 years. She keeps a list of each patient’s favourite radio station.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Languages"},"className":"fernhollow-speaks","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-speaks"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Speaks', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-tags"} -->
<ul class="wp-block-list is-style-tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'English', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Spanish', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Portuguese', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Person"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"fernhollow-person","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person"><!-- wp:paragraph {"className":"is-style-monogram"} -->
<p class="is-style-monogram">JT</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fernhollow-person__name","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person__name"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Jun Takeda', 'fernhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted"} -->
<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Office manager', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Jun handles insurance, CDCP claims and payment plans. If a form confuses you, ask Jun.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Languages"},"className":"fernhollow-speaks","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-speaks"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Speaks', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-tags"} -->
<ul class="wp-block-list is-style-tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'English', 'fernhollow' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Japanese', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"metadata":{"name":"Person"},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"className":"fernhollow-person","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person"><!-- wp:paragraph {"className":"is-style-monogram"} -->
<p class="is-style-monogram">AB</p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"fernhollow-person__name","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-person__name"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php esc_html_e( 'Aoife Brennan', 'fernhollow' ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"textColor":"ink-muted"} -->
<p class="has-ink-muted-color has-text-color"><?php esc_html_e( 'Patient coordinator', 'fernhollow' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Aoife answers the phone and books your visits. She’ll find you an evening slot if one exists.', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"metadata":{"name":"Languages"},"className":"fernhollow-speaks","layout":{"type":"default"}} -->
<div class="wp-block-group fernhollow-speaks"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Speaks', 'fernhollow' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"is-style-tags"} -->
<ul class="wp-block-list is-style-tags"><!-- wp:list-item -->
<li><?php esc_html_e( 'English', 'fernhollow' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
