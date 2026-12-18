<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * YouTube helpers for the YouTube block (blocks/youtube/render.php).
 * Keeps URL parsing and embed URL building in one place.
 */
final class YouTube {

	/**
	 * Gets the 11-character video ID from a URL or a bare ID.
	 * Accepts youtu.be/ID, watch?v=ID, /embed/ID, /shorts/ID, /live/ID and ID.
	 *
	 * @param mixed $value Field value.
	 * @return string The ID, or '' when none is found.
	 */
	public static function id( mixed $value ): string {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return '';
		}
		if ( preg_match( '/^[A-Za-z0-9_-]{11}$/', $value ) ) {
			return $value;
		}
		$pattern = '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/))([A-Za-z0-9_-]{11})~i';
		return preg_match( $pattern, $value, $matches ) ? $matches[1] : '';
	}

	/**
	 * Converts "90", "1:30" or "1:02:03" to seconds.
	 *
	 * @param mixed $value Field value.
	 */
	public static function seconds( mixed $value ): int {
		$value = trim( (string) $value );
		if ( '' === $value ) {
			return 0;
		}
		$seconds = 0;
		foreach ( explode( ':', $value ) as $part ) {
			$seconds = $seconds * 60 + max( 0, (int) $part );
		}
		return $seconds;
	}

	/**
	 * Builds the iframe URL.
	 *
	 * @param string                                                                                          $id      Video ID.
	 * @param array{autoplay?: bool, mute?: bool, loop?: bool, controls?: bool, start?: int, end?: int, privacy?: bool} $options Player options.
	 */
	public static function embed_url( string $id, array $options = array() ): string {
		$host     = ! empty( $options['privacy'] ) ? 'https://www.youtube-nocookie.com' : 'https://www.youtube.com';
		$autoplay = ! empty( $options['autoplay'] );
		$loop     = ! empty( $options['loop'] );

		$params = array(
			'rel'         => 0,
			'playsinline' => 1,
			'controls'    => ! array_key_exists( 'controls', $options ) || $options['controls'] ? 1 : 0,
		);
		if ( $autoplay ) {
			// Browsers only allow autoplay with the sound off.
			$params['autoplay'] = 1;
			$params['mute']     = 1;
		} elseif ( ! empty( $options['mute'] ) ) {
			$params['mute'] = 1;
		}
		if ( $loop ) {
			// A single video only loops when it is also its own playlist.
			$params['loop']     = 1;
			$params['playlist'] = $id;
		}
		if ( ! empty( $options['start'] ) ) {
			$params['start'] = (int) $options['start'];
		}
		if ( ! empty( $options['end'] ) && ( empty( $options['start'] ) || $options['end'] > $options['start'] ) ) {
			$params['end'] = (int) $options['end'];
		}

		return add_query_arg( $params, $host . '/embed/' . rawurlencode( $id ) );
	}

	/** Thumbnail URL. 'maxresdefault' is sharper but missing on some videos; 'hqdefault' always exists. */
	public static function poster_url( string $id, string $size = 'hqdefault' ): string {
		return 'https://i.ytimg.com/vi/' . rawurlencode( $id ) . '/' . $size . '.jpg';
	}

	/** Link to the video on YouTube (no-JS fallback). */
	public static function watch_url( string $id, int $start = 0 ): string {
		$url = 'https://www.youtube.com/watch?v=' . rawurlencode( $id );
		return $start > 0 ? $url . '&t=' . $start . 's' : $url;
	}
}
