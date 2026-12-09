<?php
/**
 * Tailwatch - Request headers for the Connect plane
 *
 * One place that reads the credential headers the dashboard, the app and the cloud send.
 *
 * @package    Tailwatch
 * @subpackage Admin\App\Api\Services\Auth
 * @author     WP Tailwatch
 * @copyright  2025-2026 WP TAILWATCH LLC
 * @license    GPL-2.0+
 * @since      1.0.5
 */

namespace Tailwatch\Admin\App\Api\Services\Auth;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The Authorization value and the per-site auth key of the current request.
 */
class RequestHeaders {

	/**
	 * The request's Authorization value ("Basic …" or "Bearer …"), or '' when there is none.
	 *
	 * Reads the REST request's header first when one is given, then the server values, under
	 * the REDIRECT_ prefix too, for setups that do not pass Authorization to the REST request.
	 * Some hosts (CGI/FastCGI, plain-permalink Apache, nginx without the fastcgi_param) strip
	 * the standard header before PHP sees it, so the identical value sent under the custom
	 * X-Tailwatch-Authorization header is used when Authorization is absent. A custom header,
	 * like Authorization, cannot be set by a cross-origin HTML form.
	 *
	 * @param \WP_REST_Request|null $request Current REST request, when there is one.
	 * @return string
	 */
	public static function authorization( $request = null ) {
		$value = null !== $request ? (string) $request->get_header( 'authorization' ) : '';
		if ( '' === $value ) {
			$value = self::server( 'AUTHORIZATION' );
		}

		if ( '' === $value ) {
			$value = null !== $request ? (string) $request->get_header( 'x-tailwatch-authorization' ) : '';
			if ( '' === $value ) {
				$value = self::server( 'X_TAILWATCH_AUTHORIZATION' );
			}
		}

		return $value;
	}

	/**
	 * The per-site shared secret sent in the X-Tailwatch-Auth-Key header, or ''.
	 *
	 * @return string
	 */
	public static function auth_key() {
		return self::server( 'X_TAILWATCH_AUTH_KEY' );
	}

	/**
	 * The refresh token sent in the X-Tailwatch-Refresh-Token header, or ''.
	 *
	 * @return string
	 */
	public static function refresh_token() {
		return self::server( 'X_TAILWATCH_REFRESH_TOKEN' );
	}

	/**
	 * The token purpose a login asks for in the X-Tailwatch-Token-Purpose header, or ''.
	 *
	 * @return string
	 */
	public static function token_purpose() {
		return self::server( 'X_TAILWATCH_TOKEN_PURPOSE' );
	}

	/**
	 * One header from the server values, with or without the REDIRECT_ prefix.
	 *
	 * @param string $name Header name as PHP stores it, without HTTP_.
	 * @return string
	 */
	private static function server( $name ) {
		foreach ( array( 'HTTP_' . $name, 'REDIRECT_HTTP_' . $name ) as $key ) {
			if ( isset( $_SERVER[ $key ] ) ) {
				return sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
			}
		}
		return '';
	}
}
