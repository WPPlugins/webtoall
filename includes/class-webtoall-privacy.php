<?php
/**
 * Suggested text for the site's privacy policy.
 *
 * @package webtoall
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the suggested privacy policy paragraph.
 */
class Webtoall_Privacy {

	/**
	 * Hooks the admin.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_init', array( __CLASS__, 'add_content' ) );
	}

	/**
	 * Registers the text with the privacy policy guide.
	 *
	 * @return void
	 */
	public static function add_content() {
		if ( ! function_exists( 'wp_add_privacy_policy_content' ) ) {
			return;
		}

		$link = sprintf(
			'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
			esc_url( 'https://webtoall.org/privacidade' ),
			esc_html__( "WebToAll's privacy policy", 'webtoall' )
		);

		$text = sprintf(
			/* translators: %s: link to the WebToAll privacy policy. */
			esc_html__( "This site uses WebToAll, an accessibility widget that lets visitors change how a page looks, such as text size and contrast. The widget is loaded from webtoall.org. It keeps each visitor's own panel choices in their browser (local storage and session storage) and sets no cookie. webtoall.org receives the paths of this site's pages (without the query string) and anonymous counts of how the panel is used, with no visitor identifier. Read %s.", 'webtoall' ),
			$link
		);

		wp_add_privacy_policy_content( 'WebToAll', wp_kses_post( wpautop( $text, false ) ) );
	}
}
