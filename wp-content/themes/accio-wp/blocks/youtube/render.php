<?php
/**
 * YouTube Video block (reusable): a framed YouTube player on a dark or light
 * section, with an optional big section number at the bottom left.
 *
 * Fields: acf-json/group_starter_youtube_block.json.
 * The player is the Vue island src/frontend/components/YouTubePlayer.vue
 * (click-to-play poster, or the player straight away when autoplay is on).
 * The fallback below is the poster linking to YouTube (no JS, and the editor).
 * With no video set, an empty gradient frame is shown instead.
 * Styles: src/styles/blocks/_youtube.scss.
 *
 * @package Starter
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Section;
use Starter\Core\YouTube;

defined( 'ABSPATH' ) || exit;

// Complete class names only: never concatenate.
$backgroundClasses = array(
	'dark'  => 'youtube-block--dark',
	'light' => 'youtube-block--light',
);
$ratioClasses      = array(
	'16-9' => 'youtube-block__frame--16-9',
	'21-9' => 'youtube-block__frame--21-9',
	'4-3'  => 'youtube-block__frame--4-3',
	'1-1'  => 'youtube-block__frame--1-1',
	'9-16' => 'youtube-block__frame--9-16',
);

$background = (string) get_field( 'background' );
$background = isset( $backgroundClasses[ $background ] ) ? $background : 'dark';

$aspectRatio = (string) get_field( 'aspect_ratio' );
$aspectRatio = isset( $ratioClasses[ $aspectRatio ] ) ? $aspectRatio : '16-9';

$videoId      = YouTube::id( get_field( 'video' ) );
$videoTitle   = trim( (string) get_field( 'title' ) );
$videoTitle   = '' !== $videoTitle ? $videoTitle : __( 'YouTube video', 'starter' );
$sectionIndex = trim( (string) get_field( 'index' ) );

// Never saved (null) follows the field default.
$controlsRaw = get_field( 'controls' );
$privacyRaw  = get_field( 'privacy' );
$isAutoplay  = (bool) get_field( 'autoplay' );
$startAt     = YouTube::seconds( get_field( 'start' ) );

$wrapperClasses = array( 'youtube-block', $backgroundClasses[ $background ] );
if ( '' !== $sectionIndex ) {
	$wrapperClasses[] = 'youtube-block--has-index';
}

$islandProps = array();
if ( '' !== $videoId ) {
	$islandProps = array(
		'videoTitle'        => $videoTitle,
		'embedUrl'          => YouTube::embed_url(
			$videoId,
			array(
				'autoplay' => $isAutoplay,
				'mute'     => (bool) get_field( 'mute' ),
				'loop'     => (bool) get_field( 'loop' ),
				'controls' => null === $controlsRaw ? true : (bool) $controlsRaw,
				'start'    => $startAt,
				'end'      => YouTube::seconds( get_field( 'end' ) ),
				'privacy'  => null === $privacyRaw ? true : (bool) $privacyRaw,
			)
		),
		'posterUrl'         => YouTube::poster_url( $videoId, 'maxresdefault' ),
		'fallbackPosterUrl' => YouTube::poster_url( $videoId ),
		'autoplay'          => $isAutoplay,
	);
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => Section::classes( $wrapperClasses ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="youtube-block__frame <?php echo esc_attr( $ratioClasses[ $aspectRatio ] ); ?>">
		<?php if ( $islandProps ) : ?>
			<div class="youtube-block__player" data-vue="YouTubePlayer" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
				<a
					class="youtube-block__poster"
					href="<?php echo esc_url( YouTube::watch_url( $videoId, $startAt ) ); ?>"
					target="_blank"
					rel="noopener noreferrer"
				>
					<img
						class="youtube-block__poster-image"
						src="<?php echo esc_url( $islandProps['fallbackPosterUrl'] ); ?>"
						alt=""
						loading="lazy"
						decoding="async"
					>
					<span class="youtube-block__play" aria-hidden="true"></span>
					<span class="sr-only">
						<?php
						/* translators: %s: video title. */
						echo esc_html( sprintf( __( 'Play %s on YouTube (opens in a new tab)', 'starter' ), $videoTitle ) );
						?>
					</span>
				</a>
			</div>
		<?php else : ?>
			<div class="youtube-block__empty">
				<p class="youtube-block__empty-label">
					<?php echo $isAutoplay ? esc_html__( 'Autoplay video', 'starter' ) : esc_html__( 'Video', 'starter' ); ?>
				</p>
				<p class="youtube-block__empty-title"><?php esc_html_e( 'Add your YouTube video ID', 'starter' ); ?></p>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( '' !== $sectionIndex ) : ?>
		<div class="fold-index" aria-hidden="true"><?php echo esc_html( $sectionIndex ); ?></div>
	<?php endif; ?>
</section>
