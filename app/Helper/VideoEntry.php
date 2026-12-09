<?php
/**
 * Validation of one product video entry.
 *
 * @package TubeBay
 * @subpackage TubeBay/Helper
 * @since 1.4.1
 */

namespace TubeBay\Helper;

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Turns whatever was posted for a video into a clean entry, or rejects it.
 *
 * @since 1.4.1
 */
class VideoEntry {

	/**
	 * Video types the plugin knows how to play.
	 *
	 * @var string[]
	 */
	const TYPES = array( 'youtube', 'self_hosted' );

	/**
	 * Sanitize one video entry.
	 *
	 * Accepts a plain string (a legacy bare YouTube ID) or an array with an
	 * `id` key. The type must be one of self::TYPES; a YouTube ID must have the
	 * 11-character shape YouTube uses; a self-hosted ID must be the ID of an
	 * existing video attachment.
	 *
	 * @since 1.4.1
	 * @param mixed $raw Posted entry.
	 * @return array{id:string,type:string,title:string,thumbnail:string}|null Clean entry, or null when it is not usable.
	 */
	public static function sanitize( $raw ) {
		if ( is_scalar( $raw ) ) {
			$raw = array( 'id' => $raw );
		}

		if ( ! is_array( $raw ) || ! isset( $raw['id'] ) || ! is_scalar( $raw['id'] ) ) {
			return null;
		}

		$type = isset( $raw['type'] ) && is_scalar( $raw['type'] ) ? sanitize_key( (string) $raw['type'] ) : 'youtube';
		if ( ! in_array( $type, self::TYPES, true ) ) {
			return null;
		}

		$id = sanitize_text_field( (string) $raw['id'] );
		if ( ! self::is_valid_id( $id, $type ) ) {
			return null;
		}

		return array(
			'id'        => $id,
			'type'      => $type,
			'title'     => isset( $raw['title'] ) && is_scalar( $raw['title'] ) ? sanitize_text_field( (string) $raw['title'] ) : '',
			'thumbnail' => isset( $raw['thumbnail'] ) && is_scalar( $raw['thumbnail'] ) ? esc_url_raw( (string) $raw['thumbnail'] ) : '',
		);
	}

	/**
	 * Is this ID acceptable for the type?
	 *
	 * @since 1.4.1
	 * @param string $id   Video ID.
	 * @param string $type One of self::TYPES.
	 * @return bool
	 */
	public static function is_valid_id( $id, $type ) {
		if ( 'self_hosted' === $type ) {
			return ctype_digit( $id ) && 0 === strpos( (string) get_post_mime_type( (int) $id ), 'video/' );
		}

		return 1 === preg_match( '/^[A-Za-z0-9_-]{11}$/', $id );
	}
}
