<?php
/**
 * Says on every screen of the Playground demo that it is one.
 *
 * scripts/package.py puts this in the demo as a must-use plugin. It is not part of the
 * theme or the plugin, and an ordinary site never has it.
 *
 * @package Fernhollow_Demo
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The words of the notice.
 *
 * @return string Text.
 */
function fernhollow_demo_notice() {
	return 'Demo of a fictional clinic. Everything you change or send disappears when you close or reload this tab. Please don’t enter real health details.';
}

add_action(
	'wp_body_open',
	static function () {
		printf(
			'<p style="margin:0;padding:.75rem 1.25rem;background:#234539;color:#fff;font-size:1rem;line-height:1.5;text-align:center">%s</p>',
			esc_html( fernhollow_demo_notice() )
		);
	}
);

add_action(
	'admin_notices',
	static function () {
		printf(
			'<div class="notice notice-info"><p>%1$s</p><p><a href="%2$s">Pages</a> | <a href="%3$s">Prices and opening hours</a> | <a href="%4$s">Requests from the form</a></p></div>',
			esc_html( fernhollow_demo_notice() ),
			esc_url( admin_url( 'edit.php?post_type=page' ) ),
			esc_url( admin_url( 'edit.php?post_type=wp_block' ) ),
			esc_url( admin_url( 'edit.php?post_type=fernhollow_request' ) )
		);
	}
);
