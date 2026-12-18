<?php
/**
 * Certificates block: a row of certifications or features. Each has a yellow icon
 * tile, a title and a short description, under a grey top border. Light or dark,
 * with the big section number at the bottom left.
 *
 * Fields: acf-json/group_starter_certificates_block.json. Icons: inc/Core/Icons.php.
 * The list is the Vue island src/frontend/components/Certificates.vue,
 * with the same markup below as the no-JS / editor fallback.
 * Styles: src/styles/blocks/_certificates.scss.
 *
 * @package Starter
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Icons;
use Starter\Core\Section;

defined( 'ABSPATH' ) || exit;

// Complete class names only (Tailwind / grep friendly): never concatenate.
$backgroundClasses = array(
	'light' => 'certificates--light',
	'dark'  => 'certificates--dark',
);
$columnClasses     = array(
	'2' => 'certificates__list--cols-2',
	'3' => 'certificates__list--cols-3',
	'4' => 'certificates__list--cols-4',
);

$sectionBackground = (string) get_field( 'background' );
$sectionBackground = isset( $backgroundClasses[ $sectionBackground ] ) ? $sectionBackground : 'light';

$listColumns = (string) get_field( 'columns' );
$listColumns = isset( $columnClasses[ $listColumns ] ) ? $listColumns : '4';

$sectionIndex = trim( (string) get_field( 'index' ) );

$certificates = array();
foreach ( (array) get_field( 'items' ) as $row ) {
	$itemTitle = trim( (string) ( $row['title'] ?? '' ) );
	if ( '' === $itemTitle ) {
		continue;
	}

	$iconName = (string) ( $row['icon'] ?? 'award' );
	$iconUrl  = '';
	if ( 'custom' === $iconName && ! empty( $row['custom_icon'] ) ) {
		$iconUrl = (string) wp_get_attachment_image_url( (int) $row['custom_icon'], 'thumbnail' );
	}

	$certificates[] = array(
		'title'   => $itemTitle,
		'text'    => trim( (string) ( $row['text'] ?? '' ) ),
		// Theme constant markup (inc/Core/Icons.php); '' for custom or unknown icons.
		'iconSvg' => '' === $iconUrl ? Icons::svg( 'custom' === $iconName ? 'award' : $iconName ) : '',
		'iconUrl' => $iconUrl,
	);
}

// At least one certificate is required; show a hint in the editor until then.
if ( ! $certificates ) {
	if ( $is_preview ) {
		echo '<p class="certificates-placeholder">' . esc_html__( 'Certificates: add at least one certificate in the block sidebar.', 'starter' ) . '</p>';
	}
	return;
}

$wrapperClasses = array( 'certificates', $backgroundClasses[ $sectionBackground ] );
if ( '' !== $sectionIndex ) {
	$wrapperClasses[] = 'certificates--has-index';
}

$islandProps = array(
	'certificates' => $certificates,
	'columns'      => (int) $listColumns,
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => Section::classes( $wrapperClasses ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div data-vue="Certificates" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<ul class="certificates__list <?php echo esc_attr( $columnClasses[ $listColumns ] ); ?>">
			<?php foreach ( $certificates as $certificate ) : ?>
				<li class="certificates__item">
					<span class="certificates__icon">
						<?php if ( '' !== $certificate['iconUrl'] ) : ?>
							<img src="<?php echo esc_url( $certificate['iconUrl'] ); ?>" alt="" width="24" height="24" loading="lazy" decoding="async">
						<?php else : ?>
							<span class="certificates__icon-svg"><?php echo $certificate['iconSvg']; // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant SVG from inc/Core/Icons.php. ?></span>
						<?php endif; ?>
					</span>
					<div class="certificates__body">
						<h3 class="certificates__title"><?php echo esc_html( $certificate['title'] ); ?></h3>
						<?php if ( '' !== $certificate['text'] ) : ?>
							<p class="certificates__text"><?php echo esc_html( $certificate['text'] ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<?php if ( '' !== $sectionIndex ) : ?>
		<div class="fold-index" aria-hidden="true"><?php echo esc_html( $sectionIndex ); ?></div>
	<?php endif; ?>
</section>
