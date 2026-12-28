<?php
/**
 * The option, its sanitising, the settings page and the link in the plugins list.
 *
 * @package webtoall
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings for the WebToAll widget: one option, one page under Settings.
 */
class Webtoall_Settings {

	const OPTION    = 'webtoall_settings';
	const GROUP     = 'webtoall';
	const PAGE_SLUG = 'webtoall';

	/**
	 * The shape the WebToAll server accepts for a site id (`isSiteIdShape` in
	 * apps/web/lib/site-id.js). The `D` modifier keeps a trailing newline out.
	 */
	const SITE_ID_PATTERN = '/^s[a-z0-9]{20}$/D';

	/**
	 * Hooks the admin side.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( WEBTOALL_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * The stored values when nothing has been saved.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'site_id'   => '',
			'placement' => 'head',
		);
	}

	/**
	 * Creates the option with autoload on, since every front end request reads it.
	 * It never overwrites an option that exists, and deactivation removes nothing.
	 *
	 * @return void
	 */
	public static function activate() {
		add_option( self::OPTION, self::defaults(), '', true );
	}

	/**
	 * Whether a value has the shape of a site id.
	 *
	 * @param mixed $value Candidate id.
	 * @return bool
	 */
	public static function is_valid_site_id( $value ) {
		return is_string( $value ) && 1 === preg_match( self::SITE_ID_PATTERN, $value );
	}

	/**
	 * The saved settings, always with both keys and only allowed values.
	 *
	 * @return array
	 */
	public static function get() {
		$stored   = get_option( self::OPTION, array() );
		$settings = self::defaults();

		if ( is_array( $stored ) ) {
			if ( isset( $stored['site_id'] ) && self::is_valid_site_id( $stored['site_id'] ) ) {
				$settings['site_id'] = $stored['site_id'];
			}
			if ( isset( $stored['placement'] ) && 'footer' === $stored['placement'] ) {
				$settings['placement'] = 'footer';
			}
		}

		return $settings;
	}

	/**
	 * Sanitise callback for register_setting().
	 *
	 * @param mixed $input The submitted array.
	 * @return array What is stored.
	 */
	public static function sanitize( $input ) {
		$previous = self::get();
		$input    = is_array( $input ) ? $input : array();
		$result   = array(
			'site_id'   => $previous['site_id'],
			'placement' => 'head',
		);

		$raw = '';
		if ( isset( $input['site_id'] ) && is_string( $input['site_id'] ) ) {
			$raw = mb_substr( trim( wp_unslash( $input['site_id'] ) ), 0, 2000 );
		}

		if ( '' === $raw ) {
			$result['site_id'] = '';
		} else {
			// The whole snippet was pasted: take the value of data-site-id.
			if ( 1 === preg_match( '/data-site-id\s*=\s*(["\'])(.*?)\1/is', $raw, $found ) ) {
				$raw = trim( $found[2] );
			}

			if ( self::is_valid_site_id( $raw ) ) {
				$result['site_id'] = $raw;
			} else {
				self::add_invalid_code_error();
			}
		}

		if ( isset( $input['placement'] ) && 'footer' === $input['placement'] ) {
			$result['placement'] = 'footer';
		}

		return $result;
	}

	/**
	 * Queues the error once, since WordPress runs the callback twice when the
	 * option does not exist yet.
	 *
	 * @return void
	 */
	private static function add_invalid_code_error() {
		foreach ( get_settings_errors( self::OPTION ) as $error ) {
			if ( 'webtoall_invalid_site_id' === $error['code'] ) {
				return;
			}
		}

		add_settings_error(
			self::OPTION,
			'webtoall_invalid_site_id',
			__( "This doesn't look like a WebToAll code. Copy it from the dashboard, under Sites.", 'webtoall' ),
			'error'
		);
	}

	/**
	 * Registers the setting, its section and its two fields.
	 *
	 * @return void
	 */
	public static function register() {
		register_setting(
			self::GROUP,
			self::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => self::defaults(),
				'show_in_rest'      => false,
			)
		);

		add_settings_section( 'webtoall_main', '', '__return_false', self::PAGE_SLUG );

		add_settings_field(
			'webtoall_site_id',
			__( 'Site code', 'webtoall' ),
			array( __CLASS__, 'render_site_id_field' ),
			self::PAGE_SLUG,
			'webtoall_main',
			array( 'label_for' => 'webtoall_site_id' )
		);

		add_settings_field(
			'webtoall_placement',
			__( 'Where to load it', 'webtoall' ),
			array( __CLASS__, 'render_placement_field' ),
			self::PAGE_SLUG,
			'webtoall_main'
		);
	}

	/**
	 * Adds the page under Settings.
	 *
	 * @return void
	 */
	public static function add_page() {
		add_options_page(
			__( 'WebToAll', 'webtoall' ),
			__( 'WebToAll', 'webtoall' ),
			'manage_options',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * Adds the Settings link to the plugin's row in Plugins.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public static function action_links( $links ) {
		$url = admin_url( 'options-general.php?page=' . self::PAGE_SLUG );
		array_unshift(
			$links,
			'<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'webtoall' ) . '</a>'
		);
		return $links;
	}

	/**
	 * The text field.
	 *
	 * @return void
	 */
	public static function render_site_id_field() {
		$settings = self::get();
		?>
		<input
			type="text"
			id="webtoall_site_id"
			name="<?php echo esc_attr( self::OPTION ); ?>[site_id]"
			value="<?php echo esc_attr( $settings['site_id'] ); ?>"
			class="regular-text code"
			autocomplete="off"
			spellcheck="false"
			aria-describedby="webtoall_site_id_help"
		/>
		<p class="description" id="webtoall_site_id_help">
			<?php esc_html_e( 'You can paste the whole code or just the id (it starts with "s").', 'webtoall' ); ?>
		</p>
		<?php
	}

	/**
	 * The radio group.
	 *
	 * @return void
	 */
	public static function render_placement_field() {
		$settings = self::get();
		?>
		<fieldset>
			<legend class="screen-reader-text"><?php esc_html_e( 'Where to load it', 'webtoall' ); ?></legend>
			<label>
				<input type="radio" name="<?php echo esc_attr( self::OPTION ); ?>[placement]" value="head" <?php checked( 'head', $settings['placement'] ); ?> />
				<?php esc_html_e( 'In the header (recommended)', 'webtoall' ); ?>
			</label>
			<br />
			<label>
				<input type="radio" name="<?php echo esc_attr( self::OPTION ); ?>[placement]" value="footer" <?php checked( 'footer', $settings['placement'] ); ?> />
				<?php esc_html_e( 'In the footer', 'webtoall' ); ?>
			</label>
		</fieldset>
		<?php
	}

	/**
	 * A link that opens in a new tab, with that said to a screen reader.
	 *
	 * @param string $url   Address.
	 * @param string $label Visible text, already translated.
	 * @return string Escaped markup.
	 */
	private static function external_link( $url, $label ) {
		return '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">'
			. esc_html( $label )
			. '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'webtoall' ) . '</span>'
			. '<span aria-hidden="true" class="dashicons dashicons-external"></span></a>';
	}

	/**
	 * The settings page.
	 *
	 * @return void
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings = self::get();
		$active   = '' !== $settings['site_id'];
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'WebToAll', 'webtoall' ); ?></h1>

			<p>
				<?php esc_html_e( "Paste your site's install code. You'll find it in the dashboard, under Sites.", 'webtoall' ); ?>
				<?php echo self::external_link( 'https://webtoall.org/dashboard/sites', __( 'Open the dashboard', 'webtoall' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_url() and esc_html() in external_link(). ?>
			</p>

			<form action="options.php" method="post">
				<?php
				settings_fields( self::GROUP );
				do_settings_sections( self::PAGE_SLUG );
				?>

				<div class="notice notice-info inline">
					<p>
						<?php esc_html_e( "The widget is loaded from webtoall.org on every public page of this site. Your visitors' browsers download it and fetch this site's widget settings from our servers. It sets no cookies and stores no personal data: it tells us which page addresses exist on the site (without the query string) and counts how the panel is used, with no visitor identifier. On the free plan, the panel shows a link to WebToAll.", 'webtoall' ); ?>
					</p>
				</div>

				<p role="status">
					<?php
					if ( $active ) {
						esc_html_e( 'The widget is on. Open your site to see it.', 'webtoall' );
					} else {
						esc_html_e( 'The widget is off until you paste a code.', 'webtoall' );
					}
					?>
				</p>

				<?php submit_button(); ?>
			</form>

			<p>
				<?php echo self::external_link( 'https://webtoall.org/instalacao/wordpress', __( 'Install guide', 'webtoall' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_url() and esc_html() in external_link(). ?>
			</p>
		</div>
		<?php
	}
}
