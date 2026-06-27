<?php

defined( 'ABSPATH' ) || die();

/**
 * Shared utility methods for the User Registration add-on.
 *
 * Consolidates commonly repeated code patterns into reusable static helpers.
 *
 * @since 4.7
 */
class GF_User_Registration_Utilities {

	/**
	 * Meta keys used to associate entries with users/sites.
	 *
	 * @since 4.7
	 *
	 * @var array
	 */
	const ENTRY_ID_META_KEYS = array( 'entry_id', '_gform-entry-id', '_gform-update-entry-id' );

	/**
	 * Get the current request URL (scheme + host + URI).
	 *
	 * Replaces the repeated inline pattern:
	 *   ( isset( $_SERVER['HTTPS'] ) ? 'https' : 'http' ) . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']
	 *
	 * @since 4.7
	 *
	 * @return string The full URL of the current request.
	 */
	public static function get_current_request_url() {
		$scheme = isset( $_SERVER['HTTPS'] ) ? 'https' : 'http';

		return $scheme . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
	}

	/**
	 * Format a tooltip string with a title and description.
	 *
	 * Replaces the repeated pattern:
	 *   sprintf( '<h6>%s</h6> %s', esc_html__( 'Title', ... ), esc_html__( 'Desc', ... ) )
	 *
	 * @since 4.7
	 *
	 * @param string $title       The tooltip title (already translated/escaped).
	 * @param string $description The tooltip description (already translated/escaped).
	 *
	 * @return string Formatted tooltip HTML.
	 */
	public static function format_tooltip( $title, $description ) {
		return sprintf( '<h6>%s</h6> %s', $title, $description );
	}

	/**
	 * Load a template file from the theme's stylesheet directory via output buffering.
	 *
	 * Replaces the repeated pattern:
	 *   if ( file_exists( get_stylesheet_directory() . '/template.php' ) ) {
	 *       ob_start();
	 *       include( get_stylesheet_directory() . '/template.php' );
	 *       $html = ob_get_contents();
	 *       ob_end_clean();
	 *       return $html;
	 *   }
	 *
	 * @since 4.7
	 *
	 * @param string $template_file The template filename (e.g. 'gravityformsuserregistration-login.php').
	 * @param array  $args          Optional. Variables to extract into the template scope.
	 *
	 * @return string|false The rendered template HTML, or false if the file does not exist.
	 */
	public static function load_template( $template_file, $args = array() ) {
		$file_path = get_stylesheet_directory() . '/' . $template_file;

		if ( ! file_exists( $file_path ) ) {
			return false;
		}

		if ( ! empty( $args ) ) {
			extract( $args );
		}

		ob_start();
		include $file_path;
		$html = ob_get_contents();
		ob_end_clean();

		return $html;
	}

	/**
	 * Build a field_select setting array for feed settings.
	 *
	 * Reduces repetition in feed_settings_fields() where multiple field_select
	 * definitions share the same structure.
	 *
	 * @since 4.7
	 *
	 * @param string $name              The field name.
	 * @param string $label             The field label.
	 * @param string $tooltip_title     The tooltip title text.
	 * @param string $tooltip_desc      The tooltip description text.
	 * @param array  $extra             Optional. Additional/override properties for the field array.
	 *
	 * @return array The field setting configuration array.
	 */
	public static function make_field_select( $name, $label, $tooltip_title, $tooltip_desc, $extra = array() ) {
		$field = array(
			'name'    => $name,
			'label'   => $label,
			'type'    => 'field_select',
			'args'    => array(
				'callback' => array( gf_user_registration(), 'is_applicable_field_for_field_select' ),
			),
			'class'   => 'medium',
			'tooltip' => self::format_tooltip( $tooltip_title, $tooltip_desc ),
		);

		return array_merge( $field, $extra );
	}

	/**
	 * Get the SQL WHERE clause fragment for entry ID meta key lookups.
	 *
	 * Replaces the repeated inline strings like:
	 *   "meta_key = 'entry_id' OR meta_key = '_gform-entry-id' OR meta_key = '_gform-update-entry-id'"
	 *
	 * @since 4.7
	 *
	 * @param string $column Optional. The column name to match against. Default 'meta_key'.
	 *
	 * @return string SQL OR clause for all entry ID meta keys.
	 */
	public static function get_entry_meta_keys_sql( $column = 'meta_key' ) {
		$conditions = array();
		foreach ( self::ENTRY_ID_META_KEYS as $key ) {
			$conditions[] = sprintf( "%s = '%s'", $column, $key );
		}

		return '( ' . implode( ' OR ', $conditions ) . ' )';
	}
}
