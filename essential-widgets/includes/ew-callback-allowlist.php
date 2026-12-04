<?php
/**
 * Allowlist for PHP callables accepted from block attributes and widget fields.
 *
 * WordPress core's wp_tag_cloud() and wp_nav_menu() invoke several of these
 * values through call_user_func() (topic_count_scale_callback,
 * topic_count_text_callback, fallback_cb). A plain function_exists() check is
 * NOT a security boundary — it still permits wp_set_auth_cookie(), wp_delete_user(),
 * phpinfo(), etc. — so only names on a hardcoded allowlist are honoured and
 * anything else falls back to the field's safe default.
 *
 * @package Essential_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'ew_allowed_widget_callbacks' ) ) {
	/**
	 * The callback names Essential Widgets will pass to core tag-cloud / nav-menu functions.
	 *
	 * @return string[] Allowed callback names.
	 */
	function ew_allowed_widget_callbacks() { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- ew_ is this plugin's abbreviated prefix; wrapped in function_exists() guard.
		$allowed = array(
			'default_topic_count_scale', // Core wp_tag_cloud() default scale callback.
			'default_topic_count_text',  // Core wp_tag_cloud() default text callback.
			'wp_page_menu',              // Core wp_nav_menu() default fallback callback.
		);

		/**
		 * Filters the PHP callables Essential Widgets may hand to core tag-cloud
		 * and nav-menu functions. Add a name here to permit a genuinely custom
		 * callback; anything not listed is rejected in favour of the safe default.
		 *
		 * @param string[] $allowed Allowed callback names.
		 */
		return (array) apply_filters( 'ew_allowed_widget_callbacks', $allowed ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- ew_ is this plugin's abbreviated prefix.
	}
}

if ( ! function_exists( 'ew_sanitize_widget_callback' ) ) {
	/**
	 * Return a callback name only when it is on the allowlist, otherwise the default.
	 *
	 * An empty value maps to the field's own default, so a dangerous empty string
	 * is never passed through to call_user_func().
	 *
	 * @param mixed  $value   Raw callback name from a block attribute or widget field.
	 * @param string $default Safe fallback used when $value is empty or not allowed.
	 * @return string
	 */
	function ew_sanitize_widget_callback( $value, $default ) { // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- ew_ is this plugin's abbreviated prefix; wrapped in function_exists() guard.
		$value = is_string( $value ) ? trim( $value ) : '';

		if ( '' === $value ) {
			return $default;
		}

		return in_array( $value, ew_allowed_widget_callbacks(), true ) ? $value : $default;
	}
}
