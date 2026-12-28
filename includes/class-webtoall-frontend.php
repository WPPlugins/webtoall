<?php
/**
 * The script on the public side of the site, and nowhere else.
 *
 * @package webtoall
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueues the widget and adds data-site-id to that one tag.
 */
class Webtoall_Frontend {

	const HANDLE = 'webtoall-widget';

	/**
	 * Hooks the front end. `wp_enqueue_scripts` does not run in the admin, on
	 * the login page or for REST responses.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue' ) );
		add_filter( 'script_loader_tag', array( __CLASS__, 'add_site_id' ), 10, 2 );
	}

	/**
	 * The widget address: the constant, or the filtered value when it is an
	 * https URL that passes wp_http_validate_url.
	 *
	 * That function resolves the host name, so it only runs when the filter
	 * actually changed the address. The usual request makes no lookup.
	 *
	 * @return string
	 */
	public static function widget_src() {
		$default  = WEBTOALL_WIDGET_SRC;
		$filtered = apply_filters( 'webtoall_widget_src', $default );

		if ( $filtered === $default ) {
			return $default;
		}

		if (
			is_string( $filtered )
			&& 'https' === wp_parse_url( $filtered, PHP_URL_SCHEME )
			&& false !== wp_http_validate_url( $filtered )
		) {
			return $filtered;
		}

		return $default;
	}

	/**
	 * Enqueues the widget when a valid site code is saved.
	 *
	 * @return void
	 */
	public static function enqueue() {
		if ( is_admin() ) {
			return;
		}

		$settings = Webtoall_Settings::get();
		if ( ! Webtoall_Settings::is_valid_site_id( $settings['site_id'] ) ) {
			return;
		}

		// A null version on purpose: WordPress then adds no ?ver=, and the address is exactly the one in the snippet.
		wp_enqueue_script(
			self::HANDLE,
			self::widget_src(),
			array(),
			null, // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- See the comment above.
			array(
				'in_footer' => 'footer' === $settings['placement'],
				'strategy'  => 'async',
			)
		);
	}

	/**
	 * Adds data-site-id to the tag of this plugin's handle and to no other,
	 * and takes off the attributes WordPress adds for its own bookkeeping
	 * (data-wp-strategy, and a type of text/javascript), so the tag is the
	 * one in the install snippet: src, data-site-id and async, plus the id
	 * WordPress gives every enqueued script.
	 *
	 * WordPress does not run enqueued scripts through `wp_script_attributes`,
	 * so this uses `script_loader_tag`. The tag processor escapes the value
	 * like esc_attr(); the id has already been matched against a-z and 0-9.
	 *
	 * @param string $tag    The tag WordPress built.
	 * @param string $handle The script's handle.
	 * @return string
	 */
	public static function add_site_id( $tag, $handle ) {
		if ( self::HANDLE !== $handle ) {
			return $tag;
		}

		$settings = Webtoall_Settings::get();
		if ( ! Webtoall_Settings::is_valid_site_id( $settings['site_id'] ) ) {
			return $tag;
		}

		$processor = new WP_HTML_Tag_Processor( $tag );
		while ( $processor->next_tag( 'script' ) ) {
			if ( null !== $processor->get_attribute( 'src' ) ) {
				$processor->set_attribute( 'data-site-id', $settings['site_id'] );
				$processor->remove_attribute( 'data-wp-strategy' );
				$type = $processor->get_attribute( 'type' );
				if ( is_string( $type ) && 'text/javascript' === strtolower( $type ) ) {
					$processor->remove_attribute( 'type' );
				}
				break;
			}
		}

		return $processor->get_updated_html();
	}
}
